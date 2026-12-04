<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'brand_id',
        'offer_id',
        'name',
        'slug',
        'sku',
        'product_type',
        'regular_price',
        'sale_price',
        'sale_starts_from',
        'sale_ends_at',
        'track_inventory',
        'in_stock',
        'alert_quantity',
        'summary',
        'description',
        'extra_descriptions',
        'specifications',
        'main_image',
        'is_published',
        'show_in_products_page',
        'is_featured',
        'is_lgbtq',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected function casts(): array
    {
        return [
            'regular_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'sale_starts_from' => 'datetime',
            'sale_ends_at' => 'datetime',
            'track_inventory' => 'boolean',
            'in_stock' => 'integer',
            'alert_quantity' => 'integer',
            'extra_descriptions' => 'array',
            'specifications' => 'array',
            'is_published' => 'boolean',
            'show_in_products_page' => 'boolean',
            'is_featured' => 'boolean',
            'is_lgbtq' => 'boolean',
            'meta_keywords' => 'array',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function activeOffer(): BelongsTo
    {
        $now = now();

        return $this->belongsTo(Offer::class, 'offer_id')
            ->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'attribute_product');
    }

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(AttributeValue::class, 'attribute_value_product')
            ->withPivot('product_image_id');
    }

    public function productVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function galleryImages(): HasMany
    {
        return $this->images();
    }

    public function mainImage(bool $thumb = true): string
    {
        return getImage($this->main_image);
    }

    public function salePrice(): float
    {
        return $this->effectivePrice();
    }

    public function link(): string
    {
        return route('product.detail', $this->slug);
    }

    public function formattedPrice(?ProductVariant $variant = null): string
    {
        return showAmount($this->effectivePrice($variant));
    }

    public function totalInStock(): int
    {
        return $this->availableStock();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function topSales(int $limit = 10)
    {
        return static::published()
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->withSum('orderItems as total_sold_qty', 'quantity')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('total_sold_qty')
            ->orderByDesc('is_featured')
            ->orderByDesc('reviews_count')
            ->orderBy('id')
            ->take($limit)
            ->get();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->where('status', 'approved');
    }

    public function allReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeLgbtq(Builder $query): Builder
    {
        return $query->where('is_lgbtq', true);
    }

    public function scopeVisibleInCatalog(Builder $query): Builder
    {
        return $query->where('is_published', true)->where('show_in_products_page', true);
    }

    public function isOnSale(): bool
    {
        if ($this->sale_price === null || (float) $this->sale_price >= (float) $this->regular_price) {
            return false;
        }

        $now = now();
        if ($this->sale_starts_from && $this->sale_starts_from->gt($now)) {
            return false;
        }
        if ($this->sale_ends_at && $this->sale_ends_at->lt($now)) {
            return false;
        }

        return true;
    }

    public function effectivePrice(?ProductVariant $variant = null): float
    {
        if ($variant) {
            $base = $variant->isOnSale()
                ? (float) $variant->sale_price
                : (float) $variant->regular_price;
        } else {
            $base = $this->isOnSale()
                ? (float) $this->sale_price
                : (float) $this->regular_price;
        }

        $offer = $this->relationLoaded('activeOffer') ? $this->activeOffer : $this->activeOffer()->first();
        if ($offer) {
            $base = max(0, $base - $offer->calculateDiscount($base));
        }

        return round($base, 2);
    }

    public function availableStock(?ProductVariant $variant = null): int
    {
        if ($variant) {
            return $variant->track_inventory ? $variant->in_stock : 9999;
        }

        if ($this->product_type === 'variable' && $this->productVariants()->exists()) {
            return (int) $this->productVariants()->where('is_published', true)->sum('in_stock');
        }

        return $this->track_inventory ? $this->in_stock : 9999;
    }
}
