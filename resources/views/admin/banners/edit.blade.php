@extends('layouts.admin')

@section('content')
<div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-6 max-w-3xl mx-auto">
    <div class="flex items-center justify-between border-b border-border-subtle pb-3">
        <h2 class="font-serif text-xl font-semibold text-ink">{{ $pageTitle }}</h2>
        <a href="{{ route('admin.banners.index') }}" class="text-xs font-medium text-plum hover:underline">
            &larr; Back to Banners
        </a>
    </div>

    <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Placement <span class="text-red-500">*</span></label>
            <select name="placement" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none" required>
                @foreach ($placements as $key => $label)
                    <option value="{{ $key }}" {{ $banner->placement === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div id="banner-size-hint" class="rounded-xl bg-gold-soft/75 border border-gold/30 px-3.5 py-2.5 text-xs text-ink leading-relaxed">
            <strong>Recommended Image Size (Desktop &amp; Mobile):</strong>
            <div id="banner-size-text" class="text-ink-muted mt-1 space-y-0.5">
                <div><strong>Desktop:</strong> 1920 × 705 px (ratio 2.724:1) — fills all widths without side crop</div>
                <div><strong>Mobile:</strong> 800 × 1129 px (Width: 100%, Height: 500–520px)</div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Title (optional)</label>
            <input type="text" name="title" value="{{ $banner->title }}" placeholder="e.g. Auth Editorial Banner" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Subtitle (optional)</label>
            <textarea name="subtitle" placeholder="Supporting text..." rows="2" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">{{ $banner->subtitle }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Button Text (optional)</label>
                <input type="text" name="button_text" value="{{ $banner->button_text }}" placeholder="Shop Now" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Link URL (optional)</label>
                <input type="text" name="link" value="{{ $banner->link }}" placeholder="https://example.com/collection" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Width</label>
                <input id="banner-width-input" type="text" name="width" value="{{ $banner->width }}" placeholder="e.g. 100% or 1024px" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Height</label>
                <input id="banner-height-input" type="text" name="height" value="{{ $banner->height }}" placeholder="e.g. 274px" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
        </div>

        @php
            $placementSizeHints = [
                'home_hero' => ['desktop' => '1920 × 705 px (2.724:1)', 'mobile' => '800 × 1129 px (portrait)'],
                'home_offer' => ['desktop' => '1024 × 400 px', 'mobile' => '800 × 274 px'],
                'lgbtq_hero' => ['desktop' => '1600 × 900 px', 'mobile' => '800 × 1040 px'],
                'auth_page' => ['desktop' => '1200 × 1400 px (portrait)', 'mobile' => '800 × 1200 px'],
                'category_promo' => ['desktop' => '1200 × 600 px', 'mobile' => '800 × 400 px'],
            ];
            $sizeHint = $placementSizeHints[$banner->placement] ?? $placementSizeHints['home_hero'];
        @endphp
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Desktop Image</label>
            <p class="text-[11px] font-medium text-plum mb-1.5">Recommended: {{ $sizeHint['desktop'] }}</p>
            <div class="mb-2">
                <img id="desktop-img"
                     src="{{ $banner->desktop_image ? asset($banner->desktop_image) : '' }}"
                     alt="Desktop banner preview"
                     style="max-height: 80px; width: auto; max-width: 100%; object-fit: contain;"
                     class="{{ $banner->desktop_image ? '' : 'hidden' }} rounded-lg border border-border-subtle bg-gray-50">
            </div>
            <input type="file" name="desktop_image_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer" onchange="previewImage(this, 'desktop-img')">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Mobile Image (optional)</label>
            <p class="text-[11px] font-medium text-plum mb-1.5">Recommended: {{ $sizeHint['mobile'] }}</p>
            <div class="mb-2">
                <img id="mobile-img"
                     src="{{ $banner->mobile_image ? asset($banner->mobile_image) : '' }}"
                     alt="Mobile banner preview"
                     style="max-height: 80px; width: auto; max-width: 100%; object-fit: contain;"
                     class="{{ $banner->mobile_image ? '' : 'hidden' }} rounded-lg border border-border-subtle bg-gray-50">
            </div>
            <input type="file" name="mobile_image_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer" onchange="previewImage(this, 'mobile-img')">
            <p class="text-xs text-ink-muted mt-1">If omitted on Login/Register, Desktop image is used on mobile too.</p>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Sort Order</label>
            <input type="number" name="sort_order" value="{{ $banner->sort_order ?? 0 }}" min="0" class="w-24 rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
            <p class="text-xs text-ink-muted mt-1">Lower number = shown first.</p>
        </div>

        <label class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-canvas/40 hover:border-plum/30 px-3.5 py-2.5 cursor-pointer select-none transition-colors">
            <span class="text-xs font-semibold text-ink">Active</span>
            <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }}>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="flex-1 rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 px-5 shadow-xs transition-colors cursor-pointer">
                Save Changes
            </button>
            <a href="{{ route('admin.banners.index') }}" class="flex-1 rounded-full border border-border-subtle bg-white text-center text-sm font-semibold text-ink py-2.5 px-5 hover:border-plum hover:text-plum transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    (function () {
        const select = document.getElementById('banner-placement');
        const hint = document.getElementById('banner-size-text');
        const widthInput = document.getElementById('banner-width-input');
        const heightInput = document.getElementById('banner-height-input');
        const sizes = {
            home_hero: '<div><strong>Desktop:</strong> 1920 × 705 px (ratio 2.724:1) — fills all widths without side crop</div><div><strong>Mobile:</strong> 800 × 1129 px (Width: 100%, Height: 500–520px)</div>',
            home_offer: '<div><strong>Desktop:</strong> 1024 &times; 400 px (Width: 100%, Height: 400px)</div><div><strong>Mobile:</strong> 800 &times; 274 px (Width: 100%, Height: 274px)</div>',
            lgbtq_hero: '<div><strong>Desktop:</strong> 1600 &times; 900 px (Width: 100%)</div><div><strong>Mobile:</strong> 800 &times; 1040 px (Width: 100%)</div>',
            auth_page: '<div><strong>Desktop (60% Split):</strong> 1200 &times; 1400 px (Portrait)</div><div><strong>Mobile (Full BG):</strong> 800 &times; 1200 px</div>',
            category_promo: '<div><strong>Desktop:</strong> 1200 &times; 600 px (Width: 100%)</div><div><strong>Mobile:</strong> 800 &times; 400 px (Width: 100%)</div>'
        };
        const defaults = {
            home_hero: { width: '100%', height: '' },
            home_offer: { width: '100%', height: '400px' },
            lgbtq_hero: { width: '100%', height: '' },
            auth_page: { width: '100%', height: '' },
            category_promo: { width: '100%', height: '' }
        };
        function syncPlacementDefaults() {
            if (!select) return;
            if (hint) {
                hint.innerHTML = sizes[select.value] || sizes.home_hero;
            }
            const def = defaults[select.value] || defaults.home_hero;
            if (widthInput) widthInput.value = def.width;
            if (heightInput) heightInput.value = def.height;
        }
        if (select) {
            select.addEventListener('change', syncPlacementDefaults);
            syncPlacementDefaults();
        }
        window.previewImage = function(input, imgId) {
            if (!input.files || !input.files[0]) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgEl = document.getElementById(imgId);
                if (imgEl) {
                    imgEl.src = e.target.result;
                    imgEl.style.opacity = '1';
                    imgEl.classList.remove('hidden');
                }
            };
            reader.readAsDataURL(input.files[0]);
        };
    })();
</script>
@endsection