<?php

namespace App\Console\Commands;

use App\Mail\OrderStatusMail;
use App\Mail\OverdueInvoicesManagerMail;
use App\Models\Order;
use App\Models\Setting;
use App\Services\OrderService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ProcessOrderLifecycleCommand extends Command
{
    protected $signature = 'orders:process-lifecycle';

    protected $description = 'Send payment reminders, mark overdue invoices, and auto-complete shipped orders';

    public function handle(OrderService $orderService): int
    {
        // 1. Reminder 1 day before payment due date
        $dueSoon = Order::whereIn('status', [Order::STATUS_INVOICE_ISSUED, Order::STATUS_PARTIALLY_PAID])
            ->whereNull('overdue_reminded_at')
            ->whereNotNull('payment_due_at')
            ->where('payment_due_at', '>', now())
            ->where('payment_due_at', '<=', now()->addDay())
            ->with('user')
            ->get();

        foreach ($dueSoon as $order) {
            if ($order->user?->email) {
                Mail::to($order->user->email)->queue(new OrderStatusMail($order, 'payment_reminder'));
            }
            $order->update(['overdue_reminded_at' => now()]);
        }

        // 2. Overdue after payment_due_at
        $overdue = Order::whereIn('status', [Order::STATUS_INVOICE_ISSUED, Order::STATUS_PARTIALLY_PAID])
            ->whereNotNull('payment_due_at')
            ->where('payment_due_at', '<', now())
            ->with('user')
            ->get();

        $newlyOverdue = collect();
        foreach ($overdue as $order) {
            $orderService->changeStatus($order, Order::STATUS_OVERDUE, null, 'Payment due date passed (automated)');
            $order->update(['overdue_notified_at' => now()]);
            $newlyOverdue->push($order->fresh());
        }

        if ($newlyOverdue->isNotEmpty()) {
            $ordersEmail = Setting::get('email_orders');
            if ($ordersEmail && filter_var($ordersEmail, FILTER_VALIDATE_EMAIL)) {
                Mail::to($ordersEmail)->queue(new OverdueInvoicesManagerMail($newlyOverdue));
            }
        }

        // 3. Auto-complete shipped orders after N days
        $autoDays = max(1, (int) Setting::get('auto_complete_days', 14));
        $toComplete = Order::where('status', Order::STATUS_SHIPPED)
            ->whereNotNull('shipped_at')
            ->where('shipped_at', '<=', now()->subDays($autoDays))
            ->get();

        foreach ($toComplete as $order) {
            $orderService->changeStatus($order, Order::STATUS_COMPLETED, null, "Auto-completed {$autoDays} days after shipment");
        }

        $this->info("Processed: {$dueSoon->count()} reminders, {$newlyOverdue->count()} overdue, {$toComplete->count()} completed.");

        return self::SUCCESS;
    }
}
