<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-6">
    <div class="border-b border-border-subtle pb-4">
        <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Promotional Offer Banner</h2>
        <p class="text-sm text-ink-muted mt-1">Full-width graphic banner rendered on the home page. Height is locked to match the hero visual balance.</p>
    </div>

    @if($offerBanner)
        <form action="{{ route('admin.homepage.banners.update', $offerBanner) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs font-medium text-ink-muted mb-2">Current Desktop Banner</p>
                    <div class="rounded-lg overflow-hidden border border-border-subtle bg-canvas h-44">
                        <img src="{{ asset($offerBanner->desktop_image) }}" alt="{{ $offerBanner->title ?: 'Offer Banner' }}" class="w-full h-full object-cover" loading="lazy">
                    </div>
                </div>
                <div>
                    <p class="text-xs font-medium text-ink-muted mb-2">Current Mobile Banner</p>
                    <div class="rounded-lg overflow-hidden border border-border-subtle bg-canvas h-44">
                        <img src="{{ asset($offerBanner->mobile_image ?: $offerBanner->desktop_image) }}" alt="Mobile Offer Banner" class="w-full h-full object-cover" loading="lazy">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Banner Title (Alt Text)</label>
                    <input type="text" name="title" value="{{ $offerBanner->title }}" placeholder="Special Offer"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Target Link URL</label>
                    <input type="text" name="link" value="{{ $offerBanner->link }}" placeholder="/products"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Width (e.g. 100% or 1400px)</label>
                    <input type="text" name="width" value="{{ $offerBanner->width ?: '100%' }}"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div class="flex items-end">
                    <label class="inline-flex items-center gap-2 h-10 px-3 rounded-lg border border-border-subtle bg-canvas/40 text-xs font-medium text-ink cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked($offerBanner->is_active) class="rounded text-plum focus:ring-plum">
                        <span>Banner Active</span>
                    </label>
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Upload New Desktop Image</label>
                    <input type="file" name="desktop_image_file" accept="image/*"
                           class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Upload New Mobile Image</label>
                    <input type="file" name="mobile_image_file" accept="image/*"
                           class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-border-subtle">
                <button type="submit"
                        class="h-10 px-5 rounded-lg bg-plum hover:bg-plum/90 text-white text-sm font-semibold transition-colors cursor-pointer">
                    Save Offer Banner
                </button>
            </div>
        </form>
    @else
        <form action="{{ route('admin.homepage.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="placement" value="home_offer">
            <input type="hidden" name="is_active" value="1">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Banner Title (Alt Text)</label>
                    <input type="text" name="title" placeholder="Special Offer"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Target Link URL</label>
                    <input type="text" name="link" placeholder="/products"
                           class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Desktop Image</label>
                    <input type="file" name="desktop_image_file" accept="image/*" required
                           class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
                </div>
                <div>
                    <label class="block text-xs font-medium text-ink-muted mb-1">Mobile Image (optional)</label>
                    <input type="file" name="mobile_image_file" accept="image/*"
                           class="w-full text-xs text-ink-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-plum-soft file:text-plum file:font-semibold file:cursor-pointer">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="h-10 px-5 rounded-lg bg-plum hover:bg-plum/90 text-white text-sm font-semibold transition-colors cursor-pointer">
                    Create Offer Banner
                </button>
            </div>
        </form>
    @endif
</div>
