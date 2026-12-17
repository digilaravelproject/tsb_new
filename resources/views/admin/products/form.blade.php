@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-3">
        @if (isset($product) && $product->exists)
            <a href="{{ url('/product/' . $product->slug) }}" target="_blank"
               class="px-3.5 py-2 rounded-xl bg-gold text-white text-xs font-semibold hover:opacity-90 transition-opacity shadow-xs">
                View In Shop &nearr;
            </a>
        @endif
        <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 rounded-xl border border-border-subtle bg-surface text-xs font-semibold text-ink hover:border-plum/40 hover:text-plum hover:bg-plum-soft/40 transition-colors">&larr; Back to Products</a>
    </div>
@endsection

@section('content')
    @php
        $isEdit = isset($product) && $product->exists;
        $productType = old('product_type', $product->product_type ?? 'simple');
        $selectedCategories = collect(old('category_ids', $selectedCategoryIds ?? []))->map(fn ($id) => (int) $id)->all();
        $selectedAttrValues = collect(old('attribute_value_ids', $selectedAttributeValueIds ?? []))->map(fn ($id) => (int) $id)->all();
        $nonEmptyAttributes = collect($attributes ?? [])->filter(fn ($a) => $a->attributeValues->isNotEmpty())->values();

        // Build category tree map by parent_id for nested rendering
        $allCats = collect($categories ?? []);
        $catsByParent = $allCats->groupBy(fn ($c) => $c->parent_id ?: 0);
    @endphp

    <style>
        .tsb-switch input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }
        .tsb-track {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 38px;
            height: 20px;
            border-radius: 9999px;
            background-color: #E5D6D2;
            border: 1px solid #D6C2BC;
            transition: background-color 0.18s ease, border-color 0.18s ease;
            flex-shrink: 0;
        }
        .tsb-knob {
            position: absolute;
            top: 1px;
            left: 2px;
            width: 16px;
            height: 16px;
            border-radius: 9999px;
            background-color: #FFFFFF;
            box-shadow: 0 1px 3px rgba(35, 24, 28, 0.22);
            transition: transform 0.18s ease;
        }
        .tsb-switch input:checked + .tsb-track {
            background-color: #78051F;
            border-color: #78051F;
        }
        .tsb-switch input:checked + .tsb-track .tsb-knob {
            transform: translateX(18px);
        }
    </style>

    <form id="product-form"
          action="{{ $isEdit ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
          method="POST" enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        {{-- Left Column: Vertical Section Tabs (2/12) --}}
        <div class="lg:col-span-2 space-y-1.5 lg:sticky lg:top-6">
            @php
                $tabs = [
                    ['id' => 'general', 'label' => 'General', 'always' => true],
                    ['id' => 'media', 'label' => 'Media Contents', 'always' => true],
                    ['id' => 'description', 'label' => 'Description', 'always' => true],
                    ['id' => 'seo', 'label' => 'SEO Contents', 'always' => true],
                    ['id' => 'inventory', 'label' => 'Inventory', 'always' => true],
                    ['id' => 'variants', 'label' => 'Variants', 'always' => false],
                ];
            @endphp
            @foreach ($tabs as $t)
                <button type="button"
                        data-tab="{{ $t['id'] }}"
                        onclick="switchProductTab('{{ $t['id'] }}')"
                        class="prod-tab-btn w-full text-left px-4 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer border {{ $t['id'] === 'general' ? 'bg-surface border-plum/30 text-plum shadow-xs' : 'bg-surface/70 border-border-subtle/70 text-ink-muted hover:text-ink hover:bg-surface' }} {{ !$t['always'] && $productType !== 'variable' ? 'hidden' : '' }}">
                    {{ $t['label'] }}
                </button>
            @endforeach
        </div>

        {{-- Center Column: Active Tab Card + Save Button (7/12) --}}
        <div class="lg:col-span-7 space-y-4">
            {{-- TAB 1: GENERAL --}}
            <div id="tab-panel-general" class="prod-tab-panel bg-surface border border-border-subtle rounded-2xl p-6 space-y-5 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                <div class="border-b border-border-subtle pb-3">
                    <h2 class="font-serif text-lg font-semibold text-ink">General</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted">Name <span class="text-red-500">*</span></label>
                    <div class="sm:col-span-9">
                        <input id="product-name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                               placeholder="e.g. Luxe Chain Intimate Wear Set"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted sm:pt-2.5">Slug</label>
                    <div class="sm:col-span-9">
                        <input id="product-slug" type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}"
                               placeholder="auto-generated-from-name"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                        <button type="button" onclick="fillProductSlug()" class="mt-1 text-[11px] italic font-medium text-plum hover:underline cursor-pointer">
                            Use Product Name in Slug
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted">Type</label>
                    <div class="sm:col-span-9">
                        <select id="product-type-select" name="product_type" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                            <option value="simple" @selected($productType === 'simple')>Simple Product</option>
                            <option value="variable" @selected($productType === 'variable')>Variable Product</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted">Brand</label>
                    <div class="sm:col-span-9">
                        <select name="brand_id" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                            <option value="">Select Brand</option>
                            @foreach ($brands ?? [] as $brand)
                                <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id ?? '') == $brand->id)>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted">Active Offer</label>
                    <div class="sm:col-span-9">
                        <select name="offer_id" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                            <option value="">No Offer</option>
                            @foreach ($offers ?? [] as $offer)
                                <option value="{{ $offer->id }}" @selected(old('offer_id', $product->offer_id ?? '') == $offer->id)>{{ $offer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Variable Product Attributes (Clean Chip Selector like Old Admin) --}}
                <div id="general-attributes-wrap" class="{{ $productType === 'variable' ? '' : 'hidden' }} pt-3 border-t border-border-subtle space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                        <label class="sm:col-span-3 text-xs font-semibold text-ink-muted sm:pt-2">Attributes</label>
                        <div class="sm:col-span-9 space-y-2">
                            <div id="active-attr-chips" class="min-h-[40px] rounded-xl border border-border-subtle bg-white px-2.5 py-1.5 flex flex-wrap items-center gap-1.5">
                                <select id="add-attr-group-select" onchange="addAttrGroup(this)"
                                        class="border-0 bg-transparent text-xs font-medium text-plum focus:outline-none cursor-pointer py-0.5">
                                    <option value="">+ Add Attribute...</option>
                                    @foreach ($nonEmptyAttributes as $attr)
                                        <option value="{{ $attr->id }}">{{ $attr->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Per-Attribute Value Chip Rows --}}
                    <div id="attr-value-rows" class="space-y-3">
                        @foreach ($nonEmptyAttributes as $attr)
                            @php
                                $hasSelected = $attr->attributeValues->whereIn('id', $selectedAttrValues)->isNotEmpty();
                            @endphp
                            <div id="attr-row-{{ $attr->id }}"
                                 class="attr-value-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-start {{ $hasSelected ? '' : 'hidden' }}"
                                 data-attr-id="{{ $attr->id }}" data-attr-name="{{ $attr->name }}">
                                <label class="sm:col-span-3 text-xs font-semibold text-ink-muted sm:pt-2">{{ $attr->name }}</label>
                                <div class="sm:col-span-9">
                                    <div class="min-h-[40px] rounded-xl border border-border-subtle bg-white px-2.5 py-1.5 flex flex-wrap items-center gap-1.5">
                                        @foreach ($attr->attributeValues as $val)
                                            @php $isChecked = in_array($val->id, $selectedAttrValues, true); @endphp
                                            <input type="checkbox"
                                                   id="hidden-attr-cb-{{ $val->id }}"
                                                   name="attribute_value_ids[]"
                                                   value="{{ $val->id }}"
                                                   data-attr-id="{{ $attr->id }}"
                                                   data-attr-name="{{ $attr->name }}"
                                                   data-val-name="{{ $val->name }}"
                                                   class="attr-val-checkbox hidden tsb-raw-checkbox"
                                                   @checked($isChecked)>
                                            <span id="val-chip-{{ $val->id }}"
                                                  class="val-chip {{ $isChecked ? 'inline-flex' : 'hidden' }} items-center gap-1.5 px-2 py-0.5 rounded-md bg-canvas border border-border-subtle text-xs font-medium text-ink">
                                                <button type="button" onclick="toggleAttrValChip({{ $val->id }}, false)" class="text-ink-muted hover:text-red-600 font-bold leading-none cursor-pointer">&times;</button>
                                                @if ($attr->type === 'color')
                                                    @php
                                                        $hex = ltrim((string) ($val->value ?: '111111'), '#');
                                                        $cssColor = preg_match('/^[0-9a-fA-F]{3,8}$/', $hex) ? '#' . $hex : ($val->value ?: '#111111');
                                                    @endphp
                                                    <span class="w-2.5 h-2.5 rounded-full border border-black/15" style="background-color: {{ $cssColor }}"></span>
                                                @endif
                                                <span>{{ $val->name }}</span>
                                            </span>
                                        @endforeach

                                        <select class="add-val-select border-0 bg-transparent text-xs font-medium text-plum focus:outline-none cursor-pointer py-0.5"
                                                onchange="if(this.value){ toggleAttrValChip(this.value, true); this.value=''; }">
                                            <option value="">+ Add {{ $attr->name }}...</option>
                                            @foreach ($attr->attributeValues as $val)
                                                <option value="{{ $val->id }}">{{ $val->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-1">
                        <a href="{{ route('admin.attributes.index') }}" target="_blank" class="text-xs font-medium text-ink-muted hover:text-plum">Manage Attributes</a>
                        <button type="button" onclick="generateAndOpenVariantsTab()"
                                class="px-3.5 py-1.5 rounded-lg bg-plum-soft text-plum text-xs font-semibold hover:bg-plum hover:text-white transition-colors cursor-pointer">
                            Generate Variants &rarr;
                        </button>
                    </div>
                </div>
            </div>

            {{-- TAB 2: MEDIA CONTENTS --}}
            <div id="tab-panel-media" class="prod-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                <div class="border-b border-border-subtle pb-3">
                    <h2 class="font-serif text-lg font-semibold text-ink">Media Contents</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted sm:pt-2">Main Image</label>
                    <div class="sm:col-span-9">
                        <div onclick="document.getElementById('main-image-input').click()"
                             class="relative group w-32 h-36 rounded-xl border border-dashed border-border-subtle bg-canvas/50 hover:border-plum flex items-center justify-center overflow-hidden cursor-pointer">
                            <img id="main-image-preview" src="{{ $isEdit && $product->mainImage() ? $product->mainImage() : '' }}" alt=""
                                 class="{{ $isEdit && $product->mainImage() ? '' : 'hidden' }} w-full h-full object-cover">
                            <div id="main-image-placeholder" class="{{ $isEdit && $product->mainImage() ? 'hidden' : '' }} text-center p-2 text-ink-muted">
                                <span class="text-xs font-medium">+ Upload Main</span>
                            </div>
                            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md bg-plum text-white text-[10px] font-semibold shadow-xs">
                                Change
                            </span>
                        </div>
                        <input id="main-image-input" type="file" name="main_image_file" accept="image/*" class="hidden" onchange="previewMainProductImg(this)">
                        <p class="text-[11px] text-ink-muted mt-1.5">Recommended size: <strong>1000&times;1500 px</strong> (JPG, PNG, WEBP &middot; Max 5 MB)</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start pt-2 border-t border-border-subtle">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted sm:pt-2">Gallery Images</label>
                    <div class="sm:col-span-9 space-y-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <button type="button" onclick="document.getElementById('gallery-image-input').click()"
                                    class="px-3.5 py-2 rounded-xl border border-border-subtle bg-canvas/50 hover:border-plum text-xs font-semibold text-ink cursor-pointer">
                                + Add Gallery Photos
                            </button>
                            <span class="text-[11px] text-ink-muted">Recommended size: <strong>1000&times;1500 px</strong> (JPG, PNG, WEBP &middot; Max 5 MB each)</span>
                        </div>
                        <input id="gallery-image-input" type="file" name="gallery_files[]" accept="image/*" multiple class="hidden" onchange="previewGalleryImgs(this)">

                        <div id="gallery-preview-strip" class="flex flex-wrap gap-2.5">
                            @if ($isEdit && $product->images->where('is_main', false)->isNotEmpty())
                                @foreach ($product->images->where('is_main', false) as $img)
                                    <div class="w-16 h-20 rounded-lg overflow-hidden border border-border-subtle bg-canvas">
                                        <img src="{{ asset($img->path) }}" alt="" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            @else
                                <p id="gallery-empty-note" class="text-xs text-ink-muted">No gallery images added yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 3: DESCRIPTION --}}
            <div id="tab-panel-description" class="prod-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                <div class="border-b border-border-subtle pb-3">
                    <h2 class="font-serif text-lg font-semibold text-ink">Product Description</h2>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink-muted mb-1.5">Description</label>
                    <div class="nic-wrap">
                        <textarea id="product-description" name="description" rows="10"
                                  class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink-muted mb-1.5">Summary</label>
                    <textarea name="summary" rows="3" placeholder="Brief 1-2 line highlight shown near product title..."
                              class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ old('summary', $product->summary ?? '') }}</textarea>
                </div>
            </div>

            {{-- TAB: SEO CONTENTS --}}
            @php
                $rawMetaKw = old('meta_keywords', $product->meta_keywords ?? []);
                $initialMetaKw = is_array($rawMetaKw)
                    ? implode(', ', array_filter($rawMetaKw))
                    : (string) $rawMetaKw;
            @endphp
            <div id="tab-panel-seo" class="prod-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                <div class="border-b border-border-subtle pb-3">
                    <h2 class="font-serif text-lg font-semibold text-ink">SEO Contents</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted">Meta Title</label>
                    <div class="sm:col-span-9">
                        <input type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title ?? '') }}"
                               placeholder="SEO Meta Title (defaults to product name)"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted sm:pt-2.5">Meta Description</label>
                    <div class="sm:col-span-9">
                        <textarea name="meta_description" rows="4"
                                  placeholder="Compelling search engine description..."
                                  class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                    <label class="sm:col-span-3 text-xs font-semibold text-ink-muted sm:pt-2.5">Meta Keywords</label>
                    <div class="sm:col-span-9">
                        <div id="prod-keywords-box" onclick="this.querySelector('input.kw-entry').focus()"
                             class="min-h-[44px] w-full rounded-xl border border-border-subtle px-2.5 py-1.5 flex flex-wrap items-center gap-1.5 bg-white focus-within:border-plum cursor-text">
                            <input type="text" class="kw-entry flex-1 min-w-[140px] border-0 bg-transparent p-0.5 text-sm text-ink focus:outline-none" placeholder="Add keyword...">
                        </div>
                        <input type="hidden" name="meta_keywords" id="prod-keywords-hidden" value="{{ $initialMetaKw }}">
                        <p class="text-[11px] text-ink-muted mt-1.5">Type <code class="px-1 py-0.5 rounded bg-canvas text-ink">,</code> as separator or hit enter among keywords</p>
                    </div>
                </div>
            </div>

            {{-- TAB 4: INVENTORY & PRICING --}}
            <div id="tab-panel-inventory" class="prod-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-5 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                <div class="border-b border-border-subtle pb-3">
                    <h2 class="font-serif text-lg font-semibold text-ink">Inventory &amp; Pricing</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink-muted mb-1.5">Regular Price (&#8377;) <span class="text-red-500">*</span></label>
                        <input id="base-regular-price" type="number" step="0.01" name="regular_price" value="{{ old('regular_price', $product->regular_price ?? '') }}" required
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-muted mb-1.5">Sale Price (&#8377;)</label>
                        <input id="base-sale-price" type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}" placeholder="Optional"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-muted mb-1.5">Base SKU</label>
                        <input id="product-sku" type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" placeholder="e.g. TSB-BRA-001"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div id="track-inventory-field" class="hidden">
                        <label class="tsb-switch flex items-center justify-between cursor-pointer select-none">
                            <span class="text-xs font-semibold text-ink">Track Inventory</span>
                            <input type="checkbox" name="track_inventory" value="1" @checked(old('track_inventory', $product->track_inventory ?? true))>
                            <span class="tsb-track"><span class="tsb-knob"></span></span>
                        </label>
                    </div>
                    <div id="stock-fields" class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Stock Qty <span class="text-red-500">*</span></label>
                            <input id="base-stock" type="number" name="in_stock" value="{{ old('in_stock', $product->in_stock ?? 10) }}" required
                                   class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Low Stock Alert</label>
                            <input type="number" name="alert_quantity" value="{{ old('alert_quantity', $product->alert_quantity ?? 5) }}"
                                   class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 5: VARIANTS --}}
            <div id="tab-panel-variants" class="prod-tab-panel hidden bg-surface border border-border-subtle rounded-2xl p-6 space-y-4 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-subtle pb-3">
                    <div>
                        <h2 class="font-serif text-lg font-semibold text-ink">Variants</h2>
                        <p class="text-xs text-ink-muted">Manage SKU, pricing, stock, and photos per combination.</p>
                    </div>
                    <button type="button" id="btn-generate-variants"
                            class="px-3.5 py-1.5 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer">
                        + Generate from Selected Attributes
                    </button>
                </div>

                {{-- Bulk Fill Bar --}}
                <div id="variants-bulk-bar" class="{{ ($product->productVariants ?? collect())->isNotEmpty() ? '' : 'hidden' }} rounded-xl bg-canvas/70 border border-border-subtle p-3 flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-ink">Bulk Fill:</span>
                    <div class="flex flex-wrap items-center gap-2">
                        <input id="bulk-reg-price" type="number" step="0.01" placeholder="Regular &#8377;" class="w-24 rounded-lg border border-border-subtle bg-white px-2.5 py-1 text-xs">
                        <input id="bulk-sale-price" type="number" step="0.01" placeholder="Sale &#8377;" class="w-24 rounded-lg border border-border-subtle bg-white px-2.5 py-1 text-xs">
                        <input id="bulk-stock" type="number" placeholder="Stock" class="w-20 rounded-lg border border-border-subtle bg-white px-2.5 py-1 text-xs">
                        <button type="button" onclick="applyBulkVariants()" class="px-3 py-1 rounded-lg bg-ink text-white text-xs font-semibold cursor-pointer">Apply All</button>
                        <button type="button" onclick="toggleAllVariantsLive(true)" class="px-2.5 py-1 rounded-lg border border-border-subtle bg-white text-xs font-medium text-ink cursor-pointer">All Live</button>
                    </div>
                </div>

                {{-- Collapsible Variant Cards (Matches Old ViserMart Card UI) --}}
                <div id="variants-list" class="space-y-3">
                    @forelse ($product->productVariants ?? [] as $idx => $variant)
                        @php
                            $attrIdsCsv = implode(',', $variant->attribute_value_ids ?? []);
                            $isOpen = $loop->first;
                        @endphp
                        <div class="variant-row rounded-2xl border border-border-subtle bg-surface overflow-hidden"
                             data-combo-key="{{ collect($variant->attribute_value_ids ?? [])->sort()->implode('-') }}">
                            <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $variant->id }}">
                            <input type="hidden" name="variants[{{ $idx }}][name]" value="{{ $variant->name }}">
                            <input type="hidden" name="variants[{{ $idx }}][attribute_value_ids]" value="{{ $attrIdsCsv }}">
                            <input type="hidden" name="variants[{{ $idx }}][_delete]" value="0" class="variant-delete-flag">

                            {{-- Card Header --}}
                            <div class="px-4 py-3 bg-canvas/40 border-b border-border-subtle/70 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="text-sm font-bold text-ink">{{ $variant->name }}</span>
                                    <span class="text-[11px] font-medium text-ink-muted">&#8377;{{ number_format((float) ($variant->sale_price ?: $variant->regular_price), 0) }} &middot; Stock: {{ (int) $variant->in_stock }}</span>
                                </div>
                                <div class="flex items-center gap-4">
                                    <label class="tsb-switch inline-flex items-center gap-2 cursor-pointer select-none">
                                        <span class="text-xs font-semibold text-ink-muted">Published</span>
                                        <input type="checkbox" name="variants[{{ $idx }}][is_published]" value="1" @checked($variant->is_published) class="var-live-checkbox">
                                        <span class="tsb-track"><span class="tsb-knob"></span></span>
                                    </label>
                                    <button type="button" onclick="toggleVariantCard(this)" class="text-xs font-semibold text-plum hover:underline cursor-pointer">
                                        {{ $isOpen ? 'Collapse' : 'Expand' }}
                                    </button>
                                    <button type="button" onclick="removeVariantRow(this)" class="text-ink-muted hover:text-rose-700 font-bold text-base leading-none px-1 cursor-pointer" title="Remove">&times;</button>
                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="variant-card-body {{ $isOpen ? '' : 'hidden' }} p-5 space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-ink-muted mb-1.5">In Stock</label>
                                        <input type="number" name="variants[{{ $idx }}][in_stock]" value="{{ $variant->in_stock }}"
                                               class="var-stock-input w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-ink-muted mb-1.5">SKU</label>
                                        <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                                            <input type="text" name="variants[{{ $idx }}][sku]" value="{{ $variant->sku }}"
                                                   class="var-sku-input flex-1 border-0 bg-transparent px-3.5 py-2 text-sm font-mono text-ink focus:outline-none">
                                            <button type="button" onclick="generateSingleVariantSku(this, @js($variant->name))"
                                                    class="px-3 bg-canvas border-l border-border-subtle text-xs font-semibold text-ink hover:bg-plum-soft hover:text-plum cursor-pointer">
                                                Generate
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-1 border-t border-border-subtle/70">
                                    <p class="text-xs font-bold uppercase tracking-wider text-ink-muted mb-3">Pricing</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Regular Price</label>
                                            <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                                                <span class="px-3 py-2 bg-canvas border-r border-border-subtle text-sm font-semibold text-ink-muted">&#8377;</span>
                                                <input type="number" step="0.01" name="variants[{{ $idx }}][regular_price]" value="{{ $variant->regular_price }}"
                                                       class="var-reg-input flex-1 border-0 bg-transparent px-3 py-2 text-sm text-ink focus:outline-none">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-ink-muted mb-1.5">Sale Price</label>
                                            <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                                                <span class="px-3 py-2 bg-canvas border-r border-border-subtle text-sm font-semibold text-ink-muted">&#8377;</span>
                                                <input type="number" step="0.01" name="variants[{{ $idx }}][sale_price]" value="{{ $variant->sale_price }}"
                                                       class="var-sale-input flex-1 border-0 bg-transparent px-3 py-2 text-sm text-ink focus:outline-none">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-border-subtle/70 grid grid-cols-1 sm:grid-cols-12 gap-4">
                                    <div class="sm:col-span-4">
                                        <label class="block text-xs font-semibold text-ink-muted mb-2">Main Image</label>
                                        <label class="relative group w-28 h-36 rounded-xl border border-dashed border-border-subtle bg-canvas/50 hover:border-plum flex items-center justify-center overflow-hidden cursor-pointer">
                                            @if ($variant->image)
                                                <img src="{{ asset($variant->image) }}" alt="" class="var-img-preview w-full h-full object-cover">
                                            @else
                                                <img src="" alt="" class="var-img-preview hidden w-full h-full object-cover">
                                                <span class="var-img-icon text-xs font-medium text-ink-muted">+ Upload</span>
                                            @endif
                                            <span class="absolute bottom-2 right-2 w-7 h-7 rounded-full bg-ink text-white flex items-center justify-center shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </span>
                                            <input type="file" name="variants[{{ $idx }}][image_file]" accept="image/*" class="hidden" onchange="previewVariantImg(this)">
                                        </label>
                                        <p class="text-[11px] text-ink-muted mt-1.5">Recommended: <strong>1000&times;1500 px</strong></p>
                                    </div>

                                    <div class="sm:col-span-8">
                                        <div class="flex items-center justify-between mb-2">
                                            <label class="block text-xs font-semibold text-ink-muted">Gallery Images</label>
                                            <span class="text-[11px] text-ink-muted">Recommended: <strong>1000&times;1500 px</strong> (Max 5 MB)</span>
                                        </div>
                                        <div class="rounded-xl border border-dashed border-border-subtle bg-canvas/30 p-3 min-h-[144px] flex flex-wrap items-start gap-2.5">
                                            <input type="hidden" name="variants[{{ $idx }}][existing_gallery][]" value="">
                                            @foreach ($variant->gallery_images ?? [] as $gImg)
                                                <div class="var-gal-item relative w-20 h-24 rounded-lg overflow-hidden border border-border-subtle bg-white shrink-0">
                                                    <input type="hidden" name="variants[{{ $idx }}][existing_gallery][]" value="{{ $gImg }}">
                                                    <img src="{{ asset($gImg) }}" alt="" class="w-full h-full object-cover">
                                                    <button type="button" onclick="this.closest('.var-gal-item').remove()"
                                                            class="absolute top-1 right-1 w-5 h-5 rounded-full bg-black/70 text-white text-xs leading-none flex items-center justify-center hover:bg-rose-600 cursor-pointer">&times;</button>
                                                </div>
                                            @endforeach
                                            <label class="w-20 h-24 rounded-lg border border-border-subtle bg-canvas/70 hover:border-plum flex flex-col items-center justify-center text-ink-muted cursor-pointer shrink-0">
                                                <span class="text-base font-semibold leading-none">+</span>
                                                <span class="text-[11px] font-medium mt-1">Upload</span>
                                                <input type="file" name="variants[{{ $idx }}][gallery_files][]" accept="image/*" multiple class="hidden" onchange="previewVariantGallery(this)">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div id="variants-empty-row" class="rounded-xl border border-dashed border-border-subtle p-6 text-center text-xs text-ink-muted">
                            No variants generated yet. Select options in the <strong>General</strong> tab and click <strong>Generate</strong>.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Primary Save Button right below Center Card (Matches Old UI) --}}
            <button type="submit"
                    class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3 px-4 transition-colors cursor-pointer shadow-xs">
                {{ $isEdit ? 'Save Changes' : 'Create Product' }}
            </button>
        </div>

        {{-- Right Column: Product Status + Nested Categories (3/12) --}}
        <div class="lg:col-span-3 space-y-5 lg:sticky lg:top-6">
            {{-- Product Status Card --}}
            <div class="bg-surface border border-border-subtle rounded-2xl p-5 space-y-4 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                <h2 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-2.5">Product Status</h2>

                <div class="space-y-3">
                    <label class="tsb-switch flex items-center justify-between cursor-pointer select-none">
                        <span class="text-xs font-semibold text-ink">Publish Product</span>
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $product->is_published ?? true))>
                        <span class="tsb-track"><span class="tsb-knob"></span></span>
                    </label>

                    <label class="tsb-switch flex items-center justify-between cursor-pointer select-none">
                        <span class="text-xs font-semibold text-ink">Show in Products Page</span>
                        <input type="checkbox" name="show_in_products_page" value="1" @checked(old('show_in_products_page', $product->show_in_products_page ?? true))>
                        <span class="tsb-track"><span class="tsb-knob"></span></span>
                    </label>

                    <label class="tsb-switch flex items-center justify-between cursor-pointer select-none">
                        <span class="text-xs font-semibold text-ink">Featured / Bestseller</span>
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))>
                        <span class="tsb-track"><span class="tsb-knob"></span></span>
                    </label>

                    <label class="tsb-switch flex items-center justify-between cursor-pointer select-none">
                        <span class="text-xs font-semibold text-ink">LGBTQ+ Pride Section</span>
                        <input type="checkbox" name="is_lgbtq" value="1" @checked(old('is_lgbtq', $product->is_lgbtq ?? false))>
                        <span class="tsb-track"><span class="tsb-knob"></span></span>
                    </label>
                </div>
            </div>

            {{-- Categories Tree Card --}}
            <div class="bg-surface border border-border-subtle rounded-2xl p-5 space-y-3 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-semibold text-ink">Categories</h2>
                    <span id="cat-selected-badge" class="text-[11px] font-semibold text-plum bg-plum-soft border border-plum/15 px-2.5 py-0.5 rounded-full">
                        {{ count($selectedCategories) }}
                    </span>
                </div>

                <input type="text" placeholder="Search Category" oninput="filterProductCats(this.value)"
                       class="w-full rounded-xl border border-border-subtle bg-white px-3 py-2 text-xs text-ink focus:border-plum focus:outline-none">

                <div id="product-cats-list" class="max-h-72 overflow-y-auto space-y-1.5 rounded-xl border border-border-subtle bg-canvas/30 p-3">
                    @php
                        $renderCatBranch = function ($parentId, $depth) use (&$renderCatBranch, $catsByParent, $selectedCategories) {
                            foreach ($catsByParent->get($parentId, collect()) as $cat) {
                                $pad = $depth * 14;
                                $checked = in_array($cat->id, $selectedCategories, true);
                                echo '<label class="product-cat-item flex items-start gap-2 text-xs text-ink cursor-pointer hover:text-plum py-0.5" style="padding-left:' . $pad . 'px" data-name="' . e(strtolower($cat->name)) . '">';
                                echo '<input type="checkbox" name="category_ids[]" value="' . $cat->id . '" ' . ($checked ? 'checked' : '') . ' onchange="updateCatCount()" class="tsb-raw-checkbox product-cat-cb mt-0.5 w-4 h-4 rounded border-border-subtle accent-[#78051F] shrink-0 cursor-pointer">';
                                echo '<span class="' . ($depth === 0 ? 'font-semibold' : '') . '">' . e($cat->name) . '</span>';
                                echo '</label>';
                                $renderCatBranch($cat->id, $depth + 1);
                            }
                        };
                        $renderCatBranch(0, 0);
                    @endphp
                </div>
            </div>
        </div>
    </form>

    <script src="{{ asset('assets/global/js/nicEdit.js') }}"></script>
    <script>
        let nicEditorReady = false;

        function ensureNicEditor() {
            if (nicEditorReady || typeof nicEditor === 'undefined') return;
            const target = document.getElementById('product-description');
            if (!target) return;
            new nicEditor({
                fullPanel: true,
                iconsPath: "{{ asset('assets/global/js/nicEditIcons-latest.gif') }}"
            }).panelInstance('product-description');
            nicEditorReady = true;
        }

        document.getElementById('product-form')?.addEventListener('submit', function () {
            if (nicEditorReady && typeof nicEditors !== 'undefined') {
                const ed = nicEditors.findEditor('product-description');
                if (ed) ed.saveContent();
            }
        });

        // If HTML5 validation catches a required field in a hidden tab, switch to that tab automatically
        document.getElementById('product-form')?.addEventListener('invalid', function (e) {
            const panel = e.target.closest('.prod-tab-panel');
            if (panel && panel.classList.contains('hidden')) {
                const tabId = panel.id.replace('tab-panel-', '');
                switchProductTab(tabId);
                setTimeout(() => e.target.focus(), 20);
            }
        }, true);

        // Auto-generate slug while typing product name (until slug is manually edited)
        (function initAutoProductSlug() {
            const nameInput = document.getElementById('product-name');
            const slugInput = document.getElementById('product-slug');
            if (!nameInput || !slugInput) return;

            let slugManuallyEdited = {{ $isEdit ? 'true' : 'false' }};
            slugInput.addEventListener('input', () => {
                slugManuallyEdited = slugInput.value.trim().length > 0;
            });
            nameInput.addEventListener('input', () => {
                if (!slugManuallyEdited) {
                    slugInput.value = nameInput.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                }
            });
        })();

        function switchProductTab(tabId) {
            document.querySelectorAll('.prod-tab-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('tab-panel-' + tabId)?.classList.remove('hidden');

            if (tabId === 'description') {
                setTimeout(ensureNicEditor, 10);
            }

            document.querySelectorAll('.prod-tab-btn').forEach(btn => {
                const active = btn.getAttribute('data-tab') === tabId;
                btn.classList.toggle('bg-surface', active);
                btn.classList.toggle('border-plum/30', active);
                btn.classList.toggle('text-plum', active);
                btn.classList.toggle('shadow-xs', active);
                btn.classList.toggle('bg-surface/70', !active);
                btn.classList.toggle('border-border-subtle/70', !active);
                btn.classList.toggle('text-ink-muted', !active);
            });
        }

        function fillProductSlug() {
            const val = document.getElementById('product-name').value || '';
            document.getElementById('product-slug').value = val.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        }

        // Active Attribute Chips Controller
        function syncActiveAttrChips() {
            const container = document.getElementById('active-attr-chips');
            const select = document.getElementById('add-attr-group-select');
            container.querySelectorAll('.attr-group-chip').forEach(c => c.remove());

            document.querySelectorAll('.attr-value-row').forEach(row => {
                const attrId = row.getAttribute('data-attr-id');
                const attrName = row.getAttribute('data-attr-name');
                const opt = select.querySelector(`option[value="${attrId}"]`);
                const isActive = !row.classList.contains('hidden');

                if (opt) opt.disabled = isActive;

                if (isActive) {
                    const chip = document.createElement('span');
                    chip.className = 'attr-group-chip inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-canvas border border-border-subtle text-xs font-medium text-ink';
                    chip.innerHTML = `<button type="button" class="text-ink-muted hover:text-red-600 font-bold leading-none cursor-pointer">&times;</button><span></span>`;
                    chip.querySelector('span').textContent = attrName;
                    chip.querySelector('button').addEventListener('click', () => removeAttrGroup(attrId));
                    container.insertBefore(chip, select);
                }
            });
        }

        function addAttrGroup(selectEl) {
            const attrId = selectEl.value;
            if (!attrId) return;
            const row = document.getElementById('attr-row-' + attrId);
            if (row) row.classList.remove('hidden');
            selectEl.value = '';
            syncActiveAttrChips();
        }

        function removeAttrGroup(attrId) {
            const row = document.getElementById('attr-row-' + attrId);
            if (!row) return;
            row.querySelectorAll('.attr-val-checkbox').forEach(cb => cb.checked = false);
            row.querySelectorAll('.val-chip').forEach(ch => { ch.classList.add('hidden'); ch.classList.remove('inline-flex'); });
            row.classList.add('hidden');
            syncActiveAttrChips();
        }

        function toggleAttrValChip(valId, active) {
            const cb = document.getElementById('hidden-attr-cb-' + valId);
            const chip = document.getElementById('val-chip-' + valId);
            if (cb) cb.checked = active;
            if (chip) {
                chip.classList.toggle('hidden', !active);
                chip.classList.toggle('inline-flex', active);
            }
        }

        (function () {
            syncActiveAttrChips();

            const typeSelect = document.getElementById('product-type-select');
            const variantsTabBtn = document.querySelector('.prod-tab-btn[data-tab="variants"]');
            const generalAttrsWrap = document.getElementById('general-attributes-wrap');
            const variantsList = document.getElementById('variants-list');
            const generateBtn = document.getElementById('btn-generate-variants');
            const bulkBar = document.getElementById('variants-bulk-bar');
            const stockFields = document.getElementById('stock-fields');
            const trackInventoryField = document.getElementById('track-inventory-field');
            const trackInventoryCheckbox = document.querySelector('input[name="track_inventory"]');
            let variantIndex = {{ ($product->productVariants ?? collect())->count() }};

            function updateStockFieldsVisibility() {
                const isVariable = typeSelect.value === 'variable';
                const trackInventory = trackInventoryCheckbox?.checked ?? true;
                // Hide track_inventory toggle for variable products (each variant has its own)
                trackInventoryField?.classList.toggle('hidden', isVariable);
                // Hide stock fields for variable products OR when track_inventory is false
                stockFields?.classList.toggle('hidden', isVariable || !trackInventory);
            }

            typeSelect.addEventListener('change', function () {
                const isVar = typeSelect.value === 'variable';
                variantsTabBtn.classList.toggle('hidden', !isVar);
                generalAttrsWrap.classList.toggle('hidden', !isVar);
                if (!isVar && !document.getElementById('tab-panel-variants').classList.contains('hidden')) {
                    switchProductTab('general');
                }
                updateStockFieldsVisibility();
            });

            trackInventoryCheckbox?.addEventListener('change', updateStockFieldsVisibility);

            // Initial visibility
            updateStockFieldsVisibility();

            function slugify(str) {
                return (str || '').toString().toUpperCase().replace(/[^A-Z0-9]+/g, '-').replace(/^-|-$/g, '');
            }

            window.generateVariantsFromSelected = function () {
                const checked = Array.from(document.querySelectorAll('.attr-val-checkbox:checked'));
                if (checked.length === 0) {
                    alert('Please add at least one Attribute and value (like Color or Size) in the General tab first.');
                    return false;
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

                const emptyRow = document.getElementById('variants-empty-row');
                if (emptyRow) emptyRow.remove();
                if (bulkBar) bulkBar.classList.remove('hidden');

                const baseSku = slugify(document.getElementById('product-sku').value || document.getElementById('product-name').value || 'TSB');
                const regPrice = document.getElementById('base-regular-price').value || '0';
                const salePrice = document.getElementById('base-sale-price').value || '';
                const stock = document.getElementById('base-stock').value || '10';

                const existingKeys = new Set(
                    Array.from(variantsList.querySelectorAll('.variant-row:not(.hidden)')).map(function (el) {
                        return el.getAttribute('data-combo-key');
                    })
                );

                combos.forEach(function (combo) {
                    const sortedIds = combo.map(v => v.id).sort((a, b) => a - b);
                    const comboKey = sortedIds.join('-');
                    if (existingKeys.has(comboKey)) return;

                    const label = combo.map(v => v.name).join(' / ');
                    const sku = baseSku + '-' + combo.map(v => slugify(v.name)).join('-');
                    const idx = variantIndex++;
                    const isFirst = variantsList.querySelectorAll('.variant-row:not(.hidden)').length === 0;

                    const card = document.createElement('div');
                    card.className = 'variant-row rounded-2xl border border-border-subtle bg-surface overflow-hidden';
                    card.setAttribute('data-combo-key', comboKey);
                    card.innerHTML = `
                        <input type="hidden" name="variants[${idx}][name]" value="${label}">
                        <input type="hidden" name="variants[${idx}][attribute_value_ids]" value="${sortedIds.join(',')}">
                        <input type="hidden" name="variants[${idx}][_delete]" value="0" class="variant-delete-flag">
                        <div class="px-4 py-3 bg-canvas/40 border-b border-border-subtle/70 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="text-sm font-bold text-ink">${label}</span>
                                <span class="text-[11px] font-medium text-ink-muted">&#8377;${salePrice || regPrice} &middot; Stock: ${stock}</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <label class="tsb-switch inline-flex items-center gap-2 cursor-pointer select-none">
                                    <span class="text-xs font-semibold text-ink-muted">Published</span>
                                    <input type="checkbox" name="variants[${idx}][is_published]" value="1" checked class="var-live-checkbox">
                                    <span class="tsb-track"><span class="tsb-knob"></span></span>
                                </label>
                                <button type="button" onclick="toggleVariantCard(this)" class="text-xs font-semibold text-plum hover:underline cursor-pointer">${isFirst ? 'Collapse' : 'Expand'}</button>
                                <button type="button" onclick="removeVariantRow(this)" class="text-ink-muted hover:text-rose-700 font-bold text-base leading-none px-1 cursor-pointer" title="Remove">&times;</button>
                            </div>
                        </div>
                        <div class="variant-card-body ${isFirst ? '' : 'hidden'} p-5 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-ink-muted mb-1.5">In Stock</label>
                                    <input type="number" name="variants[${idx}][in_stock]" value="${stock}" class="var-stock-input w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-ink-muted mb-1.5">SKU</label>
                                    <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                                        <input type="text" name="variants[${idx}][sku]" value="${sku}" class="var-sku-input flex-1 border-0 bg-transparent px-3.5 py-2 text-sm font-mono text-ink focus:outline-none">
                                        <button type="button" onclick="generateSingleVariantSku(this, '${label.replace(/'/g, "\\'")}')" class="px-3 bg-canvas border-l border-border-subtle text-xs font-semibold text-ink hover:bg-plum-soft hover:text-plum cursor-pointer">Generate</button>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-1 border-t border-border-subtle/70">
                                <p class="text-xs font-bold uppercase tracking-wider text-ink-muted mb-3">Pricing</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-ink-muted mb-1.5">Regular Price</label>
                                        <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                                            <span class="px-3 py-2 bg-canvas border-r border-border-subtle text-sm font-semibold text-ink-muted">&#8377;</span>
                                            <input type="number" step="0.01" name="variants[${idx}][regular_price]" value="${regPrice}" class="var-reg-input flex-1 border-0 bg-transparent px-3 py-2 text-sm text-ink focus:outline-none">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-ink-muted mb-1.5">Sale Price</label>
                                        <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                                            <span class="px-3 py-2 bg-canvas border-r border-border-subtle text-sm font-semibold text-ink-muted">&#8377;</span>
                                            <input type="number" step="0.01" name="variants[${idx}][sale_price]" value="${salePrice}" class="var-sale-input flex-1 border-0 bg-transparent px-3 py-2 text-sm text-ink focus:outline-none">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-border-subtle/70 grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-4">
                                    <label class="block text-xs font-semibold text-ink-muted mb-2">Main Image</label>
                                    <label class="relative group w-28 h-36 rounded-xl border border-dashed border-border-subtle bg-canvas/50 hover:border-plum flex items-center justify-center overflow-hidden cursor-pointer">
                                        <img src="" alt="" class="var-img-preview hidden w-full h-full object-cover">
                                        <span class="var-img-icon text-xs font-medium text-ink-muted">+ Upload</span>
                                        <span class="absolute bottom-2 right-2 w-7 h-7 rounded-full bg-ink text-white flex items-center justify-center shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </span>
                                        <input type="file" name="variants[${idx}][image_file]" accept="image/*" class="hidden" onchange="previewVariantImg(this)">
                                    </label>
                                    <p class="text-[11px] text-ink-muted mt-1.5">Recommended: <strong>1000&times;1500 px</strong></p>
                                </div>
                                <div class="sm:col-span-8">
                                    <div class="flex items-center justify-between mb-2">
                                        <label class="block text-xs font-semibold text-ink-muted">Gallery Images</label>
                                        <span class="text-[11px] text-ink-muted">Recommended: <strong>1000&times;1500 px</strong> (Max 5 MB)</span>
                                    </div>
                                    <div class="rounded-xl border border-dashed border-border-subtle bg-canvas/30 p-3 min-h-[144px] flex flex-wrap items-start gap-2.5">
                                        <label class="w-20 h-24 rounded-lg border border-border-subtle bg-canvas/70 hover:border-plum flex flex-col items-center justify-center text-ink-muted cursor-pointer shrink-0">
                                            <span class="text-base font-semibold leading-none">+</span>
                                            <span class="text-[11px] font-medium mt-1">Upload</span>
                                            <input type="file" name="variants[${idx}][gallery_files][]" accept="image/*" multiple class="hidden" onchange="previewVariantGallery(this)">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    variantsList.appendChild(card);
                    existingKeys.add(comboKey);
                });

                return true;
            };

            if (generateBtn) {
                generateBtn.addEventListener('click', window.generateVariantsFromSelected);
            }
        })();

        function generateAndOpenVariantsTab() {
            if (window.generateVariantsFromSelected()) {
                switchProductTab('variants');
            }
        }

        function toggleVariantCard(btn) {
            const card = btn.closest('.variant-row');
            const body = card.querySelector('.variant-card-body');
            const isHidden = body.classList.toggle('hidden');
            btn.textContent = isHidden ? 'Expand' : 'Collapse';
        }

        function generateSingleVariantSku(btn, varName) {
            const card = btn.closest('.variant-row');
            const input = card.querySelector('.var-sku-input');
            const clean = (str) => (str || '').toString().toUpperCase().replace(/[^A-Z0-9]+/g, '-').replace(/^-|-$/g, '');
            const base = clean(document.getElementById('product-sku').value || document.getElementById('product-name').value || 'TSB');
            input.value = base + '-' + clean(varName);
        }

        function applyBulkVariants() {
            const reg = document.getElementById('bulk-reg-price').value;
            const sale = document.getElementById('bulk-sale-price').value;
            const stock = document.getElementById('bulk-stock').value;
            document.querySelectorAll('#variants-list .variant-row:not(.hidden)').forEach(card => {
                if (reg !== '') card.querySelector('.var-reg-input').value = reg;
                if (sale !== '') card.querySelector('.var-sale-input').value = sale;
                if (stock !== '') card.querySelector('.var-stock-input').value = stock;
            });
        }

        function toggleAllVariantsLive(checked) {
            document.querySelectorAll('#variants-list .variant-row:not(.hidden) .var-live-checkbox').forEach(cb => {
                cb.checked = checked;
            });
        }

        function removeVariantRow(btn) {
            const card = btn.closest('.variant-row');
            const delFlag = card.querySelector('.variant-delete-flag');
            if (delFlag) delFlag.value = '1';
            card.classList.add('hidden');
        }

        function previewVariantImg(input) {
            if (!input.files || !input.files[0]) return;
            const label = input.closest('label');
            const img = label.querySelector('.var-img-preview');
            const icon = label.querySelector('.var-img-icon');
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
            if (icon) icon.classList.add('hidden');
        }

        function previewVariantGallery(input) {
            if (!input.files || !input.files.length) return;
            const uploadLabel = input.closest('label');
            const box = uploadLabel.parentElement;
            Array.from(input.files).forEach(file => {
                const wrap = document.createElement('div');
                wrap.className = 'w-20 h-24 rounded-lg overflow-hidden border border-plum/40 bg-white shrink-0';
                wrap.innerHTML = `<img src="${URL.createObjectURL(file)}" alt="" class="w-full h-full object-cover">`;
                box.insertBefore(wrap, uploadLabel);
            });
        }

        function previewMainProductImg(input) {
            if (!input.files || !input.files[0]) return;
            const img = document.getElementById('main-image-preview');
            const ph = document.getElementById('main-image-placeholder');
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
            if (ph) ph.classList.add('hidden');
        }

        function previewGalleryImgs(input) {
            if (!input.files || !input.files.length) return;
            const strip = document.getElementById('gallery-preview-strip');
            const note = document.getElementById('gallery-empty-note');
            if (note) note.remove();
            Array.from(input.files).forEach(file => {
                const wrap = document.createElement('div');
                wrap.className = 'w-16 h-20 rounded-lg overflow-hidden border border-plum/40 bg-canvas';
                wrap.innerHTML = `<img src="${URL.createObjectURL(file)}" alt="" class="w-full h-full object-cover">`;
                strip.appendChild(wrap);
            });
        }

        function filterProductCats(query) {
            const q = (query || '').trim().toLowerCase();
            document.querySelectorAll('#product-cats-list .product-cat-item').forEach(item => {
                const name = item.getAttribute('data-name') || '';
                item.classList.toggle('hidden', q && !name.includes(q));
            });
        }

        function updateCatCount() {
            const count = document.querySelectorAll('#product-cats-list .product-cat-cb:checked').length;
            document.getElementById('cat-selected-badge').textContent = count;
        }

        (function initProductSeoKeywords() {
            const box = document.getElementById('prod-keywords-box');
            const hidden = document.getElementById('prod-keywords-hidden');
            if (!box || !hidden) return;
            const entry = box.querySelector('input.kw-entry');
            let tags = (hidden.value || '').split(',').map(s => s.trim()).filter(Boolean);

            const sync = () => { hidden.value = tags.join(', '); };
            const render = () => {
                box.querySelectorAll('.kw-chip').forEach(c => c.remove());
                tags.forEach((tag, idx) => {
                    const chip = document.createElement('span');
                    chip.className = 'kw-chip inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-canvas border border-border-subtle text-xs font-medium text-ink';
                    chip.innerHTML = `<button type="button" class="text-ink-muted hover:text-red-600 font-bold leading-none cursor-pointer" aria-label="Remove">&times;</button><span></span>`;
                    chip.querySelector('span').textContent = tag;
                    chip.querySelector('button').addEventListener('click', (e) => {
                        e.stopPropagation();
                        tags.splice(idx, 1);
                        render();
                        sync();
                    });
                    box.insertBefore(chip, entry);
                });
                sync();
            };

            const addFromText = (raw) => {
                raw.split(',').map(s => s.trim()).filter(Boolean).forEach(part => {
                    if (!tags.includes(part)) tags.push(part);
                });
                entry.value = '';
                render();
            };

            entry.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    if (entry.value.trim()) addFromText(entry.value);
                } else if (e.key === 'Backspace' && !entry.value && tags.length) {
                    tags.pop();
                    render();
                }
            });
            entry.addEventListener('input', () => {
                if (entry.value.includes(',')) addFromText(entry.value);
            });
            entry.addEventListener('blur', () => {
                if (entry.value.trim()) addFromText(entry.value);
            });

            render();
        })();
    </script>
@endsection
