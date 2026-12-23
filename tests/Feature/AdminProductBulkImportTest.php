<?php

use App\Models\Admin;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\BulkImportJob;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake('public');
    Storage::fake('local');
});

test('bulk import queues job and processes row by row with SEO, flags, attributes, variants stock 20, and zip images', function () {
    $admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();
    $this->actingAs($admin, 'admin');

    $existingBrasCount = Category::whereRaw('LOWER(name) = ?', ['bras'])->count();

    $csvHeaders = [
        'name', 'slug', 'sku', 'product_type', 'regular_price', 'sale_price',
        'in_stock', 'alert_quantity', 'brand', 'categories', 'summary', 'description',
        'meta_title', 'meta_description', 'meta_keywords',
        'is_published', 'show_in_products_page', 'is_featured',
        'colors', 'sizes', 'variant_stock', 'images',
    ];

    $csvRow = [
        'Cotton Lycra Test Bra',
        'cotton-lycra-test-bra',
        'TSB-TEST-001',
        'variable',
        '599.00',
        '449.00',
        '160',
        '5',
        'The Secret Boutique',
        'Bras, Full Coverage Bras',
        'Soft cotton lycra everyday bra.',
        '<p>Rich HTML description for test bra.</p>',
        'Cotton Lycra Test Bra | TSB',
        'SEO meta description for test bra.',
        'cotton bra, full coverage, everyday bra',
        '1',
        '1',
        '1',
        'Black:#000000|Lavender Mist:#B57EDC',
        '32B|34B',
        '20',
        'Black:black-bra.png|Lavender Mist:lavender-mist-bra.png',
    ];

    $stream = fopen('php://temp', 'r+');
    fputcsv($stream, $csvHeaders);
    fputcsv($stream, $csvRow);
    rewind($stream);
    $csvContent = stream_get_contents($stream);
    fclose($stream);

    $csvFile = UploadedFile::fake()->createWithContent('import.csv', $csvContent);

    $zipPath = tempnam(sys_get_temp_dir(), 'tsbzip');
    $zip = new ZipArchive;
    expect($zip->open($zipPath, ZipArchive::OVERWRITE))->toBeTrue();
    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
    $zip->addFromString('cotton-lycra-test-bra/black-bra.png', $tinyPng);
    $zip->addFromString('cotton-lycra-test-bra/lavender-mist-bra.png', $tinyPng);
    $zip->addFromString('cotton-lycra-test-bra/.DS_Store', 'junk');
    $zip->close();

    $zipFile = new UploadedFile($zipPath, 'images.zip', 'application/zip', null, true);

    $response = $this->post(route('admin.products.bulk_import.store'), [
        'csv_file' => $csvFile,
        'images_zip' => $zipFile,
    ]);

    $response->assertRedirect(route('admin.products.index'));

    $job = BulkImportJob::firstOrFail();
    expect($job->status)->toBe('pending')
        ->and($job->total_rows)->toBe(1)
        ->and($job->processed_rows)->toBe(0);

    $statusResp = $this->getJson(route('admin.products.bulk_import.status'));
    $statusResp->assertOk()
        ->assertJsonPath('job.id', $job->id)
        ->assertJsonPath('job.total_rows', 1)
        ->assertJsonPath('job.percent', 0);

    $tickResp = $this->postJson(route('admin.products.bulk_import.tick', $job));
    $tickResp->assertOk()
        ->assertJsonPath('job.status', 'completed')
        ->assertJsonPath('job.processed_rows', 1)
        ->assertJsonPath('job.percent', 100)
        ->assertJsonPath('job.variants_count', 4)
        ->assertJsonPath('job.images_count', 2);

    $product = Product::where('sku', 'TSB-TEST-001')->firstOrFail();
    expect($product->slug)->toBe('cotton-lycra-test-bra')
        ->and($product->description)->toBe('<p>Rich HTML description for test bra.</p>')
        ->and($product->meta_title)->toBe('Cotton Lycra Test Bra | TSB')
        ->and($product->meta_description)->toBe('SEO meta description for test bra.')
        ->and($product->meta_keywords)->toBe(['cotton bra', 'full coverage', 'everyday bra'])
        ->and($product->is_published)->toBeTrue()
        ->and($product->show_in_products_page)->toBeTrue()
        ->and($product->is_featured)->toBeTrue()
        ->and($product->productVariants)->toHaveCount(4)
        ->and($product->in_stock)->toBe(80)
        ->and($product->main_image)->toBe('storage/products/cotton-lycra-test-bra/black-bra.png')
        ->and($product->images)->toHaveCount(2);

    foreach ($product->productVariants as $variant) {
        expect($variant->in_stock)->toBe(20)
            ->and((float) $variant->regular_price)->toBe(599.0)
            ->and((float) $variant->sale_price)->toBe(449.0);
    }

    $colorAttr = Attribute::whereRaw('LOWER(name) = ?', ['color'])->firstOrFail();
    $lavender = AttributeValue::where('attribute_id', $colorAttr->id)
        ->whereRaw('LOWER(name) = ?', ['lavender mist'])
        ->firstOrFail();
    expect($lavender->value)->toBe('B57EDC');

    if ($existingBrasCount > 0) {
        expect(Category::whereRaw('LOWER(name) = ?', ['bras'])->count())->toBe($existingBrasCount);
    }

    Storage::disk('public')->assertExists('products/cotton-lycra-test-bra/black-bra.png');
    Storage::disk('public')->assertExists('products/cotton-lycra-test-bra/lavender-mist-bra.png');
    Storage::disk('public')->assertMissing('products/cotton-lycra-test-bra/.DS_Store');

    // Re-import via scheduled artisan command to verify scheduler & idempotency
    $csvFileRetry = UploadedFile::fake()->createWithContent('import.csv', $csvContent);
    $this->post(route('admin.products.bulk_import.store'), ['csv_file' => $csvFileRetry])
        ->assertRedirect(route('admin.products.index'));

    $this->artisan('products:process-bulk-imports --limit=5')->assertSuccessful();

    expect(Product::where('sku', 'TSB-TEST-001')->count())->toBe(1);
    expect($product->fresh()->productVariants)->toHaveCount(4);
    expect($product->fresh()->images)->toHaveCount(2);

    // Dismiss tracker
    $latestJob = BulkImportJob::latest('id')->firstOrFail();
    $this->postJson(route('admin.products.bulk_import.dismiss', $latestJob))
        ->assertOk()
        ->assertJsonPath('ok', true);

    @unlink($zipPath);
});

