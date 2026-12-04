@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle">
                <h2 class="text-sm font-semibold text-ink">Coupons &amp; Discounts</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Code</th>
                            <th class="px-5 py-3 font-semibold">Discount</th>
                            <th class="px-5 py-3 font-semibold">Usage</th>
                            <th class="px-5 py-3 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($coupons ?? [] as $coupon)
                            <tr class="hover:bg-canvas/50">
                                <td class="px-5 py-3.5 font-mono font-semibold text-plum">{{ $coupon->code }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    {{ $coupon->discount_type === 'percent' ? $coupon->amount . '%' : '₹' . number_format((float) $coupon->amount, 2) }}
                                </td>
                                <td class="px-5 py-3.5 text-xs tabular-nums text-ink-muted">{{ $coupon->used_count ?? 0 }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    @if (Route::has('admin.coupons.destroy'))
                                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-xs text-ink-muted">No coupons created yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit">
            <h2 class="text-sm font-semibold text-ink mb-4">Create Coupon</h2>
            <form action="{{ Route::has('admin.coupons.store') ? route('admin.coupons.store') : '#' }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Code</label>
                    <input type="text" name="code" placeholder="SECRET10" required class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm uppercase text-ink">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Type</label>
                        <select name="discount_type" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3 py-2.5 text-sm text-ink">
                            <option value="percent">Percent (%)</option>
                            <option value="fixed">Fixed (&#8377;)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Amount</label>
                        <input type="number" step="0.01" name="amount" required class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 transition-colors cursor-pointer">
                    Create Coupon
                </button>
            </form>
        </div>
    </div>
@endsection
