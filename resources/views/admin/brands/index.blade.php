@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-ink">Boutique Brands</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Curate designer houses and featured labels.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gold-soft text-amber-900 border border-gold/30 tabular-nums">{{ $brands->count() }} total</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Brand</th>
                            <th class="px-6 py-3 font-semibold">Products</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                            <th class="px-6 py-3 font-semibold text-right">Actions</th>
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
                                <td class="px-6 py-3.5 text-xs">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $brand->is_active ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-canvas text-ink-muted border border-border-subtle' }}">
                                        {{ $brand->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                    @if ($brand->is_featured)
                                        <span class="ml-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-amber-900 border border-gold/30">Featured</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <button type="button"
                                            onclick="openEditBrand({{ $brand->id }}, @js($brand->name), @js($brand->slug), {{ $brand->is_featured ? 'true' : 'false' }}, {{ $brand->is_active ? 'true' : 'false' }}, @js($brand->logo ? asset($brand->logo) : ''))"
                                            class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-semibold text-plum hover:bg-plum-soft cursor-pointer transition-colors">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete brand {{ $brand->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50 cursor-pointer transition-colors">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <div class="max-w-xs mx-auto space-y-1.5">
                                        <p class="font-serif text-base font-semibold text-ink">No Brands Added</p>
                                        <p class="text-xs text-ink-muted">Add your first designer brand using the form on the right.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <h2 class="font-serif text-lg font-semibold text-ink mb-4">Add Brand</h2>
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
                <label class="flex items-center gap-2.5 text-xs font-medium text-ink cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1">
                    <span>Featured Brand</span>
                </label>
                <label class="flex items-center gap-2.5 text-xs font-medium text-ink cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Active on Storefront</span>
                </label>
                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer shadow-xs">
                    Save Brand
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Brand Modal --}}
    <div id="edit-brand-modal" class="hidden fixed inset-0 z-50 bg-ink/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-md p-6 space-y-4 shadow-[0_12px_40px_-10px_rgba(35,24,28,0.25)]">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h3 class="font-serif text-lg font-semibold text-ink">Edit Brand</h3>
                <button type="button" onclick="document.getElementById('edit-brand-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink text-lg cursor-pointer">&times;</button>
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
                <div class="flex items-center gap-5 pt-1">
                    <label class="flex items-center gap-2.5 text-xs font-medium text-ink cursor-pointer">
                        <input id="edit-brand-featured" type="checkbox" name="is_featured" value="1">
                        <span>Featured</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-xs font-medium text-ink cursor-pointer">
                        <input id="edit-brand-active" type="checkbox" name="is_active" value="1">
                        <span>Active</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('edit-brand-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold text-ink-muted hover:bg-canvas cursor-pointer">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer">Save Brand</button>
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
