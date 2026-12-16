<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class WishlistService
{
    public function scopedQuery(): Builder
    {
        return Wishlist::query()->when(
            auth()->check(),
            fn (Builder $q) => $q->where('user_id', auth()->id()),
            fn (Builder $q) => $q->where('session_id', session()->getId())->whereNull('user_id')
        );
    }

    public function count(): int
    {
        return (int) $this->scopedQuery()->count();
    }

    public function listItems(): Collection
    {
        return $this->scopedQuery()->with('product.images')->latest()->get();
    }

    public function add(int $productId): array
    {
        $product = Product::published()->find($productId);
        if (! $product) {
            return ['status' => 'error', 'message' => 'Product not found.', 'code' => 404];
        }

        $attributes = auth()->check()
            ? ['user_id' => auth()->id(), 'product_id' => $productId]
            : ['session_id' => session()->getId(), 'user_id' => null, 'product_id' => $productId];

        $existing = Wishlist::where($attributes)->first();
        if ($existing) {
            return ['status' => 'error', 'message' => 'Product is already in your wishlist.', 'code' => 200];
        }

        Wishlist::create($attributes);

        return ['status' => 'success', 'message' => 'Added to wishlist!', 'code' => 200];
    }

    public function remove(int $id): int
    {
        return $this->scopedQuery()
            ->where(function (Builder $q) use ($id) {
                $q->where('id', $id)->orWhere('product_id', $id);
            })
            ->delete();
    }

    public function mergeGuestWishlist(string $guestSessionId, int $userId): void
    {
        if ($guestSessionId === '') {
            return;
        }

        $guestItems = Wishlist::where('session_id', $guestSessionId)
            ->whereNull('user_id')
            ->get();

        foreach ($guestItems as $item) {
            $exists = Wishlist::where('user_id', $userId)
                ->where('product_id', $item->product_id)
                ->exists();

            if ($exists) {
                $item->delete();
            } else {
                $item->update(['user_id' => $userId, 'session_id' => null]);
            }
        }
    }
}
