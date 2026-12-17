@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] overflow-hidden">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between bg-gradient-to-r from-plum-soft/30 to-surface">
                <h2 class="font-serif text-lg font-semibold text-ink">Storefront &amp; Auth Banners</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-ink border border-gold/30 tabular-nums">
                    {{ $banners->count() }} banner(s)
                </span>
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($banners ?? [] as $banner)
                    <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-canvas/40 transition-colors">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-18 h-12 rounded-xl bg-canvas border border-border-subtle overflow-hidden shrink-0 shadow-xs">
                                @if ($banner->desktop_image)
                                    <img src="{{ asset($banner->desktop_image) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-ink truncate">{{ $banner->title ?: 'Banner #' . $banner->id }}</p>
                                <p class="text-xs text-ink-muted uppercase tracking-wider mt-0.5">
                                    {{ str_replace('_', ' ', $banner->placement) }}
                                    @if ($banner->width || $banner->height)
                                        &middot; {{ $banner->width ?: '100%' }} &times; {{ $banner->height ?: 'auto' }}
                                    @endif
                                    @if ($banner->mobile_image)
                                        &middot; + Mobile Image
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 shrink-0 flex-wrap justify-end">
                            <a href="{{ route('admin.banners.edit', $banner->id) }}"
                               class="px-3 py-1 rounded-full border border-plum/25 bg-plum-soft/70 text-[11px] font-semibold text-plum hover:bg-plum-soft cursor-pointer">
                                Edit
                            </a>
                            <form action="{{ route('admin.banners.toggle', $banner->id) }}" method="POST" class="inline-flex items-center">
                                @csrf
                                @method('PATCH')
                                <label class="tsb-switch inline-flex items-center gap-2 cursor-pointer select-none" title="Toggle active status">
                                    <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }} onchange="this.closest('form').submit()" class="tsb-raw-checkbox w-4 h-4 rounded border-border-subtle accent-[#78051F] shrink-0 cursor-pointer">
                                    <span class="tsb-track"><span class="tsb-knob"></span></span>
                                </label>
                            </form>
                            <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                @method('PUT')
                                <input type="text" name="width" value="{{ $banner->width ?: '100%' }}" placeholder="Width" title="Width (e.g. 100% or 1024px)" class="w-20 rounded-full border border-border-subtle bg-white px-2.5 py-1 text-xs text-ink focus:border-plum focus:outline-none">
                                <span class="text-xs text-ink-muted">&times;</span>
                                <input type="text" name="height" value="{{ $banner->height }}" placeholder="Auto" title="Height (e.g. 400px)" class="w-20 rounded-full border border-border-subtle bg-white px-2.5 py-1 text-xs text-ink focus:border-plum focus:outline-none">
                                <button type="submit" class="px-3 py-1 rounded-full bg-plum-soft text-plum border border-plum/15 text-xs font-semibold hover:bg-plum hover:text-white transition-colors cursor-pointer">Save</button>
                            </form>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ ($banner->is_active ?? true) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-canvas text-ink-muted border border-border-subtle' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ ($banner->is_active ?? true) ? 'bg-emerald-500' : 'bg-ink-muted/50' }}"></span>
                                {{ ($banner->is_active ?? true) ? 'Active' : 'Hidden' }}
                            </span>
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded-full border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-16 text-center">
                        <div class="max-w-xs mx-auto space-y-2.5">
                            <div class="w-11 h-11 rounded-full bg-plum-soft text-plum border border-plum/15 flex items-center justify-center mx-auto">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="font-serif text-base font-semibold text-ink">No banners configured yet</p>
                            <p class="text-xs text-ink-muted">Upload a hero slider, offer strip, or auth editorial banner on the right.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 h-fit space-y-4">
            <h2 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">Add Banner</h2>
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Placement</label>
                    <select id="banner-placement" name="placement" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink">
                        <option value="home_hero">Home Hero Slider</option>
                        <option value="home_offer">Home Offer Banner</option>
                        <option value="lgbtq_hero">LGBTQ+ Hero Banner</option>
                        <option value="auth_page">Login / Sign Up / OTP Page Banner</option>
                    </select>
                </div>

                <div id="banner-size-hint" class="rounded-xl bg-gold-soft/75 border border-gold/30 px-3.5 py-2.5 text-xs text-ink leading-relaxed">
                    <strong>Recommended Image Size (Desktop &amp; Mobile):</strong>
                    <div id="banner-size-text" class="text-ink-muted mt-1 space-y-0.5">
                        <div><strong>Desktop:</strong> 1584 &times; 800 px (Width: 100%, Height: 560–780px)</div>
                        <div><strong>Mobile:</strong> 800 &times; 1129 px (Width: 100%, Height: 500–520px)</div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Title (optional)</label>
                    <input type="text" name="title" placeholder="e.g. Auth Editorial Banner" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Width</label>
                        <input id="banner-width-input" type="text" name="width" value="100%" placeholder="e.g. 100% or 1024px" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Height</label>
                        <input id="banner-height-input" type="text" name="height" placeholder="e.g. 274px" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Desktop Image</label>
                    <input type="file" name="desktop_image_file" accept="image/*" required class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Mobile Image (optional)</label>
                    <input type="file" name="mobile_image_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer">
                    <p class="text-xs text-ink-muted mt-1">If omitted on Login/Register, Desktop image is used on mobile too.</p>
                </div>

                <label class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-canvas/40 hover:border-plum/30 px-3.5 py-2.5 cursor-pointer select-none transition-colors">
                    <span class="text-xs font-semibold text-ink">Active</span>
                    <input type="checkbox" name="is_active" value="1" checked>
                </label>

                <button type="submit" class="w-full rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 px-5 shadow-xs transition-colors cursor-pointer">
                    Upload Banner
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const select = document.getElementById('banner-placement');
            const hint = document.getElementById('banner-size-text');
            const widthInput = document.getElementById('banner-width-input');
            const heightInput = document.getElementById('banner-height-input');
            const sizes = {
                home_hero: '<div><strong>Desktop:</strong> 1584 &times; 800 px (Width: 100%, Height: 560–780px)</div><div><strong>Mobile:</strong> 800 &times; 1129 px (Width: 100%, Height: 500–520px)</div>',
                home_offer: '<div><strong>Desktop:</strong> 1024 &times; 400 px (Width: 100%, Height: 400px)</div><div><strong>Mobile:</strong> 800 &times; 274 px (Width: 100%, Height: 274px)</div>',
                lgbtq_hero: '<div><strong>Desktop:</strong> 1600 &times; 900 px (Width: 100%)</div><div><strong>Mobile:</strong> 800 &times; 1040 px (Width: 100%)</div>',
                auth_page: '<div><strong>Desktop (60% Split):</strong> 1200 &times; 1400 px (Portrait)</div><div><strong>Mobile (Full BG):</strong> 800 &times; 1200 px</div>'
            };
            const defaults = {
                home_hero: { width: '100%', height: '' },
                home_offer: { width: '100%', height: '400px' },
                lgbtq_hero: { width: '100%', height: '' },
                auth_page: { width: '100%', height: '' }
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
        })();
    </script>
@endsection
