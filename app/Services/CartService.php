<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Collection;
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
            ->with(['product.images', 'product.activeOffer', 'productVariant'])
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
            $coupon = Coupon::active()->where('code', strtoupper($couponCode))->first();
            if ($coupon && $this->isCouponEligible($coupon, $subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
            } else {
                session()->forget('applied_coupon_code');
                $couponCode = null;
            }
        }

        return [
            'items' => $items,
            'count' => $count,
            'subtotal' => round($subtotal, 2),
            'discount' => round($discount, 2),
            'coupon_code' => $couponCode,
            'total' => round(max(0, $subtotal - $discount), 2),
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

    public function updateQuantity(int $cartId, int $qty): Cart
    {
        $cart = $this->scopeQuery()->findOrFail($cartId);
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

    public function applyCoupon(string $code): Coupon
    {
        $normalized = strtoupper(trim($code));
        $coupon = Coupon::active()->where('code', $normalized)->first();

        if (! $coupon) {
            throw ValidationException::withMessages(['coupon_code' => 'Invalid or expired coupon code.']);
        }

        $subtotal = (float) $this->getItems()->sum(fn (Cart $item) => $item->lineTotal());
        if (! $this->isCouponEligible($coupon, $subtotal)) {
            throw ValidationException::withMessages([
                'coupon_code' => 'Your cart does not meet the minimum/maximum spend or usage limit for this coupon.',
            ]);
        }

        session(['applied_coupon_code' => $coupon->code]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        session()->forget('applied_coupon_code');
    }

    protected function isCouponEligible(Coupon $coupon, float $subtotal): bool
    {
        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return false;
        }
        if ($coupon->minimum_spend !== null && $subtotal < (float) $coupon->minimum_spend) {
            return false;
        }
        if ($coupon->maximum_spend !== null && $subtotal > (float) $coupon->maximum_spend) {
            return false;
        }

        return true;
    }
}
