@extends('layouts.admin')

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form method="GET" class="flex items-center gap-2 w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search order # or customer..."
                       class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2 text-xs text-ink placeholder:text-ink-muted focus:border-plum focus:bg-surface focus:outline-none">
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-border-subtle text-xs font-medium text-ink hover:bg-canvas">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Order #</th>
                        <th class="px-5 py-3 font-semibold">Customer</th>
                        <th class="px-5 py-3 font-semibold">Payment</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Total</th>
                        <th class="px-5 py-3 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($orders ?? [] as $order)
                        <tr class="hover:bg-canvas/50">
                            <td class="px-5 py-3.5 font-medium text-ink">#{{ $order->order_number ?? $order->id }}</td>
                            <td class="px-5 py-3.5 text-ink-muted">{{ $order->user->name ?? 'Guest' }}</td>
                            <td class="px-5 py-3.5 text-xs">
                                <span class="px-2 py-0.5 rounded-full bg-canvas border border-border-subtle">
                                    {{ ($order->is_cod ?? false) ? 'COD' : 'Prepaid' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-plum-soft text-plum">
                                    {{ ucfirst((string) ($order->status_label ?? $order->status ?? 'pending')) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-medium tabular-nums">
                                &#8377;{{ number_format((float) ($order->total_amount ?? 0), 2) }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if (Route::has('admin.orders.show'))
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-medium text-plum hover:underline">View</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-xs text-ink-muted">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($orders ?? null, 'links'))
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
