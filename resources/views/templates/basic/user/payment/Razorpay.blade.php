@extends($activeTemplate . 'layouts.checkout')
@section('blade')
    <div class="card custom--card">
        <div class="card-body">
            <h5 class="card-title">@lang('Razorpay Payment')</h5>
            <ul class="list-group list-group-flush text-center mb-3">
                <li class="list-group-item d-flex justify-content-between">
                    @lang('Order Number'):
                    <span>#{{ $order->order_number }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    @lang('Amount to Pay'):
                    <span>{{ gs('cur_sym') }}{{ showAmount($order->total_amount, currencyFormat: false) }}</span>
                </li>
            </ul>
            <form action="{{ route('checkout.razorpay.verify') }}" method="POST">
                @csrf
                <input type="hidden" name="order_number" value="{{ $order->order_number }}">
                <script src="https://checkout.razorpay.com/v1/checkout.js"
                        data-key="{{ $razorpay['key_id'] ?? '' }}"
                        data-amount="{{ $razorpay['amount'] ?? 0 }}"
                        data-currency="{{ $razorpay['currency'] ?? 'INR' }}"
                        data-order_id="{{ $razorpay['order_id'] ?? '' }}"
                        data-name="{{ gs('site_name') }}"
                        data-description="Order #{{ $order->order_number }}"
                        data-theme.color="#78051F"></script>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";
            $(document).find('.razorpay-payment-button').addClass('btn btn--base h-45 w-100').removeClass('razorpay-payment-button');
        })(jQuery);
    </script>
@endpush
