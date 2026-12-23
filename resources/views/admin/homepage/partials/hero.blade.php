<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-6">
    <div class="border-b border-border-subtle pb-4">
        <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Hero Banner Slider</h2>
        <p class="text-sm text-ink-muted mt-1">Manage desktop and mobile hero slides shown at the top of your home page. Use <code class="text-xs bg-canvas px-1.5 py-0.5 rounded">|</code> inside Heading to split solid &amp; outline lines.</p>
    </div>

    {{-- Existing Slides --}}
    <div class="space-y-4">
        @forelse($heroBanners as $hIdx => $banner)
            <form action="{{ route('admin.homepage.banners.update', $banner) }}" method="POST" enctype="multipart/form-data"
                  class="rounded-xl border border-border-subtle bg-canvas/30 p-4 space-y-4">
                @csrf
                @method('PUT')

                <div class="flex items-center justify-between border-b border-border-subtle pb-2.5">
                    <span class="text-xs font-semibold text-ink">Slide {{ $hIdx + 1 }}{{ $banner->title ? ' — ' . Str::limit($banner->title, 36) : '' }}</span>
                    <span class="text-[11px] font-medium px-2 py-0.5 rounded-full {{ $banner->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                        {{ $banner->is_active ? 'Visible' : 'Hidden' }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex gap-2 shrink-0">
                        <div class="w-32 h-20 rounded-lg overflow-hidden border border-border-subtle bg-white">
                            <img src="{{ asset($banner->desktop_image) }}" alt="{{ $banner->title ?: 'Hero slide' }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        @if($banner->mobile_image)
                            <div class="w-14 h-20 rounded-lg overflow-hidden border border-border-subtle bg-white">
                                <img src="{{ asset($banner->mobile_image) }}" alt="Mobile preview" class="w-full h-full object-cover" loading="lazy">
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-ink-muted mb-1">Heading (use | to split)</label>
                            <input type="text" name="title" value="{{ $banner->title }}" placeholder="Discover Our | New Arrivals"
                                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-muted mb-1">Link URL</label>
                            <input type="text" name="link" value="{{ $banner->link }}" placeholder="/products"
                                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-ink-muted mb-1">Subtitle</label>
                            <input type="text" name="subtitle" value="{{ $banner->subtitle }}" placeholder="Soft fabrics, easy fits and timeless details."
                                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-muted mb-1">Button Text</label>
                            <input type="text" name="button_text" value="{{ $banner->button_text }}" placeholder="Shop Now"
                                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                        <div class="flex items-end gap-3">
                            <div class="w-24">
                                <label class="block text-xs font-medium text-ink-muted mb-1">Priority</label>
                                <input type="number" name="sort_order" value="{{ $banner->sort_order }}"
                                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                            </div>
                            <label class="inline-flex items-center gap-2 h-10 px-3 rounded-lg border border-border-subtle bg-white text-xs font-medium text-ink cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" @checked($banner->is_active) class="rounded text-plum focus:ring-plum">
                                <span>Active</span>
                            </label>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-[11px] text-plum font-medium bg-plum-soft/30 px-3 py-1.5 rounded-lg border border-plum/10">
                                Recommended Sizes: <strong>Desktop (1600 x 679px — locked)</strong> | <strong>Mobile (800 x 1129px)</strong>. Keep subjects centered.
                            </p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-muted mb-1">Replace Desktop Image</label>
                            <input type="file" name="desktop_image_file" accept="image/*"
                                   class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-muted mb-1">Replace Mobile Image</label>
                            <input type="file" name="mobile_image_file" accept="image/*"
                                   class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-border-subtle">
                    <button type="submit"
                            class="h-9 px-4 rounded-lg bg-plum hover:bg-plum/90 text-white text-xs font-semibold transition-colors cursor-pointer">
                        Save Slide
                    </button>
                    <button type="button"
                            onclick="if (confirm('Delete this hero slide?')) document.getElementById('del-hero-{{ $banner->id }}').submit()"
                            class="h-9 px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors cursor-pointer">
                        Delete
                    </button>
                </div>
            </form>

            <form id="del-hero-{{ $banner->id }}" action="{{ route('admin.homepage.banners.destroy', $banner) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @empty
            <div class="rounded-xl border border-dashed border-border-subtle p-6 text-center text-sm text-ink-muted">
                No hero slides yet. Add your first slide below.
            </div>
        @endforelse
    </div>

    {{-- Add New Slide Collapsible Form --}}
    <details class="rounded-xl border border-dashed border-plum/30 bg-plum-soft/20 p-4" @if($heroBanners->isEmpty()) open @endif>
        <summary class="text-sm font-semibold text-plum cursor-pointer select-none flex items-center gap-2">
            <span>+ Add a New Hero Slide</span>
        </summary>
        <form action="{{ route('admin.homepage.banners.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="placement" value="home_hero">
            <input type="hidden" name="is_active" value="1">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Heading (use | to split)</label>
                <input type="text" name="title" placeholder="New Season | Pure Comfort"
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Link URL</label>
                <input type="text" name="link" placeholder="/products"
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-ink-muted mb-1">Subtitle</label>
                <input type="text" name="subtitle" placeholder="Everyday luxury crafted for every body."
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Button Text</label>
                <input type="text" name="button_text" placeholder="Shop Collection"
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Priority</label>
                <input type="number" name="sort_order" value="{{ $heroBanners->count() + 1 }}"
                       class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <p class="text-[11px] text-plum font-medium bg-plum-soft/30 px-3 py-1.5 rounded-lg border border-plum/10">
                    Recommended Sizes: <strong>Desktop (1600 x 679px — locked)</strong> | <strong>Mobile (800 x 1129px)</strong>.
                </p>
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Desktop Image (1600x679)</label>
                <input type="file" name="desktop_image_file" accept="image/*"
                       class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Mobile Image (800x1129)</label>
                <input type="file" name="mobile_image_file" accept="image/*"
                       class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="h-10 px-4 rounded-lg bg-plum hover:bg-plum/90 text-white text-xs font-semibold transition-colors cursor-pointer">
                Add Slide
            </button>
        </div>
        </form>
    </details>
</div>
