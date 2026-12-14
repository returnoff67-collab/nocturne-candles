<?php

namespace App\Services;

use App\Models\PriceTier;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Collection;

class PricingService
{
    public function resolveVariantPrice(ProductVariant $variant, int $qty, ?User $user = null, ?bool $forceRetail = null): array
    {
        $retail = (float) $variant->retail_price;
        $product = $variant->relationLoaded('product') ? $variant->product : $variant->product()->with('categories')->first();

        $bestPrice = $retail;
        $appliedDiscount = 0.0;

        // 1. Price group discount (for verified wholesale users or assigned price group)
        $groupDiscount = 0.0;
        if ($user && $user->priceGroup && (float) $user->priceGroup->discount_percent > 0) {
            if ($user->type === User::TYPE_PERSON || $user->isVerifiedWholesale()) {
                $groupDiscount = (float) $user->priceGroup->discount_percent;
            }
        }

        // 2. Volume tiers (product -> category -> global)
        $tiers = $this->getApplicableTiers($product);
        $matchedTier = $tiers->filter(fn (PriceTier $t) => $qty >= $t->min_qty)->sortByDesc('min_qty')->first();

        $tierPrice = $retail;
        $tierDiscount = 0.0;
        if ($matchedTier) {
            if ($matchedTier->fixed_price !== null) {
                $tierPrice = (float) $matchedTier->fixed_price;
                $tierDiscount = $retail > 0 ? round((1 - ($tierPrice / $retail)) * 100, 2) : 0.0;
            } elseif ($matchedTier->discount_percent !== null) {
                $tierDiscount = (float) $matchedTier->discount_percent;
                $tierPrice = round($retail * (1 - $tierDiscount / 100), 2);
            }
        }

        if ($forceRetail !== true) {
            $groupPrice = round($retail * (1 - $groupDiscount / 100), 2);
            if ($tierPrice <= $groupPrice && $tierPrice < $retail) {
                $bestPrice = $tierPrice;
                $appliedDiscount = $tierDiscount;
            } elseif ($groupPrice < $retail) {
                $bestPrice = $groupPrice;
                $appliedDiscount = $groupDiscount;
            }
        }

        // Next volume tier hint
        $nextTierModel = $tiers->filter(fn (PriceTier $t) => $t->min_qty > $qty)->sortBy('min_qty')->first();
        $nextTier = null;
        if ($nextTierModel) {
            $nextPrice = $nextTierModel->fixed_price !== null
                ? (float) $nextTierModel->fixed_price
                : round($retail * (1 - (float) $nextTierModel->discount_percent / 100), 2);
            if ($nextPrice < $bestPrice) {
                $nextTier = [
                    'min_qty' => $nextTierModel->min_qty,
                    'needed_qty' => $nextTierModel->min_qty - $qty,
                    'unit_price' => $nextPrice,
                ];
            }
        }

        return [
            'retail_price' => $retail,
            'unit_price' => $bestPrice,
            'discount_percent' => $appliedDiscount,
            'line_total' => round($bestPrice * $qty, 2),
            'next_tier' => $nextTier,
        ];
    }

    public function lowestWholesalePrice(Product $product): ?float
    {
        $minRetail = $product->variants->where('is_active', true)->min('retail_price');
        if ($minRetail === null) {
            return null;
        }

        $tiers = $this->getApplicableTiers($product);
        $best = (float) $minRetail;
        foreach ($tiers as $tier) {
            $candidate = $tier->fixed_price !== null
                ? (float) $tier->fixed_price
                : round((float) $minRetail * (1 - (float) $tier->discount_percent / 100), 2);
            if ($candidate < $best) {
                $best = $candidate;
            }
        }

        return $best < (float) $minRetail ? $best : null;
    }

    public function getApplicableTiers(?Product $product): Collection
    {
        if ($product) {
            $productTiers = PriceTier::where('scope', PriceTier::SCOPE_PRODUCT)
                ->where('scope_id', $product->id)
                ->orderBy('min_qty')
                ->get();
            if ($productTiers->isNotEmpty()) {
                return $productTiers;
            }

            $categoryIds = $product->relationLoaded('categories')
                ? $product->categories->pluck('id')->all()
                : $product->categories()->pluck('categories.id')->all();

            if (! empty($categoryIds)) {
                $categoryTiers = PriceTier::where('scope', PriceTier::SCOPE_CATEGORY)
                    ->whereIn('scope_id', $categoryIds)
                    ->orderBy('min_qty')
                    ->get();
                if ($categoryTiers->isNotEmpty()) {
                    return $categoryTiers;
                }
            }
        }

        return PriceTier::where('scope', PriceTier::SCOPE_GLOBAL)
            ->orderBy('min_qty')
            ->get();
    }

    public function calculateVat(float $amount, ?string $mode = null, ?float $rate = null): array
    {
        $mode = $mode ?? Setting::get('vat_mode', 'included');
        $rate = $rate ?? (float) Setting::get('vat_rate', 20);

        if ($mode === 'none' || $rate <= 0) {
            return ['vat_rate' => 0.0, 'vat_amount' => 0.0, 'net' => $amount, 'gross' => $amount];
        }

        if ($mode === 'excluded') {
            $vat = round($amount * ($rate / 100), 2);

            return ['vat_rate' => $rate, 'vat_amount' => $vat, 'net' => $amount, 'gross' => round($amount + $vat, 2)];
        }

        // included
        $vat = round($amount * $rate / (100 + $rate), 2);

        return ['vat_rate' => $rate, 'vat_amount' => $vat, 'net' => round($amount - $vat, 2), 'gross' => $amount];
    }
}
