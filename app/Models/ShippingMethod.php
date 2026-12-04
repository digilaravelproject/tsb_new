<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = [
        'name',
        'description',
        'charge',
        'free_above_amount',
        'estimated_days',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'charge' => 'decimal:2',
            'free_above_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function calculateCharge(float $subtotal): float
    {
        if ($this->free_above_amount !== null && $subtotal >= (float) $this->free_above_amount) {
            return 0.0;
        }

        return (float) $this->charge;
    }
}
