@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                <h2 class="text-sm font-semibold text-ink">Brands ({{ $brands->count() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Brand</th>
                            <th class="px-5 py-3 font-semibold">Products</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($brands as $brand)
                            <tr class="hover:bg-canvas/50">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($brand->logo)
                                            <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" class="w-12 h-12 rounded-lg object-contain bg-canvas border border-border-subtle p-1">
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-plum-soft text-plum flex items-center justify-center text-xs font-semibold">
                                                {{ strtoupper(substr($brand->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-ink">{{ $brand->name }}</p>
                                            <p class="text-[11px] text-ink-muted font-mono">{{ $brand->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-ink-muted">{{ $brand->products_count }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $brand->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-canvas text-ink-muted' }}">
                                        {{ $brand->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                    @if ($brand->is_featured)
                                        <span class="ml-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-plum-soft text-plum">Featured</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2">
                                    <button type="button"
                                            onclick="openEditBrand({{ $brand->id }}, @js($brand->name), @js($brand->slug), {{ $brand->is_featured ? 'true' : 'false' }}, {{ $brand->is_active ? 'true' : 'false' }}, @js($brand->logo ? asset($brand->logo) : ''))"
                                            class="text-xs font-medium text-plum hover:underline cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete brand {{ $brand->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-xs text-ink-muted">No brands added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit">
            <h2 class="text-sm font-semibold text-ink mb-4">Add Brand</h2>
            <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Brand Name</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Slug (optional)</label>
                    <input type="text" name="slug" placeholder="auto-generated" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Brand Logo</label>
                    <input type="file" name="logo_file" accept="image/*"
                           class="w-full text-xs text-ink-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-plum-soft file:text-plum">
                </div>
                <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" class="rounded border-border-subtle text-plum">
                    <span>Featured Brand</span>
                </label>
                <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-border-subtle text-plum">
                    <span>Active on Storefront</span>
                </label>
                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 transition-colors cursor-pointer">
                    Save Brand
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Brand Modal --}}
    <div id="edit-brand-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-ink">Edit Brand</h3>
                <button type="button" onclick="document.getElementById('edit-brand-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink cursor-pointer">&times;</button>
            </div>
            <form id="edit-brand-form" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input id="edit-brand-name" type="text" name="name" required class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Slug</label>
                    <input id="edit-brand-slug" type="text" name="slug" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Brand Logo</label>
                    <div class="flex items-center gap-4">
                        <img id="edit-brand-preview" src="" alt="Brand Logo" class="hidden w-16 h-16 rounded-xl object-contain bg-canvas border border-border-subtle p-1.5 shrink-0">
                        <input id="edit-brand-file" type="file" name="logo_file" accept="image/*"
                               onchange="previewModalImg(this, 'edit-brand-preview')"
                               class="w-full text-xs text-ink-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-plum-soft file:text-plum cursor-pointer">
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input id="edit-brand-featured" type="checkbox" name="is_featured" value="1" class="rounded border-border-subtle text-plum">
                        <span>Featured</span>
                    </label>
                    <label class="flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input id="edit-brand-active" type="checkbox" name="is_active" value="1" class="rounded border-border-subtle text-plum">
                        <span>Active</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('edit-brand-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-medium text-ink-muted cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-plum text-white text-xs font-medium cursor-pointer">Save Brand</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditBrand(id, name, slug, featured, active, logoUrl) {
            document.getElementById('edit-brand-form').action = '/admin/brands/' + id;
            document.getElementById('edit-brand-name').value = name;
            document.getElementById('edit-brand-slug').value = slug;
            document.getElementById('edit-brand-featured').checked = featured;
            document.getElementById('edit-brand-active').checked = active;
            document.getElementById('edit-brand-file').value = '';
            const preview = document.getElementById('edit-brand-preview');
            if (logoUrl) {
                preview.src = logoUrl;
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
            document.getElementById('edit-brand-modal').classList.remove('hidden');
        }

        function previewModalImg(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
                preview.classList.remove('hidden');
            }
        }
    </script>
@endsection
