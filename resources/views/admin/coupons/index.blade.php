@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.coupons.create') }}"
       class="inline-flex items-center gap-1.5 rounded-full bg-plum hover:bg-plum-dark text-white text-xs font-semibold px-4 py-2 shadow-xs transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add New Coupon
    </a>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] overflow-hidden">
        <div class="px-6 py-4 border-b border-border-subtle flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-gradient-to-r from-plum-soft/30 to-surface">
            <div class="flex items-center gap-3">
                <h2 class="font-serif text-lg font-semibold text-ink">All Coupons</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-ink border border-gold/30 tabular-nums">
                    {{ $coupons->total() }} total
                </span>
            </div>

            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or name..."
                       class="w-56 rounded-full border border-border-subtle bg-white px-4 py-2 text-xs text-ink focus:border-plum focus:outline-none">
                <select name="status" class="rounded-full border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Paused</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'payment_mode', 'status']))
                    <a href="{{ route('admin.coupons.index') }}" class="text-xs font-medium text-ink-muted hover:text-plum px-2.5 py-1.5 transition-colors">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/80 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Coupon</th>
                        <th class="px-6 py-3.5 font-semibold">Discount</th>
                        <th class="px-6 py-3.5 font-semibold">Restrictions</th>
                        <th class="px-6 py-3.5 font-semibold">Usage</th>
                        <th class="px-6 py-3.5 font-semibold">Expiry</th>
                        <th class="px-6 py-3.5 font-semibold">Status</th>
                        <th class="px-6 py-3.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($coupons as $coupon)
                        <tr class="hover:bg-canvas/50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center font-mono text-xs font-bold tracking-wider text-plum bg-plum-soft border border-plum/15 px-3 py-1 rounded-full">{{ $coupon->code }}</span>
                                @if ($coupon->name)
                                    <p class="text-xs text-ink mt-1.5 font-medium">{{ $coupon->name }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-ink">
                                <span class="text-sm font-semibold text-ink">
                                    {{ $coupon->discount_type === 'percent' ? rtrim(rtrim((string) $coupon->amount, '0'), '.') . '%' : '₹' . number_format((float) $coupon->amount, 2) }}
                                </span>
                                @if ($coupon->discount_type === 'percent' && $coupon->max_discount_amount)
                                    <span class="block text-[11px] font-normal text-ink-muted mt-0.5">Up to ₹{{ number_format((float) $coupon->max_discount_amount, 0) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-ink-muted">
                                @if ($coupon->categories_count || $coupon->products_count)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-canvas border border-border-subtle text-[11px] font-medium text-ink">
                                        {{ $coupon->categories_count }} cat &middot; {{ $coupon->products_count }} prod
                                    </span>
                                @else
                                    <span class="text-ink-muted">All Store Products</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-ink tabular-nums">
                                {{ (int) $coupon->used_count }} / {{ $coupon->usage_limit ?: '∞' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-ink-muted">
                                {{ $coupon->expires_at ? $coupon->expires_at->format('d M Y, h:i A') : 'No Expiry' }}
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.coupons.toggle', $coupon->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="cursor-pointer group" title="Click to toggle status">
                                        @if ($coupon->is_active)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 group-hover:bg-emerald-100 transition-colors">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-canvas text-ink-muted border border-border-subtle group-hover:border-plum/30 transition-colors">
                                                <span class="w-1.5 h-1.5 rounded-full bg-ink-muted/50"></span>
                                                Paused
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                       class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this coupon?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3.5 py-1.5 rounded-full border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="max-w-xs mx-auto space-y-2.5">
                                    <div class="w-11 h-11 rounded-full bg-plum-soft text-plum border border-plum/15 flex items-center justify-center mx-auto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    </div>
                                    <p class="font-serif text-base font-semibold text-ink">No coupons created yet</p>
                                    <p class="text-xs text-ink-muted">Create your first boutique promo code to reward loyal shoppers.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($coupons->hasPages())
            <div class="px-6 py-4 border-t border-border-subtle bg-canvas/30">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>
@endsection
