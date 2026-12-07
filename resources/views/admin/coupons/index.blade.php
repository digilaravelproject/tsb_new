@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.coupons.create') }}"
       class="inline-flex items-center gap-1.5 rounded-lg bg-plum hover:bg-plum-dark text-white text-xs font-semibold px-4 py-2 transition-colors">
        + Add New Coupon
    </a>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border-subtle flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or name..."
                       class="w-56 rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink focus:border-plum focus:outline-none">
                <select name="status" class="rounded-xl border border-border-subtle bg-white px-3 py-2 text-xs text-ink">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Paused</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-border-subtle text-xs font-medium text-ink hover:bg-canvas cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'payment_mode', 'status']))
                    <a href="{{ route('admin.coupons.index') }}" class="text-xs text-ink-muted hover:text-ink px-2">Reset</a>
                @endif
            </form>
            <p class="text-xs text-ink-muted tabular-nums">{{ $coupons->total() }} coupons</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Coupon</th>
                        <th class="px-5 py-3 font-semibold">Discount</th>
                        <th class="px-5 py-3 font-semibold">Restrictions</th>
                        <th class="px-5 py-3 font-semibold">Usage</th>
                        <th class="px-5 py-3 font-semibold">Expiry</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($coupons as $coupon)
                        <tr class="hover:bg-canvas/40 transition-colors">
                            <td class="px-5 py-3.5">
                                <span class="inline-block font-mono text-xs font-bold text-plum bg-plum-soft px-2.5 py-1 rounded-lg">{{ $coupon->code }}</span>
                                @if ($coupon->name)
                                    <p class="text-xs text-ink mt-1 font-medium">{{ $coupon->name }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-ink">
                                {{ $coupon->discount_type === 'percent' ? rtrim(rtrim((string) $coupon->amount, '0'), '.') . '%' : '₹' . number_format((float) $coupon->amount, 2) }}
                                @if ($coupon->discount_type === 'percent' && $coupon->max_discount_amount)
                                    <span class="block text-[11px] font-normal text-ink-muted">Up to ₹{{ number_format((float) $coupon->max_discount_amount, 0) }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs text-ink-muted">
                                @if ($coupon->categories_count || $coupon->products_count)
                                    {{ $coupon->categories_count }} cat &middot; {{ $coupon->products_count }} prod
                                @else
                                    All Store Products
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs text-ink tabular-nums">
                                {{ (int) $coupon->used_count }} / {{ $coupon->usage_limit ?: '∞' }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-ink-muted">
                                {{ $coupon->expires_at ? $coupon->expires_at->format('d M Y, h:i A') : 'No Expiry' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.coupons.toggle', $coupon->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="cursor-pointer">
                                        @if ($coupon->is_active)
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Active</span>
                                        @else
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-stone-100 text-ink-muted">Paused</span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="text-xs font-semibold text-plum hover:underline">Edit</a>
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this coupon?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-xs text-ink-muted">
                                No coupons created yet. Click <strong>+ Add New Coupon</strong> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($coupons->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>
@endsection
