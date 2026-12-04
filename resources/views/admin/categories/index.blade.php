@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                <h2 class="text-sm font-semibold text-ink">Categories ({{ $categories->count() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Category</th>
                            <th class="px-5 py-3 font-semibold">Products</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-canvas/50">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($category->image)
                                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="w-9 h-9 rounded-lg object-cover bg-canvas border border-border-subtle">
                                        @else
                                            <div class="w-9 h-9 rounded-lg bg-plum-soft text-plum flex items-center justify-center text-xs font-semibold">
                                                {{ strtoupper(substr($category->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-ink">
                                                @if ($category->parent)
                                                    <span class="text-ink-muted font-normal">{{ $category->parent->name }} &rsaquo;</span>
                                                @endif
                                                {{ $category->name }}
                                            </p>
                                            <p class="text-[11px] text-ink-muted font-mono">/products/{{ $category->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-ink-muted">{{ $category->products_count }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $category->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-canvas text-ink-muted' }}">
                                        {{ $category->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                    @if ($category->is_featured)
                                        <span class="ml-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-plum-soft text-plum">Featured</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2">
                                    <button type="button"
                                            onclick="openEditCategory({{ $category->id }}, @js($category->name), @js($category->slug), {{ $category->parent_id ?? 'null' }}, {{ $category->sort_order }}, {{ $category->is_featured ? 'true' : 'false' }}, {{ $category->is_active ? 'true' : 'false' }}, @js($category->description ?? ''))"
                                            class="text-xs font-medium text-plum hover:underline cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete category {{ $category->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-xs text-ink-muted">No categories created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit">
            <h2 class="text-sm font-semibold text-ink mb-4">New Category</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Slug (optional)</label>
                    <input type="text" name="slug" placeholder="auto-generated" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Parent</label>
                        <select name="parent_id" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3 py-2.5 text-sm text-ink">
                            <option value="">Top Level</option>
                            @foreach ($categories as $cat)
                                @if (!$cat->parent_id)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Sort Order</label>
                        <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3 py-2.5 text-sm text-ink">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Category Image</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-plum-soft file:text-plum">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Circle Icon / PNG</label>
                    <input type="file" name="icon_file" accept="image/*" class="w-full text-xs text-ink-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-plum-soft file:text-plum">
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="rounded border-border-subtle text-plum">
                        <span>Featured</span>
                    </label>
                    <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-border-subtle text-plum">
                        <span>Active</span>
                    </label>
                </div>
                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-medium text-sm py-2.5 px-4 transition-colors cursor-pointer">
                    Create Category
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Category Modal --}}
    <div id="edit-cat-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-lg p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-ink">Edit Category</h3>
                <button type="button" onclick="document.getElementById('edit-cat-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink cursor-pointer">&times;</button>
            </div>
            <form id="edit-cat-form" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                        <input id="edit-cat-name" type="text" name="name" required class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Slug</label>
                        <input id="edit-cat-slug" type="text" name="slug" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Parent</label>
                        <select id="edit-cat-parent" name="parent_id" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3 py-2.5 text-sm text-ink">
                            <option value="">Top Level</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Sort Order</label>
                        <input id="edit-cat-sort" type="number" name="sort_order" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3 py-2.5 text-sm text-ink">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Description</label>
                    <textarea id="edit-cat-desc" name="description" rows="2" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2 text-sm text-ink"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Replace Image</label>
                        <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-ink-muted">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Replace Icon</label>
                        <input type="file" name="icon_file" accept="image/*" class="w-full text-xs text-ink-muted">
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input id="edit-cat-featured" type="checkbox" name="is_featured" value="1" class="rounded border-border-subtle text-plum">
                        <span>Featured</span>
                    </label>
                    <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input id="edit-cat-active" type="checkbox" name="is_active" value="1" class="rounded border-border-subtle text-plum">
                        <span>Active</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('edit-cat-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-medium text-ink-muted cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-plum text-white text-xs font-medium cursor-pointer">Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditCategory(id, name, slug, parentId, sortOrder, featured, active, desc) {
            document.getElementById('edit-cat-form').action = '/admin/categories/' + id;
            document.getElementById('edit-cat-name').value = name;
            document.getElementById('edit-cat-slug').value = slug;
            document.getElementById('edit-cat-parent').value = parentId || '';
            document.getElementById('edit-cat-sort').value = sortOrder;
            document.getElementById('edit-cat-desc').value = desc;
            document.getElementById('edit-cat-featured').checked = featured;
            document.getElementById('edit-cat-active').checked = active;
            document.getElementById('edit-cat-modal').classList.remove('hidden');
        }
    </script>
@endsection
