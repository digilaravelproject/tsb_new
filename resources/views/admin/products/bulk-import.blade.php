@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 rounded-xl border border-border-subtle bg-surface text-xs font-semibold text-ink hover:border-plum/40 hover:text-plum hover:bg-plum-soft/40 transition-colors">&larr; All Products</a>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-6 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
        <div class="border-b border-border-subtle pb-3">
            <h2 class="font-serif text-lg font-semibold text-ink">Step by Step Guide</h2>
            <p class="text-xs text-ink-muted mt-0.5">Follow these steps to prepare and import your boutique catalog via CSV.</p>
        </div>

        <div class="divide-y divide-border-subtle space-y-5 text-sm">
            {{-- Step 1 --}}
            <div class="pb-4 space-y-2">
                <h3 class="text-sm font-bold text-ink">1. Download Template</h3>
                <p class="text-xs text-ink-muted">Download the preformatted CSV template file containing all supported product fields.</p>
                <p class="text-xs text-ink">
                    <strong>CSV Template:</strong>
                    <a href="{{ route('admin.products.bulk_import.template') }}" class="font-semibold text-plum hover:underline ml-1">Download CSV Template</a>
                </p>
            </div>

            {{-- Step 2 --}}
            <div class="pt-4 pb-4 space-y-2">
                <h3 class="text-sm font-bold text-ink">2. Download Sample Files</h3>
                <p class="text-xs text-ink-muted">Download a sample CSV file with example product data as a reference for formatting.</p>
                <p class="text-xs text-ink">
                    <strong>Sample CSV File:</strong>
                    <a href="{{ route('admin.products.bulk_import.sample') }}" class="font-semibold text-plum hover:underline ml-1">Download Sample CSV</a>
                </p>
            </div>

            {{-- Step 3 --}}
            <div class="pt-4 pb-4 space-y-2">
                <h3 class="text-sm font-bold text-ink">3. Relational Data Collection</h3>
                <p class="text-xs text-ink-muted">Use exact names or IDs from your catalog when filling in brands, categories, or attributes:</p>
                <ul class="text-xs text-ink space-y-1.5 pt-1">
                    <li>
                        To retrieve <strong>brand</strong> names &amp; IDs, download brands
                        <a href="{{ route('admin.products.bulk_import.ref', 'brands') }}" class="font-semibold text-plum hover:underline">as CSV</a>
                    </li>
                    <li>
                        To retrieve <strong>categories</strong> names &amp; IDs, download categories
                        <a href="{{ route('admin.products.bulk_import.ref', 'categories') }}" class="font-semibold text-plum hover:underline">as CSV</a>
                    </li>
                    <li>
                        To retrieve <strong>attribute_values</strong>, download attribute values
                        <a href="{{ route('admin.products.bulk_import.ref', 'attributes') }}" class="font-semibold text-plum hover:underline">as CSV</a>
                    </li>
                </ul>
            </div>

            {{-- Step 4 --}}
            <div class="pt-4 pb-4 space-y-1.5">
                <h3 class="text-sm font-bold text-ink">4. Prepare Your Data</h3>
                <p class="text-xs text-ink-muted">
                    Fill in your product details in the CSV template. Only <strong>name</strong> is required; matching <strong>sku</strong> updates the existing product instead of duplicating it.
                    Supported fields include <code>slug</code>, <code>description</code>, <code>meta_title</code>, <code>meta_description</code>, <code>meta_keywords</code>, <code>show_in_products_page</code>, <code>is_featured</code>, <code>colors</code> (e.g. <code>Black:#000000|Pink:#FF5C77</code>), <code>sizes</code> (e.g. <code>32B|34B|36B|38B</code>), <code>variant_stock</code>, and <code>images</code> (e.g. <code>Black:black.png|pink.png</code>).
                </p>
            </div>

            {{-- Step 5 --}}
            <div class="pt-4 space-y-3">
                <h3 class="text-sm font-bold text-ink">5. Upload the File</h3>
                <p class="text-xs text-ink-muted">Once your CSV template is ready, upload it below (with an optional images ZIP) to import products, variants, and gallery images.</p>

                <form action="{{ route('admin.products.bulk_import.store') }}" method="POST" enctype="multipart/form-data"
                      class="rounded-2xl border border-dashed border-border-subtle bg-canvas/30 p-5 space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-ink">Products CSV File <span class="text-plum">*</span></label>
                        <input type="file" name="csv_file" accept=".csv,.txt" required
                               class="w-full text-xs text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-border-subtle file:text-xs file:font-semibold file:bg-white file:text-ink hover:file:bg-canvas cursor-pointer">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-ink">Product Images ZIP <span class="text-ink-muted font-normal">(Optional)</span></label>
                        <input type="file" name="images_zip" accept=".zip"
                               class="w-full text-xs text-ink-muted file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-border-subtle file:text-xs file:font-semibold file:bg-white file:text-ink hover:file:bg-canvas cursor-pointer">
                        <p class="text-[11px] text-ink-muted">Upload a ZIP containing product images (e.g. <code>{slug}/image.png</code>). Files like <code>.DS_Store</code> and <code>__MACOSX</code> are skipped automatically.</p>
                    </div>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold transition-colors cursor-pointer shadow-xs">
                        <span>&uarr; Upload &amp; Import</span>
                    </button>
                </form>

                <div class="pt-2 text-xs text-ink-muted space-y-1">
                    <p class="font-bold text-ink">Note</p>
                    <p>* Imports run in the background (1 product per safe step) with a live hide/show progress tracker in the bottom-right corner — no page timeouts.</p>
                    <p>* Variable products with <code>colors</code> and/or <code>sizes</code> automatically generate variants with <code>variant_stock</code> (default 20) per variant.</p>
                    <p>* Missing colors are auto-created with their hex code; existing categories are matched case-insensitively to prevent duplicates.</p>
                    <p>* Duplicate product names automatically receive a unique slug suffix.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
