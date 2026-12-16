@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-2.5">
        <a href="{{ route('admin.lgbtq_banners.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-plum hover:bg-plum-dark text-white text-xs font-semibold shadow-xs transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New
        </a>
        <a href="{{ route('admin.lgbtq.index') }}" class="px-4 py-2 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors">
            LGBTQ+ Collections
        </a>
    </div>
@endsection

@section('content')
    <div class="space-y-5">
        <div class="rounded-2xl bg-gold-soft/75 border border-gold/30 px-5 py-3.5 text-xs text-ink flex items-center gap-2.5 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.04)]">
            <span class="w-5 h-5 rounded-full bg-gold/20 text-plum font-bold flex items-center justify-center shrink-0">i</span>
            <span>Each group of promo banners is displayed as a section on the website's <a href="{{ route('admin.lgbtq.index') }}" class="text-plum font-semibold hover:underline">LGBTQ+ Page</a>.</span>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] overflow-hidden">
            <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between bg-gradient-to-r from-plum-soft/30 to-surface">
                <h2 class="font-serif text-lg font-semibold text-ink">LGBTQ+ Promotional Banners</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-ink border border-gold/30 tabular-nums">
                    {{ $promoBanners->count() }} group(s)
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/80 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">Images</th>
                            <th class="px-6 py-3.5 font-semibold">Title &amp; Layout</th>
                            <th class="px-6 py-3.5 font-semibold">Status</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($promoBanners as $banner)
                            <tr class="hover:bg-canvas/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        @forelse ($banner->images ?? [] as $img)
                                            <img src="{{ asset($img['image'] ?? '') }}" alt=""
                                                 class="w-24 h-14 rounded-xl object-cover border border-border-subtle bg-canvas shadow-xs">
                                        @empty
                                            <span class="text-xs text-ink-muted">No images</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-ink">{{ $banner->title }}</p>
                                    <p class="text-[11px] text-ink-muted mt-0.5">Type {{ $banner->type }} &middot; Sort #{{ $banner->sort_order }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($banner->is_active)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-canvas text-ink-muted border border-border-subtle">
                                            <span class="w-1.5 h-1.5 rounded-full bg-ink-muted/50"></span>
                                            Paused
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.lgbtq_banners.edit', $banner->id) }}"
                                           class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.lgbtq.banners.destroy', $banner->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this promo banner group?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3.5 py-1.5 rounded-full border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <div class="max-w-xs mx-auto space-y-2.5">
                                        <div class="w-11 h-11 rounded-full bg-plum-soft text-plum border border-plum/15 flex items-center justify-center mx-auto">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <p class="font-serif text-base font-semibold text-ink">No LGBTQ+ promotional banners found</p>
                                        <p class="text-xs text-ink-muted">Click <strong>+ Add New</strong> above to create a banner group.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
