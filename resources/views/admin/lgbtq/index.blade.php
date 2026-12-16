@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-2.5">
        <a href="{{ url('/lgbtq') }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gold/40 bg-gold-soft/70 text-xs font-semibold text-ink hover:bg-gold-soft transition-colors">
            View Live /lgbtq &nearr;
        </a>
        <a href="{{ route('admin.banners.index') }}"
           class="px-4 py-2 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors">
            Manage Hero Sliders
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {{-- Collections List --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-4">
                <div class="flex items-center justify-between gap-3 border-b border-border-subtle pb-3">
                    <div>
                        <h2 class="font-serif text-lg font-semibold text-ink">LGBTQ+ Product Collections</h2>
                        <p class="text-xs text-ink-muted mt-0.5">Each section on `/lgbtq` (Featured Products, Wigs, Shoes, etc.) is controlled here.</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-ink border border-gold/30 shrink-0 tabular-nums">
                        {{ $collections->count() }} collections
                    </span>
                </div>

                <div class="divide-y divide-border-subtle">
                    @forelse ($collections as $collection)
                        <div class="py-4 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                @if ($collection->banner)
                                    <img src="{{ asset($collection->banner) }}" alt="{{ $collection->title }}" class="w-12 h-14 rounded-xl object-cover border border-border-subtle shadow-xs shrink-0">
                                @else
                                    <div class="w-12 h-14 rounded-xl bg-plum-soft text-plum border border-plum/15 flex items-center justify-center text-xs font-semibold shrink-0">Grid</div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-ink truncate">{{ $collection->title }}</p>
                                    <p class="text-xs text-ink-muted mt-0.5">
                                        {{ $collection->products_count }} products &middot;
                                        Order: {{ $collection->sort_order }} &middot;
                                        Banner: {{ $collection->banner ? ucfirst($collection->banner_position ?? 'left') : 'None (Full Grid)' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $collection->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-canvas text-ink-muted border border-border-subtle' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $collection->is_active ? 'bg-emerald-500' : 'bg-ink-muted/50' }}"></span>
                                    {{ $collection->is_active ? 'Active' : 'Hidden' }}
                                </span>
                                <button type="button"
                                        onclick="openEditCollection({{ $collection->id }}, @js($collection->title), @js($collection->banner_position ?? 'left'), {{ $collection->sort_order }}, {{ $collection->is_active ? 'true' : 'false' }}, @js($collection->product_ids ?? []))"
                                        class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.lgbtq.collections.destroy', $collection->id) }}" method="POST" onsubmit="return confirm('Delete this collection?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3.5 py-1.5 rounded-full border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center space-y-2">
                            <div class="w-10 h-10 rounded-full bg-plum-soft text-plum border border-plum/15 flex items-center justify-center mx-auto">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </div>
                            <p class="font-serif text-base font-semibold text-ink">No LGBTQ+ collections configured yet</p>
                            <p class="text-xs text-ink-muted">Use the form on the right to curate your first Pride collection.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Promo Banners List --}}
            <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                    <h2 class="font-serif text-lg font-semibold text-ink">LGBTQ+ Promo Banners</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-ink border border-gold/30 tabular-nums">
                        {{ $promoBanners->count() }} banner(s)
                    </span>
                </div>
                <div class="divide-y divide-border-subtle">
                    @forelse ($promoBanners as $banner)
                        <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-sm text-ink">{{ $banner->title }}</p>
                                <p class="text-xs text-ink-muted mt-0.5">{{ count($banner->images ?? []) }} image(s) &middot; {{ $banner->type }}-column layout &middot; Order: {{ $banner->sort_order }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $banner->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-canvas text-ink-muted border border-border-subtle' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $banner->is_active ? 'bg-emerald-500' : 'bg-ink-muted/50' }}"></span>
                                    {{ $banner->is_active ? 'Active' : 'Hidden' }}
                                </span>
                                <form action="{{ route('admin.lgbtq.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete promo banner?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3.5 py-1.5 rounded-full border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center space-y-2">
                            <p class="font-serif text-base font-semibold text-ink">No promo banners added yet</p>
                            <p class="text-xs text-ink-muted">Add a 1, 2, or 3-column promo banner row from the sidebar.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Sidebar: Create Collection & Promo Banner --}}
        <div class="space-y-6">
            <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-4">
                <h2 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">Add LGBTQ+ Collection</h2>
                <form action="{{ route('admin.lgbtq.collections.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Section Title</label>
                        <input type="text" name="title" placeholder="e.g. Pride Heels &amp; Boots" required class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Banner Position</label>
                            <select name="banner_position" class="w-full rounded-xl border border-border-subtle bg-white px-3 py-2 text-sm text-ink">
                                <option value="left">Left</option>
                                <option value="right">Right</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                            <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-border-subtle bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Side Banner (optional)</label>
                        <input type="file" name="banner_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Select Products</label>
                        <select name="product_ids[]" multiple size="5" class="w-full rounded-xl border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none">
                            @foreach ($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-canvas/40 hover:border-plum/30 px-3.5 py-2.5 cursor-pointer select-none transition-colors">
                        <span class="text-xs font-semibold text-ink">Active on /lgbtq</span>
                        <input type="checkbox" name="is_active" value="1" checked>
                    </label>
                    <button type="submit" class="w-full rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 px-5 shadow-xs transition-colors cursor-pointer">
                        Create Collection
                    </button>
                </form>
            </div>

            <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] p-6 space-y-4">
                <h2 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">Add Promo Banner Row</h2>
                <form action="{{ route('admin.lgbtq.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Title</label>
                        <input type="text" name="title" required class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Columns</label>
                            <select name="type" class="w-full rounded-xl border border-border-subtle bg-white px-3 py-2 text-sm text-ink">
                                <option value="1">1 Banner</option>
                                <option value="2">2 Columns</option>
                                <option value="3" selected>3 Columns</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                            <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-border-subtle bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Banner Images (up to 3)</label>
                        <input type="file" name="image_files[]" accept="image/*" multiple class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer">
                    </div>
                    <button type="submit" class="w-full rounded-full bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 px-5 shadow-xs transition-colors cursor-pointer">
                        Create Promo Banner
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Collection Modal --}}
    <div id="edit-col-modal" class="hidden fixed inset-0 z-50 bg-ink/45 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl shadow-xl w-full max-w-lg p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h3 class="font-serif text-lg font-semibold text-ink">Edit LGBTQ+ Collection</h3>
                <button type="button" onclick="document.getElementById('edit-col-modal').classList.add('hidden')" class="w-8 h-8 rounded-full hover:bg-canvas text-xl text-ink-muted hover:text-ink flex items-center justify-center cursor-pointer">&times;</button>
            </div>
            <form id="edit-col-form" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Title</label>
                    <input id="edit-col-title" type="text" name="title" required class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Banner Position</label>
                        <select id="edit-col-pos" name="banner_position" class="w-full rounded-xl border border-border-subtle bg-white px-3 py-2 text-sm text-ink">
                            <option value="left">Left</option>
                            <option value="right">Right</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                        <input id="edit-col-sort" type="number" name="sort_order" class="w-full rounded-xl border border-border-subtle bg-white px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Replace Side Banner (optional)</label>
                    <input type="file" name="banner_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum hover:file:bg-plum hover:file:text-white file:transition-colors file:cursor-pointer">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Products in Collection</label>
                    <select id="edit-col-products" name="product_ids[]" multiple size="6" class="w-full rounded-xl border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none">
                        @foreach ($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-canvas/40 hover:border-plum/30 px-3.5 py-2.5 cursor-pointer select-none transition-colors">
                    <span class="text-xs font-semibold text-ink">Active on /lgbtq</span>
                    <input id="edit-col-active" type="checkbox" name="is_active" value="1">
                </label>
                <div class="flex justify-end gap-2 pt-2 border-t border-border-subtle">
                    <button type="button" onclick="document.getElementById('edit-col-modal').classList.add('hidden')" class="px-4 py-2 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink-muted hover:text-ink cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-full bg-plum hover:bg-plum-dark text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer">Save Collection</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditCollection(id, title, pos, sortOrder, active, productIds) {
            document.getElementById('edit-col-form').action = '/admin/lgbtq/collections/' + id;
            document.getElementById('edit-col-title').value = title;
            document.getElementById('edit-col-pos').value = pos || 'left';
            document.getElementById('edit-col-sort').value = sortOrder;
            document.getElementById('edit-col-active').checked = active;
            const select = document.getElementById('edit-col-products');
            const idSet = new Set((productIds || []).map(Number));
            Array.from(select.options).forEach(opt => {
                opt.selected = idSet.has(Number(opt.value));
            });
            document.getElementById('edit-col-modal').classList.remove('hidden');
        }
    </script>
@endsection
