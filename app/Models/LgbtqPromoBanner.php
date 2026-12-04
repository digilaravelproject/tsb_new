<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LgbtqPromoBanner extends Model
{
    protected $fillable = [
        'unique_key',
        'title',
        'type',
        'images',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => 'integer',
            'images' => 'array',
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

    public function images(): object
    {
        $items = collect($this->images ?? [])->map(fn ($item) => (object) [
            'image' => $item['image'] ?? null,
            'link' => $item['link'] ?? '/lgbtq',
        ]);

        return new class($items)
        {
            public function __construct(private \Illuminate\Support\Collection $items) {}

            public function get(): \Illuminate\Support\Collection
            {
                return $this->items;
            }
        };
    }
}
