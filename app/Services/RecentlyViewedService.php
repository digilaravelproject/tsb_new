<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class RecentlyViewedService
{
    public const SESSION_KEY = 'recently_viewed_products';
    public const MAX_ITEMS = 20;

    public function __construct(
        protected Request $request
    ) {}

    /**
     * Get all recently viewed product IDs from session
     */
    public function getIds(): array
    {
        return $this->request->session()->get(self::SESSION_KEY, []);
    }

    /**
     * Get recently viewed products as a collection
     */
    public function getProducts(int $limit = 10): Collection
    {
        $ids = $this->getIds();
        
        if (empty($ids)) {
            return collect();
        }

        // Limit to requested amount
        $ids = array_slice($ids, 0, $limit);

        $products = Product::visibleInCatalog()
            ->whereIn('id', $ids)
            ->with(['brand', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->get()
            ->keyBy('id');

        // Maintain session order
        return collect($ids)
            ->map(fn ($id) => $products->get($id))
            ->filter()
            ->values();
    }

    /**
     * Add a product to recently viewed
     */
    public function add(int $productId): void
    {
        $ids = $this->getIds();
        
        // Remove if already exists (to move to front)
        $ids = array_values(array_filter($ids, fn ($id) => $id !== $productId));
        
        // Add to front
        array_unshift($ids, $productId);
        
        // Limit max items
        $ids = array_slice($ids, 0, self::MAX_ITEMS);
        
        $this->request->session()->put(self::SESSION_KEY, $ids);
    }

    /**
     * Remove a product from recently viewed
     */
    public function remove(int $productId): void
    {
        $ids = $this->getIds();
        $ids = array_values(array_filter($ids, fn ($id) => $id !== $productId));
        $this->request->session()->put(self::SESSION_KEY, $ids);
    }

    /**
     * Clear all recently viewed
     */
    public function clear(): void
    {
        $this->request->session()->forget(self::SESSION_KEY);
    }

    /**
     * Get count of recently viewed
     */
    public function count(): int
    {
        return count($this->getIds());
    }
}