<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BulkImportJob extends Model
{
    protected $fillable = [
        'admin_id',
        'csv_path',
        'images_zip_path',
        'status',
        'total_rows',
        'processed_rows',
        'imported_count',
        'variants_count',
        'images_count',
        'current_product_name',
        'error_message',
        'is_dismissed',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'total_rows' => 'integer',
            'processed_rows' => 'integer',
            'imported_count' => 'integer',
            'variants_count' => 'integer',
            'images_count' => 'integer',
            'is_dismissed' => 'boolean',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function progressPercent(): int
    {
        if ($this->total_rows <= 0) {
            return $this->status === 'completed' ? 100 : 0;
        }

        return (int) min(100, round(($this->processed_rows / $this->total_rows) * 100));
    }

    /**
     * @return array<string, mixed>
     */
    public function toStatusArray(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'total_rows' => $this->total_rows,
            'processed_rows' => $this->processed_rows,
            'imported_count' => $this->imported_count,
            'variants_count' => $this->variants_count,
            'images_count' => $this->images_count,
            'percent' => $this->progressPercent(),
            'current_product_name' => $this->current_product_name,
            'error_message' => $this->error_message,
            'is_dismissed' => $this->is_dismissed,
            'started_at' => $this->started_at?->toIso8601String(),
            'finished_at' => $this->finished_at?->toIso8601String(),
        ];
    }
}
