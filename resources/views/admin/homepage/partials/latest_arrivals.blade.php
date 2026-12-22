@php
    $laHeading = old('home_latest_heading', $settings['home_latest_heading'] ?? 'Our Latest');
    $laAccent = old('home_latest_heading_accent', $settings['home_latest_heading_accent'] ?? 'Arrivals');
    $savedMap = [];
    foreach (($homeLatestCategories ?? []) as $row) {
        if (is_array($row) && isset($row['id'])) {
            $savedMap[(int) $row['id']] = $row;
        }
    }
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-5">
    <input type="hidden" name="home_latest_categories_present" value="1">

    <div class="border-b border-border-subtle pb-4">
        <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Our Latest Arrivals</h2>
        <p class="text-sm text-ink-muted mt-1">Edit the section title and choose which category tabs appear next to New &amp; Best Sellers.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="home_latest_heading" class="block text-xs font-medium text-ink-muted mb-1">Heading Text</label>
            <input id="home_latest_heading" type="text" name="home_latest_heading" value="{{ $laHeading }}" maxlength="60"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
        <div>
            <label for="home_latest_heading_accent" class="block text-xs font-medium text-ink-muted mb-1">Italic Accent Word</label>
            <input id="home_latest_heading_accent" type="text" name="home_latest_heading_accent" value="{{ $laAccent }}" maxlength="60"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
    </div>

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-[0.05em] text-ink-muted">Category Tabs (Root Categories)</p>
            <div class="text-[11px] text-ink-muted bg-canvas px-2 py-1 rounded">Showing active categories with products</div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($allRootCategories as $idx => $cat)
                @php
                    $saved = $savedMap[$cat->id] ?? null;
                    $isChecked = $saved ? filter_var($saved['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN) : false;
                    $sortVal = $saved['sort_order'] ?? ($idx + 1);
                @endphp
                <div class="flex items-center justify-between gap-3 px-3 py-2.5 bg-white rounded-xl border border-border-subtle hover:border-plum/20 transition-all group">
                    <label class="flex items-center gap-3 flex-1 min-w-0 cursor-pointer">
                        <input type="hidden" name="home_latest_categories_items[{{ $idx }}][id]" value="{{ $cat->id }}">
                        <input type="hidden" name="home_latest_categories_items[{{ $idx }}][enabled]" value="0">
                        <input type="checkbox" name="home_latest_categories_items[{{ $idx }}][enabled]" value="1"
                               @checked($isChecked) class="rounded text-plum focus:ring-plum">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-ink truncate group-hover:text-plum transition-colors">{{ $cat->name }}</div>
                            <div class="text-[10px] text-ink-muted">{{ $cat->products_count }} Products</div>
                        </div>
                    </label>
                    <div class="flex items-center gap-1.5 shrink-0 bg-canvas/50 px-2 py-1 rounded-lg border border-border-subtle">
                        <span class="text-[10px] font-medium text-ink-muted uppercase">Order</span>
                        <input type="number" min="0" max="999" name="home_latest_categories_items[{{ $idx }}][sort_order]"
                               value="{{ $sortVal }}"
                               class="w-10 h-7 bg-transparent border-0 p-0 text-xs text-center font-bold text-ink focus:ring-0">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
