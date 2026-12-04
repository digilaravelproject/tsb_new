@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-3">
        <a href="{{ url('/lgbtq') }}" target="_blank" class="text-xs font-medium text-plum hover:underline">View Live /lgbtq &nearr;</a>
        <a href="{{ route('admin.banners.index') }}" class="px-3.5 py-2 rounded-lg border border-border-subtle text-xs font-medium text-ink hover:bg-canvas">
            Manage Hero Sliders
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Collections List --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-ink">LGBTQ+ Product Collections</h2>
                        <p class="text-xs text-ink-muted">Each section on `/lgbtq` (Featured Products, Wigs, Shoes, etc.) is controlled here.</p>
                    </div>
                    <span class="text-xs text-ink-muted">{{ $collections->count() }} collections</span>
                </div>

                <div class="divide-y divide-border-subtle">
                    @forelse ($collections as $collection)
                        <div class="py-4 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($collection->banner)
                                    <img src="{{ asset($collection->banner) }}" alt="{{ $collection->title }}" class="w-12 h-14 rounded-lg object-cover border border-border-subtle shrink-0">
                                @else
                                    <div class="w-12 h-14 rounded-lg bg-plum-soft text-plum flex items-center justify-center text-xs font-semibold shrink-0">Grid</div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-semibold text-ink truncate">{{ $collection->title }}</p>
                                    <p class="text-xs text-ink-muted">
                                        {{ $collection->products_count }} products &middot;
                                        Order: {{ $collection->sort_order }} &middot;
                                        Banner: {{ $collection->banner ? ucfirst($collection->banner_position ?? 'left') : 'None (Full Grid)' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $collection->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-canvas text-ink-muted' }}">
                                    {{ $collection->is_active ? 'Active' : 'Hidden' }}
                                </span>
                                <button type="button"
                                        onclick="openEditCollection({{ $collection->id }}, @js($collection->title), @js($collection->banner_position ?? 'left'), {{ $collection->sort_order }}, {{ $collection->is_active ? 'true' : 'false' }}, @js($collection->product_ids ?? []))"
                                        class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-medium text-ink hover:bg-canvas cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.lgbtq.collections.destroy', $collection->id) }}" method="POST" onsubmit="return confirm('Delete this collection?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-medium text-rose-700 hover:bg-rose-50 cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-xs text-ink-muted text-center">No LGBTQ+ collections configured yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Promo Banners List --}}
            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-ink">LGBTQ+ Promo Banners</h2>
                <div class="divide-y divide-border-subtle">
                    @forelse ($promoBanners as $banner)
                        <div class="py-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-medium text-ink">{{ $banner->title }}</p>
                                <p class="text-xs text-ink-muted">{{ count($banner->images ?? []) }} image(s) &middot; {{ $banner->type }}-column layout &middot; Order: {{ $banner->sort_order }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs px-2.5 py-0.5 rounded-full {{ $banner->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-canvas text-ink-muted' }}">
                                    {{ $banner->is_active ? 'Active' : 'Hidden' }}
                                </span>
                                <form action="{{ route('admin.lgbtq.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete promo banner?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-xs text-ink-muted text-center">No promo banners added yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Sidebar: Create Collection & Promo Banner --}}
        <div class="space-y-6">
            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-ink">Add LGBTQ+ Collection</h2>
                <form action="{{ route('admin.lgbtq.collections.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Section Title</label>
                        <input type="text" name="title" placeholder="e.g. Pride Heels &amp; Boots" required class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Banner Position</label>
                            <select name="banner_position" class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm">
                                <option value="left">Left</option>
                                <option value="right">Right</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                            <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Side Banner (optional)</label>
                        <input type="file" name="banner_file" accept="image/*" class="w-full text-xs text-ink-muted">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Select Products</label>
                        <select name="product_ids[]" multiple size="5" class="w-full rounded-xl border border-border-subtle px-2 py-1.5 text-xs">
                            @foreach ($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-border-subtle text-plum">
                        <span>Active on /lgbtq</span>
                    </label>
                    <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 cursor-pointer">
                        Create Collection
                    </button>
                </form>
            </div>

            <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-ink">Add Promo Banner Row</h2>
                <form action="{{ route('admin.lgbtq.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Title</label>
                        <input type="text" name="title" required class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Columns</label>
                            <select name="type" class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm">
                                <option value="1">1 Banner</option>
                                <option value="2">2 Columns</option>
                                <option value="3" selected>3 Columns</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                            <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Banner Images (up to 3)</label>
                        <input type="file" name="image_files[]" accept="image/*" multiple class="w-full text-xs text-ink-muted">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 cursor-pointer">
                        Create Promo Banner
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Collection Modal --}}
    <div id="edit-col-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-lg p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-ink">Edit LGBTQ+ Collection</h3>
                <button type="button" onclick="document.getElementById('edit-col-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink cursor-pointer">&times;</button>
            </div>
            <form id="edit-col-form" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Title</label>
                    <input id="edit-col-title" type="text" name="title" required class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Banner Position</label>
                        <select id="edit-col-pos" name="banner_position" class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm">
                            <option value="left">Left</option>
                            <option value="right">Right</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                        <input id="edit-col-sort" type="number" name="sort_order" class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Replace Side Banner (optional)</label>
                    <input type="file" name="banner_file" accept="image/*" class="w-full text-xs text-ink-muted">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Products in Collection</label>
                    <select id="edit-col-products" name="product_ids[]" multiple size="6" class="w-full rounded-xl border border-border-subtle px-2 py-1.5 text-xs">
                        @foreach ($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                    <input id="edit-col-active" type="checkbox" name="is_active" value="1" class="rounded border-border-subtle text-plum">
                    <span>Active on /lgbtq</span>
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('edit-col-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-medium text-ink-muted cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-plum text-white text-xs font-medium cursor-pointer">Save Collection</button>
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
