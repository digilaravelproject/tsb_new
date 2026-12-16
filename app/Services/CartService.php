<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function scopeQuery()
    {
        $query = Cart::query();

        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }

        return $query;
    }

    public function getItems(): Collection
    {
        return $this->scopeQuery()
            ->with(['product.images', 'product.activeOffer', 'product.categories:id', 'productVariant'])
            ->get()
            ->filter(fn (Cart $item) => $item->product !== null);
    }

    public function getSummary(): array
    {
        $items = $this->getItems();
        $subtotal = (float) $items->sum(fn (Cart $item) => $item->lineTotal());
        $count = (int) $items->sum('quantity');

        $couponCode = session('applied_coupon_code');
        $discount = 0.0;

        if ($couponCode && $subtotal > 0) {
            $coupon = Coupon::active()->with(['categories:id', 'products:id'])->where('code', strtoupper($couponCode))->first();
            $eligibleSubtotal = $coupon ? $this->eligibleSubtotal($coupon, $items, $subtotal) : null;
            if ($coupon && $eligibleSubtotal !== null && $eligibleSubtotal > 0) {
                $discount = $coupon->calculateDiscount($eligibleSubtotal);
            } else {
                session()->forget('applied_coupon_code');
                $couponCode = null;
            }
        }

        $offerType = (string) Setting::getValue('smart_cart_offer_type', 'bogo');
        if (! in_array($offerType, ['bogo', 'free_gift_threshold', 'coupon_promo'], true)) {
            $offerType = 'bogo';
        }

        $bogoEnabled = filter_var(Setting::getValue('smart_cart_bogo_enabled', true), FILTER_VALIDATE_BOOLEAN);
        $bogoBuyQty = max(2, (int) Setting::getValue('smart_cart_bogo_buy_qty', 3));
        $bogoFreeQty = max(1, (int) Setting::getValue('smart_cart_bogo_free_qty', 1));
        $bogoDiscount = 0.0;

        if ($offerType === 'bogo' && $bogoEnabled && $count >= $bogoBuyQty) {
            $unitPrices = [];
            foreach ($items as $item) {
                $unit = (float) ($item->lineTotal() / max(1, (int) $item->quantity));
                for ($i = 0; $i < (int) $item->quantity; $i++) {
                    $unitPrices[] = $unit;
                }
            }
            sort($unitPrices, SORT_NUMERIC);
            $freeCount = intdiv($count, $bogoBuyQty) * $bogoFreeQty;
            $bogoDiscount = (float) array_sum(array_slice($unitPrices, 0, $freeCount));
        }

        $totalDiscount = min($subtotal, $discount + $bogoDiscount);

        return [
            'items' => $items,
            'count' => $count,
            'subtotal' => round($subtotal, 2),
            'discount' => round($totalDiscount, 2),
            'bogo_discount' => round($bogoDiscount, 2),
            'bogo_enabled' => $bogoEnabled,
            'bogo_buy_qty' => $bogoBuyQty,
            'bogo_free_qty' => $bogoFreeQty,
            'bogo_remaining' => max(0, $bogoBuyQty - ($count % $bogoBuyQty === 0 && $count > 0 ? $bogoBuyQty : ($count % $bogoBuyQty))),
            'coupon_code' => $couponCode,
            'offerType' => $offerType,
            'couponCode' => trim((string) Setting::getValue('smart_cart_coupon_code', '')),
            'freeShippingThreshold' => (float) Setting::getValue('free_shipping_threshold', 1499),
            'upsellTitle' => (string) Setting::getValue('smart_cart_upsell_title', "Pick any {$bogoBuyQty} — the {$bogoBuyQty}rd one is FREE"),
            'offerBadge' => (string) Setting::getValue('smart_cart_offer_badge', "PICK ANY {$bogoBuyQty} · {$bogoFreeQty} FREE"),
            'total' => round(max(0, $subtotal - $totalDiscount), 2),
        ];
    }

    public function add(int $productId, ?int $variantId, int $qty = 1): Cart
    {
        $qty = max(1, $qty);
        $product = Product::published()->findOrFail($productId);
        $variant = $variantId
            ? ProductVariant::where('product_id', $product->id)->where('is_published', true)->findOrFail($variantId)
            : null;

        if ($product->product_type === 'variable' && ! $variant) {
            throw ValidationException::withMessages(['variant' => 'Please select a product variant.']);
        }

        $existing = $this->scopeQuery()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();

        $desiredQty = ($existing?->quantity ?? 0) + $qty;
        $available = $product->availableStock($variant);

        if ($desiredQty > $available) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$available} unit(s) available in stock.",
            ]);
        }

        if ($existing) {
            $existing->update(['quantity' => $desiredQty]);

            return $existing->fresh();
        }

        return Cart::create([
            'user_id' => auth()->id(),
            'session_id' => session()->getId(),
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'quantity' => $qty,
        ]);
    }

    public function mergeGuestCart(string $guestSessionId, int $userId): void
    {
        if ($guestSessionId === '') {
            return;
        }

        $guestItems = Cart::with(['product', 'productVariant'])
            ->where('session_id', $guestSessionId)
            ->whereNull('user_id')
            ->get();

        if ($guestItems->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($guestItems, $userId) {
            foreach ($guestItems as $guestItem) {
                if (! $guestItem->product) {
                    $guestItem->delete();

                    continue;
                }

                $existing = Cart::where('user_id', $userId)
                    ->where('product_id', $guestItem->product_id)
                    ->where('product_variant_id', $guestItem->product_variant_id)
                    ->first();

                $available = $guestItem->product->availableStock($guestItem->productVariant);

                if ($existing) {
                    $mergedQty = $existing->quantity + $guestItem->quantity;
                    if ($available > 0) {
                        $mergedQty = min($mergedQty, $available);
                    }
                    $existing->update(['quantity' => max(1, $mergedQty)]);
                    $guestItem->delete();
                } else {
                    $qty = $available > 0 ? min($guestItem->quantity, $available) : $guestItem->quantity;
                    $guestItem->update([
                        'user_id' => $userId,
                        'quantity' => max(1, $qty),
                    ]);
                }
            }
        });
    }

    public function updateQuantity(int $cartId, int $qty): ?Cart
    {
        $cart = $this->scopeQuery()->with(['product', 'productVariant'])->findOrFail($cartId);
        if (! $cart->product) {
            $cart->delete();

            return null;
        }

        $qty = max(1, $qty);

        $available = $cart->product->availableStock($cart->productVariant);
        if ($qty > $available) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$available} unit(s) available in stock.",
            ]);
        }

        $cart->update(['quantity' => $qty]);

        return $cart->fresh();
    }

    public function remove(int $cartId): void
    {
        $this->scopeQuery()->where('id', $cartId)->delete();
    }

    public function clear(): void
    {
        $this->scopeQuery()->delete();
        session()->forget('applied_coupon_code');
    }

    public function validateAndApplyCoupon(string $code): Coupon
    {
        return $this->applyCoupon($code);
    }

    public function applyCoupon(string $code): Coupon
    {
        $normalized = strtoupper(trim($code));
        $coupon = Coupon::active()->with(['categories:id', 'products:id'])->where('code', $normalized)->first();

        if (! $coupon) {
            throw ValidationException::withMessages(['coupon_code' => 'Invalid or expired coupon code.']);
        }

        $items = $this->getItems();
        $subtotal = (float) $items->sum(fn (Cart $item) => $item->lineTotal());
        $eligibleSubtotal = $this->eligibleSubtotal($coupon, $items, $subtotal);

        if ($eligibleSubtotal === null || $eligibleSubtotal <= 0) {
            throw ValidationException::withMessages([
                'coupon_code' => 'Your cart does not meet the spend, product, category, or usage limit for this coupon.',
            ]);
        }

        session(['applied_coupon_code' => $coupon->code]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        session()->forget('applied_coupon_code');
    }

    protected function eligibleSubtotal(Coupon $coupon, Collection $items, float $subtotal): ?float
    {
        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return null;
        }
        if ($coupon->first_order_only && auth()->check()) {
            $hasPriorOrder = Order::where('user_id', auth()->id())
                ->where('order_status', '!=', 'cancelled')
                ->exists();
            if ($hasPriorOrder) {
                return null;
            }
        }
        if ($coupon->usage_limit_per_customer !== null && auth()->check()) {
            $userUsed = Order::where('user_id', auth()->id())->where('coupon_code', $coupon->code)->count();
            if ($userUsed >= $coupon->usage_limit_per_customer) {
                return null;
            }
        }
        if ($coupon->minimum_spend !== null && $subtotal < (float) $coupon->minimum_spend) {
            return null;
        }
        if ($coupon->maximum_spend !== null && $subtotal > (float) $coupon->maximum_spend) {
            return null;
        }

        $allowedCatIds = $coupon->categories->pluck('id')->all();
        $allowedProdIds = $coupon->products->pluck('id')->all();
        $hasTargeting = ! empty($allowedCatIds) || ! empty($allowedProdIds);

        return (float) $items->filter(function (Cart $item) use ($coupon, $allowedCatIds, $allowedProdIds, $hasTargeting) {
            $product = $item->product;
            if (! $product) {
                return false;
            }

            if ($coupon->exclude_sale_items) {
                $onSale = $item->productVariant ? $item->productVariant->isOnSale() : $product->isOnSale();
                if ($onSale || $product->activeOffer) {
                    return false;
                }
            }

            if (! $hasTargeting) {
                return true;
            }

            if (in_array($product->id, $allowedProdIds, true)) {
                return true;
            }

            $prodCatIds = $product->categories->pluck('id')->all();

            return ! empty(array_intersect($prodCatIds, $allowedCatIds));
        })->sum(fn (Cart $item) => $item->lineTotal());
    }
}
