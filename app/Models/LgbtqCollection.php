<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class LgbtqCollection extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'banner',
        'banner_position',
        'product_ids',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'product_ids' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function products(): Collection
    {
        $ids = $this->product_ids ?? [];
        if (empty($ids)) {
            return new Collection();
        }

        return Product::published()
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->whereIn('id', $ids)
            ->get();
    }
}
