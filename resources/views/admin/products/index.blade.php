@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.products.bulk_import') }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-border-subtle bg-white hover:bg-canvas text-ink text-xs font-medium px-3 py-2 transition-colors">
            Bulk Import
        </a>
        <a href="{{ route('admin.products.bulk_export') }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-border-subtle bg-white hover:bg-canvas text-ink text-xs font-medium px-3 py-2 transition-colors">
            Bulk Export
        </a>
        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-plum hover:bg-plum-dark text-white text-xs font-medium px-3.5 py-2 transition-colors">
            + Add Product
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border-subtle flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..."
                       class="w-56 rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2 text-xs text-ink placeholder:text-ink-muted focus:border-plum focus:bg-surface focus:outline-none">
                <select name="type" class="rounded-xl border border-border-subtle bg-canvas/50 px-3 py-2 text-xs text-ink">
                    <option value="">All Types</option>
                    <option value="simple" @selected(request('type') === 'simple')>Simple</option>
                    <option value="variable" @selected(request('type') === 'variable')>Variable (Variants)</option>
                </select>
                <select name="status" class="rounded-xl border border-border-subtle bg-canvas/50 px-3 py-2 text-xs text-ink">
                    <option value="">All Status</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-border-subtle text-xs font-medium text-ink hover:bg-canvas cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="text-xs text-ink-muted hover:text-ink px-2">Reset</a>
                @endif
            </form>
            <p class="text-xs text-ink-muted tabular-nums">
                Showing {{ $products->total() }} products
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Product</th>
                        <th class="px-5 py-3 font-semibold">Type</th>
                        <th class="px-5 py-3 font-semibold">Price</th>
                        <th class="px-5 py-3 font-semibold">Stock</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($products as $product)
                        <tr class="hover:bg-canvas/50 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-12 rounded-lg bg-canvas border border-border-subtle overflow-hidden shrink-0">
                                        @if ($product->mainImage())
                                            <img src="{{ $product->mainImage() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-ink truncate max-w-xs">{{ $product->name }}</p>
                                        <p class="text-[11px] text-ink-muted">
                                            {{ $product->brand->name ?? 'The Secret Boutique' }}
                                            @if ($product->sku)
                                                &middot; <span class="font-mono">{{ $product->sku }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                @if ($product->product_type === 'variable')
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium bg-plum-soft text-plum">
                                        Variable ({{ $product->productVariants->count() }})
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium bg-canvas text-ink-muted border border-border-subtle">
                                        Simple
                                    </span>
                                @endif
                                @if ($product->is_lgbtq)
                                    <span class="ml-1 inline-flex px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-800">Pride</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-medium tabular-nums">
                                &#8377;{{ number_format((float) ($product->sale_price ?? $product->regular_price ?? 0), 2) }}
                            </td>
                            <td class="px-5 py-3.5 tabular-nums text-xs">
                                {{ $product->in_stock ?? 0 }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.products.toggle_publish', $product->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" title="Click to toggle publish status" class="cursor-pointer">
                                        @if ($product->is_published)
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100">Published</span>
                                        @else
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-100 text-ink-muted hover:bg-stone-200">Draft</span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                @if (($listMode ?? null) === 'trashed')
                                    <form action="{{ route('admin.products.restore', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold text-emerald-700 hover:underline cursor-pointer">Restore</button>
                                    </form>
                                    <form action="{{ route('admin.products.force_delete', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this product? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer">Delete Forever</button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="text-xs font-medium text-plum hover:underline">Edit</a>
                                    <form action="{{ route('admin.products.duplicate', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-medium text-ink-muted hover:text-ink cursor-pointer">Duplicate</button>
                                    </form>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Move this product to trash?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer">Trash</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-xs text-ink-muted">
                                No products found. Add your first boutique piece to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
