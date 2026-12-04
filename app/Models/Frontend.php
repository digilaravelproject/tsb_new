<?php

namespace App\Models;

use Illuminate\Support\Collection;

/**
 * Lightweight compatibility shim for legacy ViserMart Blade views
 * that reference App\Models\Frontend directly.
 */
class Frontend
{
    public static function where(string $column, mixed $operator = null, mixed $value = null): self
    {
        return new self();
    }

    public function orderBy(string $column, string $direction = 'asc'): self
    {
        return $this;
    }

    public function limit(int $limit): self
    {
        return $this;
    }

    public function take(int $limit): self
    {
        return $this;
    }

    public function first(): object
    {
        return (object) [
            'data_values' => (object) [
                'status' => 0,
                'short_desc' => '',
                'title' => '',
                'description' => '',
                'image' => '',
                'link' => '#',
            ],
        ];
    }

    public function get(): Collection
    {
        return collect();
    }
}
