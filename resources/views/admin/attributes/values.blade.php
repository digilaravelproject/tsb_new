@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.attributes.index') }}" class="px-3.5 py-2 rounded-lg border border-border-subtle text-xs font-semibold text-ink hover:bg-canvas">
        &larr; Back to All Attributes
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <h2 class="text-base font-bold text-ink">{{ $attribute->name }} Elements</h2>
                    <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold uppercase bg-plum-soft text-plum">
                        {{ $attribute->type }}
                    </span>
                </div>
                <span class="text-xs font-semibold text-ink-muted">{{ $attribute->attributeValues->count() }} element(s)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-canvas border-b border-border-subtle">
                        <tr>
                            <th class="px-6 py-3 font-semibold uppercase tracking-wider">Preview</th>
                            <th class="px-6 py-3 font-semibold uppercase tracking-wider">Element Name</th>
                            <th class="px-6 py-3 font-semibold uppercase tracking-wider">Value / Code</th>
                            <th class="px-6 py-3 font-semibold uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($attribute->attributeValues as $val)
                            <tr class="hover:bg-canvas/60 transition-colors">
                                <td class="px-6 py-3.5">
                                    @if ($attribute->type === 'color')
                                        @php
                                            $hex = ltrim((string) ($val->value ?: '111111'), '#');
                                            $cssColor = preg_match('/^[0-9a-fA-F]{3,8}$/', $hex) ? '#' . $hex : ($val->value ?: '#111111');
                                        @endphp
                                        <span class="inline-block w-7 h-7 rounded-lg border border-black/20" style="background-color: {{ $cssColor }}"></span>
                                    @elseif ($attribute->type === 'image' && $val->value)
                                        <img src="{{ asset($val->value) }}" alt="{{ $val->name }}" class="w-8 h-8 rounded-lg object-cover border border-border-subtle">
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-lg bg-canvas border border-border-subtle text-xs font-semibold text-ink">
                                            {{ $val->name }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 font-semibold text-ink">{{ $val->name }}</td>
                                <td class="px-6 py-3.5 font-mono text-xs text-ink-muted">{{ $val->value }}</td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button"
                                            onclick="openEditVal({{ $val->id }}, @js($val->name), @js($val->value))"
                                            class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-semibold text-ink hover:bg-canvas cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.attributes.values.destroy', $val->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete element {{ $val->name }}?')">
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
                                    No elements added yet. Use the form on the right to add your first element.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Add New Element Sidebar --}}
        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit space-y-4">
            <div>
                <h2 class="text-base font-bold text-ink">Add New Element</h2>
                <p class="text-xs text-ink-muted mt-0.5">Add a new option under <strong>{{ $attribute->name }}</strong>.</p>
            </div>

            <form action="{{ route('admin.attributes.values.store', $attribute->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Element Name</label>
                    <input type="text" name="name" required
                           placeholder="{{ $attribute->type === 'color' ? 'e.g. Midnight Black' : 'e.g. XL' }}"
                           class="w-full rounded-xl border px-3.5 py-2.5 focus:border-plum focus:outline-none">
                </div>

                @if ($attribute->type === 'color')
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Color Swatch</label>
                        <input type="color" name="value" value="#4A1D33"
                               class="h-11 w-full rounded-xl border border-border-subtle bg-surface p-1 cursor-pointer">
                    </div>
                @elseif ($attribute->type === 'image')
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Swatch Image</label>
                        <input type="file" name="image_file" accept="image/*" required
                               class="w-full text-xs text-ink-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum">
                    </div>
                @else
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Code / Value (optional)</label>
                        <input type="text" name="value" placeholder="Defaults to element name"
                               class="w-full rounded-xl border px-3.5 py-2.5 focus:border-plum focus:outline-none">
                    </div>
                @endif

                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer">
                    + Add Element
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Element Modal --}}
    <div id="edit-val-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-ink">Edit {{ $attribute->name }} Element</h3>
                <button type="button" onclick="document.getElementById('edit-val-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink text-lg cursor-pointer">&times;</button>
            </div>
            <form id="edit-val-form" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Element Name</label>
                    <input id="edit-val-name" type="text" name="name" required class="w-full rounded-xl border px-3.5 py-2.5">
                </div>

                @if ($attribute->type === 'color')
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Color Swatch</label>
                        <input id="edit-val-value" type="color" name="value" class="h-11 w-full rounded-xl border border-border-subtle bg-surface p-1 cursor-pointer">
                    </div>
                @elseif ($attribute->type === 'image')
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Replace Swatch Image (optional)</label>
                        <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-ink-muted">
                    </div>
                @else
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Code / Value</label>
                        <input id="edit-val-value" type="text" name="value" class="w-full rounded-xl border px-3.5 py-2.5">
                    </div>
                @endif

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('edit-val-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold text-ink-muted cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-plum text-white text-xs font-semibold cursor-pointer">Save Element</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditVal(id, name, val) {
            document.getElementById('edit-val-form').action = '/admin/attributes/values/' + id;
            document.getElementById('edit-val-name').value = name;
            const valInput = document.getElementById('edit-val-value');
            if (valInput) {
                let v = (val || '').trim();
                if (valInput.type === 'color' && v && !v.startsWith('#')) {
                    v = '#' + v;
                }
                valInput.value = v;
            }
            document.getElementById('edit-val-modal').classList.remove('hidden');
        }
    </script>
@endsection
