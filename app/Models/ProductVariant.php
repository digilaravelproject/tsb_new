<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'sku',
        'name',
        'attribute_value_ids',
        'regular_price',
        'sale_price',
        'sale_starts_from',
        'sale_ends_at',
        'manage_stock',
        'track_inventory',
        'in_stock',
        'alert_quantity',
        'image',
        'gallery_images',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'attribute_value_ids' => 'array',
            'gallery_images' => 'array',
            'regular_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'sale_starts_from' => 'datetime',
            'sale_ends_at' => 'datetime',
            'manage_stock' => 'boolean',
            'track_inventory' => 'boolean',
            'in_stock' => 'integer',
            'alert_quantity' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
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
}
