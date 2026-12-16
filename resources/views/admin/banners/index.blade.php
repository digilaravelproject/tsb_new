@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                <h2 class="text-sm font-semibold text-ink">Storefront &amp; Auth Banners</h2>
                <span class="text-xs text-ink-muted">{{ $banners->count() }} banner(s)</span>
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($banners ?? [] as $banner)
                    <div class="px-5 py-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-16 h-12 rounded-lg bg-canvas border border-border-subtle overflow-hidden shrink-0">
                                @if ($banner->desktop_image)
                                    <img src="{{ asset($banner->desktop_image) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-ink truncate">{{ $banner->title ?: 'Banner #' . $banner->id }}</p>
                                <p class="text-xs text-ink-muted uppercase tracking-wider">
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
                        <div class="flex items-center gap-3 shrink-0 flex-wrap justify-end">
                            <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                @method('PUT')
                                <input type="text" name="width" value="{{ $banner->width ?: '100%' }}" placeholder="Width" title="Width (e.g. 100% or 1024px)" class="w-20 rounded-lg border border-border-subtle px-2 py-1 text-xs text-ink">
                                <span class="text-xs text-ink-muted">&times;</span>
                                <input type="text" name="height" value="{{ $banner->height }}" placeholder="Auto" title="Height (e.g. 400px)" class="w-20 rounded-lg border border-border-subtle px-2 py-1 text-xs text-ink">
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-plum-soft text-plum text-xs font-semibold hover:bg-plum hover:text-white transition-colors cursor-pointer">Save</button>
                            </form>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ ($banner->is_active ?? true) ? 'bg-emerald-50 text-emerald-700' : 'bg-canvas text-ink-muted' }}">
                                {{ ($banner->is_active ?? true) ? 'Active' : 'Hidden' }}
                            </span>
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-xs text-ink-muted">No banners configured yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit">
            <h2 class="text-sm font-semibold text-ink mb-4">Add Banner</h2>
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Placement</label>
                    <select id="banner-placement" name="placement" class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm text-ink">
                        <option value="home_hero">Home Hero Slider</option>
                        <option value="home_offer">Home Offer Banner</option>
                        <option value="lgbtq_hero">LGBTQ+ Hero Banner</option>
                        <option value="auth_page">Login / Sign Up / OTP Page Banner</option>
                    </select>
                </div>

                <div id="banner-size-hint" class="rounded-xl bg-plum-soft border border-plum/20 px-3.5 py-2.5 text-xs text-ink">
                    <strong>Recommended Size (Exact Card Fit):</strong><br>
                    <span id="banner-size-text">Desktop: 1600 &times; 750 px &nbsp;|&nbsp; Mobile: 800 &times; 1040 px</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Title (optional)</label>
                    <input type="text" name="title" placeholder="e.g. Auth Editorial Banner" class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm text-ink">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Width</label>
                        <input id="banner-width-input" type="text" name="width" value="100%" placeholder="e.g. 100% or 1024px" class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm text-ink">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Height</label>
                        <input id="banner-height-input" type="text" name="height" placeholder="e.g. 274px" class="w-full rounded-xl border border-border-subtle px-3.5 py-2.5 text-sm text-ink">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Desktop Image</label>
                    <input type="file" name="desktop_image_file" accept="image/*" required class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Mobile Image (optional)</label>
                    <input type="file" name="mobile_image_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum">
                    <p class="text-xs text-ink-muted mt-1">If omitted on Login/Register, Desktop image is used on mobile too.</p>
                </div>

                <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-border-subtle text-plum">
                    <span>Active</span>
                </label>

                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 transition-colors cursor-pointer">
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
                home_hero: 'Desktop: 1600 × 750 px (Full-width Hero)  |  Mobile: 800 × 1040 px (Portrait)',
                home_offer: 'Desktop: 1024 × 400 px (Full-width Strip, Height: 400px)  |  Mobile: 800 × 274 px',
                lgbtq_hero: 'Desktop: 1600 × 900 px  |  Mobile: 800 × 1040 px',
                auth_page: 'Desktop (60% Left Split): 1200 × 1400 px (Portrait)  |  Mobile (Full BG): 800 × 1200 px'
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
                    hint.textContent = sizes[select.value] || sizes.home_hero;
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
