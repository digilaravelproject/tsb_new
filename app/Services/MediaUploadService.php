<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUploadService
{
    public function storePublicFile(UploadedFile $file, string $directory): string
    {
        $path = $file->store(trim($directory, '/'), 'public');

        return 'storage/'.$path;
    }

    public function deletePublicFile(?string $publicPath): void
    {
        if (! $publicPath || ! str_starts_with($publicPath, 'storage/')) {
            return;
        }

        $relativePath = substr($publicPath, strlen('storage/'));
        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }

    public function cleanupStoredFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if (is_string($path) && $path !== '') {
                $this->deletePublicFile($path);
            }
        }
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    public function resolveUniqueSlug(
        string $modelClass,
        string $source,
        ?int $ignoreId = null,
        bool $withTrashed = false
    ): string {
        $baseSlug = Str::slug($source) ?: 'item-'.Str::lower(Str::random(6));
        $slug = $baseSlug;
        $counter = 2;

        $exists = function (string $candidate) use ($modelClass, $ignoreId, $withTrashed): bool {
            $query = $modelClass::query();
            if ($withTrashed && method_exists($modelClass, 'withTrashed')) {
                $query->withTrashed();
            }

            return $query
                ->where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists();
        };

        while ($exists($slug)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
