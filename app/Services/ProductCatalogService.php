<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;

class ProductCatalogService
{
    public function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }

    public function findVariantByAttributes(Product $product, array $attributeValueIds): ?ProductVariant
    {
        $target = array_values(array_unique(array_map('intval', $attributeValueIds)));
        sort($target);

        if ($target === []) {
            return null;
        }

        return $product->productVariants()
            ->where('is_published', true)
            ->get()
            ->first(function (ProductVariant $variant) use ($target): bool {
                $variantIds = array_values(array_unique(array_map('intval', $variant->attribute_value_ids ?? [])));
                sort($variantIds);

                return $variantIds === $target;
            });
    }
}