test('chunked zip upload assembles file and links with queued bulk import', function () {
    $admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();
    $this->actingAs($admin, 'admin');

    $zipPath = tempnam(sys_get_temp_dir(), 'chunkzip');
    $zip = new ZipArchive;
    expect($zip->open($zipPath, ZipArchive::OVERWRITE))->toBeTrue();
    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
    $zip->addFromString('chunked-bra/main.webp', $tinyPng);
    $zip->close();

    $bytes = file_get_contents($zipPath);
    $mid = (int) floor(strlen($bytes) / 2);
    $part1 = substr($bytes, 0, $mid);
    $part2 = substr($bytes, $mid);
    $uploadId = 'test_chunk_12345';

    $r1 = $this->postJson(route('admin.products.bulk_import.upload_chunk'), [
        'upload_id' => $uploadId,
        'chunk_index' => 0,
        'total_chunks' => 2,
        'chunk' => UploadedFile::fake()->createWithContent('p1.part', $part1),
    ]);
    $r1->assertOk()->assertJsonPath('done', false);

    $r2 = $this->postJson(route('admin.products.bulk_import.upload_chunk'), [
        'upload_id' => $uploadId,
        'chunk_index' => 1,
        'total_chunks' => 2,
        'chunk' => UploadedFile::fake()->createWithContent('p2.part', $part2),
    ]);
    $r2->assertOk()->assertJsonPath('done', true);
    $token = $r2->json('zip_token');
    expect($token)->toBe("chunked-{$uploadId}.zip");

    $csv = "name,slug,sku,product_type,regular_price,sale_price,images\nChunked Bra,chunked-bra,TSB-CHK-1,simple,599,449,main.webp\n";
    $this->post(route('admin.products.bulk_import.store'), [
        'csv_file' => UploadedFile::fake()->createWithContent('chunked.csv', $csv),
        'chunked_zip_token' => $token,
    ])->assertRedirect(route('admin.products.index'));

    $job = BulkImportJob::latest('id')->firstOrFail();
    $this->postJson(route('admin.products.bulk_import.tick', $job))
        ->assertOk()
        ->assertJsonPath('job.status', 'completed')
        ->assertJsonPath('job.images_count', 1);

    Storage::disk('public')->assertExists('products/chunked-bra/main.webp');
    @unlink($zipPath);
});

test('download template and sample csv include new bulk import headers', function () {
    $admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();
    $this->actingAs($admin, 'admin');

    $templateResp = $this->get(route('admin.products.bulk_import.template'));
    $templateResp->assertStatus(200);
    $templateContent = $templateResp->streamedContent();
    expect($templateContent)->toContain('slug', 'description', 'meta_title', 'is_featured', 'colors', 'sizes', 'variant_stock', 'images');

    $sampleResp = $this->get(route('admin.products.bulk_import.sample'));
    $sampleResp->assertStatus(200);
    $sampleContent = $sampleResp->streamedContent();
    expect($sampleContent)->toContain('Luxe Seamless Bra', 'Black:#000000|Brown:#953e00', '32|34|36|38');
});
