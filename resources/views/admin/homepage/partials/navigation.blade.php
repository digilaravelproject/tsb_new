@php
    $navItemsList = old('nav_menu_items_list', $navMenuItems ?? \App\Support\NavigationSettings::defaultNavItems());
    $megaColsList = old('megamenu_columns_list', $megaMenuColumns ?? \App\Support\NavigationSettings::defaultMegaMenuColumns());
    $promoData = $megaMenuPromo ?? \App\Support\NavigationSettings::megaMenuPromo();
    $navPresetItems = $navPresets ?? \App\Support\NavigationSettings::presets();
    $promoCustomPath = trim((string) ($promoData['image_path'] ?? ''));
    $promoTitleVal = old('megamenu_promo_title', $promoData['title'] ?? 'Intimate Comfort');
    $promoDescVal = old('megamenu_promo_desc', $promoData['desc'] ?? '');
    $promoCtaTextVal = old('megamenu_promo_cta_text', $promoData['cta_text'] ?? 'Shop now');
    $promoCtaUrlVal = old('megamenu_promo_cta_url', $promoData['cta_url'] ?? '/products');
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-6">
    <input type="hidden" name="nav_menu_items_present" value="1">
    <input type="hidden" name="megamenu_columns_present" value="1">

    <div class="border-b border-border-subtle pb-4">
        <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Navigation &amp; Mega Menu</h2>
        <p class="text-sm text-ink-muted mt-1">Manage top menu bar links, 4 mega-menu columns with badges, and the featured promo card.</p>
    </div>

    {{-- Top Menu Bar --}}
    <div class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-semibold text-ink">1. Top Menu Bar</h3>
                <p class="text-xs text-ink-muted">Use quick-add presets or add custom links. Mark one item with <strong>Mega</strong> to attach the dropdown.</p>
            </div>
            <button type="button" onclick="hpAddNavRow()"
                    class="h-9 px-3 rounded-lg border border-plum/25 bg-plum-soft hover:bg-plum hover:text-white text-plum text-xs font-semibold transition-colors cursor-pointer">
                + Add Menu Item
            </button>
        </div>

        <div class="rounded-lg border border-border-subtle bg-canvas/40 p-3 flex flex-wrap items-center gap-2">
            <span class="text-xs font-medium text-ink-muted">Quick add:</span>
            @foreach($navPresetItems as $preset)
                <button type="button" onclick='hpAddNavRow(@json($preset["label"]), @json($preset["url"]))'
                        class="h-7 px-2.5 rounded-lg border border-border-subtle bg-white hover:border-plum hover:text-plum text-xs font-medium text-ink transition-colors cursor-pointer">
                    + {{ $preset['label'] }}
                </button>
            @endforeach
        </div>

        <div id="hpNavRows" class="space-y-2">
            @foreach($navItemsList as $nIdx => $nItem)
                <div class="hp-nav-row rounded-lg border border-border-subtle bg-canvas/30 p-3 flex flex-wrap items-center gap-2">
                    <input type="number" min="0" max="999" name="nav_menu_items_list[{{ $nIdx }}][sort_order]"
                           value="{{ $nItem['sort_order'] ?? $nIdx }}" title="Order"
                           class="w-16 h-10 rounded-lg border border-border-subtle bg-white px-2 text-xs text-center text-ink focus:border-plum focus:outline-none">
                    <input type="text" maxlength="40" name="nav_menu_items_list[{{ $nIdx }}][label]"
                           value="{{ $nItem['label'] ?? '' }}" placeholder="Label"
                           class="flex-1 min-w-[120px] h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                    <input type="text" maxlength="255" name="nav_menu_items_list[{{ $nIdx }}][url]"
                           value="{{ $nItem['url'] ?? '/' }}" placeholder="/products"
                           class="flex-[1.4] min-w-[150px] h-10 rounded-lg border border-border-subtle bg-white px-3 text-xs font-mono text-ink focus:border-plum focus:outline-none">
                    <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer px-1">
                        <input type="hidden" name="nav_menu_items_list[{{ $nIdx }}][has_megamenu]" value="0">
                        <input type="checkbox" name="nav_menu_items_list[{{ $nIdx }}][has_megamenu]" value="1"
                               @checked(filter_var($nItem['has_megamenu'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded text-plum">
                        <span>Mega</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer px-1">
                        <input type="hidden" name="nav_menu_items_list[{{ $nIdx }}][enabled]" value="0">
                        <input type="checkbox" name="nav_menu_items_list[{{ $nIdx }}][enabled]" value="1"
                               @checked(filter_var($nItem['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="rounded text-plum">
                        <span>On</span>
                    </label>
                    <button type="button" onclick="this.closest('.hp-nav-row').remove()"
                            class="h-9 px-2.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium cursor-pointer" title="Remove">
                        Remove
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 4 Mega Menu Columns --}}
    <div class="border-t border-border-subtle pt-5 space-y-4">
        <div>
            <h3 class="text-sm font-semibold text-ink">2. Mega Menu Columns (up to 4)</h3>
            <p class="text-xs text-ink-muted">Each column can contain links with optional badges (Sale, New, Hot).</p>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
            @for($cIdx = 0; $cIdx < 4; $cIdx++)
                @php
                    $col = $megaColsList[$cIdx] ?? ['title' => '', 'enabled' => false, 'links' => []];
                    $colLinks = $col['links'] ?? [];
                @endphp
                <div class="rounded-xl border border-border-subtle bg-canvas/30 p-4 space-y-3">
                    <div class="flex items-center gap-2">
                        <input type="text" name="megamenu_columns_list[{{ $cIdx }}][title]"
                               value="{{ $col['title'] ?? '' }}" placeholder="Column {{ $cIdx + 1 }} Title"
                               class="flex-1 h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm font-medium text-ink focus:border-plum focus:outline-none">
                        <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer">
                            <input type="hidden" name="megamenu_columns_list[{{ $cIdx }}][enabled]" value="0">
                            <input type="checkbox" name="megamenu_columns_list[{{ $cIdx }}][enabled]" value="1"
                                   @checked(filter_var($col['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded text-plum">
                            <span>On</span>
                        </label>
                    </div>

                    <div id="hpMegaColLinks-{{ $cIdx }}" class="space-y-2">
                        @foreach($colLinks as $lIdx => $link)
                            <div class="hp-mega-link-row flex flex-wrap items-center gap-1.5">
                                <input type="hidden" name="megamenu_columns_list[{{ $cIdx }}][links][{{ $lIdx }}][enabled]" value="0">
                                <input type="checkbox" name="megamenu_columns_list[{{ $cIdx }}][links][{{ $lIdx }}][enabled]" value="1"
                                       @checked(filter_var($link['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN)) class="rounded text-plum shrink-0">
                                <input type="text" name="megamenu_columns_list[{{ $cIdx }}][links][{{ $lIdx }}][label]"
                                       value="{{ $link['label'] ?? '' }}" placeholder="Label"
                                       class="flex-1 min-w-[90px] h-9 rounded-lg border border-border-subtle bg-white px-2.5 text-xs text-ink focus:border-plum focus:outline-none">
                                <input type="text" name="megamenu_columns_list[{{ $cIdx }}][links][{{ $lIdx }}][url]"
                                       value="{{ $link['url'] ?? '/' }}" placeholder="/url"
                                       class="flex-1 min-w-[90px] h-9 rounded-lg border border-border-subtle bg-white px-2.5 text-xs font-mono text-ink focus:border-plum focus:outline-none">
                                <select name="megamenu_columns_list[{{ $cIdx }}][links][{{ $lIdx }}][badge]"
                                        class="h-9 rounded-lg border border-border-subtle bg-white px-2 text-xs text-ink focus:border-plum focus:outline-none">
                                    <option value="" @selected(($link['badge'] ?? '') === '')>None</option>
                                    <option value="sale" @selected(($link['badge'] ?? '') === 'sale')>Sale</option>
                                    <option value="new" @selected(($link['badge'] ?? '') === 'new')>New</option>
                                    <option value="hot" @selected(($link['badge'] ?? '') === 'hot')>Hot</option>
                                </select>
                                <button type="button" onclick="this.closest('.hp-mega-link-row').remove()"
                                        class="h-9 px-2 rounded-lg text-rose-600 hover:bg-rose-50 text-xs cursor-pointer" title="Delete">&times;</button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" onclick="hpAddMegaLink({{ $cIdx }})"
                            class="h-8 px-3 rounded-lg border border-border-subtle bg-white hover:border-plum hover:text-plum text-xs font-medium text-ink transition-colors cursor-pointer">
                        + Add Link
                    </button>
                </div>
            @endfor
        </div>
    </div>

    {{-- Promo Card --}}
    <div class="border-t border-border-subtle pt-5 space-y-4">
        <div>
            <h3 class="text-sm font-semibold text-ink">3. Mega Menu Featured Promo Card</h3>
            <p class="text-xs text-ink-muted">Shown on the right side of the expanded mega menu.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-[160px_minmax(0,1fr)] gap-4 items-start">
            <div class="space-y-2">
                <div class="rounded-lg overflow-hidden border border-border-subtle bg-canvas h-28">
                    <img src="{{ $promoData['image_url'] }}" alt="{{ $promoTitleVal }}" class="w-full h-full object-cover" loading="lazy">
                </div>
                @if($promoCustomPath !== '')
                    <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                        <input type="checkbox" name="megamenu_promo_remove_bg" value="1" class="rounded text-rose-600">
                        <span>Reset to default</span>
                    </label>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Promo Title</label>
                    <input type="text" name="megamenu_promo_title" value="{{ $promoTitleVal }}"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Upload New Image (600x380)</label>
                    <input type="file" name="megamenu_promo_file" accept="image/*"
                           class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
                    <p class="text-[10px] text-ink-muted mt-1">Recommended: 600 x 380px for optimal clarity.</p>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-ink-muted mb-1">Short Description</label>
                    <input type="text" name="megamenu_promo_desc" value="{{ $promoDescVal }}"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">CTA Text</label>
                    <input type="text" name="megamenu_promo_cta_text" value="{{ $promoCtaTextVal }}"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">CTA URL</label>
                    <input type="text" name="megamenu_promo_cta_url" value="{{ $promoCtaUrlVal }}"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
window.hpAddNavRow = function (label = '', url = '/') {
    const container = document.getElementById('hpNavRows');
    if (!container) return;
    const idx = Date.now() + Math.floor(Math.random() * 100);
    const esc = s => String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    const row = document.createElement('div');
    row.className = 'hp-nav-row rounded-lg border border-border-subtle bg-canvas/30 p-3 flex flex-wrap items-center gap-2';
    row.innerHTML = `
        <input type="number" min="0" max="999" name="nav_menu_items_list[${idx}][sort_order]" value="${container.children.length}"
               class="w-16 h-10 rounded-lg border border-border-subtle bg-white px-2 text-xs text-center text-ink focus:border-plum focus:outline-none">
        <input type="text" maxlength="40" name="nav_menu_items_list[${idx}][label]" value="${esc(label)}" placeholder="Label"
               class="flex-1 min-w-[120px] h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        <input type="text" maxlength="255" name="nav_menu_items_list[${idx}][url]" value="${esc(url)}" placeholder="/products"
               class="flex-[1.4] min-w-[150px] h-10 rounded-lg border border-border-subtle bg-white px-3 text-xs font-mono text-ink focus:border-plum focus:outline-none">
        <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer px-1">
            <input type="hidden" name="nav_menu_items_list[${idx}][has_megamenu]" value="0">
            <input type="checkbox" name="nav_menu_items_list[${idx}][has_megamenu]" value="1" class="rounded text-plum">
            <span>Mega</span>
        </label>
        <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer px-1">
            <input type="hidden" name="nav_menu_items_list[${idx}][enabled]" value="0">
            <input type="checkbox" name="nav_menu_items_list[${idx}][enabled]" value="1" checked class="rounded text-plum">
            <span>On</span>
        </label>
        <button type="button" onclick="this.closest('.hp-nav-row').remove()"
                class="h-9 px-2.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium cursor-pointer">Remove</button>
    `;
    container.appendChild(row);
};

window.hpAddMegaLink = function (colIdx) {
    const container = document.getElementById('hpMegaColLinks-' + colIdx);
    if (!container) return;
    const idx = Date.now() + Math.floor(Math.random() * 100);
    const row = document.createElement('div');
    row.className = 'hp-mega-link-row flex flex-wrap items-center gap-1.5';
    row.innerHTML = `
        <input type="hidden" name="megamenu_columns_list[${colIdx}][links][${idx}][enabled]" value="0">
        <input type="checkbox" name="megamenu_columns_list[${colIdx}][links][${idx}][enabled]" value="1" checked class="rounded text-plum shrink-0">
        <input type="text" name="megamenu_columns_list[${colIdx}][links][${idx}][label]" placeholder="Label"
               class="flex-1 min-w-[90px] h-9 rounded-lg border border-border-subtle bg-white px-2.5 text-xs text-ink focus:border-plum focus:outline-none">
        <input type="text" name="megamenu_columns_list[${colIdx}][links][${idx}][url]" value="/products" placeholder="/url"
               class="flex-1 min-w-[90px] h-9 rounded-lg border border-border-subtle bg-white px-2.5 text-xs font-mono text-ink focus:border-plum focus:outline-none">
        <select name="megamenu_columns_list[${colIdx}][links][${idx}][badge]"
                class="h-9 rounded-lg border border-border-subtle bg-white px-2 text-xs text-ink focus:border-plum focus:outline-none">
            <option value="">None</option>
            <option value="sale">Sale</option>
            <option value="new">New</option>
            <option value="hot">Hot</option>
        </select>
        <button type="button" onclick="this.closest('.hp-mega-link-row').remove()"
                class="h-9 px-2 rounded-lg text-rose-600 hover:bg-rose-50 text-xs cursor-pointer">&times;</button>
    `;
    container.appendChild(row);
};
</script>
