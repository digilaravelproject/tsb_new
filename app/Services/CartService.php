<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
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
