@php
    $ig = $instagramConfig ?? \App\Support\HomePageSettings::instagramConfig();
    $igMode = old('home_instagram_mode', $ig['mode'] ?? 'auto');
    $igItems = $ig['items'] ?? [];
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-6">
    <input type="hidden" name="home_instagram_present" value="1">

    <div class="border-b border-border-subtle pb-4">
        <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Instagram Gallery</h2>
        <p class="text-sm text-ink-muted mt-1">Display tiles auto-filled from your published products, or switch to manual mode to upload custom images &amp; links.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="home_instagram_eyebrow" class="block text-xs font-medium text-ink-muted mb-1">Eyebrow Text</label>
            <input id="home_instagram_eyebrow" type="text" name="home_instagram_eyebrow"
                   value="{{ old('home_instagram_eyebrow', $ig['eyebrow']) }}" maxlength="120"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
        <div>
            <label for="home_instagram_title" class="block text-xs font-medium text-ink-muted mb-1">Section Title</label>
            <input id="home_instagram_title" type="text" name="home_instagram_title"
                   value="{{ old('home_instagram_title', $ig['title']) }}" maxlength="80"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
    </div>

    {{-- Mode Switch --}}
    <div class="border-t border-border-subtle pt-5 space-y-4">
        <div class="flex flex-wrap items-center gap-4">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
                <input type="radio" name="home_instagram_mode" value="auto" @checked($igMode === 'auto')
                       onchange="document.getElementById('hpIgManualBox').classList.add('hidden'); document.getElementById('hpIgAutoNote').classList.remove('hidden');" class="text-plum">
                <span>Auto Products (default)</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
                <input type="radio" name="home_instagram_mode" value="manual" @checked($igMode === 'manual')
                       onchange="document.getElementById('hpIgManualBox').classList.remove('hidden'); document.getElementById('hpIgAutoNote').classList.add('hidden');" class="text-plum">
                <span>Manual Images &amp; Links</span>
            </label>
        </div>

        <div id="hpIgAutoNote" class="rounded-lg border border-border-subtle bg-canvas/40 p-4 text-xs text-ink-muted {{ $igMode === 'auto' ? '' : 'hidden' }}">
            Automatically displays up to 6 published products that have a main image, complete with price and product link.
        </div>

        <div id="hpIgManualBox" class="space-y-3 {{ $igMode === 'manual' ? '' : 'hidden' }}">
            <div class="flex justify-end">
                <button type="button" onclick="hpAddIgTile()"
                        class="h-9 px-3 rounded-lg border border-plum/25 bg-plum-soft hover:bg-plum hover:text-white text-plum text-xs font-semibold transition-colors cursor-pointer">
                    + Add Gallery Tile
                </button>
            </div>

            <div id="hpIgRows" class="space-y-3">
                @foreach($igItems as $gIdx => $tile)
                    <div class="hp-ig-row rounded-xl border border-border-subtle bg-canvas/30 p-4 flex flex-col sm:flex-row gap-4 items-start">
                        <input type="hidden" name="home_instagram_items_list[{{ $gIdx }}][existing_image]" value="{{ $tile['image'] ?? '' }}">
                        <div class="w-24 h-24 rounded-lg overflow-hidden border border-border-subtle bg-white shrink-0">
                            <img src="{{ $tile['image_url'] }}" alt="{{ $tile['title'] ?: 'Gallery tile' }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-ink-muted mb-1">Caption / Title</label>
                                <input type="text" name="home_instagram_items_list[{{ $gIdx }}][title]" value="{{ $tile['title'] ?? '' }}" maxlength="100"
                                       class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-ink-muted mb-1">Price Label (optional)</label>
                                <input type="text" name="home_instagram_items_list[{{ $gIdx }}][price]" value="{{ $tile['price'] ?? '' }}" placeholder="₹1,299" maxlength="40"
                                       class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-ink-muted mb-1">Link URL</label>
                                <input type="text" name="home_instagram_items_list[{{ $gIdx }}][link]" value="{{ $tile['link'] ?? '/products' }}" maxlength="255"
                                       class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-xs font-mono text-ink focus:border-plum focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-ink-muted mb-1">Replace Image (600x600)</label>
                                <input type="file" name="home_instagram_items_list[{{ $gIdx }}][image_file]" accept="image/*"
                                       class="w-full text-xs text-ink-muted file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
                            </div>
                        </div>
                        <button type="button" onclick="this.closest('.hp-ig-row').remove()"
                                class="h-9 px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium cursor-pointer shrink-0">
                            Remove
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
window.hpAddIgTile = function () {
    const wrap = document.getElementById('hpIgRows');
    if (!wrap) return;
    const idx = Date.now() + Math.floor(Math.random() * 100);
    const row = document.createElement('div');
    row.className = 'hp-ig-row rounded-xl border border-border-subtle bg-canvas/30 p-4 flex flex-col sm:flex-row gap-4 items-start';
    row.innerHTML = `
        <input type="hidden" name="home_instagram_items_list[${idx}][existing_image]" value="">
        <div class="w-24 h-24 rounded-lg border border-dashed border-border-subtle bg-white shrink-0 flex items-center justify-center text-[11px] text-ink-muted">New</div>
        <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-[11px] font-medium text-ink-muted mb-1">Caption / Title</label>
                <input type="text" name="home_instagram_items_list[${idx}][title]" maxlength="100" placeholder="Lace Set"
                       class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-medium text-ink-muted mb-1">Price Label (optional)</label>
                <input type="text" name="home_instagram_items_list[${idx}][price]" maxlength="40" placeholder="₹1,299"
                       class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-medium text-ink-muted mb-1">Link URL</label>
                <input type="text" name="home_instagram_items_list[${idx}][link]" value="/products" maxlength="255"
                       class="w-full h-9 rounded-lg border border-border-subtle bg-white px-3 text-xs font-mono text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-medium text-ink-muted mb-1">Upload Image (600x600 Square)</label>
                <input type="file" name="home_instagram_items_list[${idx}][image_file]" accept="image/*"
                       class="w-full text-xs text-ink-muted file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
            </div>
        </div>
        <button type="button" onclick="this.closest('.hp-ig-row').remove()"
                class="h-9 px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium cursor-pointer shrink-0">Remove</button>
    `;
    wrap.appendChild(row);
};
</script>
