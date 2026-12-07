<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offer extends Model
{
    protected $fillable = [
        'name',
        'discount_type',
        'amount',
        'starts_at',
        'ends_at',
        'banner_image',
        'show_banner',
        'show_countdown',
        'payment_mode',
        'auto_apply',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'show_banner' => 'boolean',
            'show_countdown' => 'boolean',
            'auto_apply' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
    }

    public function calculateDiscount(float $basePrice): float
    {
        if ($this->discount_type === 'percent') {
            return round($basePrice * ((float) $this->amount / 100), 2);
        }

        return min((float) $this->amount, $basePrice);
    }

    public function getEndDateAttribute()
    {
        return $this->ends_at ?? now()->addMonth();
    }

    public function getStartsFromAttribute()
    {
        return $this->starts_at ?? now()->subDay();
    }

    public function getStartDateAttribute()
    {
        return $this->starts_at ?? now()->subDay();
    }
}
