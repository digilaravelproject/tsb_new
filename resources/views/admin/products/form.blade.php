@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-3">
        @if (isset($product) && $product->exists)
            <a href="{{ url('/product/' . $product->slug) }}" target="_blank"
               class="text-xs font-medium text-plum hover:underline">
                View on Storefront &nearr;
            </a>
        @endif
        <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-ink-muted hover:text-ink">&larr; Back to Products</a>
    </div>
@endsection

@section('content')
    @php
        $isEdit = isset($product) && $product->exists;
        $productType = old('product_type', $product->product_type ?? 'simple');
        $selectedCategories = collect(old('category_ids', $selectedCategoryIds ?? []))->map(fn ($id) => (int) $id)->all();
        $selectedAttrValues = collect(old('attribute_value_ids', $selectedAttributeValueIds ?? []))->map(fn ($id) => (int) $id)->all();
    @endphp

    <form id="product-form"
          action="{{ $isEdit ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
          method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 space-y-6">
            {{-- 1. Basic Information --}}
            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-ink">1. Basic Product Details</h2>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Product Name</label>
                    <input id="product-name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                           class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">URL Slug (auto if blank)</label>
                        <input id="product-slug" type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}"
                               class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink font-mono focus:border-plum focus:bg-surface focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Base SKU</label>
                        <input id="product-sku" type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" placeholder="e.g. TSB-BRA-001"
                               class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink font-mono focus:border-plum focus:bg-surface focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Short Summary</label>
                    <textarea name="summary" rows="2"
                              class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">{{ old('summary', $product->summary ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Full Description</label>
                    <textarea name="description" rows="5"
                              class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
            </div>

            {{-- 2. Product Type & Base Pricing --}}
            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-ink">2. Product Type &amp; Pricing</h2>
                        <p class="text-xs text-ink-muted mt-0.5">Choose "Variable" if this product comes in multiple sizes, colors, or styles.</p>
                    </div>
                    <div class="inline-flex rounded-xl bg-canvas p-1 border border-border-subtle">
                        <label class="cursor-pointer">
                            <input type="radio" name="product_type" value="simple" class="sr-only product-type-radio" @checked($productType === 'simple')>
                            <span class="type-pill inline-block px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $productType === 'simple' ? 'bg-plum text-white' : 'text-ink-muted' }}">
                                Simple Product
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="product_type" value="variable" class="sr-only product-type-radio" @checked($productType === 'variable')>
                            <span class="type-pill inline-block px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $productType === 'variable' ? 'bg-plum text-white' : 'text-ink-muted' }}">
                                Variable (Multi-Variant)
                            </span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Regular Price (&#8377;)</label>
                        <input id="base-regular-price" type="number" step="0.01" name="regular_price" value="{{ old('regular_price', $product->regular_price ?? '') }}" required
                               class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Sale Price (&#8377;)</label>
                        <input id="base-sale-price" type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}"
                               class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Stock Qty</label>
                        <input id="base-stock" type="number" name="in_stock" value="{{ old('in_stock', $product->in_stock ?? 10) }}" required
                               class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Low Stock Alert</label>
                        <input type="number" name="alert_quantity" value="{{ old('alert_quantity', $product->alert_quantity ?? 5) }}"
                               class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                    </div>
                </div>
            </div>

            {{-- 3. Automated Attributes & Variants Builder --}}
            <div id="variants-section" class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-5 {{ $productType === 'variable' ? '' : 'hidden' }}">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-ink">3. Attributes &amp; Automated Variants</h2>
                        <p class="text-xs text-ink-muted mt-0.5">Select sizes, colors, etc. below and click Generate to create all combinations automatically.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.attributes.index') }}" target="_blank" class="text-xs font-medium text-plum hover:underline">
                            + Manage Attributes
                        </a>
                        <button type="button" id="btn-generate-variants"
                                class="px-4 py-2 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold transition-colors cursor-pointer">
                            Auto-Generate Variants
                        </button>
                    </div>
                </div>

                {{-- Attribute Checkboxes --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse ($attributes ?? [] as $attr)
                        <div class="rounded-xl border border-border-subtle bg-canvas/40 p-4 space-y-2.5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-ink">{{ $attr->name }}</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($attr->attributeValues as $val)
                                    <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-border-subtle bg-surface text-xs text-ink cursor-pointer hover:border-plum">
                                        <input type="checkbox"
                                               name="attribute_value_ids[]"
                                               value="{{ $val->id }}"
                                               data-attr-id="{{ $attr->id }}"
                                               data-attr-name="{{ $attr->name }}"
                                               data-val-name="{{ $val->name }}"
                                               class="attr-val-checkbox rounded border-border-subtle text-plum focus:ring-plum"
                                               @checked(in_array($val->id, $selectedAttrValues, true))>
                                        @if ($attr->type === 'color')
                                            @php
                                                $hex = ltrim((string) ($val->value ?: '111111'), '#');
                                                $cssColor = preg_match('/^[0-9a-fA-F]{3,8}$/', $hex) ? '#' . $hex : ($val->value ?: '#111111');
                                            @endphp
                                            <span class="w-3 h-3 rounded-full border border-black/15" style="background-color: {{ $cssColor }}"></span>
                                        @endif
                                        <span>{{ $val->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-ink-muted col-span-2">No attributes found. Create Size or Color under Catalog &rarr; Attributes first.</p>
                    @endforelse
                </div>

                {{-- Generated Variants Table --}}
                <div class="overflow-x-auto border border-border-subtle rounded-xl">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                            <tr>
                                <th class="px-3 py-2.5 font-semibold">Variant</th>
                                <th class="px-3 py-2.5 font-semibold">SKU</th>
                                <th class="px-3 py-2.5 font-semibold">Regular (&#8377;)</th>
                                <th class="px-3 py-2.5 font-semibold">Sale (&#8377;)</th>
                                <th class="px-3 py-2.5 font-semibold">Stock</th>
                                <th class="px-3 py-2.5 font-semibold">Image</th>
                                <th class="px-3 py-2.5 font-semibold text-center">Live</th>
                                <th class="px-3 py-2.5 font-semibold text-right">Remove</th>
                            </tr>
                        </thead>
                        <tbody id="variants-tbody" class="divide-y divide-border-subtle">
                            @foreach ($product->productVariants ?? [] as $idx => $variant)
                                @php
                                    $attrIdsCsv = implode(',', $variant->attribute_value_ids ?? []);
                                @endphp
                                <tr class="variant-row bg-surface" data-combo-key="{{ collect($variant->attribute_value_ids ?? [])->sort()->implode('-') }}">
                                    <td class="px-3 py-2.5 font-medium text-ink">
                                        {{ $variant->name }}
                                        <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $variant->id }}">
                                        <input type="hidden" name="variants[{{ $idx }}][name]" value="{{ $variant->name }}">
                                        <input type="hidden" name="variants[{{ $idx }}][attribute_value_ids]" value="{{ $attrIdsCsv }}">
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <input type="text" name="variants[{{ $idx }}][sku]" value="{{ $variant->sku }}"
                                               class="w-32 rounded-lg border border-border-subtle bg-canvas/50 px-2 py-1.5 text-xs font-mono">
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <input type="number" step="0.01" name="variants[{{ $idx }}][regular_price]" value="{{ $variant->regular_price }}"
                                               class="w-24 rounded-lg border border-border-subtle bg-canvas/50 px-2 py-1.5 text-xs">
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <input type="number" step="0.01" name="variants[{{ $idx }}][sale_price]" value="{{ $variant->sale_price }}"
                                               class="w-24 rounded-lg border border-border-subtle bg-canvas/50 px-2 py-1.5 text-xs">
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <input type="number" name="variants[{{ $idx }}][in_stock]" value="{{ $variant->in_stock }}"
                                               class="w-16 rounded-lg border border-border-subtle bg-canvas/50 px-2 py-1.5 text-xs">
                                    </td>
                                    <td class="px-3 py-2.5">
                                        <div class="flex items-center gap-2">
                                            @if ($variant->image)
                                                <img src="{{ asset($variant->image) }}" alt="" class="w-7 h-7 rounded object-cover border border-border-subtle">
                                            @endif
                                            <input type="file" name="variants[{{ $idx }}][image_file]" accept="image/*" class="w-28 text-[11px] text-ink-muted">
                                        </div>
                                    </td>
                                    <td class="px-3 py-2.5 text-center">
                                        <input type="checkbox" name="variants[{{ $idx }}][is_published]" value="1" @checked($variant->is_published)
                                               class="rounded border-border-subtle text-plum">
                                    </td>
                                    <td class="px-3 py-2.5 text-right">
                                        <input type="hidden" name="variants[{{ $idx }}][_delete]" value="0" class="variant-delete-flag">
                                        <button type="button" onclick="removeVariantRow(this)" class="text-rose-700 hover:underline font-medium cursor-pointer">Remove</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <div class="space-y-6">
            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-ink">Categories &amp; Brand</h2>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-2">Categories</label>
                    <div class="max-h-48 overflow-y-auto space-y-1.5 rounded-xl border border-border-subtle bg-canvas/40 p-3">
                        @foreach ($categories ?? [] as $cat)
                            <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                                <input type="checkbox" name="category_ids[]" value="{{ $cat->id }}"
                                       @checked(in_array($cat->id, $selectedCategories, true))
                                       class="rounded border-border-subtle text-plum focus:ring-plum">
                                <span>{{ $cat->parent_id ? '— ' : '' }}{{ $cat->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Brand</label>
                    <select name="brand_id" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                        <option value="">Select Brand</option>
                        @foreach ($brands ?? [] as $brand)
                            <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id ?? '') == $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Active Offer (optional)</label>
                    <select name="offer_id" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                        <option value="">No Offer</option>
                        @foreach ($offers ?? [] as $offer)
                            <option value="{{ $offer->id }}" @selected(old('offer_id', $product->offer_id ?? '') == $offer->id)>{{ $offer->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-ink">Images</h2>

                @if ($isEdit && $product->mainImage())
                    <img src="{{ $product->mainImage() }}" alt="{{ $product->name }}" class="w-24 h-28 rounded-xl object-cover border border-border-subtle">
                @endif

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Main Product Image</label>
                    <input type="file" name="main_image_file" accept="image/*"
                           class="w-full text-xs text-ink-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-plum-soft file:text-plum hover:file:bg-plum/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Gallery Images (multiple)</label>
                    <input type="file" name="gallery_files[]" accept="image/*" multiple
                           class="w-full text-xs text-ink-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-plum-soft file:text-plum hover:file:bg-plum/20">
                </div>

                @if ($isEdit && $product->images->where('is_main', false)->isNotEmpty())
                    <div class="flex flex-wrap gap-2 pt-2">
                        @foreach ($product->images->where('is_main', false) as $img)
                            <div class="relative w-14 h-16 rounded-lg overflow-hidden border border-border-subtle">
                                <img src="{{ asset($img->path) }}" alt="" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-3">
                <h2 class="text-sm font-semibold text-ink">Visibility</h2>

                <label class="flex items-center gap-2.5 text-xs text-ink cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $product->is_published ?? true))
                           class="rounded border-border-subtle text-plum focus:ring-plum">
                    <span>Published on Storefront</span>
                </label>

                <label class="flex items-center gap-2.5 text-xs text-ink cursor-pointer">
                    <input type="checkbox" name="show_in_products_page" value="1" @checked(old('show_in_products_page', $product->show_in_products_page ?? true))
                           class="rounded border-border-subtle text-plum focus:ring-plum">
                    <span>Show in All Products Page</span>
                </label>

                <label class="flex items-center gap-2.5 text-xs text-ink cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))
                           class="rounded border-border-subtle text-plum focus:ring-plum">
                    <span>Featured / Bestseller</span>
                </label>

                <label class="flex items-center gap-2.5 text-xs text-ink cursor-pointer">
                    <input type="checkbox" name="is_lgbtq" value="1" @checked(old('is_lgbtq', $product->is_lgbtq ?? false))
                           class="rounded border-border-subtle text-plum focus:ring-plum">
                    <span>Include in LGBTQ+ Pride Section</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-medium text-sm py-3 px-4 transition-colors cursor-pointer">
                {{ $isEdit ? 'Save Product Changes' : 'Create Product' }}
            </button>
        </div>
    </form>

    <script>
        (function () {
            const typeRadios = document.querySelectorAll('.product-type-radio');
            const variantsSection = document.getElementById('variants-section');
            const tbody = document.getElementById('variants-tbody');
            const generateBtn = document.getElementById('btn-generate-variants');
            let variantIndex = {{ ($product->productVariants ?? collect())->count() }};

            typeRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    const isVar = radio.value === 'variable' && radio.checked;
                    variantsSection.classList.toggle('hidden', !isVar);
                    document.querySelectorAll('.product-type-radio').forEach(function (r) {
                        const pill = r.nextElementSibling;
                        pill.classList.toggle('bg-plum', r.checked);
                        pill.classList.toggle('text-white', r.checked);
                        pill.classList.toggle('text-ink-muted', !r.checked);
                    });
                });
            });

            function slugify(str) {
                return (str || '').toString().toUpperCase().replace(/[^A-Z0-9]+/g, '-').replace(/^-|-$/g, '');
            }

            if (generateBtn) {
                generateBtn.addEventListener('click', function () {
                    const checked = Array.from(document.querySelectorAll('.attr-val-checkbox:checked'));
                    if (checked.length === 0) {
                        alert('Please select at least one attribute value (like Size or Color) first.');
                        return;
                    }

                    const groups = {};
                    checked.forEach(function (cb) {
                        const attrId = cb.getAttribute('data-attr-id');
                        if (!groups[attrId]) groups[attrId] = [];
                        groups[attrId].push({
                            id: parseInt(cb.value, 10),
                            name: cb.getAttribute('data-val-name')
                        });
                    });

                    let combos = [[]];
                    Object.values(groups).forEach(function (vals) {
                        const next = [];
                        combos.forEach(function (c) {
                            vals.forEach(function (v) {
                                next.push(c.concat([v]));
                            });
                        });
                        combos = next;
                    });

                    const baseSku = slugify(document.getElementById('product-sku').value || document.getElementById('product-name').value || 'TSB');
                    const regPrice = document.getElementById('base-regular-price').value || '0';
                    const salePrice = document.getElementById('base-sale-price').value || '';
                    const stock = document.getElementById('base-stock').value || '10';

                    const existingKeys = new Set(
                        Array.from(tbody.querySelectorAll('tr.variant-row:not(.hidden)')).map(function (tr) {
                            return tr.getAttribute('data-combo-key');
                        })
                    );

                    combos.forEach(function (combo) {
                        const sortedIds = combo.map(v => v.id).sort((a, b) => a - b);
                        const comboKey = sortedIds.join('-');
                        if (existingKeys.has(comboKey)) return;

                        const label = combo.map(v => v.name).join(' / ');
                        const sku = baseSku + '-' + combo.map(v => slugify(v.name)).join('-');
                        const idx = variantIndex++;

                        const tr = document.createElement('tr');
                        tr.className = 'variant-row bg-surface';
                        tr.setAttribute('data-combo-key', comboKey);
                        tr.innerHTML = `
                            <td class="px-3 py-2.5 font-medium text-ink">
                                ${label}
                                <input type="hidden" name="variants[${idx}][name]" value="${label}">
                                <input type="hidden" name="variants[${idx}][attribute_value_ids]" value="${sortedIds.join(',')}">
                            </td>
                            <td class="px-3 py-2.5"><input type="text" name="variants[${idx}][sku]" value="${sku}" class="w-32 rounded-lg border border-border-subtle bg-canvas/50 px-2 py-1.5 text-xs font-mono"></td>
                            <td class="px-3 py-2.5"><input type="number" step="0.01" name="variants[${idx}][regular_price]" value="${regPrice}" class="w-24 rounded-lg border border-border-subtle bg-canvas/50 px-2 py-1.5 text-xs"></td>
                            <td class="px-3 py-2.5"><input type="number" step="0.01" name="variants[${idx}][sale_price]" value="${salePrice}" class="w-24 rounded-lg border border-border-subtle bg-canvas/50 px-2 py-1.5 text-xs"></td>
                            <td class="px-3 py-2.5"><input type="number" name="variants[${idx}][in_stock]" value="${stock}" class="w-16 rounded-lg border border-border-subtle bg-canvas/50 px-2 py-1.5 text-xs"></td>
                            <td class="px-3 py-2.5"><input type="file" name="variants[${idx}][image_file]" accept="image/*" class="w-28 text-[11px] text-ink-muted"></td>
                            <td class="px-3 py-2.5 text-center"><input type="checkbox" name="variants[${idx}][is_published]" value="1" checked class="rounded border-border-subtle text-plum"></td>
                            <td class="px-3 py-2.5 text-right">
                                <input type="hidden" name="variants[${idx}][_delete]" value="0" class="variant-delete-flag">
                                <button type="button" onclick="removeVariantRow(this)" class="text-rose-700 hover:underline font-medium cursor-pointer">Remove</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                        existingKeys.add(comboKey);
                    });
                });
            }
        })();

        function removeVariantRow(btn) {
            const tr = btn.closest('tr');
            const delFlag = tr.querySelector('.variant-delete-flag');
            if (delFlag) delFlag.value = '1';
            tr.classList.add('hidden');
        }
    </script>
@endsection
