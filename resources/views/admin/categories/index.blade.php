@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        {{-- Left 7/12: Collapsible Category Tree --}}
        <div class="xl:col-span-7 bg-surface border border-border-subtle rounded-2xl overflow-hidden h-fit">
            <div class="px-5 py-4 border-b border-border-subtle flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-ink">Category Tree ({{ $categories->count() }})</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Click <strong>+</strong> to view subcategories inside a parent category.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="expandAllCats(true)" class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-semibold text-ink hover:bg-canvas cursor-pointer">Expand All</button>
                    <button type="button" onclick="expandAllCats(false)" class="px-3 py-1.5 rounded-lg border border-border-subtle text-xs font-semibold text-ink hover:bg-canvas cursor-pointer">Collapse All</button>
                </div>
            </div>

            <div class="px-4 py-3 border-b border-border-subtle bg-canvas/50">
                <input id="cat-tree-search" type="text" placeholder="Search category by name or slug..."
                       class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
            </div>

            <div id="cat-tree-container">
                @forelse ($rootCategories as $root)
                    @include('admin.categories.partials.tree-node', ['node' => $root, 'depth' => 0])
                @empty
                    <p class="px-5 py-12 text-center text-sm text-ink-muted">No categories created yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Right 5/12: Create New Category --}}
        <div class="xl:col-span-5 bg-surface border border-border-subtle rounded-2xl p-6 h-fit">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-ink">Add New Category</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Create a top-level or nested storefront category.</p>
                </div>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="space-y-4">
                @csrf

                {{-- Visual Media Uploads --}}
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-5">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Image</label>
                        <div onclick="document.getElementById('new-cat-img-file').click()"
                             class="relative group w-full aspect-square max-w-[140px] rounded-xl border border-dashed border-border-subtle bg-canvas/60 hover:border-plum transition-colors flex items-center justify-center overflow-hidden cursor-pointer">
                            <img id="new-cat-img-preview" src="" alt="" class="hidden w-full h-full object-cover">
                            <div id="new-cat-img-placeholder" class="flex flex-col items-center justify-center text-ink-muted p-3 text-center">
                                <svg class="w-6 h-6 mb-1 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[11px] font-medium">Upload</span>
                            </div>
                            <span class="absolute bottom-2 right-2 w-7 h-7 rounded-full bg-plum text-white shadow-sm flex items-center justify-center group-hover:scale-105 transition-transform">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            </span>
                        </div>
                        <input id="new-cat-img-file" type="file" name="image_file" accept="image/*" class="hidden"
                               onchange="previewCatMedia(this, 'new-cat-img-preview', 'new-cat-img-placeholder')">
                        <p class="text-[11px] text-ink-muted mt-1.5">Image will be resized into <strong>300x300 px</strong></p>
                    </div>

                    <div class="sm:col-span-7 space-y-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Icon</label>
                            <div onclick="document.getElementById('new-cat-icon-file').click()"
                                 class="group flex items-center justify-between gap-2.5 h-11 px-3 rounded-xl border border-border-subtle bg-canvas/60 hover:border-plum transition-colors cursor-pointer">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img id="new-cat-icon-preview" src="" alt="" class="hidden w-7 h-7 rounded-md object-contain bg-white border border-border-subtle p-0.5 shrink-0">
                                    <div id="new-cat-icon-placeholder" class="w-7 h-7 rounded-md bg-white border border-border-subtle flex items-center justify-center text-ink-muted shrink-0">
                                        <svg class="w-4 h-4 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <span id="new-cat-icon-label" class="text-xs text-ink-muted truncate">Choose icon file...</span>
                                </div>
                                <span class="w-7 h-7 rounded-full bg-plum text-white flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </span>
                            </div>
                            <input id="new-cat-icon-file" type="file" name="icon_file" accept="image/*" class="hidden"
                                   onchange="previewCatMedia(this, 'new-cat-icon-preview', 'new-cat-icon-placeholder', 'new-cat-icon-label')">
                            <p class="text-[11px] text-ink-muted mt-1">Image will be resized into <strong>40x40 px</strong></p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Header Banner</label>
                            <div onclick="document.getElementById('new-cat-banner-file').click()"
                                 class="relative group w-full h-24 rounded-xl border border-dashed border-border-subtle bg-canvas/60 hover:border-plum transition-colors flex items-center justify-center overflow-hidden cursor-pointer">
                                <img id="new-cat-banner-preview" src="" alt="" class="hidden w-full h-full object-cover">
                                <div id="new-cat-banner-placeholder" class="flex items-center gap-2 text-ink-muted px-3 text-center">
                                    <svg class="w-5 h-5 opacity-60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-[11px] font-medium">Upload Header Banner</span>
                                </div>
                                <span class="absolute bottom-2 right-2 w-7 h-7 rounded-full bg-plum text-white shadow-sm flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </span>
                            </div>
                            <input id="new-cat-banner-file" type="file" name="header_banner_file" accept="image/*" class="hidden"
                                   onchange="previewCatMedia(this, 'new-cat-banner-preview', 'new-cat-banner-placeholder')">
                            <p class="text-[11px] text-ink-muted mt-1">Image will be resized into <strong>1920x1080 px</strong></p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Name <span class="text-red-500">*</span></label>
                        <input id="new-cat-name" type="text" name="name" placeholder="e.g. Prothesis" required class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">Slug</label>
                            <button type="button" onclick="fillSlug('new-cat-name', 'new-cat-slug')" class="text-[11px] font-semibold text-plum hover:underline cursor-pointer">
                                Use Category Name in Slug
                            </button>
                        </div>
                        <input id="new-cat-slug" type="text" name="slug" placeholder="prothesis" class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Parent Category</label>
                        <div id="new-parent-picker" class="relative">
                            <input type="hidden" id="new-cat-parent" name="parent_id" value="{{ old('parent_id', '') }}">
                            <button type="button" class="pp-trigger w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-left text-ink flex items-center justify-between gap-2 hover:border-plum focus:border-plum focus:outline-none cursor-pointer">
                                <span class="pp-label truncate">None (Top Level)</span>
                                <span class="flex items-center gap-1.5 shrink-0">
                                    <span class="pp-clear hidden text-xs text-ink-muted hover:text-red-600 px-1 font-bold" title="Clear">&times;</span>
                                    <svg class="w-4 h-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div class="pp-menu hidden absolute left-0 right-0 z-40 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-xl overflow-hidden">
                                <div class="p-2 border-b border-border-subtle bg-canvas/50">
                                    <input type="text" class="pp-search w-full rounded-lg border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none" placeholder="Search parent category...">
                                </div>
                                <div class="pp-list max-h-56 overflow-y-auto divide-y divide-slate-100"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="pt-2 border-t border-border-subtle space-y-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Meta Title</label>
                        <input type="text" name="meta_title" placeholder="SEO Meta Title" class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Meta Description</label>
                        <textarea name="meta_description" rows="2" placeholder="SEO Meta Description" class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Meta Keywords</label>
                        <div id="new-keywords-box" onclick="this.querySelector('input.kw-entry').focus()"
                             class="min-h-[42px] w-full rounded-xl border border-border-subtle px-2.5 py-1.5 flex flex-wrap items-center gap-1.5 bg-surface focus-within:border-plum cursor-text">
                            <input type="text" class="kw-entry flex-1 min-w-[120px] border-0 bg-transparent p-0.5 text-sm text-ink focus:outline-none" placeholder="Add keyword...">
                        </div>
                        <input type="hidden" name="meta_keywords" id="new-keywords-hidden" value="">
                        <p class="text-[11px] text-ink-muted mt-1">Type <code class="px-1 py-0.5 rounded bg-canvas text-ink">,</code> or hit enter to separate keywords</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6 pt-1">
                    <label class="tsb-switch inline-flex items-center gap-2.5 cursor-pointer select-none"><input type="checkbox" name="is_featured" value="1"><span class="tsb-track"><span class="tsb-knob"></span></span><span class="text-xs font-semibold text-ink">Is Featured</span></label>
                    <label class="tsb-switch inline-flex items-center gap-2.5 cursor-pointer select-none"><input type="checkbox" name="feature_in_banner" value="1"><span class="tsb-track"><span class="tsb-knob"></span></span><span class="text-xs font-semibold text-ink">Feature In Banner</span></label>
                    <label class="tsb-switch inline-flex items-center gap-2.5 cursor-pointer select-none"><input type="checkbox" name="is_active" value="1" checked><span class="tsb-track"><span class="tsb-knob"></span></span><span class="text-xs font-semibold text-ink">Active</span></label>
                </div>

                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-2.5 px-4 transition-colors cursor-pointer">
                    Create Category
                </button>
            </form>
        </div>
    </div>

    {{-- Edit Category Modal --}}
    <div id="edit-cat-modal" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-2xl p-6 space-y-4 my-8">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-ink">Edit Category</h3>
                <button type="button" onclick="document.getElementById('edit-cat-modal').classList.add('hidden')" class="text-ink-muted hover:text-ink text-xl cursor-pointer">&times;</button>
            </div>

            <form id="edit-cat-form" method="POST" enctype="multipart/form-data" autocomplete="off" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-4">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Image (300x300)</label>
                        <div onclick="document.getElementById('edit-cat-img-file').click()"
                             class="relative group w-full aspect-square max-w-[132px] rounded-xl border border-dashed border-border-subtle bg-canvas/60 hover:border-plum transition-colors flex items-center justify-center overflow-hidden cursor-pointer">
                            <img id="edit-cat-img-preview" src="" alt="" class="hidden w-full h-full object-cover">
                            <div id="edit-cat-img-placeholder" class="flex flex-col items-center justify-center text-ink-muted p-2 text-center">
                                <svg class="w-6 h-6 mb-1 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[11px] font-medium">Upload</span>
                            </div>
                            <span class="absolute bottom-2 right-2 w-7 h-7 rounded-full bg-plum text-white shadow-sm flex items-center justify-center group-hover:scale-105 transition-transform">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            </span>
                        </div>
                        <input id="edit-cat-img-file" type="file" name="image_file" accept="image/*" class="hidden"
                               onchange="previewCatMedia(this, 'edit-cat-img-preview', 'edit-cat-img-placeholder')">
                    </div>

                    <div class="sm:col-span-8 space-y-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Icon (40x40)</label>
                            <div onclick="document.getElementById('edit-cat-icon-file').click()"
                                 class="group flex items-center justify-between gap-2.5 h-11 px-3 rounded-xl border border-border-subtle bg-canvas/60 hover:border-plum transition-colors cursor-pointer">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img id="edit-cat-icon-preview" src="" alt="" class="hidden w-7 h-7 rounded-md object-contain bg-white border border-border-subtle p-0.5 shrink-0">
                                    <div id="edit-cat-icon-placeholder" class="w-7 h-7 rounded-md bg-white border border-border-subtle flex items-center justify-center text-ink-muted shrink-0">
                                        <svg class="w-4 h-4 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <span id="edit-cat-icon-label" class="text-xs text-ink-muted truncate">Choose icon file...</span>
                                </div>
                                <span class="w-7 h-7 rounded-full bg-plum text-white flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </span>
                            </div>
                            <input id="edit-cat-icon-file" type="file" name="icon_file" accept="image/*" class="hidden"
                                   onchange="previewCatMedia(this, 'edit-cat-icon-preview', 'edit-cat-icon-placeholder', 'edit-cat-icon-label')">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Header Banner (1920x1080)</label>
                            <div onclick="document.getElementById('edit-cat-banner-file').click()"
                                 class="relative group w-full h-24 rounded-xl border border-dashed border-border-subtle bg-canvas/60 hover:border-plum transition-colors flex items-center justify-center overflow-hidden cursor-pointer">
                                <img id="edit-cat-banner-preview" src="" alt="" class="hidden w-full h-full object-cover">
                                <div id="edit-cat-banner-placeholder" class="flex items-center gap-2 text-ink-muted px-3 text-center">
                                    <svg class="w-5 h-5 opacity-60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-[11px] font-medium">Upload Header Banner</span>
                                </div>
                                <span class="absolute bottom-2 right-2 w-7 h-7 rounded-full bg-plum text-white shadow-sm flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </span>
                            </div>
                            <input id="edit-cat-banner-file" type="file" name="header_banner_file" accept="image/*" class="hidden"
                                   onchange="previewCatMedia(this, 'edit-cat-banner-preview', 'edit-cat-banner-placeholder')">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Name <span class="text-red-500">*</span></label>
                        <input id="edit-cat-name" type="text" name="name" required class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">Slug</label>
                            <button type="button" onclick="fillSlug('edit-cat-name', 'edit-cat-slug')" class="text-[11px] font-semibold text-plum hover:underline cursor-pointer">
                                Use Category Name in Slug
                            </button>
                        </div>
                        <input id="edit-cat-slug" type="text" name="slug" class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Parent Category</label>
                        <div id="edit-parent-picker" class="relative">
                            <input type="hidden" id="edit-cat-parent" name="parent_id" value="">
                            <button type="button" class="pp-trigger w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-left text-ink flex items-center justify-between gap-2 hover:border-plum focus:border-plum focus:outline-none cursor-pointer">
                                <span class="pp-label truncate">None (Top Level)</span>
                                <span class="flex items-center gap-1.5 shrink-0">
                                    <span class="pp-clear hidden text-xs text-ink-muted hover:text-red-600 px-1 font-bold" title="Clear">&times;</span>
                                    <svg class="w-4 h-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div class="pp-menu hidden absolute left-0 right-0 z-50 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-xl overflow-hidden">
                                <div class="p-2 border-b border-border-subtle bg-canvas/50">
                                    <input type="text" class="pp-search w-full rounded-lg border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none" placeholder="Search parent category...">
                                </div>
                                <div class="pp-list max-h-56 overflow-y-auto divide-y divide-slate-100"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                        <input id="edit-cat-sort" type="number" name="sort_order" class="w-full rounded-xl border border-border-subtle px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Meta Title</label>
                        <input id="edit-cat-meta-title" type="text" name="meta_title" class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Meta Keywords</label>
                        <div id="edit-keywords-box" onclick="this.querySelector('input.kw-entry').focus()"
                             class="min-h-[40px] w-full rounded-xl border border-border-subtle px-2.5 py-1 flex flex-wrap items-center gap-1.5 bg-surface focus-within:border-plum cursor-text">
                            <input type="text" class="kw-entry flex-1 min-w-[110px] border-0 bg-transparent p-0.5 text-sm text-ink focus:outline-none" placeholder="Add keyword...">
                        </div>
                        <input id="edit-cat-meta-keywords" type="hidden" name="meta_keywords" value="">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Meta Description</label>
                    <textarea id="edit-cat-meta-desc" name="meta_description" rows="2" class="w-full rounded-xl border border-border-subtle px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none"></textarea>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <label class="tsb-switch inline-flex items-center gap-2.5 cursor-pointer select-none"><input id="edit-cat-featured" type="checkbox" name="is_featured" value="1"><span class="tsb-track"><span class="tsb-knob"></span></span><span class="text-xs font-semibold text-ink">Is Featured</span></label>
                    <label class="tsb-switch inline-flex items-center gap-2.5 cursor-pointer select-none"><input id="edit-cat-banner-flag" type="checkbox" name="feature_in_banner" value="1"><span class="tsb-track"><span class="tsb-knob"></span></span><span class="text-xs font-semibold text-ink">Feature In Banner</span></label>
                    <label class="tsb-switch inline-flex items-center gap-2.5 cursor-pointer select-none"><input id="edit-cat-active" type="checkbox" name="is_active" value="1"><span class="tsb-track"><span class="tsb-knob"></span></span><span class="text-xs font-semibold text-ink">Active</span></label>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('edit-cat-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold text-ink-muted cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-plum text-white text-xs font-semibold cursor-pointer">Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .tsb-switch input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }
        .tsb-track {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 40px;
            height: 22px;
            border-radius: 9999px;
            background-color: #CBD5E1;
            transition: background-color 0.18s ease;
            flex-shrink: 0;
        }
        .tsb-knob {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 16px;
            height: 16px;
            border-radius: 9999px;
            background-color: #FFFFFF;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.2);
            transition: transform 0.18s ease;
        }
        .tsb-switch input:checked + .tsb-track {
            background-color: #4A1D33;
        }
        .tsb-switch input:checked + .tsb-track .tsb-knob {
            transform: translateX(18px);
        }
    </style>

    @php
        $parentPickerOptions = $categories
            ->sortBy(fn ($c) => ($c->parent ? $c->parent->name . ' › ' : '') . $c->name)
            ->values()
            ->map(fn ($c) => [
                'id' => (string) $c->id,
                'label' => ($c->parent ? $c->parent->name . ' › ' : '') . $c->name,
            ]);
    @endphp

    <script>
        const ALL_PARENT_CATEGORIES = @json($parentPickerOptions);

        function initParentPicker(rootId, initialValue = '') {
            const root = document.getElementById(rootId);
            const hidden = root.querySelector('input[type="hidden"]');
            const trigger = root.querySelector('.pp-trigger');
            const labelEl = root.querySelector('.pp-label');
            const clearBtn = root.querySelector('.pp-clear');
            const menu = root.querySelector('.pp-menu');
            const search = root.querySelector('.pp-search');
            const list = root.querySelector('.pp-list');
            let excludeId = null;

            const renderList = (query = '') => {
                const q = query.trim().toLowerCase();
                list.innerHTML = '';

                const addOption = (id, label) => {
                    const isSelected = String(hidden.value) === String(id);
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `w-full px-3 py-2 text-left text-xs flex items-center justify-between transition-colors cursor-pointer ${
                        isSelected ? 'bg-plum-soft text-plum font-semibold' : 'text-ink hover:bg-canvas'
                    }`;
                    const textSpan = document.createElement('span');
                    textSpan.className = 'truncate';
                    textSpan.textContent = label;
                    btn.appendChild(textSpan);
                    if (isSelected) {
                        const check = document.createElement('span');
                        check.className = 'text-plum font-bold ml-2 shrink-0';
                        check.textContent = '✓';
                        btn.appendChild(check);
                    }
                    btn.addEventListener('click', () => {
                        setValue(id);
                        closeMenu();
                    });
                    list.appendChild(btn);
                };

                if (!q || 'none (top level)'.includes(q)) {
                    addOption('', 'None (Top Level)');
                }

                const filtered = ALL_PARENT_CATEGORIES.filter(item => {
                    if (excludeId && item.id === String(excludeId)) return false;
                    return !q || item.label.toLowerCase().includes(q);
                });

                filtered.forEach(item => addOption(item.id, item.label));

                if (!list.children.length) {
                    const empty = document.createElement('div');
                    empty.className = 'px-3 py-4 text-center text-xs text-ink-muted';
                    empty.textContent = 'No matching category';
                    list.appendChild(empty);
                }
            };

            const setValue = (val) => {
                const strVal = val ? String(val) : '';
                hidden.value = strVal;
                const match = ALL_PARENT_CATEGORIES.find(item => item.id === strVal);
                labelEl.textContent = match ? match.label : 'None (Top Level)';
                clearBtn.classList.toggle('hidden', !match);
            };

            const openMenu = () => {
                document.querySelectorAll('.pp-menu').forEach(m => { if (m !== menu) m.classList.add('hidden'); });
                search.value = '';
                renderList('');
                menu.classList.remove('hidden');
                setTimeout(() => search.focus(), 10);
            };

            const closeMenu = () => {
                menu.classList.add('hidden');
            };

            trigger.addEventListener('click', (e) => {
                if (e.target === clearBtn || clearBtn.contains(e.target)) return;
                menu.classList.contains('hidden') ? openMenu() : closeMenu();
            });

            clearBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setValue('');
                closeMenu();
            });

            search.addEventListener('input', () => renderList(search.value));

            document.addEventListener('click', (e) => {
                if (!root.contains(e.target)) closeMenu();
            });

            setValue(initialValue);

            return {
                set(val, newExcludeId = null) {
                    excludeId = newExcludeId ? String(newExcludeId) : null;
                    setValue(val);
                }
            };
        }

        const newParentPicker = initParentPicker('new-parent-picker', @json((string) old('parent_id', '')));
        const editParentPicker = initParentPicker('edit-parent-picker', '');

        function toggleCatNode(btn) {
            const item = btn.closest('.cat-tree-item');
            const children = item.querySelector(':scope > .cat-children');
            if (!children) return;
            const isHidden = children.classList.toggle('hidden');
            btn.textContent = isHidden ? '+' : '−';
            btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        }

        function expandAllCats(expand) {
            document.querySelectorAll('.cat-children').forEach(el => el.classList.toggle('hidden', !expand));
            document.querySelectorAll('.cat-toggle-btn').forEach(btn => {
                btn.textContent = expand ? '−' : '+';
                btn.setAttribute('aria-expanded', expand ? 'true' : 'false');
            });
        }

        function setParentForNew(parentId) {
            newParentPicker.set(parentId);
            document.getElementById('new-cat-name').focus();
        }

        function fillSlug(nameId, slugId) {
            const val = document.getElementById(nameId).value || '';
            document.getElementById(slugId).value = val.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        }

        function previewCatMedia(input, previewId, placeholderId, labelId = null) {
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById(placeholderId);
            if (input.files && input.files[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
                if (labelId) {
                    const labelEl = document.getElementById(labelId);
                    if (labelEl) labelEl.textContent = input.files[0].name;
                }
            }
        }

        function initKeywordChips(boxId, hiddenId) {
            const box = document.getElementById(boxId);
            const hidden = document.getElementById(hiddenId);
            const entry = box.querySelector('input.kw-entry');
            let tags = [];

            const sync = () => {
                hidden.value = tags.join(', ');
            };

            const render = () => {
                box.querySelectorAll('.kw-chip').forEach(c => c.remove());
                tags.forEach((tag, idx) => {
                    const chip = document.createElement('span');
                    chip.className = 'kw-chip inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-canvas border border-border-subtle text-xs font-medium text-ink';
                    chip.innerHTML = `<button type="button" class="text-ink-muted hover:text-red-600 font-bold leading-none cursor-pointer" aria-label="Remove">&times;</button><span></span>`;
                    chip.querySelector('span').textContent = tag;
                    chip.querySelector('button').addEventListener('click', (e) => {
                        e.stopPropagation();
                        tags.splice(idx, 1);
                        render();
                        sync();
                    });
                    box.insertBefore(chip, entry);
                });
                sync();
            };

            const addFromText = (raw) => {
                raw.split(',').map(s => s.trim()).filter(Boolean).forEach(part => {
                    if (!tags.includes(part)) tags.push(part);
                });
                entry.value = '';
                render();
            };

            entry.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    if (entry.value.trim()) addFromText(entry.value);
                } else if (e.key === 'Backspace' && !entry.value && tags.length) {
                    tags.pop();
                    render();
                }
            });

            entry.addEventListener('input', () => {
                if (entry.value.includes(',')) {
                    addFromText(entry.value);
                }
            });

            entry.addEventListener('blur', () => {
                if (entry.value.trim()) addFromText(entry.value);
            });

            return {
                set(csv) {
                    tags = (csv || '').split(',').map(s => s.trim()).filter(Boolean);
                    entry.value = '';
                    render();
                }
            };
        }

        const newKeywordsCtrl = initKeywordChips('new-keywords-box', 'new-keywords-hidden');
        const editKeywordsCtrl = initKeywordChips('edit-keywords-box', 'edit-cat-meta-keywords');

        document.getElementById('cat-tree-search')?.addEventListener('input', function (e) {
            const q = e.target.value.trim().toLowerCase();
            if (!q) {
                document.querySelectorAll('.cat-tree-item').forEach(el => el.classList.remove('hidden'));
                expandAllCats(false);
                return;
            }
            expandAllCats(true);
            document.querySelectorAll('.cat-tree-item').forEach(el => {
                const match = (el.getAttribute('data-name') || '').includes(q);
                const hasMatchingChild = Array.from(el.querySelectorAll('.cat-tree-item')).some(c => (c.getAttribute('data-name') || '').includes(q));
                el.classList.toggle('hidden', !match && !hasMatchingChild);
            });
        });

        function openEditCategory(id, name, slug, parentId, sortOrder, featured, featureInBanner, active, desc, metaTitle, metaDesc, metaKeywords, imageUrl, iconUrl, bannerUrl) {
            document.getElementById('edit-cat-form').action = '/admin/categories/' + id;
            document.getElementById('edit-cat-name').value = name;
            document.getElementById('edit-cat-slug').value = slug;
            editParentPicker.set(parentId ? String(parentId) : '', id);
            document.getElementById('edit-cat-sort').value = sortOrder;
            document.getElementById('edit-cat-meta-title').value = metaTitle || '';
            document.getElementById('edit-cat-meta-desc').value = metaDesc || desc || '';
            editKeywordsCtrl.set(metaKeywords || '');
            document.getElementById('edit-cat-featured').checked = featured;
            document.getElementById('edit-cat-banner-flag').checked = featureInBanner;
            document.getElementById('edit-cat-active').checked = active;
            document.getElementById('edit-cat-img-file').value = '';
            document.getElementById('edit-cat-icon-file').value = '';
            document.getElementById('edit-cat-banner-file').value = '';

            const toggleMedia = (previewId, placeholderId, url, labelId = null) => {
                const preview = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);
                if (url) {
                    preview.src = url;
                    preview.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                } else {
                    preview.src = '';
                    preview.classList.add('hidden');
                    if (placeholder) placeholder.classList.remove('hidden');
                }
                if (labelId) {
                    const labelEl = document.getElementById(labelId);
                    if (labelEl) labelEl.textContent = url ? 'Current icon uploaded' : 'Choose icon file...';
                }
            };
            toggleMedia('edit-cat-img-preview', 'edit-cat-img-placeholder', imageUrl);
            toggleMedia('edit-cat-icon-preview', 'edit-cat-icon-placeholder', iconUrl, 'edit-cat-icon-label');
            toggleMedia('edit-cat-banner-preview', 'edit-cat-banner-placeholder', bannerUrl);

            document.getElementById('edit-cat-modal').classList.remove('hidden');
        }
    </script>
@endsection
