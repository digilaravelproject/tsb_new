<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    public const PLACEMENTS = [
        'home_hero' => 'Home Hero Slider',
        'home_offer' => 'Home Offer Banner',
        'lgbtq_hero' => 'LGBTQ+ Hero Banner',
        'auth_page' => 'Login / Sign Up / OTP Page Banner',
        'category_promo' => 'Category Promo Banner',
    ];

    public const DEFAULT_DIMENSIONS = [
        'home_hero' => ['width' => '1600px', 'height' => '679px'],
        'home_offer' => ['width' => '100%', 'height' => '400px'],
        'lgbtq_hero' => ['width' => '100%', 'height' => ''],
        'auth_page' => ['width' => '100%', 'height' => ''],
        'category_promo' => ['width' => '100%', 'height' => ''],
    ];

    protected $fillable = [
        'placement',
        'title',
        'subtitle',
        'button_text',
        'link',
        'desktop_image',
        'mobile_image',
        'width',
        'height',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopePlacement(Builder $query, string $placement): Builder
    {
        return $query->where('placement', $placement);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getDataValuesAttribute(): object
    {
        return (object) [
            'slider' => $this->desktop_image,
            'mobile_slider' => $this->mobile_image,
            'link' => $this->link,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'button_text' => $this->button_text,
        ];
    }
}
