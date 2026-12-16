@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.coupons.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors">
        &larr; Back
    </a>
@endsection

@section('content')
    @php
        $isEdit = $coupon->exists;
        $catsByParent = collect($categories ?? [])->groupBy(fn ($c) => $c->parent_id ?: 0);
        $selCats = collect(old('category_ids', $selectedCategoryIds ?? []))->map(fn ($id) => (int) $id)->all();
        $selProds = collect(old('product_ids', $selectedProductIds ?? []))->map(fn ($id) => (int) $id)->all();
        $discountType = old('discount_type', $coupon->discount_type ?? 'percent');
        $paymentMode = old('payment_mode', $coupon->payment_mode ?? 'all');
    @endphp

    <form action="{{ $isEdit ? route('admin.coupons.update', $coupon->id) : route('admin.coupons.store') }}"
          method="POST" class="space-y-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Column (6/12): General Info + Usage Limit --}}
            <div class="lg:col-span-6 space-y-6">
                <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-4">
                    <h2 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">General Information</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Coupon Name</label>
                        <div class="sm:col-span-8">
                            <input type="text" name="name" value="{{ old('name', $coupon->name) }}" placeholder="e.g. Festive Flat 15% Off"
                                   class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Coupon Code <span class="text-rose-600">*</span></label>
                        <div class="sm:col-span-8">
                            <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                                <input id="coupon-code-input" type="text" name="code" value="{{ old('code', $coupon->code) }}" required
                                       placeholder="SECRET15" class="flex-1 border-0 bg-transparent px-3.5 py-2 text-sm font-mono uppercase text-ink focus:outline-none">
                                <button type="button" onclick="generateCouponCode()"
                                        class="px-4 bg-plum-soft/60 border-l border-border-subtle text-xs font-semibold text-plum hover:bg-plum hover:text-white transition-colors cursor-pointer">
                                    Generate
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Discount Type <span class="text-rose-600">*</span></label>
                        <div class="sm:col-span-8">
                            <div id="coupon-type-picker" class="relative">
                                <input type="hidden" id="coupon-discount-type" name="discount_type" value="{{ $discountType }}">
                                <button type="button" onclick="toggleDiscountMenu('coupon-type-picker')"
                                        class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-left text-ink flex items-center justify-between hover:border-plum focus:border-plum focus:outline-none cursor-pointer">
                                    <span id="coupon-type-label">{{ $discountType === 'percent' ? 'Percentage (%)' : 'Fixed Amount (INR)' }}</span>
                                    <svg class="w-4 h-4 text-ink-muted shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div class="dt-menu hidden absolute left-0 right-0 z-30 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-lg overflow-hidden divide-y divide-border-subtle/50">
                                    <button type="button" onclick="selectCouponDiscountType('percent', 'Percentage (%)')"
                                            class="dt-opt w-full px-3.5 py-2.5 text-left text-xs font-medium flex items-center justify-between hover:bg-canvas cursor-pointer {{ $discountType === 'percent' ? 'bg-plum-soft text-plum font-semibold' : 'text-ink' }}" data-val="percent">
                                        <span>Percentage (%)</span>
                                        <span class="dt-check {{ $discountType === 'percent' ? '' : 'hidden' }} text-plum font-bold">&check;</span>
                                    </button>
                                    <button type="button" onclick="selectCouponDiscountType('fixed', 'Fixed Amount (INR)')"
                                            class="dt-opt w-full px-3.5 py-2.5 text-left text-xs font-medium flex items-center justify-between hover:bg-canvas cursor-pointer {{ $discountType === 'fixed' ? 'bg-plum-soft text-plum font-semibold' : 'text-ink' }}" data-val="fixed">
                                        <span>Fixed Amount (INR)</span>
                                        <span class="dt-check {{ $discountType === 'fixed' ? '' : 'hidden' }} text-plum font-bold">&check;</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Amount <span class="text-rose-600">*</span></label>
                        <div class="sm:col-span-8">
                            <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                                <input type="number" min="0" step="0.01" name="amount" value="{{ old('amount', $coupon->amount) }}" required placeholder="15"
                                       class="flex-1 border-0 bg-transparent px-3.5 py-2 text-sm text-ink focus:outline-none">
                                <span id="coupon-unit-badge" class="px-3.5 py-2 bg-canvas border-l border-border-subtle text-xs font-semibold text-ink-muted">
                                    {{ $discountType === 'percent' ? '%' : 'INR' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Expires At</label>
                        <div class="sm:col-span-8">
                            <input type="datetime-local" name="expires_at"
                                   value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}"
                                   class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center pt-2 border-t border-border-subtle">
                        <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Status</label>
                        <div class="sm:col-span-8">
                            <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active ?? true))>
                                <span class="text-xs font-semibold text-ink">Active</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-4">
                    <h2 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">Usage Limit</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Limit Per Coupon</label>
                        <div class="sm:col-span-8">
                            <input type="number" min="1" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}" placeholder="Unlimited if blank"
                                   class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Limit Per Customer</label>
                        <div class="sm:col-span-8">
                            <input type="number" min="1" name="usage_limit_per_customer" value="{{ old('usage_limit_per_customer', $coupon->usage_limit_per_customer) }}" placeholder="Unlimited if blank"
                                   class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column (6/12): Usage Restrictions --}}
            <div class="lg:col-span-6 bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-5">
                <h2 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">Usage Restrictions</h2>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Minimum Spend</label>
                    <div class="sm:col-span-8">
                        <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                            <input type="number" min="0" step="0.01" name="minimum_spend" value="{{ old('minimum_spend', $coupon->minimum_spend) }}" placeholder="0.00"
                                   class="flex-1 border-0 bg-transparent px-3.5 py-2 text-sm text-ink focus:outline-none">
                            <span class="px-3.5 py-2 bg-canvas border-l border-border-subtle text-xs font-semibold text-ink-muted">INR</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Maximum Spend</label>
                    <div class="sm:col-span-8">
                        <div class="flex rounded-xl border border-border-subtle overflow-hidden bg-white focus-within:border-plum">
                            <input type="number" min="0" step="0.01" name="maximum_spend" value="{{ old('maximum_spend', $coupon->maximum_spend) }}" placeholder="No limit"
                                   class="flex-1 border-0 bg-transparent px-3.5 py-2 text-sm text-ink focus:outline-none">
                            <span class="px-3.5 py-2 bg-canvas border-l border-border-subtle text-xs font-semibold text-ink-muted">INR</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted sm:pt-2">Categories</label>
                    <div class="sm:col-span-8 space-y-2">
                        <input type="text" placeholder="Search Category" oninput="filterCouponCats(this.value)"
                               class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink focus:border-plum focus:outline-none">
                        <div id="coupon-cats-tree" class="max-h-60 overflow-y-auto space-y-1.5 rounded-xl border border-border-subtle bg-canvas/40 p-3">
                            @php
                                $renderCatBranch = function ($parentId, $depth) use (&$renderCatBranch, $catsByParent, $selCats) {
                                    foreach ($catsByParent->get($parentId, collect()) as $cat) {
                                        $pad = $depth * 16;
                                        $checked = in_array($cat->id, $selCats, true);
                                        echo '<label class="coupon-cat-item flex items-start gap-2.5 text-xs text-ink cursor-pointer hover:text-plum py-0.5" style="padding-left:' . $pad . 'px" data-name="' . e(strtolower($cat->name)) . '">';
                                        echo '<input type="checkbox" name="category_ids[]" value="' . $cat->id . '" ' . ($checked ? 'checked' : '') . ' class="tsb-raw-checkbox mt-0.5 w-4 h-4 rounded border-border-subtle accent-plum shrink-0">';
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

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted sm:pt-2">Select Product</label>
                    <div class="sm:col-span-8 space-y-2">
                        <div class="rounded-xl border border-border-subtle bg-canvas/30 p-3.5 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-medium text-ink-muted" id="coupon-prod-count">{{ count($selProds) }} product(s) selected</span>
                                <button type="button" onclick="document.getElementById('coupon-prod-modal').classList.remove('hidden')"
                                        class="px-3.5 py-1.5 rounded-full bg-white border border-border-subtle text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors cursor-pointer">
                                    + Add Products
                                </button>
                            </div>
                            <div id="coupon-selected-products" class="space-y-2"></div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center pt-2 border-t border-border-subtle">
                    <label class="sm:col-span-4 text-xs font-semibold text-ink-muted">Exclude Sale Items</label>
                    <div class="sm:col-span-8">
                        <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox" name="exclude_sale_items" value="1" @checked(old('exclude_sale_items', $coupon->exclude_sale_items ?? false))>
                            <span class="text-xs text-ink-muted">Do not apply coupon on already discounted items</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit"
                class="w-full rounded-full bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3.5 px-6 shadow-xs transition-colors cursor-pointer">
            {{ $isEdit ? 'Save Coupon Changes' : 'Create Coupon' }}
        </button>

        {{-- Product Picker Modal --}}
        <div id="coupon-prod-modal" class="hidden fixed inset-0 z-50 bg-ink/45 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-surface border border-border-subtle rounded-2xl shadow-xl w-full max-w-xl p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                    <h3 class="font-serif text-lg font-semibold text-ink">Select Products for Coupon</h3>
                    <button type="button" onclick="document.getElementById('coupon-prod-modal').classList.add('hidden')" class="w-8 h-8 rounded-full hover:bg-canvas text-xl text-ink-muted hover:text-ink flex items-center justify-center cursor-pointer">&times;</button>
                </div>
                <input type="text" placeholder="Search product name or SKU..." oninput="filterModalProducts(this.value)"
                       class="w-full rounded-full border border-border-subtle bg-white px-4 py-2 text-xs text-ink focus:border-plum focus:outline-none">
                <div id="coupon-modal-prod-list" class="max-h-80 overflow-y-auto divide-y divide-border-subtle border border-border-subtle rounded-xl">
                    @foreach ($products as $prod)
                        @php $catLabel = $prod->categories->pluck('name')->take(2)->implode(', '); @endphp
                        <label class="modal-prod-item flex items-center justify-between gap-3 px-3.5 py-2.5 hover:bg-canvas/50 cursor-pointer"
                               data-search="{{ strtolower($prod->name . ' ' . $prod->sku . ' ' . $catLabel) }}">
                            <span class="flex items-center gap-3 min-w-0">
                                <input type="checkbox" name="product_ids[]" value="{{ $prod->id }}"
                                       data-name="{{ $prod->name }}"
                                       data-sku="{{ $prod->sku }}"
                                       data-price="{{ number_format((float) ($prod->sale_price ?: $prod->regular_price), 0) }}"
                                       data-image="{{ $prod->mainImage() ?? '' }}"
                                       @checked(in_array($prod->id, $selProds, true))
                                       onchange="syncCouponSelectedProducts()"
                                       class="coupon-prod-cb tsb-raw-checkbox w-4 h-4 rounded border-border-subtle accent-plum shrink-0">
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
                    <button type="button" onclick="document.getElementById('coupon-prod-modal').classList.add('hidden')"
                            class="px-5 py-2 rounded-full bg-plum hover:bg-plum-dark text-white text-xs font-semibold transition-colors cursor-pointer">Done</button>
                </div>
            </div>
        </div>
    </form>

    <script>
        function generateCouponCode() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            let code = 'TSB';
            for (let i = 0; i < 6; i++) code += chars.charAt(Math.floor(Math.random() * chars.length));
            document.getElementById('coupon-code-input').value = code;
        }

        function toggleDiscountMenu(id) {
            document.querySelector('#' + id + ' .dt-menu')?.classList.toggle('hidden');
        }

        function selectCouponDiscountType(val, label) {
            const root = document.getElementById('coupon-type-picker');
            document.getElementById('coupon-discount-type').value = val;
            document.getElementById('coupon-type-label').textContent = label;
            document.getElementById('coupon-unit-badge').textContent = val === 'percent' ? '%' : 'INR';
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
            const picker = document.getElementById('coupon-type-picker');
            if (picker && !picker.contains(e.target)) {
                picker.querySelector('.dt-menu')?.classList.add('hidden');
            }
        });

        function filterCouponCats(q) {
            const query = (q || '').trim().toLowerCase();
            document.querySelectorAll('#coupon-cats-tree .coupon-cat-item').forEach(el => {
                el.classList.toggle('hidden', query && !(el.getAttribute('data-name') || '').includes(query));
            });
        }

        function filterModalProducts(q) {
            const query = (q || '').trim().toLowerCase();
            document.querySelectorAll('#coupon-modal-prod-list .modal-prod-item').forEach(el => {
                el.classList.toggle('hidden', query && !(el.getAttribute('data-search') || '').includes(query));
            });
        }

        function syncCouponSelectedProducts() {
            const wrap = document.getElementById('coupon-selected-products');
            const checked = Array.from(document.querySelectorAll('.coupon-prod-cb:checked'));
            document.getElementById('coupon-prod-count').textContent = checked.length + ' product(s) selected';
            wrap.innerHTML = '';
            checked.forEach(cb => {
                const imgUrl = cb.getAttribute('data-image');
                const row = document.createElement('div');
                row.className = 'px-3 py-2 rounded-xl border border-border-subtle bg-white flex items-center justify-between gap-3';
                row.innerHTML = `
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-12 rounded-lg bg-canvas border border-border-subtle overflow-hidden shrink-0">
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
                    syncCouponSelectedProducts();
                });
                wrap.appendChild(row);
            });
        }

        document.addEventListener('DOMContentLoaded', syncCouponSelectedProducts);
    </script>
@endsection
