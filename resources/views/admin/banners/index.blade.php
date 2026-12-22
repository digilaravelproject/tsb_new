@extends('layouts.admin')

@section('content')
    <div class="mb-5 rounded-xl border border-plum/20 bg-plum-soft/30 px-4 py-3 flex flex-wrap items-center justify-between gap-2 text-xs text-ink">
        <span>Home Page Hero Slider &amp; Promotional Offer Banner can now be managed directly inside <strong>Home Page Setup</strong>.</span>
        <a href="{{ route('admin.homepage.index', ['section' => 'hero']) }}" class="font-semibold text-plum hover:underline">Open Home Page Setup &rarr;</a>
    </div>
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
                            <button type="button" id="banner-edit-btn-{{ $banner->id }}" onclick="toggleBannerEdit({{ $banner->id }})"
                                    class="px-3 py-1 rounded-full border border-plum/25 bg-plum-soft/70 text-[11px] font-semibold text-plum hover:bg-plum-soft cursor-pointer transition-colors">
                                Edit
                            </button>
                            <form action="{{ route('admin.banners.toggle', $banner->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" title="{{ $banner->is_active ? 'Disable this banner' : 'Enable this banner' }}"
                                        class="px-3 py-1 rounded-full text-[11px] font-semibold border cursor-pointer transition-colors
                                        {{ $banner->is_active ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-border-subtle bg-canvas text-ink-muted hover:bg-canvas hover:text-ink' }}">
                                    {{ $banner->is_active ? 'Disable' : 'Enable' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded-full border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>

                    {{-- Inline Edit Panel --}}
                    <div id="banner-edit-panel-{{ $banner->id }}" class="hidden border-t border-dashed border-plum/25 bg-plum-soft/10 px-6 py-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-serif text-base font-semibold text-ink">Edit: {{ $banner->title ?: ('Banner #' . $banner->id) }}</h3>
                            <button type="button" onclick="toggleBannerEdit({{ $banner->id }})" class="text-xs font-semibold text-ink-muted hover:text-ink cursor-pointer">Close &times;</button>
                        </div>
                        <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Placement <span class="text-red-500">*</span></label>
                                <select name="placement" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none" required>
                                    @foreach (\App\Models\Banner::PLACEMENTS as $key => $label)
                                        <option value="{{ $key }}" {{ $banner->placement === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Title (optional)</label>
                                <input type="text" name="title" value="{{ $banner->title }}" placeholder="e.g. Auth Editorial Banner" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Subtitle (optional)</label>
                                <textarea name="subtitle" rows="2" placeholder="Supporting text..." class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">{{ $banner->subtitle }}</textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Button Text (optional)</label>
                                <input type="text" name="button_text" value="{{ $banner->button_text }}" placeholder="Shop Now" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Link URL (optional)</label>
                                <input type="text" name="link" value="{{ $banner->link }}" placeholder="https://example.com/collection" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>

                            <!-- Width / Height inputs removed — hero ratio is locked at 2.724:1 via CSS -->
                            <div class="hidden">
                                <input type="text" name="width" value="{{ $banner->width }}">
                                <input type="text" name="height" value="{{ $banner->height }}">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Sort Order</label>
                                <input type="number" name="sort_order" value="{{ $banner->sort_order ?? 0 }}" min="0" class="w-24 rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                                <p class="text-[11px] text-ink-muted mt-1">Lower number = shown first.</p>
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
                            <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Desktop Image</label>
                                    <p class="text-[11px] font-medium text-plum mb-1.5">Recommended: {{ $sizeHint['desktop'] }}</p>
                                    <div class="mb-2">
                                        <img id="desktop-img-{{ $banner->id }}"
                                             src="{{ $banner->desktop_image ? asset($banner->desktop_image) : '' }}"
                                             alt="Desktop banner preview"
                                             style="max-height: 80px; width: auto; max-width: 100%; object-fit: contain;"
                                             class="{{ $banner->desktop_image ? '' : 'hidden' }} rounded-lg border border-border-subtle bg-gray-50">
                                    </div>
                                    <input type="file" name="desktop_image_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer" onchange="previewImage(this, 'desktop-img-{{ $banner->id }}')">
                                    <p class="text-[11px] text-ink-muted mt-1">Upload to replace; leave empty to keep current.</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Mobile Image (optional)</label>
                                    <p class="text-[11px] font-medium text-plum mb-1.5">Recommended: {{ $sizeHint['mobile'] }}</p>
                                    <div class="mb-2">
                                        <img id="mobile-img-{{ $banner->id }}"
                                             src="{{ $banner->mobile_image ? asset($banner->mobile_image) : '' }}"
                                             alt="Mobile banner preview"
                                             style="max-height: 80px; width: auto; max-width: 100%; object-fit: contain;"
                                             class="{{ $banner->mobile_image ? '' : 'hidden' }} rounded-lg border border-border-subtle bg-gray-50">
                                    </div>
                                    <input type="file" name="mobile_image_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer" onchange="previewImage(this, 'mobile-img-{{ $banner->id }}')">
                                    <p class="text-[11px] text-ink-muted mt-1">Leave empty to keep current / use desktop image.</p>
                                </div>
                            </div>

                            <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-3">
                                <label class="flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer select-none">
                                    <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }} class="w-4 h-4 rounded border-border-subtle accent-[#78051F] cursor-pointer">
                                    Active (visible on site)
                                </label>
                                <button type="submit" class="px-5 py-1.5 rounded-full bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer">Save Changes</button>
                            </div>
                        </form>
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
                        <div><strong>Desktop:</strong> 1920 × 705 px (ratio 2.724:1) — fills all widths without side crop</div>
                        <div><strong>Mobile:</strong> 800 × 1129 px (Width: 100%, Height: 500–520px)</div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Title (optional)</label>
                    <input type="text" name="title" placeholder="e.g. Auth Editorial Banner" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <!-- Width / Height inputs removed — hero ratio locked via CSS -->
                <div class="hidden">
                    <input type="text" name="width" value="100%">
                    <input type="text" name="height">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Desktop Image</label>
                    <div class="mb-2">
                        <img id="add-desktop-img" src="" alt="Desktop banner preview" style="max-height: 80px; width: auto; max-width: 100%; object-fit: contain;" class="hidden rounded-lg border border-border-subtle bg-gray-50">
                    </div>
                    <input type="file" name="desktop_image_file" accept="image/*" required onchange="previewImage(this, 'add-desktop-img')" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Mobile Image (optional)</label>
                    <div class="mb-2">
                        <img id="add-mobile-img" src="" alt="Mobile banner preview" style="max-height: 80px; width: auto; max-width: 100%; object-fit: contain;" class="hidden rounded-lg border border-border-subtle bg-gray-50">
                    </div>
                    <input type="file" name="mobile_image_file" accept="image/*" onchange="previewImage(this, 'add-mobile-img')" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer">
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
        function toggleBannerEdit(id) {
            const panel = document.getElementById('banner-edit-panel-' + id);
            if (panel) panel.classList.toggle('hidden');
        }

        (function () {
            const select = document.getElementById('banner-placement');
            const hint = document.getElementById('banner-size-text');
            const sizes = {
                home_hero: '<div><strong>Desktop:</strong> 1920 × 705 px (ratio 2.724:1) — fills all widths without side crop</div><div><strong>Mobile:</strong> 800 × 1129 px (Width: 100%, Height: 500–520px)</div>',
                home_offer: '<div><strong>Desktop:</strong> 1024 &times; 400 px (Width: 100%, Height: 400px)</div><div><strong>Mobile:</strong> 800 &times; 274 px (Width: 100%, Height: 274px)</div>',
                lgbtq_hero: '<div><strong>Desktop:</strong> 1600 &times; 900 px (Width: 100%)</div><div><strong>Mobile:</strong> 800 &times; 1040 px (Width: 100%)</div>',
                auth_page: '<div><strong>Desktop (60% Split):</strong> 1200 &times; 1400 px (Portrait)</div><div><strong>Mobile (Full BG):</strong> 800 &times; 1200 px</div>'
            };
            function syncPlacementDefaults() {
                if (!select) return;
                if (hint) {
                    hint.innerHTML = sizes[select.value] || sizes.home_hero;
                }
            }
            if (select) {
                select.addEventListener('change', syncPlacementDefaults);
                syncPlacementDefaults();
            }
        })();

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
    </script>
@endsection
