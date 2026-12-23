<?php

namespace App\Services;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\BulkImportJob;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class ProductBulkImportService
{
    public function __construct(protected MediaUploadService $media) {}

    /**
     * @return array<int, string>
     */
    public function headers(): array
    {
        return [
            'name',
            'slug',
            'sku',
            'product_type',
            'regular_price',
            'sale_price',
            'in_stock',
            'alert_quantity',
            'brand',
            'categories',
            'summary',
            'description',
            'meta_title',
            'meta_description',
            'meta_keywords',
            'is_published',
            'show_in_products_page',
            'is_featured',
            'colors',
            'sizes',
            'variant_stock',
            'images',
        ];
    }

    public function countCsvRows(string $fullPath): int
    {
        $handle = fopen($fullPath, 'r');
        if (! $handle) {
            return 0;
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);

            return 0;
        }

        $count = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === 1 && trim((string) $row[0]) === '') {
                continue;
            }
            $count++;
        }

        fclose($handle);

        return $count;
    }

    public function processNextRow(BulkImportJob $job): BulkImportJob
    {
        if (! in_array($job->status, ['pending', 'processing'], true)) {
            return $job;
        }

        $lock = Cache::lock("bulk-import-job-{$job->id}", 90);
        if (! $lock->get()) {
            return $job->fresh() ?? $job;
        }

        try {
            $job->refresh();
            if (! in_array($job->status, ['pending', 'processing'], true)) {
                return $job;
            }

            $csvFullPath = Storage::disk('local')->path($job->csv_path);
            if (! is_file($csvFullPath)) {
                $job->update([
                    'status' => 'failed',
                    'error_message' => 'Uploaded CSV file could not be found.',
                    'finished_at' => now(),
                ]);

                return $job;
            }

            if ($job->status === 'pending') {
                $job->update([
                    'status' => 'processing',
                    'started_at' => now(),
                ]);
            }

            $handle = fopen($csvFullPath, 'r');
            if (! $handle) {
                $job->update([
                    'status' => 'failed',
                    'error_message' => 'Unable to open uploaded CSV file.',
                    'finished_at' => now(),
                ]);

                return $job;
            }

            $rawHeader = fgetcsv($handle);
            if (! $rawHeader) {
                fclose($handle);
                $job->update([
                    'status' => 'failed',
                    'error_message' => 'CSV header row is missing.',
                    'finished_at' => now(),
                ]);

                return $job;
            }

            $header = array_map(
                fn ($h) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $h))),
                $rawHeader
            );

            $targetIndex = $job->processed_rows;
            $currentIndex = 0;
            $row = null;

            while (($candidate = fgetcsv($handle)) !== false) {
                if (count($candidate) === 1 && trim((string) $candidate[0]) === '') {
                    continue;
                }
                if ($currentIndex === $targetIndex) {
                    $row = $candidate;
                    break;
                }
                $currentIndex++;
            }

            fclose($handle);

            if ($row === null) {
                $this->markCompleted($job);

                return $job->fresh() ?? $job;
            }

            $assoc = [];
            foreach ($header as $i => $col) {
                $assoc[$col] = isset($row[$i]) ? trim((string) $row[$i]) : '';
            }

            $productName = $assoc['name'] ?? '';
            $job->update(['current_product_name' => $productName !== '' ? $productName : 'Row '.($targetIndex + 1)]);

            $zipFullPath = null;
            if ($job->images_zip_path) {
                $candidateZip = Storage::disk('local')->path($job->images_zip_path);
                if (is_file($candidateZip)) {
                    $zipFullPath = $candidateZip;
                }
            }

            $stats = DB::transaction(fn () => $this->importSingleRow($assoc, $zipFullPath));

            $nextProcessed = $job->processed_rows + 1;
            $job->update([
                'processed_rows' => $nextProcessed,
                'imported_count' => $job->imported_count + ($stats['imported'] ? 1 : 0),
                'variants_count' => $job->variants_count + $stats['variants'],
                'images_count' => $job->images_count + $stats['images'],
                'error_message' => null,
            ]);

            if ($nextProcessed >= $job->total_rows) {
                $this->markCompleted($job);
            }

            return $job->fresh() ?? $job;
        } catch (\Throwable $e) {
            $job->update([
                'status' => 'failed',
                'error_message' => Str::limit($e->getMessage(), 500),
                'finished_at' => now(),
            ]);

            return $job->fresh() ?? $job;
        } finally {
            $lock->release();
        }
    }

    /**
     * @param  array<string, string>  $assoc
     * @return array{imported: bool, variants: int, images: int}
     */
    public function importSingleRow(array $assoc, ?string $zipFullPath = null): array
    {
        $name = $assoc['name'] ?? '';
        if ($name === '') {
            return ['imported' => false, 'variants' => 0, 'images' => 0];
        }

        $brandId = null;
        if (! empty($assoc['brand'])) {
            $brandName = $assoc['brand'];
            $brand = Brand::whereRaw('LOWER(name) = ?', [strtolower($brandName)])->first();
            if (! $brand) {
                $brand = Brand::create([
                    'name' => $brandName,
                    'slug' => Str::slug($brandName),
                    'is_active' => true,
                ]);
            }
            $brandId = $brand->id;
        }

        $sku = ($assoc['sku'] ?? '') !== '' ? $assoc['sku'] : null;
        $existing = $sku ? Product::where('sku', $sku)->first() : null;
        $requestedSlug = ($assoc['slug'] ?? '') !== '' ? $assoc['slug'] : null;
        $slug = $this->media->resolveUniqueSlug(Product::class, $requestedSlug ?: $name, $existing?->id, true);

        $metaKeywordsRaw = trim((string) ($assoc['meta_keywords'] ?? ''));
        $metaKeywords = $metaKeywordsRaw !== ''
            ? array_values(array_filter(array_map('trim', explode(',', $metaKeywordsRaw))))
            : null;

        $productType = in_array($assoc['product_type'] ?? '', ['simple', 'variable'], true)
            ? $assoc['product_type']
            : 'simple';
        $regularPrice = is_numeric($assoc['regular_price'] ?? '') ? (float) $assoc['regular_price'] : 0;
        $salePrice = is_numeric($assoc['sale_price'] ?? '') && $assoc['sale_price'] !== '' ? (float) $assoc['sale_price'] : null;
        $inStock = is_numeric($assoc['in_stock'] ?? '') ? (int) $assoc['in_stock'] : 10;
        $alertQty = is_numeric($assoc['alert_quantity'] ?? '') ? (int) $assoc['alert_quantity'] : 5;

        $payload = [
            'name' => $name,
            'slug' => $slug,
            'sku' => $sku,
            'product_type' => $productType,
            'regular_price' => $regularPrice,
            'sale_price' => $salePrice,
            'in_stock' => $inStock,
            'alert_quantity' => $alertQty,
            'brand_id' => $brandId,
            'summary' => ($assoc['summary'] ?? '') !== '' ? $assoc['summary'] : null,
            'description' => ($assoc['description'] ?? '') !== '' ? $assoc['description'] : null,
            'meta_title' => ($assoc['meta_title'] ?? '') !== '' ? $assoc['meta_title'] : null,
            'meta_description' => ($assoc['meta_description'] ?? '') !== '' ? $assoc['meta_description'] : null,
            'meta_keywords' => $metaKeywords,
            'is_published' => ($assoc['is_published'] ?? '1') !== '0',
            'show_in_products_page' => ($assoc['show_in_products_page'] ?? '1') !== '0',
            'is_featured' => ($assoc['is_featured'] ?? '0') === '1',
            'track_inventory' => true,
        ];

        $product = $existing ? tap($existing)->update($payload) : Product::create($payload);

        if (! empty($assoc['categories'])) {
            $catIds = [];
            foreach (array_filter(array_map('trim', explode(',', $assoc['categories']))) as $catName) {
                $catLower = strtolower($catName);
                $catSlug = Str::slug($catName);
                $cat = Category::whereRaw('LOWER(name) = ?', [$catLower])
                    ->orWhere('slug', $catSlug)
                    ->first();
                if (! $cat) {
                    $cat = Category::create([
                        'name' => $catName,
                        'slug' => $catSlug.'-'.Str::lower(Str::random(3)),
                        'is_active' => true,
                    ]);
                }
                $catIds[] = $cat->id;
            }
            $product->categories()->sync(array_values(array_unique($catIds)));
        }

        $colorValues = [];
        $sizeValues = [];
        $syncAttrIds = [];
        $syncAttrValueIds = [];

        $colorsRaw = trim((string) ($assoc['colors'] ?? ''));
        if ($colorsRaw !== '') {
            $colorAttribute = Attribute::whereRaw('LOWER(name) = ?', ['color'])->first()
                ?? Attribute::create(['name' => 'Color', 'type' => 'color']);
            $syncAttrIds[] = $colorAttribute->id;

            foreach (array_filter(array_map('trim', explode('|', $colorsRaw))) as $entry) {
                $parts = array_map('trim', explode(':', $entry, 2));
                $colorName = $parts[0] ?? '';
                if ($colorName === '') {
                    continue;
                }
                $hexValue = isset($parts[1]) && $parts[1] !== '' ? ltrim($parts[1], '#') : 'cccccc';

                $attrVal = AttributeValue::where('attribute_id', $colorAttribute->id)
                    ->whereRaw('LOWER(name) = ?', [strtolower($colorName)])
                    ->first();

                if (! $attrVal) {
                    $attrVal = AttributeValue::create([
                        'attribute_id' => $colorAttribute->id,
                        'name' => $colorName,
                        'value' => $hexValue,
                    ]);
                }

                $colorValues[] = $attrVal;
                $syncAttrValueIds[] = $attrVal->id;
            }
        }

        $sizesRaw = trim((string) ($assoc['sizes'] ?? ''));
        if ($sizesRaw !== '') {
            $sizeAttribute = Attribute::whereRaw('LOWER(name) = ?', ['bra size'])->first()
                ?? Attribute::create(['name' => 'Bra Size', 'type' => 'text']);
            $syncAttrIds[] = $sizeAttribute->id;

            foreach (array_filter(array_map('trim', explode('|', $sizesRaw))) as $sizeEntry) {
                $sizeLower = strtolower($sizeEntry);
                $attrVal = AttributeValue::where('attribute_id', $sizeAttribute->id)
                    ->where(function ($q) use ($sizeLower) {
                        $q->whereRaw('LOWER(value) = ?', [$sizeLower])
                            ->orWhereRaw('LOWER(name) = ?', [$sizeLower]);
                    })
                    ->first();

                if (! $attrVal) {
                    $attrVal = AttributeValue::create([
                        'attribute_id' => $sizeAttribute->id,
                        'name' => $sizeEntry,
                        'value' => $sizeEntry,
                    ]);
                }

                $sizeValues[] = $attrVal;
                $syncAttrValueIds[] = $attrVal->id;
            }
        }

        if (! empty($syncAttrIds)) {
            $product->attributes()->sync(array_values(array_unique($syncAttrIds)));
        }
        if (! empty($syncAttrValueIds)) {
            $product->attributeValues()->sync(array_values(array_unique($syncAttrValueIds)));
        }

        $storedImages = [];
        $colorImageMap = [];
        $imagesLinked = 0;
        $imagesRaw = trim((string) ($assoc['images'] ?? ''));

        if ($imagesRaw !== '') {
            $disk = Storage::disk('public');
            $zip = null;
            $zipIndexByFull = [];
            $zipIndexByBase = [];

            if ($zipFullPath !== null && class_exists(ZipArchive::class)) {
                $zip = new ZipArchive;
                if ($zip->open($zipFullPath) === true) {
                    $allowedExts = ['png', 'jpg', 'jpeg', 'webp'];
                    for ($i = 0; $i < $zip->numFiles; $i++) {
                        $entryName = $zip->getNameIndex($i);
                        if (! is_string($entryName) || str_ends_with($entryName, '/')) {
                            continue;
                        }
                        $normalized = str_replace('\\', '/', $entryName);
                        if (
                            str_contains($normalized, '__MACOSX') ||
                            str_contains($normalized, '..') ||
                            str_starts_with(basename($normalized), '.')
                        ) {
                            continue;
                        }
                        $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
                        if (! in_array($ext, $allowedExts, true)) {
                            continue;
                        }
                        $zipIndexByFull[strtolower(ltrim($normalized, '/'))] = $i;
                        $zipIndexByBase[strtolower(basename($normalized))] = $i;
                    }
                } else {
                    $zip = null;
                }
            }

            try {
                $imageIndex = 0;
                foreach (array_filter(array_map('trim', explode('|', $imagesRaw))) as $imgEntry) {
                    $colorKey = null;
                    $fileToken = $imgEntry;
                    if (str_contains($imgEntry, ':')) {
                        [$possibleColor, $possibleFile] = array_map('trim', explode(':', $imgEntry, 2));
                        if ($possibleFile !== '' && str_contains($possibleFile, '.')) {
                            $colorKey = strtolower($possibleColor);
                            $fileToken = $possibleFile;
                        }
                    }

                    $normalizedToken = strtolower(ltrim(str_replace('\\', '/', $fileToken), '/'));
                    $baseName = basename($fileToken);
                    $slugPrefixed = strtolower($slug.'/'.$baseName);
                    $destRelative = "products/{$slug}/{$baseName}";
                    $publicPath = "storage/{$destRelative}";

                    $written = false;
                    if ($zip !== null) {
                        $entryIdx = $zipIndexByFull[$normalizedToken]
                            ?? $zipIndexByFull[$slugPrefixed]
                            ?? $zipIndexByBase[strtolower($baseName)]
                            ?? null;

                        if ($entryIdx !== null) {
                            $contents = $zip->getFromIndex($entryIdx);
                            if ($contents !== false) {
                                $disk->put($destRelative, $contents);
                                $written = true;
                            }
                        }
                    }

                    if (! $written && ! $disk->exists($destRelative)) {
                        continue;
                    }

                    ProductImage::updateOrCreate(
                        ['product_id' => $product->id, 'path' => $publicPath],
                        ['is_main' => $imageIndex === 0, 'sort_order' => $imageIndex]
                    );

                    if ($imageIndex === 0) {
                        $product->update(['main_image' => $publicPath]);
                    }

                    if ($colorKey !== null) {
                        $colorImageMap[$colorKey] = $publicPath;
                    }

                    $storedImages[] = [
                        'path' => $publicPath,
                        'name' => strtolower($baseName),
                    ];
                    $imagesLinked++;
                    $imageIndex++;
                }
            } finally {
                if ($zip !== null) {
                    $zip->close();
                }
            }
        }

        $variantsCount = 0;
        if ($productType === 'variable' && (! empty($colorValues) || ! empty($sizeValues))) {
            $variantStock = is_numeric($assoc['variant_stock'] ?? '') && (int) $assoc['variant_stock'] >= 0
                ? (int) $assoc['variant_stock']
                : 20;
            $baseSku = $sku ?: ('TSB-'.$product->id);
            $totalStock = 0;

            $combos = [];
            if (! empty($colorValues) && ! empty($sizeValues)) {
                foreach ($colorValues as $colorVal) {
                    foreach ($sizeValues as $sizeVal) {
                        $combos[] = [$colorVal, $sizeVal];
                    }
                }
            } elseif (! empty($colorValues)) {
                foreach ($colorValues as $colorVal) {
                    $combos[] = [$colorVal, null];
                }
            } else {
                foreach ($sizeValues as $sizeVal) {
                    $combos[] = [null, $sizeVal];
                }
            }

            foreach ($combos as [$colorVal, $sizeVal]) {
                $labelParts = [];
                $skuParts = [$baseSku];
                $attrIdsForVariant = [];
                $variantImage = $product->main_image;

                if ($colorVal) {
                    $labelParts[] = $colorVal->name;
                    $skuParts[] = Str::upper(Str::slug($colorVal->name));
                    $attrIdsForVariant[] = $colorVal->id;

                    $colorLower = strtolower($colorVal->name);
                    if (isset($colorImageMap[$colorLower])) {
                        $variantImage = $colorImageMap[$colorLower];
                    } else {
                        $colorSlugToken = Str::slug($colorVal->name);
                        foreach ($storedImages as $imgInfo) {
                            if ($colorSlugToken !== '' && str_contains(Str::slug($imgInfo['name']), $colorSlugToken)) {
                                $variantImage = $imgInfo['path'];
                                break;
                            }
                        }
                    }
                }

                if ($sizeVal) {
                    $sizeDisplay = $sizeVal->value ?: $sizeVal->name;
                    $labelParts[] = $sizeDisplay;
                    $skuParts[] = Str::upper(Str::slug($sizeDisplay));
                    $attrIdsForVariant[] = $sizeVal->id;
                }

                $variantSku = implode('-', $skuParts);

                ProductVariant::updateOrCreate(
                    ['product_id' => $product->id, 'sku' => $variantSku],
                    [
                        'name' => implode(' / ', $labelParts),
                        'attribute_value_ids' => $attrIdsForVariant,
                        'regular_price' => $regularPrice,
                        'sale_price' => $salePrice,
                        'manage_stock' => true,
                        'track_inventory' => true,
                        'in_stock' => $variantStock,
                        'alert_quantity' => $alertQty,
                        'image' => $variantImage,
                        'is_published' => true,
                    ]
                );

                $totalStock += $variantStock;
                $variantsCount++;
            }

            $product->update(['in_stock' => $totalStock]);
        }

        return ['imported' => true, 'variants' => $variantsCount, 'images' => $imagesLinked];
    }

    private function markCompleted(BulkImportJob $job): void
    {
        $job->update([
            'status' => 'completed',
            'current_product_name' => null,
            'finished_at' => now(),
        ]);

        if ($job->csv_path && Storage::disk('local')->exists($job->csv_path)) {
            Storage::disk('local')->delete($job->csv_path);
        }
        if ($job->images_zip_path && Storage::disk('local')->exists($job->images_zip_path)) {
            Storage::disk('local')->delete($job->images_zip_path);
        }
    }
}
