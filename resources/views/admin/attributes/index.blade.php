@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-ink">Product Attributes</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Click "Manage Values" on any attribute to add or edit its options.</p>
                </div>
                <span class="text-xs font-semibold text-ink-muted">{{ $attributes->count() }} total</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-canvas border-b border-border-subtle">
                        <tr>
                            <th class="px-6 py-3 font-semibold uppercase tracking-wider">Attribute Name</th>
                            <th class="px-6 py-3 font-semibold uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 font-semibold uppercase tracking-wider">Elements</th>
                            <th class="px-6 py-3 font-semibold uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($attributes as $attribute)
                            <tr class="hover:bg-canvas/60 transition-colors">
                                <td class="px-6 py-4 font-semibold text-ink">
                                    <a href="{{ route('admin.attributes.values', $attribute->id) }}" class="hover:text-plum transition-colors">
                                        {{ $attribute->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-semibold uppercase bg-plum-soft text-plum">
                                        {{ $attribute->type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-ink-muted font-medium">
                                    {{ $attribute->attribute_values_count }} value(s)
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.attributes.values', $attribute->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-plum text-white text-xs font-semibold hover:bg-plum-dark transition-colors">
                                        Manage Values
                                    </a>
                                    <button type="button"
                                            onclick="openEditAttr({{ $attribute->id }}, @js($attribute->name), @js($attribute->type))"
                                            class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-semibold text-ink hover:bg-canvas cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.attributes.destroy', $attribute->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete attribute {{ $attribute->name }} and all its values?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50 cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-ink-muted">
                                    No attributes configured yet. Create your first attribute on the right.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Create Attribute Sidebar --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit space-y-4">
            <div>
                <h2 class="text-base font-bold text-ink">Create New Attribute</h2>
                <p class="text-xs text-ink-muted mt-0.5">Add Size, Color, Cup Size, or Fabric once — reuse across all products.</p>
            </div>

            <form action="{{ route('admin.attributes.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Attribute Name</label>
                    <input type="text" name="name" placeholder="e.g. Size, Color" required
                           class="w-full rounded-xl border px-3.5 py-2.5 focus:border-plum focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Display Type</label>
                    <select name="type" class="w-full rounded-xl border px-3.5 py-2.5 focus:border-plum focus:outline-none">
                        <option value="text">Text Buttons (e.g. S, M, L, XL)</option>
                        <option value="color">Color Swatches</option>
                        <option value="image">Image Swatches</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Quick Values (optional)</label>
                    <input type="text" name="values" placeholder="e.g. XS, S, M, L, XL"
                           class="w-full rounded-xl border px-3.5 py-2.5 focus:border-plum focus:outline-none">
                    <p class="text-xs text-ink-muted mt-1">Comma-separated, or add/edit individually in Manage Values.</p>
                </div>

                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer">
                    Create Attribute
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Attribute Modal --}}
    <div id="edit-attr-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-ink">Edit Attribute</h3>
                <button type="button" onclick="document.getElementById('edit-attr-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink text-lg cursor-pointer">&times;</button>
            </div>
            <form id="edit-attr-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input id="edit-attr-name" type="text" name="name" required class="w-full rounded-xl border px-3.5 py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Type</label>
                    <select id="edit-attr-type" name="type" class="w-full rounded-xl border px-3.5 py-2.5">
                        <option value="text">Text</option>
                        <option value="color">Color Swatch</option>
                        <option value="image">Image Swatch</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('edit-attr-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold text-ink-muted cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-plum text-white text-xs font-semibold cursor-pointer">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditAttr(id, name, type) {
            document.getElementById('edit-attr-form').action = '/admin/attributes/' + id;
            document.getElementById('edit-attr-name').value = name;
            document.getElementById('edit-attr-type').value = type;
            document.getElementById('edit-attr-modal').classList.remove('hidden');
        }
    </script>
@endsection
