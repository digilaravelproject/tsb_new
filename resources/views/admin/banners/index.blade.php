@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle">
                <h2 class="text-sm font-semibold text-ink">Storefront Banners &amp; Sliders</h2>
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($banners ?? [] as $banner)
                    <div class="px-5 py-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-16 h-10 rounded-lg bg-canvas border border-border-subtle overflow-hidden shrink-0">
                                @if ($banner->desktop_image)
                                    <img src="{{ asset($banner->desktop_image) }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink truncate">{{ $banner->title ?? 'Hero Slide' }}</p>
                                <p class="text-xs text-ink-muted uppercase tracking-wider">{{ $banner->placement }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-plum-soft text-plum">
                            {{ ($banner->is_active ?? true) ? 'Active' : 'Hidden' }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-xs text-ink-muted">No banners configured yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit">
            <h2 class="text-sm font-semibold text-ink mb-4">Add Banner</h2>
            <form action="{{ Route::has('admin.banners.store') ? route('admin.banners.store') : '#' }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Placement</label>
                    <select name="placement" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                        <option value="home_hero">Home Hero Slider</option>
                        <option value="home_offer">Home Offer Banner</option>
                        <option value="lgbtq_hero">LGBTQ+ Hero</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Title</label>
                    <input type="text" name="title" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Desktop Image</label>
                    <input type="file" name="desktop_image" accept="image/*" required class="w-full text-xs text-ink-muted">
                </div>
                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 transition-colors cursor-pointer">
                    Upload Banner
                </button>
            </form>
        </div>
    </div>
@endsection
