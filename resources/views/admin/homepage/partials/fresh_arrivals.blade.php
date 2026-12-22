@php
    $faSolid = old('home_fresh_arrivals_heading_solid', $settings['home_fresh_arrivals_heading_solid'] ?? 'Fresh');
    $faStroke = old('home_fresh_arrivals_heading_stroke', $settings['home_fresh_arrivals_heading_stroke'] ?? 'Arrivals');
    $faSub = old('home_fresh_arrivals_subtitle', $settings['home_fresh_arrivals_subtitle'] ?? 'Two columns, always moving. Add anything to your bag without leaving the page.');
    $faCtaText = old('home_fresh_arrivals_cta_text', $settings['home_fresh_arrivals_cta_text'] ?? 'View all products');
    $faCtaUrl = old('home_fresh_arrivals_cta_url', $settings['home_fresh_arrivals_cta_url'] ?? '/products');
    $faBg = trim((string) ($settings['home_fresh_arrivals_bg_image'] ?? ''));
    $faBgUrl = $faBg !== '' ? asset($faBg) : asset('assets/templates/basic/images/fresh-arrivals-bg.jpg');
    $faMode = old('home_fresh_arrivals_source_mode', $settings['home_fresh_arrivals_source_mode'] ?? 'products');
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-6">
    <input type="hidden" name="home_fresh_arrivals_products_present" value="1">

    <div class="border-b border-border-subtle pb-4">
        <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Fresh Arrivals</h2>
        <p class="text-sm text-ink-muted mt-1">Two opposite-scrolling product columns paired with a sticky editorial backdrop.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-[180px_minmax(0,1fr)] gap-4 items-start">
        <div class="space-y-2">
            <p class="text-xs font-medium text-ink-muted">Section Background</p>
            <div class="rounded-lg overflow-hidden border border-border-subtle bg-canvas h-28">
                <img src="{{ $faBgUrl }}" alt="Fresh Arrivals background" class="w-full h-full object-cover" loading="lazy">
            </div>
            <label class="block text-[11px] font-medium text-plum mb-1">Size: 1920x950 (Desktop Banner)</label>
            <input type="file" name="home_fresh_arrivals_bg_file" accept="image/*"
                   class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
            @if($faBg !== '')
                <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                    <input type="checkbox" name="home_fresh_arrivals_remove_bg" value="1" class="rounded text-rose-600">
                    <span>Reset background</span>
                </label>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Heading (Solid)</label>
                <input type="text" name="home_fresh_arrivals_heading_solid" value="{{ $faSolid }}" maxlength="60"
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Heading (Outline)</label>
                <input type="text" name="home_fresh_arrivals_heading_stroke" value="{{ $faStroke }}" maxlength="60"
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-ink-muted mb-1">Subtitle</label>
                <textarea name="home_fresh_arrivals_subtitle" rows="2" maxlength="300"
                          class="w-full rounded-lg border border-border-subtle bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">{{ $faSub }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Button Text</label>
                <input type="text" name="home_fresh_arrivals_cta_text" value="{{ $faCtaText }}" maxlength="80"
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Button Link</label>
                <input type="text" name="home_fresh_arrivals_cta_url" value="{{ $faCtaUrl }}" maxlength="255"
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm font-mono text-ink focus:border-plum focus:outline-none">
            </div>
        </div>
    </div>

    <div class="border-t border-border-subtle pt-5 space-y-4">
        <div class="flex flex-wrap items-center gap-4">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
                <input type="radio" name="home_fresh_arrivals_source_mode" value="products" @checked($faMode === 'products')
                       onchange="hpToggleSourceMode('fresh', 'products')" class="text-plum">
                <span>Selected Products (or auto-new if empty)</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
                <input type="radio" name="home_fresh_arrivals_source_mode" value="category" @checked($faMode === 'category')
                       onchange="hpToggleSourceMode('fresh', 'category')" class="text-plum">
                <span>Specific Category</span>
            </label>
        </div>

        <div id="hpFreshProductsBox" class="space-y-3 {{ $faMode === 'products' ? '' : 'hidden' }}">
            <input type="search" placeholder="Search product by name or SKU..."
                   onfocus="hpSearchProducts(this.value, 'fresh')"
                   oninput="hpSearchProducts(this.value, 'fresh')"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            <div id="hpFreshProductResults" class="hidden rounded-lg border border-border-subtle bg-white max-h-64 overflow-y-auto divide-y divide-border-subtle shadow-lg"></div>

            <div id="hpFreshSelectedProducts" class="flex flex-wrap gap-2">
                @foreach($selectedFreshProducts as $prod)
                    <span class="hp-prod-chip inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-border-subtle bg-canvas/50 text-xs font-medium text-ink">
                        <input type="hidden" name="home_fresh_arrivals_product_ids_list[]" value="{{ $prod->id }}">
                        <span>{{ $prod->name }}</span>
                        <button type="button" onclick="this.closest('.hp-prod-chip').remove()" class="text-rose-600 hover:text-rose-800 cursor-pointer">&times;</button>
                    </span>
                @endforeach
            </div>
        </div>

        <div id="hpFreshCategoryBox" class="{{ $faMode === 'category' ? '' : 'hidden' }}">
            <label class="block text-xs font-medium text-ink-muted mb-1">Choose Category</label>
            <select name="home_fresh_arrivals_category_id"
                    class="w-full sm:w-80 h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                <option value="">-- Select category --</option>
                @foreach($allRootCategories as $cat)
                    <option value="{{ $cat->id }}" @selected(($selectedFreshCategory?->id ?? 0) === $cat->id)>{{ $cat->name }} ({{ $cat->products_count }})</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<script>
window.hpToggleSourceMode = function (prefix, mode) {
    const pBox = document.getElementById('hp' + (prefix === 'fresh' ? 'Fresh' : 'WeekFav') + 'ProductsBox');
    const cBox = document.getElementById('hp' + (prefix === 'fresh' ? 'Fresh' : 'WeekFav') + 'CategoryBox');
    if (pBox) pBox.classList.toggle('hidden', mode !== 'products');
    if (cBox) cBox.classList.toggle('hidden', mode !== 'category');
};

window._hpSearchTimers = window._hpSearchTimers || {};
window.hpSearchProducts = function (query, target) {
    clearTimeout(window._hpSearchTimers[target]);
    const resId = target === 'fresh' ? 'hpFreshProductResults' : 'hpWeekFavProductResults';
    const box = document.getElementById(resId);
    if (!box) return;
    
    // If query is empty, we load latest 10 automatically on focus (triggered from html)
    const searchQuery = (query || '').trim();
    
    window._hpSearchTimers[target] = setTimeout(() => {
        fetch('{{ route('admin.settings.search-products') }}?q=' + encodeURIComponent(searchQuery))
            .then(r => r.json())
            .then(data => {
                const items = data.items || [];
                if (!items.length) {
                    box.innerHTML = '<div class="px-3 py-2 text-xs text-ink-muted">No matching products found.</div>';
                    box.classList.remove('hidden');
                    return;
                }
                box.innerHTML = items.map(p => `
                    <button type="button" onclick='hpPickProduct(${JSON.stringify(target)}, ${p.id}, ${JSON.stringify(p.name)})'
                            class="w-full text-left px-3 py-2 text-xs hover:bg-plum-soft/40 flex items-center gap-3 cursor-pointer group">
                        <div class="w-10 h-10 rounded border border-border-subtle bg-white shrink-0 overflow-hidden">
                            <img src="${p.image}" class="w-full h-full object-cover" onerror="this.src='/assets/images/default-product.png'">
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-ink truncate group-hover:text-plum transition-colors">${p.name}</div>
                            <div class="text-[10px] text-ink-muted">SKU: ${p.sku || 'N/A'}</div>
                        </div>
                    </button>
                `).join('');
                box.classList.remove('hidden');
            });
    }, searchQuery.length > 0 ? 300 : 0);
};

window.hpPickProduct = function (target, id, name) {
    const wrapId = target === 'fresh' ? 'hpFreshSelectedProducts' : 'hpWeekFavSelectedProducts';
    const inputName = target === 'fresh' ? 'home_fresh_arrivals_product_ids_list[]' : 'home_week_fav_product_ids_list[]';
    const wrap = document.getElementById(wrapId);
    if (!wrap) return;
    if (wrap.querySelector(`input[value="${id}"]`)) return;
    const chip = document.createElement('span');
    chip.className = 'hp-prod-chip inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-border-subtle bg-canvas/50 text-xs font-medium text-ink';
    chip.innerHTML = `<input type="hidden" name="${inputName}" value="${id}"><span></span><button type="button" onclick="this.closest('.hp-prod-chip').remove()" class="text-rose-600 hover:text-rose-800 cursor-pointer">&times;</button>`;
    chip.querySelector('span').textContent = name;
    wrap.appendChild(chip);
};
</script>
