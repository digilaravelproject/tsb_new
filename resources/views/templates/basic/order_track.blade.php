@extends('Template::layouts.master')

@section('content')
    @php
        $orderStatus = strtolower((string) ($order->order_status ?? $order->status ?? ''));
        $isCancelled = in_array($orderStatus, ['cancelled', 'canceled'], true);
        $isReturned = $orderStatus === 'returned';
        $stepRanks = [
            'pending' => 1,
            'processing' => 2,
            'dispatched' => 3,
            'shipped' => 3,
            'delivered' => 4,
            'completed' => 4,
        ];
        $currentRank = ($order && !$isCancelled && !$isReturned) ? ($stepRanks[$orderStatus] ?? 0) : 0;
    @endphp

    <div class="order-track-section py-60">
        <div class="container">
            <h5 class="title mb-3 text-center">@lang('Track Your Order')</h5>
            <div class="row justify-content-center mb-5">
                <div class="col-lg-7 col-md-9 col-xl-6">
                    <form class="order-track-form" id="order-track" action="{{ route('order.track') }}" method="GET">
                        <div class="order-track-form-group">
                            <input type="text" name="order_number" value="{{ $orderNumber ?? '' }}" placeholder="@lang('Enter Your Order ID')" required>
                            <button type="submit" class="track-btn">@lang('Track Now')</button>
                        </div>
                    </form>
                </div>
            </div>

            @if (!empty($orderNumber))
                @if (!$order)
                    <div class="row justify-content-center mb-4">
                        <div class="col-lg-8">
                            <div class="alert alert-danger text-center mb-0">
                                @lang('No order found with Order ID') <strong>{{ $orderNumber }}</strong>.
                            </div>
                        </div>
                    </div>
                @elseif ($isCancelled)
                    <div class="row justify-content-center mb-4">
                        <div class="col-lg-8">
                            <div class="alert alert-danger text-center mb-0">
                                @lang('Order') <strong>#{{ $order->order_number }}</strong> @lang('has been cancelled.')
                            </div>
                        </div>
                    </div>
                @elseif ($isReturned)
                    <div class="row justify-content-center mb-4">
                        <div class="col-lg-8">
                            <div class="alert alert-warning text-center mb-0">
                                @lang('Order') <strong>#{{ $order->order_number }}</strong> @lang('has been marked as returned.')
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="order-track-wrapper d-flex flex-wrap justify-content-center">
                        <div class="confirm-state order-track-item {{ $currentRank >= 1 ? 'active' : '' }}">
                            <div class="thumb">
                                <i class="las la-check-square"></i>
                            </div>
                            <div class="content">
                                <h6 class="title">@lang('Pending')</h6>
                            </div>
                        </div>

                        <div class="order-track-item processing-state {{ $currentRank >= 2 ? 'active' : '' }}">
                            <div class="thumb">
                                <i class="las la-sync-alt"></i>
                            </div>
                            <div class="content">
                                <h6 class="title">@lang('Processing')</h6>
                            </div>
                        </div>

                        <div class="order-track-item dispatched-state {{ $currentRank >= 3 ? 'active' : '' }}">
                            <div class="thumb">
                                <i class="las la-truck-pickup"></i>
                            </div>
                            <div class="content">
                                <h6 class="title">@lang('Dispatched')</h6>
                            </div>
                        </div>

                        <div class="order-track-item delivered-state {{ $currentRank >= 4 ? 'active' : '' }}">
                            <div class="thumb">
                                <i class="las la-map-signs"></i>
                            </div>
                            <div class="content">
                                <h6 class="title">@lang('Delivered')</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style-lib')
    <link href="{{ asset($activeTemplateTrue . 'css/order-track.css') }}" rel="stylesheet">
@endpush
