@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.offers.index') }}" class="px-3.5 py-1.5 rounded-lg border border-border-subtle bg-white text-xs font-semibold text-ink hover:bg-canvas">
        &larr; Back
    </a>
@endsection

@section('content')
    @php
        $isEdit = $offer->exists;
        $discountType = old('discount_type', $offer->discount_type ?? 'percent');
        $paymentMode = old('payment_mode', $offer->payment_mode ?? 'all');
        $selProds = collect(old('product_ids', $selectedProductIds ?? []))->map(fn ($id) => (int) $id)->all();
    @endphp

    <style>
        .tsb-switch input { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
        .tsb-track { position: relative; display: inline-flex; align-items: center; width: 38px; height: 20px; border-radius: 9999px; background-color: #CBD5E1; transition: background-color 0.18s ease; flex-shrink: 0; }
        .tsb-knob { position: absolute; top: 2px; left: 2px; width: 16px; height: 16px; border-radius: 9999px; background-color: #FFFFFF; box-shadow: 0 1px 2px rgba(15,23,42,0.2); transition: transform 0.18s ease; }
        .tsb-switch input:checked + .tsb-track { background-color: #4A1D33; }
        .tsb-switch input:checked + .tsb-track .tsb-knob { transform: translateX(18px); }
    </style>

    <form action="{{ $isEdit ? route('admin.offers.update', $offer->id) : route('admin.offers.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Column (6/12): General Information --}}
            <div class="lg:col-span-6 bg-surface border border-border-subtle rounded-2xl p-6 space-y-5">
                <h2 class="text-sm font-bold text-ink border-b border-border-subtle pb-3">General Information</h2>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted sm:pt-2">Banner</label>
                    <div class="sm:col-span-8">
                        <div onclick="document.getElementById('offer-banner-input').click()"
                             class="relative group w-40 aspect-[450/616] rounded-xl border border-dashed border-border-subtle bg-canvas/50 hover:border-plum flex items-center justify-center overflow-hidden cursor-pointer">
                            <img id="offer-banner-preview" src="{{ $offer->banner_image ? asset($offer->banner_image) : '' }}" alt=""
                                 class="{{ $offer->banner_image ? '' : 'hidden' }} w-full h-full object-cover">
                            <div id="offer-banner-placeholder" class="{{ $offer->banner_image ? 'hidden' : '' }} text-center p-3 text-ink-muted">
                                <span class="text-lg font-semibold text-ink-muted/60">450&times;616</span>
                            </div>
                            <span class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-plum text-white shadow-sm flex items-center justify-center group-hover:scale-105 transition-transform">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            </span>
                        </div>
                        <input id="offer-banner-input" type="file" name="banner_file" accept="image/*" class="hidden" onchange="previewOfferBanner(this)">
                        <p class="text-[11px] text-ink-muted mt-1.5">Supported Files: <strong>.png, .jpg, .jpeg, .webp</strong>. Recommended: <strong>450&times;616 px</strong></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Offer Name <span class="text-red-500">*</span></label>
                    <div class="sm:col-span-8">
                        <input type="text" name="name" value="{{ old('name', $offer->name) }}" required placeholder="e.g. Valentine Flash Sale"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Discount Type <span class="text-red-500">*</span></label>
                    <div class="sm:col-span-8">
                        <div id="offer-type-picker" class="relative">
                            <input type="hidden" id="offer-discount-type" name="discount_type" value="{{ $discountType }}">
                            <button type="button" onclick="toggleOfferDiscountMenu()"
                                    class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-left text-ink flex items-center justify-between hover:border-plum focus:border-plum focus:outline-none cursor-pointer">
                                <span id="offer-type-label">{{ $discountType === 'percent' ? 'Percentage (%)' : 'Fixed Amount (INR)' }}</span>
                                <svg class="w-4 h-4 text-ink-muted shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="dt-menu hidden absolute left-0 right-0 z-30 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-lg overflow-hidden divide-y divide-slate-100">
                                <button type="button" onclick="selectOfferDiscountType('percent', 'Percentage (%)')"
                                        class="dt-opt w-full px-3.5 py-2.5 text-left text-xs font-medium flex items-center justify-between hover:bg-canvas cursor-pointer {{ $discountType === 'percent' ? 'bg-plum-soft text-plum font-semibold' : 'text-ink' }}" data-val="percent">
                                    <span>Percentage (%)</span>
                                    <span class="dt-check {{ $discountType === 'percent' ? '' : 'hidden' }} text-plum font-bold">&check;</span>
                                </button>
                                <button type="button" onclick="selectOfferDiscountType('fixed', 'Fixed Amount (INR)')"
                                        class="dt-opt w-full px-3.5 py-2.5 text-left text-xs font-medium flex items-center justify-between hover:bg-canvas cursor-pointer {{ $discountType === 'fixed' ? 'bg-plum-soft text-plum font-semibold' : 'text-ink' }}" data-val="fixed">
                                    <span>Fixed Amount (INR)</span>
                                    <span class="dt-check {{ $discountType === 'fixed' ? '' : 'hidden' }} text-plum font-bold">&check;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Amount <span class="text-red-500">*</span></label>
                    <div class="sm:col-span-8">
                        <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                            <input type="number" min="0" step="0.01" name="amount" value="{{ old('amount', $offer->amount) }}" required placeholder="20"
                                   class="flex-1 border-0 bg-transparent px-3.5 py-2 text-sm text-ink focus:outline-none">
                            <span id="offer-unit-badge" class="px-3.5 py-2 bg-canvas border-l border-border-subtle text-xs font-semibold text-ink-muted">
                                {{ $discountType === 'percent' ? '%' : 'INR' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Starts From</label>
                    <div class="sm:col-span-8">
                        <input type="datetime-local" name="starts_at"
                               value="{{ old('starts_at', $offer->starts_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Ends At</label>
                    <div class="sm:col-span-8">
                        <input type="datetime-local" name="ends_at"
                               value="{{ old('ends_at', $offer->ends_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-border-subtle">
                    <label class="tsb-switch flex items-center justify-between rounded-xl border border-border-subtle px-3.5 py-2.5 cursor-pointer select-none">
                        <span class="text-xs font-semibold text-ink">Show Banner</span>
                        <input type="checkbox" name="show_banner" value="1" @checked(old('show_banner', $offer->show_banner ?? true))>
                        <span class="tsb-track"><span class="tsb-knob"></span></span>
                    </label>
                    <label class="tsb-switch flex items-center justify-between rounded-xl border border-border-subtle px-3.5 py-2.5 cursor-pointer select-none">
                        <span class="text-xs font-semibold text-ink">Show Countdown</span>
                        <input type="checkbox" name="show_countdown" value="1" @checked(old('show_countdown', $offer->show_countdown ?? false))>
                        <span class="tsb-track"><span class="tsb-knob"></span></span>
                    </label>
                    <label class="tsb-switch flex items-center justify-between rounded-xl border border-border-subtle px-3.5 py-2.5 cursor-pointer select-none">
                        <span class="text-xs font-semibold text-ink">Active</span>
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $offer->is_active ?? true))>
                        <span class="tsb-track"><span class="tsb-knob"></span></span>
                    </label>
                </div>
            </div>

            {{-- Right Column (6/12): Products --}}
            <div class="lg:col-span-6 bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                    <h2 class="text-sm font-bold text-ink">Products (<span id="offer-prod-count">{{ count($selProds) }}</span>)</h2>
                    <button type="button" onclick="document.getElementById('offer-prod-modal').classList.remove('hidden')"
                            class="px-3.5 py-1.5 rounded-lg bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer">
                        + Add Products
                    </button>
                </div>

                <div class="rounded-xl bg-sky-50 border border-sky-200 px-4 py-3 text-xs text-sky-900 leading-relaxed">
                    If a product has both a sale price and is part of an offer, the discount from the offer will still be applied on top of the sale price. If the product is already part of a previous offer, it will automatically be replaced by the new offer.
                </div>

                <div id="offer-selected-list" class="divide-y divide-border-subtle border border-border-subtle rounded-xl max-h-96 overflow-y-auto"></div>
            </div>
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3 px-4 transition-colors cursor-pointer">
            {{ $isEdit ? 'Save Offer Changes' : 'Create Offer' }}
        </button>

        {{-- Product Picker Modal --}}
        <div id="offer-prod-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
            <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-xl p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                    <h3 class="text-sm font-bold text-ink">Select Products for Offer</h3>
                    <button type="button" onclick="document.getElementById('offer-prod-modal').classList.add('hidden')" class="text-xl text-ink-muted hover:text-ink cursor-pointer">&times;</button>
                </div>
                <input type="text" placeholder="Search product name or SKU..." oninput="filterOfferModalProds(this.value)"
                       class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink focus:border-plum focus:outline-none">
                <div id="offer-modal-prod-list" class="max-h-80 overflow-y-auto divide-y divide-border-subtle border border-border-subtle rounded-xl">
                    @foreach ($products as $prod)
                        @php $catLabel = $prod->categories->pluck('name')->take(2)->implode(', '); @endphp
                        <label class="offer-modal-item flex items-center justify-between gap-3 px-3.5 py-2.5 hover:bg-canvas/50 cursor-pointer"
                               data-search="{{ strtolower($prod->name . ' ' . $prod->sku . ' ' . $catLabel) }}">
                            <span class="flex items-center gap-3 min-w-0">
                                <input type="checkbox" name="product_ids[]" value="{{ $prod->id }}"
                                       data-name="{{ $prod->name }}"
                                       data-sku="{{ $prod->sku }}"
                                       data-price="{{ number_format((float) ($prod->sale_price ?: $prod->regular_price), 0) }}"
                                       data-image="{{ $prod->mainImage() ?? '' }}"
                                       @checked(in_array($prod->id, $selProds, true))
                                       onchange="syncOfferSelectedProducts()"
                                       class="offer-prod-cb rounded border-border-subtle text-plum shrink-0">
                                <span class="w-9 h-11 rounded-lg bg-canvas border border-border-subtle overflow-hidden shrink-0">
                                    @if ($prod->mainImage())
                                        <img src="{{ $prod->mainImage() }}" alt="" class="w-full h-full object-cover">
                                    @endif
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold text-ink truncate">{{ $prod->name }}</span>
                                    <span class="block text-[11px] text-ink-muted truncate">
                                        &#8377;{{ number_format((float) ($prod->sale_price ?: $prod->regular_price), 0) }}
                                        @if ($catLabel) &middot; {{ $catLabel }} @endif
                                    </span>
                                </span>
                            </span>
                            <span class="text-[11px] font-mono text-ink-muted shrink-0">{{ $prod->sku ?: '—' }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="document.getElementById('offer-prod-modal').classList.add('hidden')"
                            class="px-5 py-2 rounded-xl bg-plum text-white text-xs font-semibold cursor-pointer">Done</button>
                </div>
            </div>
        </div>
    </form>

    <script>
        function previewOfferBanner(input) {
            if (!input.files || !input.files[0]) return;
            const img = document.getElementById('offer-banner-preview');
            const ph = document.getElementById('offer-banner-placeholder');
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
            if (ph) ph.classList.add('hidden');
        }

        function toggleOfferDiscountMenu() {
            document.querySelector('#offer-type-picker .dt-menu')?.classList.toggle('hidden');
        }

        function selectOfferDiscountType(val, label) {
            const root = document.getElementById('offer-type-picker');
            document.getElementById('offer-discount-type').value = val;
            document.getElementById('offer-type-label').textContent = label;
            document.getElementById('offer-unit-badge').textContent = val === 'percent' ? '%' : 'INR';
            root.querySelectorAll('.dt-opt').forEach(btn => {
                const active = btn.getAttribute('data-val') === val;
                btn.classList.toggle('bg-plum-soft', active);
                btn.classList.toggle('text-plum', active);
                btn.classList.toggle('font-semibold', active);
                btn.classList.toggle('text-ink', !active);
                btn.querySelector('.dt-check')?.classList.toggle('hidden', !active);
            });
            root.querySelector('.dt-menu')?.classList.add('hidden');
        }

        document.addEventListener('click', (e) => {
            const picker = document.getElementById('offer-type-picker');
            if (picker && !picker.contains(e.target)) {
                picker.querySelector('.dt-menu')?.classList.add('hidden');
            }
        });

        function filterOfferModalProds(q) {
            const query = (q || '').trim().toLowerCase();
            document.querySelectorAll('#offer-modal-prod-list .offer-modal-item').forEach(el => {
                el.classList.toggle('hidden', query && !(el.getAttribute('data-search') || '').includes(query));
            });
        }

        function syncOfferSelectedProducts() {
            const list = document.getElementById('offer-selected-list');
            const checked = Array.from(document.querySelectorAll('.offer-prod-cb:checked'));
            document.getElementById('offer-prod-count').textContent = checked.length;
            list.innerHTML = '';

            if (!checked.length) {
                list.innerHTML = '<div class="px-4 py-8 text-center text-xs text-ink-muted">No products attached yet. Click <strong>+ Add Products</strong> above.</div>';
                return;
            }

            checked.forEach(cb => {
                const imgUrl = cb.getAttribute('data-image');
                const row = document.createElement('div');
                row.className = 'px-3.5 py-2.5 flex items-center justify-between gap-3 bg-white';
                row.innerHTML = `
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-14 rounded-lg bg-canvas border border-border-subtle overflow-hidden shrink-0">
                            ${imgUrl ? `<img src="${imgUrl}" alt="" class="w-full h-full object-cover">` : ''}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-ink truncate"></p>
                            <p class="text-[11px] text-ink-muted font-mono"></p>
                        </div>
                    </div>
                    <button type="button" class="text-ink-muted hover:text-rose-700 font-bold text-base leading-none px-1.5 shrink-0 cursor-pointer" title="Remove">&times;</button>
                `;
                row.querySelector('p.font-semibold').textContent = cb.getAttribute('data-name');
                row.querySelector('p.font-mono').textContent = (cb.getAttribute('data-sku') || 'NO-SKU') + ' · ₹' + cb.getAttribute('data-price');
                row.querySelector('button').addEventListener('click', () => {
                    cb.checked = false;
                    syncOfferSelectedProducts();
                });
                list.appendChild(row);
            });
        }

        document.addEventListener('DOMContentLoaded', syncOfferSelectedProducts);
    </script>
@endsection
