<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function __construct(private readonly PricingService $pricing)
    {
    }

    public function current(): Cart
    {
        $user = Auth::user();
        $sessionId = session()->getId();

        if ($user) {
            $userCart = Cart::firstOrCreate(['user_id' => $user->id]);
            $guestCartId = session('guest_cart_id');
            if ($sessionId || $guestCartId) {
                $this->mergeSessionCart($sessionId, $userCart, $guestCartId);
            }

            return $userCart->load('items.variant.product.categories');
        }

        $cart = session('guest_cart_id')
            ? Cart::whereNull('user_id')->find(session('guest_cart_id'))
            : null;

        if (! $cart) {
            $cart = Cart::firstOrCreate(['session_id' => $sessionId]);
            session(['guest_cart_id' => $cart->id]);
        }

        return $cart->load('items.variant.product.categories');
    }

    public function mergeSessionCart(?string $sessionId, Cart $userCart, ?int $guestCartId = null): void
    {
        $guestCart = ($guestCartId ? Cart::whereNull('user_id')->with('items')->find($guestCartId) : null)
            ?? ($sessionId ? Cart::where('session_id', $sessionId)->whereNull('user_id')->with('items')->first() : null);

        if (! $guestCart || $guestCart->id === $userCart->id) {
            return;
        }

        foreach ($guestCart->items as $item) {
            $existing = $userCart->items()->where('variant_id', $item->variant_id)->first();
            if ($existing) {
                $existing->increment('qty', $item->qty);
            } else {
                $userCart->items()->create([
                    'variant_id' => $item->variant_id,
                    'qty' => $item->qty,
                ]);
            }
        }

        $guestCart->delete();
        session()->forget('guest_cart_id');
    }

    public function addItem(int $variantId, int $qty = 1): CartItem
    {
        $variant = ProductVariant::where('is_active', true)->findOrFail($variantId);
        $cart = $this->current();

        $existing = $cart->items()->where('variant_id', $variant->id)->first();
        $newQty = ($existing?->qty ?? 0) + max(1, $qty);

        if ($variant->availableStock() > 0) {
            $newQty = min($newQty, $variant->availableStock());
        }

        if ($existing) {
            $existing->update(['qty' => $newQty]);

            return $existing;
        }

        return $cart->items()->create([
            'variant_id' => $variant->id,
            'qty' => $newQty,
        ]);
    }

    public function updateQty(int $itemId, int $qty): void
    {
        $cart = $this->current();
        $item = $cart->items()->findOrFail($itemId);

        if ($qty <= 0) {
            $item->delete();

            return;
        }

        $variant = $item->variant;
        if ($variant && $variant->availableStock() > 0) {
            $qty = min($qty, $variant->availableStock());
        }

        $item->update(['qty' => $qty]);
    }

    public function removeItem(int $itemId): void
    {
        $this->current()->items()->where('id', $itemId)->delete();
    }

    public function updateComment(?string $comment): void
    {
        $this->current()->update(['comment' => $comment]);
    }

    public function clear(): void
    {
        $cart = $this->current();
        $cart->items()->delete();
        $cart->update(['comment' => null]);
    }

    public function summary(?User $user = null): array
    {
        $user = $user ?? Auth::user();
        $cart = $this->current();
        $minWholesale = (float) Setting::get('min_wholesale_amount', 500);
        $largeThreshold = (float) Setting::get('large_order_threshold', 5000);
        $currency = Setting::get('currency', 'EUR');

        // First pass: check raw tier total to see if wholesale minimum is reached
        $retailSubtotal = 0.0;
        $preliminaryTierSubtotal = 0.0;
        $totalQty = 0;

        foreach ($cart->items as $item) {
            if (! $item->variant) {
                continue;
            }
            $retailSubtotal += (float) $item->variant->retail_price * $item->qty;
            $resolved = $this->pricing->resolveVariantPrice($item->variant, $item->qty, $user);
            $preliminaryTierSubtotal += $resolved['line_total'];
            $totalQty += $item->qty;
        }

        // Section 8.5: If total is below minimum wholesale amount, order is placed at retail prices (unless user is verified wholesale? Spec says: "if the total is lower, the order is placed at retail prices and the system hints: Add X BYN more to get wholesale prices")
        $wholesaleEligible = $preliminaryTierSubtotal >= $minWholesale || $minWholesale <= 0;

        $lines = [];
        $subtotal = 0.0;
        $discount = 0.0;
        $totalWeightGrams = 0;

        foreach ($cart->items as $item) {
            if (! $item->variant) {
                continue;
            }
            $totalWeightGrams += ((int) $item->variant->weight_gross) * $item->qty;
            $resolved = $this->pricing->resolveVariantPrice(
                $item->variant,
                $item->qty,
                $user,
                forceRetail: ! $wholesaleEligible
            );

            $lineRetail = round((float) $item->variant->retail_price * $item->qty, 2);
            $subtotal += $lineRetail;
            $discount += max(0, $lineRetail - $resolved['line_total']);

            $packQty = max(1, (int) $item->variant->pack_qty);
            $multipleOk = $packQty <= 1 || ($item->qty % $packQty === 0);

            $lines[] = [
                'id' => $item->id,
                'variant' => $item->variant,
                'product' => $item->variant->product,
                'qty' => $item->qty,
                'pack_qty' => $packQty,
                'multiple_ok' => $multipleOk,
                'retail_price' => $resolved['retail_price'],
                'unit_price' => $resolved['unit_price'],
                'discount_percent' => $resolved['discount_percent'],
                'line_total' => $resolved['line_total'],
                'next_tier' => $resolved['next_tier'],
            ];
        }

        $afterDiscount = round($subtotal - $discount, 2);
        $vatInfo = $this->pricing->calculateVat($afterDiscount);

        $amountToWholesale = max(0, round($minWholesale - $preliminaryTierSubtotal, 2));
        $wholesaleProgress = $minWholesale > 0 ? min(100, round(($preliminaryTierSubtotal / $minWholesale) * 100)) : 100;
        $totalWeightKg = round($totalWeightGrams / 1000, 2);
        $maxParcelWeightKg = max(1, (int) Setting::get('post_max_parcel_weight_kg', 29));
        $postalParcels = $totalWeightKg > 0 ? (int) ceil($totalWeightKg / $maxParcelWeightKg) : 1;

        return [
            'cart' => $cart,
            'lines' => $lines,
            'total_qty' => $totalQty,
            'total_weight_kg' => $totalWeightKg,
            'post_max_parcel_weight_kg' => $maxParcelWeightKg,
            'postal_parcels' => $postalParcels,
            'subtotal' => round($subtotal, 2),
            'discount' => round($discount, 2),
            'after_discount' => $afterDiscount,
            'vat_rate' => $vatInfo['vat_rate'],
            'vat_amount' => $vatInfo['vat_amount'],
            'total' => $vatInfo['gross'],
            'currency' => $currency,
            'min_wholesale_amount' => $minWholesale,
            'wholesale_eligible' => $wholesaleEligible,
            'amount_to_wholesale' => $amountToWholesale,
            'wholesale_progress' => $wholesaleProgress,
            'is_large_order' => $vatInfo['gross'] >= $largeThreshold,
        ];
    }
}
