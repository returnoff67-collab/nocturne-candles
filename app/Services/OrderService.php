<?php

namespace App\Services;

use App\Mail\NewOrderMail;
use App\Mail\OrderChangedMail;
use App\Mail\OrderReceivedMail;
use App\Mail\OrderStatusMail;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly PricingService $pricingService,
    ) {
    }

    public function createFromCart(User $user, array $data): Order
    {
        if (! $user->hasVerifiedEmail()) {
            throw new RuntimeException('Please verify your e-mail address before placing an order.');
        }

        $summary = $this->cartService->summary($user);
        if (empty($summary['lines'])) {
            throw new RuntimeException('Your cart is empty.');
        }

        return DB::transaction(function () use ($user, $data, $summary) {
            $number = $this->nextOrderNumber();

            $order = Order::create([
                'number' => $number,
                'user_id' => $user->id,
                'company_id' => $data['company_id'] ?? null,
                'customer_type' => $data['customer_type'] ?? $user->type,
                'status' => Order::STATUS_AWAITING_REVIEW,
                'subtotal' => $summary['subtotal'],
                'discount' => $summary['discount'],
                'vat' => $summary['vat_amount'],
                'vat_rate' => $summary['vat_rate'],
                'shipping' => $data['shipping'] ?? 0,
                'total' => round($summary['total'] + (float) ($data['shipping'] ?? 0), 2),
                'currency' => $summary['currency'],
                'delivery_method' => $data['delivery_method'],
                'delivery_address' => $data['delivery_address'] ?? null,
                'desired_delivery_date' => $data['desired_delivery_date'] ?? null,
                'warehouse_comment' => $data['warehouse_comment'] ?? null,
                'payment_method' => $data['payment_method'],
                'contact_name' => $data['contact_name'] ?? $user->name,
                'contact_phone' => $data['contact_phone'] ?? $user->phone,
                'comment' => $data['comment'] ?? $summary['cart']->comment,
            ]);

            foreach ($summary['lines'] as $line) {
                /** @var ProductVariant $variant */
                $variant = $line['variant'];
                $order->items()->create([
                    'variant_id' => $variant->id,
                    'sku' => $variant->sku,
                    'name' => $line['product']->name,
                    'variant_label' => $variant->displayLabel(),
                    'unit' => 'pcs',
                    'qty' => $line['qty'],
                    'unit_price' => $line['unit_price'],
                    'vat_rate' => $summary['vat_rate'],
                    'total' => $line['line_total'],
                ]);

                // Reserve stock
                $variant->increment('reserved', $line['qty']);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => Order::STATUS_AWAITING_REVIEW,
                'user_id' => $user->id,
                'comment' => 'Order submitted by client for manager review',
                'created_at' => now(),
            ]);

            $this->cartService->clear();

            ActivityLog::record('order.created', $order, "Order {$order->number} created");

            Mail::to($user->email)->queue(new OrderReceivedMail($order));
            $ordersEmail = Setting::get('email_orders');
            if ($ordersEmail && filter_var($ordersEmail, FILTER_VALIDATE_EMAIL)) {
                Mail::to($ordersEmail)->queue(new NewOrderMail($order));
            }

            return $order->load('items', 'user', 'company');
        });
    }

    public function changeStatus(Order $order, string $toStatus, ?User $actor = null, ?string $comment = null, array $extra = []): Order
    {
        $fromStatus = $order->status;
        if ($fromStatus === $toStatus && empty($extra)) {
            return $order;
        }

        return DB::transaction(function () use ($order, $fromStatus, $toStatus, $actor, $comment, $extra) {
            $updates = array_merge(['status' => $toStatus], $extra);

            if ($toStatus === Order::STATUS_SHIPPED && empty($order->shipped_at)) {
                $updates['shipped_at'] = now();
            }
            if ($toStatus === Order::STATUS_COMPLETED && empty($order->completed_at)) {
                $updates['completed_at'] = now();
                // Deduct reserved & stock upon completion if not yet deducted
                foreach ($order->items as $item) {
                    if ($item->variant) {
                        $item->variant->decrement('reserved', min($item->variant->reserved, $item->qty));
                        $item->variant->decrement('stock', min($item->variant->stock, $item->qty));
                    }
                }
            }
            if ($toStatus === Order::STATUS_CANCELLED && $fromStatus !== Order::STATUS_CANCELLED) {
                foreach ($order->items as $item) {
                    if ($item->variant) {
                        $item->variant->decrement('reserved', min($item->variant->reserved, $item->qty));
                    }
                }
            }

            $order->update($updates);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'user_id' => $actor?->id,
                'comment' => $comment,
                'created_at' => now(),
            ]);

            ActivityLog::record('order.status_changed', $order, "Order {$order->number}: {$fromStatus} -> {$toStatus}");

            $this->dispatchStatusEmail($order->fresh(['user', 'items']), $toStatus, $comment);

            return $order;
        });
    }

    public function updateOrderItems(Order $order, array $itemsData, ?User $actor = null, ?string $comment = null, ?float $shipping = null, ?float $discount = null): Order
    {
        if (! $order->isEditableByManager()) {
            throw new RuntimeException('Order can only be edited while awaiting review or clarification.');
        }

        return DB::transaction(function () use ($order, $itemsData, $actor, $comment, $shipping, $discount) {
            $was = $order->items->map(fn ($i) => [
                'sku' => $i->sku,
                'name' => $i->name,
                'qty' => $i->qty,
                'unit_price' => (float) $i->unit_price,
                'total' => (float) $i->total,
            ])->values()->all();

            // Release old reservations
            foreach ($order->items as $oldItem) {
                if ($oldItem->variant) {
                    $oldItem->variant->decrement('reserved', min($oldItem->variant->reserved, $oldItem->qty));
                }
            }
            $order->items()->delete();

            $subtotal = 0.0;
            $vatRate = (float) $order->vat_rate;
            foreach ($itemsData as $row) {
                $qty = max(1, (int) $row['qty']);
                $unitPrice = (float) $row['unit_price'];
                $lineTotal = round($qty * $unitPrice, 2);
                $subtotal += $lineTotal;

                $variant = ! empty($row['variant_id']) ? ProductVariant::find($row['variant_id']) : null;
                if ($variant) {
                    $variant->increment('reserved', $qty);
                }

                $order->items()->create([
                    'variant_id' => $variant?->id,
                    'sku' => $row['sku'] ?? ($variant?->sku ?? 'CUSTOM'),
                    'name' => $row['name'] ?? ($variant?->product?->name ?? 'Custom Item'),
                    'variant_label' => $row['variant_label'] ?? $variant?->displayLabel(),
                    'unit' => $row['unit'] ?? 'pcs',
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'vat_rate' => $vatRate,
                    'total' => $lineTotal,
                ]);
            }

            $discountAmount = $discount !== null ? $discount : (float) $order->discount;
            $shippingAmount = $shipping !== null ? $shipping : (float) $order->shipping;
            $netAfterDiscount = max(0, round($subtotal - $discountAmount, 2));
            $vatInfo = $this->pricingService->calculateVat($netAfterDiscount, null, $vatRate);
            $total = round($vatInfo['gross'] + $shippingAmount, 2);

            $order->update([
                'subtotal' => round($subtotal, 2),
                'discount' => round($discountAmount, 2),
                'vat' => $vatInfo['vat_amount'],
                'shipping' => round($shippingAmount, 2),
                'total' => $total,
            ]);

            $now = $order->fresh('items')->items->map(fn ($i) => [
                'sku' => $i->sku,
                'name' => $i->name,
                'qty' => $i->qty,
                'unit_price' => (float) $i->unit_price,
                'total' => (float) $i->total,
            ])->values()->all();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'from_status' => $order->status,
                'to_status' => $order->status,
                'user_id' => $actor?->id,
                'comment' => $comment ?: 'Order items updated by manager',
                'created_at' => now(),
            ]);

            ActivityLog::record('order.updated', $order, "Order {$order->number} edited by manager");

            if ($order->user?->email) {
                Mail::to($order->user->email)->queue(new OrderChangedMail($order, ['was' => $was, 'now' => $now], $comment));
            }

            return $order->fresh('items');
        });
    }

    public function recordPayment(Order $order, float $amount, string $method = 'bank_transfer', ?string $documentPath = null, ?User $actor = null, ?string $notes = null): Order
    {
        return DB::transaction(function () use ($order, $amount, $method, $documentPath, $actor, $notes) {
            $order->payments()->create([
                'amount' => $amount,
                'paid_at' => now(),
                'method' => $method,
                'document_path' => $documentPath,
                'notes' => $notes,
                'created_by' => $actor?->id,
            ]);

            $newPaid = round((float) $order->paid_amount + $amount, 2);
            $newStatus = $newPaid >= (float) $order->total
                ? Order::STATUS_PAID
                : Order::STATUS_PARTIALLY_PAID;

            return $this->changeStatus($order, $newStatus, $actor, "Payment recorded: {$amount} {$order->currency}", [
                'paid_amount' => $newPaid,
            ]);
        });
    }

    private function dispatchStatusEmail(Order $order, string $status, ?string $comment): void
    {
        if (! $order->user?->email) {
            return;
        }

        $eventMap = [
            Order::STATUS_NEEDS_CLARIFICATION => 'clarification',
            Order::STATUS_PAID => 'payment_received',
            Order::STATUS_SHIPPED => 'shipped',
            Order::STATUS_COMPLETED => 'completed',
            Order::STATUS_CANCELLED => 'cancelled',
        ];

        if (isset($eventMap[$status])) {
            Mail::to($order->user->email)->queue(new OrderStatusMail($order, $eventMap[$status], $comment));
        }

        if ($status === Order::STATUS_CANCELLED) {
            $ordersEmail = Setting::get('email_orders');
            if ($ordersEmail && filter_var($ordersEmail, FILTER_VALIDATE_EMAIL)) {
                Mail::to($ordersEmail)->queue(new OrderStatusMail($order, 'cancelled', $comment));
            }
        }
    }

    private function nextOrderNumber(): string
    {
        $prefix = Setting::get('order_prefix', 'CND');
        $year = now()->format('Y');
        $pattern = "{$prefix}-{$year}-%";

        $last = Order::where('number', 'like', $pattern)->orderByDesc('id')->value('number');
        $seq = 1;
        if ($last && preg_match('/-(\d+)$/', $last, $m)) {
            $seq = ((int) $m[1]) + 1;
        }

        return sprintf('%s-%s-%05d', $prefix, $year, $seq);
    }
}
