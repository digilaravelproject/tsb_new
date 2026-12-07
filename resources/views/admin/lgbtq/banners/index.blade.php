@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.lgbtq_banners.create') }}"
           class="px-4 py-2 rounded-lg bg-plum hover:bg-plum-dark text-white text-xs font-semibold transition-colors">
            + Add New
        </a>
        <a href="{{ route('admin.lgbtq.index') }}" class="px-3.5 py-2 rounded-lg border border-border-subtle bg-white text-xs font-semibold text-ink hover:bg-canvas">
            LGBTQ+ Collections
        </a>
    </div>
@endsection

@section('content')
    <div class="space-y-4">
        <div class="rounded-xl bg-surface border border-border-subtle px-4 py-3 text-xs text-ink-muted flex items-center gap-2">
            <span class="font-bold text-plum">&#9432;</span>
            <span>Each group of promo banners is displayed as a section on the website's <a href="{{ route('admin.lgbtq.index') }}" class="text-plum font-semibold hover:underline">LGBTQ+ Page</a>.</span>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Images</th>
                            <th class="px-5 py-3 font-semibold">Title &amp; Layout</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($promoBanners as $banner)
                            <tr class="hover:bg-canvas/40">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        @forelse ($banner->images ?? [] as $img)
                                            <img src="{{ asset($img['image'] ?? '') }}" alt=""
                                                 class="w-24 h-14 rounded-lg object-cover border border-border-subtle bg-canvas">
                                        @empty
                                            <span class="text-xs text-ink-muted">No images</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="text-xs font-bold text-ink">{{ $banner->title }}</p>
                                    <p class="text-[11px] text-ink-muted mt-0.5">Type {{ $banner->type }} &middot; Sort #{{ $banner->sort_order }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($banner->is_active)
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Active</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-stone-100 text-ink-muted">Paused</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.lgbtq_banners.edit', $banner->id) }}"
                                       class="inline-flex px-3 py-1 rounded-lg border border-border-subtle text-xs font-semibold text-ink hover:border-plum hover:text-plum">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.lgbtq.banners.destroy', $banner->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this promo banner group?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 rounded-lg border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50 cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center text-xs text-ink-muted">
                                    No LGBTQ+ promotional banners found. Click <strong>+ Add New</strong> to create a banner group.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
