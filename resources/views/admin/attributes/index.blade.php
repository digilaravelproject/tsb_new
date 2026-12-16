@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-ink">Product Attributes</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Click "Manage Values" on any attribute to add or edit its options.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gold-soft text-amber-900 border border-gold/30 tabular-nums">{{ $attributes->count() }} total</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-canvas/70 border-b border-border-subtle">
                        <tr>
                            <th class="px-6 py-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Attribute Name</th>
                            <th class="px-6 py-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Type</th>
                            <th class="px-6 py-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Elements</th>
                            <th class="px-6 py-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted text-right">Actions</th>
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
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wide bg-plum-soft text-plum border border-plum/15">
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
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <div class="max-w-xs mx-auto space-y-1.5">
                                        <p class="font-serif text-base font-semibold text-ink">No Attributes Yet</p>
                                        <p class="text-xs text-ink-muted">No attributes configured yet. Create your first attribute on the right.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Create Attribute Sidebar --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit space-y-4 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div>
                <h2 class="font-serif text-lg font-semibold text-ink">Create New Attribute</h2>
                <p class="text-xs text-ink-muted mt-0.5">Add Size, Color, Cup Size, or Fabric once — reuse across all products.</p>
            </div>

            <form action="{{ route('admin.attributes.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Attribute Name</label>
                    <input type="text" name="name" placeholder="e.g. Size, Color" required
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Display Type</label>
                    <select name="type" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        <option value="text">Text Buttons (e.g. S, M, L, XL)</option>
                        <option value="color">Color Swatches</option>
                        <option value="image">Image Swatches</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Quick Values (optional)</label>
                    <input type="text" name="values" placeholder="e.g. XS, S, M, L, XL"
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    <p class="text-xs text-ink-muted mt-1">Comma-separated, or add/edit individually in Manage Values.</p>
                </div>

                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer shadow-xs">
                    Create Attribute
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Attribute Modal --}}
    <div id="edit-attr-modal" class="hidden fixed inset-0 z-50 bg-ink/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-md p-6 space-y-4 shadow-[0_12px_40px_-10px_rgba(35,24,28,0.25)]">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h3 class="font-serif text-lg font-semibold text-ink">Edit Attribute</h3>
                <button type="button" onclick="document.getElementById('edit-attr-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink text-lg cursor-pointer">&times;</button>
            </div>
            <form id="edit-attr-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input id="edit-attr-name" type="text" name="name" required class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Type</label>
                    <select id="edit-attr-type" name="type" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        <option value="text">Text</option>
                        <option value="color">Color Swatch</option>
                        <option value="image">Image Swatch</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('edit-attr-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold text-ink-muted hover:bg-canvas cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer">Save Changes</button>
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
