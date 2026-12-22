<?php

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders variant options on product details when attribute_product pivot is missing', function () {
    $sizeAttr = Attribute::create(['name' => 'Size', 'type' => 'text']);
    $val32B = AttributeValue::create(['attribute_id' => $sizeAttr->id, 'name' => '32B', 'value' => '32B']);
    $val34B = AttributeValue::create(['attribute_id' => $sizeAttr->id, 'name' => '34B', 'value' => '34B']);

    $product = Product::create([
        'name' => 'Everyday Seamless Comfort Bra',
        'slug' => 'everyday-seamless-comfort-bra',
        'sku' => 'TSB-338',
        'product_type' => 'variable',
        'regular_price' => 500,
        'sale_price' => 450,
        'track_inventory' => true,
        'in_stock' => 20,
        'is_published' => true,
    ]);

    ProductVariant::create([
        'product_id' => $product->id,
        'name' => '32B',
        'sku' => 'TSB-338-32B',
        'attribute_value_ids' => [$val32B->id],
        'regular_price' => 500,
        'sale_price' => 450,
        'in_stock' => 10,
        'is_published' => true,
    ]);

    ProductVariant::create([
        'product_id' => $product->id,
        'name' => '34B',
        'sku' => 'TSB-338-34B',
        'attribute_value_ids' => [$val34B->id],
        'regular_price' => 500,
        'sale_price' => 450,
        'in_stock' => 10,
        'is_published' => true,
    ]);

    $response = $this->get(route('product.detail', $product->slug));

    $response->assertOk();
    $response->assertSee('Size', false);
    $response->assertSee('32B', false);
    $response->assertSee('34B', false);
    $response->assertSee('id="productRegularPrice"', false);
    $response->assertSee('500.00', false);
    $response->assertSee('450.00', false);
});

it('renders variant options in quick view when attribute_product pivot is missing', function () {
    $colorAttr = Attribute::create(['name' => 'Color', 'type' => 'color']);
    $valPink = AttributeValue::create(['attribute_id' => $colorAttr->id, 'name' => 'Blush Pink', 'value' => 'E5A8B8']);

    $product = Product::create([
        'name' => 'Seamless Lace Bra',
        'slug' => 'seamless-lace-bra',
        'sku' => 'TSB-339',
        'product_type' => 'variable',
        'regular_price' => 599,
        'sale_price' => 499,
        'track_inventory' => true,
        'in_stock' => 5,
        'is_published' => true,
    ]);

    $product->attributeValues()->sync([$valPink->id]);

    ProductVariant::create([
        'product_id' => $product->id,
        'name' => 'Blush Pink',
        'sku' => 'TSB-339-PINK',
        'attribute_value_ids' => [$valPink->id],
        'regular_price' => 599,
        'sale_price' => 499,
        'in_stock' => 5,
        'is_published' => true,
    ]);

    $response = $this->get(route('product.detail', ['slug' => $product->slug, 'quick_view' => 1]));

    $response->assertOk();
    $response->assertSee('Color', false);
    $response->assertSee('Blush Pink', false);
});

it('renders uploaded category header_banner stored in storage path on category listing page', function () {
    $category = Category::create([
        'name' => 'Bras',
        'slug' => 'bras',
        'header_banner' => 'storage/categories/banners/bras-hero.jpg',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $response = $this->get(route('product.by.category', $category->slug));

    $response->assertOk();
    $response->assertSee('storage/categories/banners/bras-hero.jpg', false);
});
