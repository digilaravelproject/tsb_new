@php
    $hasChildren = $node->children && $node->children->isNotEmpty();
    $indentPx = $depth * 24;
@endphp

<div class="cat-tree-item" data-name="{{ strtolower($node->name . ' ' . $node->slug) }}" data-depth="{{ $depth }}">
    <div class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-canvas/70 transition-colors border-b border-border-subtle"
         style="padding-left: {{ 16 + $indentPx }}px;">
        <div class="flex items-center gap-2.5 min-w-0">
            @if ($hasChildren)
                <button type="button" onclick="toggleCatNode(this)"
                        class="cat-toggle-btn w-6 h-6 rounded-md border border-border-subtle bg-surface text-xs font-bold text-ink flex items-center justify-center shrink-0 hover:bg-plum-soft hover:text-plum cursor-pointer"
                        aria-expanded="false" title="Expand / Collapse">
                    +
                </button>
            @else
                <span class="w-6 h-6 flex items-center justify-center text-ink-muted/50 shrink-0">&mdash;</span>
            @endif

            @if ($node->image)
                <img src="{{ asset($node->image) }}" alt="{{ $node->name }}" class="w-9 h-9 rounded-lg object-cover bg-canvas border border-border-subtle shrink-0">
            @else
                <div class="w-9 h-9 rounded-lg bg-plum-soft text-plum flex items-center justify-center text-xs font-semibold shrink-0">
                    {{ strtoupper(substr($node->name, 0, 2)) }}
                </div>
            @endif

            <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-semibold text-ink truncate">{{ $node->name }}</span>
                    @if ($hasChildren)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-canvas border border-border-subtle text-ink-muted">
                            {{ $node->children->count() }} sub
                        </span>
                    @endif
                    @if ($node->is_featured)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-plum-soft text-plum border border-plum/15">Featured</span>
                    @endif
                    @if ($node->feature_in_banner)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-amber-900 border border-gold/30">Banner</span>
                    @endif
                </div>
                <p class="text-xs text-ink-muted font-mono truncate">/{{ $node->slug }} &middot; {{ $node->products_count ?? 0 }} products</p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <button type="button"
                    onclick="setParentForNew({{ $node->id }})"
                    class="px-2.5 py-1 rounded-lg border border-border-subtle text-xs font-semibold text-ink-muted hover:text-ink hover:bg-canvas cursor-pointer transition-colors"
                    title="Add subcategory under {{ $node->name }}">
                + Sub
            </button>
            <button type="button"
                    onclick="openEditCategory({{ $node->id }}, @js($node->name), @js($node->slug), {{ $node->parent_id ?? 'null' }}, {{ $node->sort_order }}, {{ $node->is_featured ? 'true' : 'false' }}, {{ $node->feature_in_banner ? 'true' : 'false' }}, {{ $node->is_active ? 'true' : 'false' }}, @js($node->description ?? ''), @js($node->meta_title ?? ''), @js($node->meta_description ?? ''), @js($node->meta_keywords ?? ''), @js($node->image ? asset($node->image) : ''), @js($node->icon ? asset($node->icon) : ''), @js($node->header_banner ? asset($node->header_banner) : ''))"
                    class="px-2.5 py-1 rounded-lg border border-border-subtle text-xs font-semibold text-plum hover:bg-plum-soft cursor-pointer transition-colors">
                Edit
            </button>
            <form action="{{ route('admin.categories.destroy', $node->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete category {{ $node->name }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-2.5 py-1 rounded-lg border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50 cursor-pointer transition-colors">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @if ($hasChildren)
        <div class="cat-children hidden border-l-2 border-plum/20 ml-6">
            @foreach ($node->children as $child)
                @include('admin.categories.partials.tree-node', ['node' => $child, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</div>
