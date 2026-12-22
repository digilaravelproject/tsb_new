<?php

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns category-specific upsell products when viewing a category page', function () {
    $bras = Category::create(['name' => 'Bras', 'slug' => 'bras', 'is_active' => true]);
    $active = Category::create(['name' => 'Activewear', 'slug' => 'activewear', 'is_active' => true]);

    $braProduct = Product::create([
        'name' => 'Seamless Cotton Bra',
        'slug' => 'seamless-cotton-bra',
        'product_type' => 'simple',
        'regular_price' => 599,
        'sale_price' => 499,
        'in_stock' => 10,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);
    $braProduct->categories()->sync([$bras->id]);

    $sportProduct = Product::create([
        'name' => 'Sports Legging Set',
        'slug' => 'sports-legging-set',
        'product_type' => 'simple',
        'regular_price' => 1299,
        'in_stock' => 10,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);
    $sportProduct->categories()->sync([$active->id]);

    $response = $this->getJson(route('cart.partial', [
        'ctx_type' => 'category',
        'ctx_id' => $bras->id,
        'ctx_slug' => 'bras',
    ]));

    $response->assertOk();
    $html = (string) $response->json('partialCartData');
    expect($html)->toContain('Seamless Cotton Bra')
        ->and($html)->toContain('tsb-upsell-close')
        ->and($html)->toContain('tsbMobileUpsellTrack')
        ->and($html)->toContain('tsbMobileUpsellPrev')
        ->and($html)->toContain('tsbMobileUpsellNext')
        ->and($html)->toContain('#0B0D14')
        ->and($html)->toContain('#B8F227');
});

it('excludes current product on product details context and includes same category siblings', function () {
    $cat = Category::create(['name' => 'Nightwear', 'slug' => 'nightwear', 'is_active' => true]);

    $current = Product::create([
        'name' => 'Silk Slip Dress',
        'slug' => 'silk-slip-dress',
        'product_type' => 'simple',
        'regular_price' => 1499,
        'in_stock' => 5,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);
    $current->categories()->sync([$cat->id]);

    $sibling = Product::create([
        'name' => 'Satin Kimono Robe',
        'slug' => 'satin-kimono-robe',
        'product_type' => 'simple',
        'regular_price' => 1999,
        'sale_price' => 1599,
        'in_stock' => 8,
        'is_published' => true,
        'show_in_products_page' => true,
    ]);
    $sibling->categories()->sync([$cat->id]);

    $response = $this->getJson(route('cart.partial', [
        'ctx_type' => 'product',
        'ctx_id' => $current->id,
        'ctx_slug' => $current->slug,
    ]));

    $response->assertOk();
    $html = (string) $response->json('partialCartData');
    expect($html)->toContain('Satin Kimono Robe')
        ->and($html)->not->toContain('Silk Slip Dress')
        ->and($html)->toContain('1,999.00');
});

it('prioritizes categories of items already in cart for upsells', function () {
    $panties = Category::create(['name' => 'Panties', 'slug' => 'panties', 'is_active' => true]);
    $other = Category::create(['name' => 'Active', 'slug' => 'active', 'is_active' => true]);

    $inCart = Product::create([
        'name' => 'Lace Hipster Brief',
        'slug' => 'lace-hipster-brief',
        'product_type' => 'simple',
        'regular_price' => 299,
        'in_stock' => 10,
        'is_published' => true,
    ]);
    $inCart->categories()->sync([$panties->id]);

    $related = Product::create([
        'name' => 'Seamless Cheeky Brief',
        'slug' => 'seamless-cheeky-brief',
        'product_type' => 'simple',
        'regular_price' => 349,
        'in_stock' => 10,
        'is_published' => true,
    ]);
    $related->categories()->sync([$panties->id]);

    $unrelated = Product::create([
        'name' => 'Gym Jacket',
        'slug' => 'gym-jacket',
        'product_type' => 'simple',
        'regular_price' => 1999,
        'in_stock' => 10,
        'is_published' => true,
    ]);
    $unrelated->categories()->sync([$other->id]);

    Cart::create([
        'session_id' => session()->getId(),
        'product_id' => $inCart->id,
        'quantity' => 1,
    ]);

    $response = $this->withSession(['_token' => 'test'])->getJson(route('cart.partial', [
        'ctx_type' => 'home',
    ]));

    $response->assertOk();
    $html = (string) $response->json('partialCartData');
    expect($html)->toContain('Seamless Cheeky Brief');
});

it('prioritizes active category page products over unrelated cart item category', function () {
    $bras = Category::create(['name' => 'Bras', 'slug' => 'bras', 'is_active' => true]);
    $active = Category::create(['name' => 'Activewear', 'slug' => 'activewear', 'is_active' => true]);

    $cartSport = Product::create([
        'name' => 'Tri-Color Block Sports Bra',
        'slug' => 'tri-color-sports',
        'product_type' => 'simple',
        'regular_price' => 100000,
        'in_stock' => 10,
        'is_published' => true,
    ]);
    $cartSport->categories()->sync([$active->id]);

    $bra1 = Product::create([
        'name' => 'Everyday Comfort Bra',
        'slug' => 'everyday-comfort-bra',
        'product_type' => 'simple',
        'regular_price' => 500,
        'in_stock' => 10,
        'is_published' => true,
    ]);
    $bra1->categories()->sync([$bras->id]);

    $cartService = app(CartService::class);
    $summary = ['items' => collect([(object) ['product_id' => $cartSport->id, 'product' => $cartSport]])];
    $upsells = $cartService->resolveUpsells($summary, [
        'type' => 'category',
        'slug' => 'bras',
    ], 6);

    expect($upsells->pluck('id')->all())->not->toContain($cartSport->id)
        ->and($upsells->first()?->id)->toBe($bra1->id);
});
