@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        {{-- Left 7/12: Collapsible Category Tree --}}
        <div class="xl:col-span-7 bg-surface border border-border-subtle rounded-2xl overflow-hidden h-fit shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div class="px-6 py-4 border-b border-border-subtle flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-ink">Category Tree ({{ $categories->count() }})</h2>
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
                    <div class="px-6 py-14 text-center">
                        <p class="font-serif text-base font-semibold text-ink">No Categories Yet</p>
                        <p class="text-xs text-ink-muted mt-1">Create your first storefront category using the form on the right.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right 5/12: Create New Category --}}
        <div class="xl:col-span-5 bg-surface border border-border-subtle rounded-2xl p-6 h-fit shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-border-subtle">
                <div>
                    <h2 class="font-serif text-lg font-semibold text-ink">Add New Category</h2>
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
                            <p class="text-[11px] text-ink-muted mt-1">Recommended: <strong>2200&times;800 px</strong> (Same as Home Hero)</p>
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Primary Category</label>
                        <div id="new-parent-picker" class="relative">
                            <input type="hidden" id="new-cat-parent" name="parent_id" value="{{ old('parent_id', '') }}">
                            <button type="button" class="pp-primary-trigger w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-left text-ink flex items-center justify-between gap-2 hover:border-plum focus:border-plum focus:outline-none cursor-pointer">
                                <span class="pp-primary-label truncate">None (Main Category)</span>
                                <span class="flex items-center gap-1.5 shrink-0">
                                    <span class="pp-primary-clear hidden text-xs text-ink-muted hover:text-red-600 px-1 font-bold" title="Clear">&times;</span>
                                    <svg class="w-4 h-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div class="pp-primary-menu hidden absolute left-0 right-0 z-40 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-xl overflow-hidden">
                                <div class="p-2 border-b border-border-subtle bg-canvas/50">
                                    <input type="text" class="pp-primary-search w-full rounded-lg border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none" placeholder="Search primary category...">
                                </div>
                                <div class="pp-primary-list max-h-56 overflow-y-auto divide-y divide-border-subtle/50"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Child Category <span class="normal-case font-normal">(Optional)</span></label>
                        <div id="new-child-picker" class="relative">
                            <button type="button" class="pp-child-trigger w-full rounded-xl border border-border-subtle bg-canvas/60 px-3.5 py-2 text-sm text-left text-ink-muted flex items-center justify-between gap-2 focus:border-plum focus:outline-none cursor-not-allowed" disabled>
                                <span class="pp-child-label truncate">Select primary first</span>
                                <span class="flex items-center gap-1.5 shrink-0">
                                    <span class="pp-child-clear hidden text-xs text-ink-muted hover:text-red-600 px-1 font-bold" title="Clear">&times;</span>
                                    <svg class="w-4 h-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div class="pp-child-menu hidden absolute left-0 right-0 z-40 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-xl overflow-hidden">
                                <div class="p-2 border-b border-border-subtle bg-canvas/50">
                                    <input type="text" class="pp-child-search w-full rounded-lg border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none" placeholder="Search child category...">
                                </div>
                                <div class="pp-child-list max-h-56 overflow-y-auto divide-y divide-border-subtle/50"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="0" class="w-full sm:w-40 rounded-xl border border-border-subtle px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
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
    <div id="edit-cat-modal" class="hidden fixed inset-0 z-50 bg-ink/40 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-2xl p-6 space-y-4 my-8 shadow-[0_12px_40px_-10px_rgba(35,24,28,0.25)]">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h3 class="font-serif text-lg font-semibold text-ink">Edit Category</h3>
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
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Header Banner (2200x800 px)</label>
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
                            <p class="text-[11px] text-ink-muted mt-1">Recommended: <strong>2200&times;800 px</strong> (Same as Home Hero)</p>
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Primary Category</label>
                        <div id="edit-parent-picker" class="relative">
                            <input type="hidden" id="edit-cat-parent" name="parent_id" value="">
                            <button type="button" class="pp-primary-trigger w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-left text-ink flex items-center justify-between gap-2 hover:border-plum focus:border-plum focus:outline-none cursor-pointer">
                                <span class="pp-primary-label truncate">None (Main Category)</span>
                                <span class="flex items-center gap-1.5 shrink-0">
                                    <span class="pp-primary-clear hidden text-xs text-ink-muted hover:text-red-600 px-1 font-bold" title="Clear">&times;</span>
                                    <svg class="w-4 h-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div class="pp-primary-menu hidden absolute left-0 right-0 z-50 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-xl overflow-hidden">
                                <div class="p-2 border-b border-border-subtle bg-canvas/50">
                                    <input type="text" class="pp-primary-search w-full rounded-lg border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none" placeholder="Search primary category...">
                                </div>
                                <div class="pp-primary-list max-h-56 overflow-y-auto divide-y divide-border-subtle/50"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Child Category <span class="normal-case font-normal">(Optional)</span></label>
                        <div id="edit-child-picker" class="relative">
                            <button type="button" class="pp-child-trigger w-full rounded-xl border border-border-subtle bg-canvas/60 px-3.5 py-2 text-sm text-left text-ink-muted flex items-center justify-between gap-2 focus:border-plum focus:outline-none cursor-not-allowed" disabled>
                                <span class="pp-child-label truncate">Select primary first</span>
                                <span class="flex items-center gap-1.5 shrink-0">
                                    <span class="pp-child-clear hidden text-xs text-ink-muted hover:text-red-600 px-1 font-bold" title="Clear">&times;</span>
                                    <svg class="w-4 h-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </span>
                            </button>
                            <div class="pp-child-menu hidden absolute left-0 right-0 z-50 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-xl overflow-hidden">
                                <div class="p-2 border-b border-border-subtle bg-canvas/50">
                                    <input type="text" class="pp-child-search w-full rounded-lg border border-border-subtle bg-white px-2.5 py-1.5 text-xs text-ink focus:border-plum focus:outline-none" placeholder="Search child category...">
                                </div>
                                <div class="pp-child-list max-h-56 overflow-y-auto divide-y divide-border-subtle/50"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                    <input id="edit-cat-sort" type="number" name="sort_order" class="w-full sm:w-40 rounded-xl border border-border-subtle px-3 py-2 text-sm text-ink focus:border-plum focus:outline-none">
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
            background-color: #E5D6D2;
            border: 1px solid #D6C2BC;
            transition: background-color 0.18s ease, border-color 0.18s ease;
            flex-shrink: 0;
        }
        .tsb-knob {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 16px;
            height: 16px;
            border-radius: 9999px;
            background-color: #FFFFFF;
            box-shadow: 0 1px 3px rgba(35, 24, 28, 0.22);
            transition: transform 0.18s ease;
        }
        .tsb-switch input:checked + .tsb-track {
            background-color: #78051F;
            border-color: #78051F;
        }
        .tsb-switch input:checked + .tsb-track .tsb-knob {
            transform: translateX(18px);
        }
    </style>

    @php
        $parentPickerOptions = $categories
            ->sortBy('name')
            ->values()
            ->map(fn ($c) => [
                'id' => (string) $c->id,
                'name' => $c->name,
                'parent_id' => $c->parent_id ? (string) $c->parent_id : '',
            ]);
    @endphp

    <script>
        const ALL_PARENT_CATEGORIES = @json($parentPickerOptions);

        function initParentPicker(primaryRootId, childRootId, initialValue = '') {
            const pRoot = document.getElementById(primaryRootId);
            const cRoot = document.getElementById(childRootId);
            const hidden = pRoot.querySelector('input[type="hidden"]');

            const pTrigger = pRoot.querySelector('.pp-primary-trigger');
            const pLabel = pRoot.querySelector('.pp-primary-label');
            const pClear = pRoot.querySelector('.pp-primary-clear');
            const pMenu = pRoot.querySelector('.pp-primary-menu');
            const pSearch = pRoot.querySelector('.pp-primary-search');
            const pList = pRoot.querySelector('.pp-primary-list');

            const cTrigger = cRoot.querySelector('.pp-child-trigger');
            const cLabel = cRoot.querySelector('.pp-child-label');
            const cClear = cRoot.querySelector('.pp-child-clear');
            const cMenu = cRoot.querySelector('.pp-child-menu');
            const cSearch = cRoot.querySelector('.pp-child-search');
            const cList = cRoot.querySelector('.pp-child-list');

            let excludeId = null;
            let selectedPrimaryId = '';
            let selectedChildId = '';

            const findCat = (id) => ALL_PARENT_CATEGORIES.find(c => c.id === String(id));
            const getPrimaryList = () => ALL_PARENT_CATEGORIES.filter(c => c.parent_id === '' && (!excludeId || c.id !== String(excludeId)));
            const getChildList = (primaryId) => primaryId
                ? ALL_PARENT_CATEGORIES.filter(c => c.parent_id === String(primaryId) && (!excludeId || c.id !== String(excludeId)))
                : [];

            const syncHiddenAndLabels = () => {
                const primaryCat = selectedPrimaryId ? findCat(selectedPrimaryId) : null;
                const childCat = selectedChildId ? findCat(selectedChildId) : null;
                hidden.value = selectedChildId || selectedPrimaryId || '';

                pLabel.textContent = primaryCat ? primaryCat.name : 'None (Main Category)';
                pClear.classList.toggle('hidden', !primaryCat);

                if (!primaryCat) {
                    cTrigger.disabled = true;
                    cTrigger.classList.add('bg-canvas/60', 'text-ink-muted', 'cursor-not-allowed');
                    cTrigger.classList.remove('bg-white', 'text-ink', 'hover:border-plum', 'cursor-pointer');
                    cLabel.textContent = 'Select primary first';
                    cClear.classList.add('hidden');
                } else {
                    const kids = getChildList(selectedPrimaryId);
                    cTrigger.disabled = kids.length === 0;
                    if (kids.length === 0) {
                        cTrigger.classList.add('bg-canvas/60', 'text-ink-muted', 'cursor-not-allowed');
                        cTrigger.classList.remove('bg-white', 'text-ink', 'hover:border-plum', 'cursor-pointer');
                        cLabel.textContent = `No child under ${primaryCat.name}`;
                        cClear.classList.add('hidden');
                    } else {
                        cTrigger.classList.remove('bg-canvas/60', 'text-ink-muted', 'cursor-not-allowed');
                        cTrigger.classList.add('bg-white', 'text-ink', 'hover:border-plum', 'cursor-pointer');
                        cLabel.textContent = childCat ? childCat.name : `None (Under ${primaryCat.name})`;
                        cClear.classList.toggle('hidden', !childCat);
                    }
                }
            };

            const buildOptionBtn = (id, label, isSelected, onPick) => {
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
                btn.addEventListener('click', onPick);
                return btn;
            };

            const renderPrimaryList = (query = '') => {
                const q = query.trim().toLowerCase();
                pList.innerHTML = '';
                if (!q || 'none (main category)'.includes(q)) {
                    pList.appendChild(buildOptionBtn('', 'None (Main Category)', selectedPrimaryId === '', () => {
                        selectedPrimaryId = '';
                        selectedChildId = '';
                        syncHiddenAndLabels();
                        pMenu.classList.add('hidden');
                    }));
                }
                getPrimaryList()
                    .filter(item => !q || item.name.toLowerCase().includes(q))
                    .forEach(item => {
                        pList.appendChild(buildOptionBtn(item.id, item.name, selectedPrimaryId === item.id, () => {
                            if (selectedPrimaryId !== item.id) {
                                selectedPrimaryId = item.id;
                                selectedChildId = '';
                            }
                            syncHiddenAndLabels();
                            pMenu.classList.add('hidden');
                        }));
                    });
                if (!pList.children.length) {
                    pList.innerHTML = '<div class="px-3 py-4 text-center text-xs text-ink-muted">No matching primary category</div>';
                }
            };

            const renderChildList = (query = '') => {
                const q = query.trim().toLowerCase();
                const primaryCat = findCat(selectedPrimaryId);
                cList.innerHTML = '';
                const noneLabel = primaryCat ? `None (Directly under ${primaryCat.name})` : 'None';
                if (!q || noneLabel.toLowerCase().includes(q)) {
                    cList.appendChild(buildOptionBtn('', noneLabel, selectedChildId === '', () => {
                        selectedChildId = '';
                        syncHiddenAndLabels();
                        cMenu.classList.add('hidden');
                    }));
                }
                getChildList(selectedPrimaryId)
                    .filter(item => !q || item.name.toLowerCase().includes(q))
                    .forEach(item => {
                        cList.appendChild(buildOptionBtn(item.id, item.name, selectedChildId === item.id, () => {
                            selectedChildId = item.id;
                            syncHiddenAndLabels();
                            cMenu.classList.add('hidden');
                        }));
                    });
                if (!cList.children.length) {
                    cList.innerHTML = '<div class="px-3 py-4 text-center text-xs text-ink-muted">No matching child category</div>';
                }
            };

            const setValue = (val) => {
                const strVal = val ? String(val) : '';
                selectedPrimaryId = '';
                selectedChildId = '';
                if (strVal) {
                    const cat = findCat(strVal);
                    if (cat) {
                        if (!cat.parent_id) {
                            selectedPrimaryId = cat.id;
                        } else {
                            let ancestor = findCat(cat.parent_id);
                            while (ancestor && ancestor.parent_id) {
                                ancestor = findCat(ancestor.parent_id);
                            }
                            selectedPrimaryId = ancestor ? ancestor.id : cat.parent_id;
                            selectedChildId = cat.id;
                        }
                    }
                }
                syncHiddenAndLabels();
            };

            const closeAllMenus = () => {
                document.querySelectorAll('.pp-primary-menu, .pp-child-menu').forEach(m => m.classList.add('hidden'));
            };

            pTrigger.addEventListener('click', (e) => {
                if (e.target === pClear || pClear.contains(e.target)) return;
                const willOpen = pMenu.classList.contains('hidden');
                closeAllMenus();
                if (willOpen) {
                    pSearch.value = '';
                    renderPrimaryList('');
                    pMenu.classList.remove('hidden');
                    setTimeout(() => pSearch.focus(), 10);
                }
            });

            cTrigger.addEventListener('click', (e) => {
                if (cTrigger.disabled || e.target === cClear || cClear.contains(e.target)) return;
                const willOpen = cMenu.classList.contains('hidden');
                closeAllMenus();
                if (willOpen) {
                    cSearch.value = '';
                    renderChildList('');
                    cMenu.classList.remove('hidden');
                    setTimeout(() => cSearch.focus(), 10);
                }
            });

            pClear.addEventListener('click', (e) => {
                e.stopPropagation();
                selectedPrimaryId = '';
                selectedChildId = '';
                syncHiddenAndLabels();
                pMenu.classList.add('hidden');
            });

            cClear.addEventListener('click', (e) => {
                e.stopPropagation();
                selectedChildId = '';
                syncHiddenAndLabels();
                cMenu.classList.add('hidden');
            });

            pSearch.addEventListener('input', () => renderPrimaryList(pSearch.value));
            cSearch.addEventListener('input', () => renderChildList(cSearch.value));

            document.addEventListener('click', (e) => {
                if (!pRoot.contains(e.target) && !cRoot.contains(e.target)) {
                    pMenu.classList.add('hidden');
                    cMenu.classList.add('hidden');
                }
            });

            setValue(initialValue);

            return {
                set(val, newExcludeId = null) {
                    excludeId = newExcludeId ? String(newExcludeId) : null;
                    setValue(val);
                }
            };
        }

        const newParentPicker = initParentPicker('new-parent-picker', 'new-child-picker', @json((string) old('parent_id', '')));
        const editParentPicker = initParentPicker('edit-parent-picker', 'edit-child-picker', '');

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
