<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'icon',
        'header_banner',
        'is_featured',
        'feature_in_banner',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'feature_in_banner' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function subcategories(): HasMany
    {
        return $this->children()->where('is_active', true);
    }

    public function allSubcategories(): HasMany
    {
        return $this->subcategories()->with('allSubcategories');
    }

    public function categoryImage(): string
    {
        return getImage($this->image);
    }

    public static function allParents()
    {
        return static::active()
            ->whereNull('parent_id')
            ->with('allSubcategories')
            ->ordered()
            ->get();
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'category_product');
    }

    public function coupons(): BelongsToMany
    {
        return $this->belongsToMany(Coupon::class, 'coupon_category');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function shopLink(): string
    {
        return route('product.by.category', $this->slug);
    }

    public function categoryIcon(): string
    {
        return getImage($this->icon ?: $this->image);
    }

    public function categoryHeaderBanner(): string
    {
        return getImage($this->header_banner ?: $this->image);
    }
}
