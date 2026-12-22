@php
    $wfHeading = old('home_week_fav_heading', $settings['home_week_fav_heading'] ?? "This Week's");
    $wfAccent = old('home_week_fav_heading_accent', $settings['home_week_fav_heading_accent'] ?? 'Favourites');
    $wfMode = old('home_week_fav_source_mode', $settings['home_week_fav_source_mode'] ?? 'products');
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-6">
    <input type="hidden" name="home_week_fav_products_present" value="1">

    <div class="border-b border-border-subtle pb-4">
        <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">This Week&rsquo;s Favourites</h2>
        <p class="text-sm text-ink-muted mt-1">Customize the heading and choose curated products or a category for this carousel.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="home_week_fav_heading" class="block text-xs font-medium text-ink-muted mb-1">Heading Text</label>
            <input id="home_week_fav_heading" type="text" name="home_week_fav_heading" value="{{ $wfHeading }}" maxlength="60"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
        <div>
            <label for="home_week_fav_heading_accent" class="block text-xs font-medium text-ink-muted mb-1">Accent Text</label>
            <input id="home_week_fav_heading_accent" type="text" name="home_week_fav_heading_accent" value="{{ $wfAccent }}" maxlength="60"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
    </div>

    <div class="border-t border-border-subtle pt-5 space-y-4">
        <div class="flex flex-wrap items-center gap-4">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
                <input type="radio" name="home_week_fav_source_mode" value="products" @checked($wfMode === 'products')
                       onchange="hpToggleSourceMode('week_fav', 'products')" class="text-plum">
                <span>Selected Products (or best sellers if empty)</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
                <input type="radio" name="home_week_fav_source_mode" value="category" @checked($wfMode === 'category')
                       onchange="hpToggleSourceMode('week_fav', 'category')" class="text-plum">
                <span>Specific Category</span>
            </label>
        </div>

        <div id="hpWeekFavProductsBox" class="space-y-3 {{ $wfMode === 'products' ? '' : 'hidden' }}">
            <input type="search" placeholder="Search product by name or SKU..."
                   onfocus="hpSearchProducts(this.value, 'week_fav')"
                   oninput="hpSearchProducts(this.value, 'week_fav')"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            <div id="hpWeekFavProductResults" class="hidden rounded-lg border border-border-subtle bg-white max-h-64 overflow-y-auto divide-y divide-border-subtle shadow-lg"></div>

            <div id="hpWeekFavSelectedProducts" class="flex flex-wrap gap-2">
                @foreach($selectedWeekFavProducts as $prod)
                    <span class="hp-prod-chip inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-border-subtle bg-canvas/50 text-xs font-medium text-ink">
                        <input type="hidden" name="home_week_fav_product_ids_list[]" value="{{ $prod->id }}">
                        <span>{{ $prod->name }}</span>
                        <button type="button" onclick="this.closest('.hp-prod-chip').remove()" class="text-rose-600 hover:text-rose-800 cursor-pointer">&times;</button>
                    </span>
                @endforeach
            </div>
        </div>

        <div id="hpWeekFavCategoryBox" class="{{ $wfMode === 'category' ? '' : 'hidden' }}">
            <label class="block text-xs font-medium text-ink-muted mb-1">Choose Category</label>
            <select name="home_week_fav_category_id"
                    class="w-full sm:w-80 h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                <option value="">-- Select category --</option>
                @foreach($allRootCategories as $cat)
                    <option value="{{ $cat->id }}" @selected(($selectedWeekFavCategory?->id ?? 0) === $cat->id)>{{ $cat->name }} ({{ $cat->products_count }})</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
