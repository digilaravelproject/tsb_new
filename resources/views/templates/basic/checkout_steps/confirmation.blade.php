@extends('Template::layouts.checkout')

@section('blade')
<div class="confirmation-section py-5 px-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4 p-md-5">
                    {{-- Success Icon --}}
                    <div class="success-icon mb-4 mx-auto">
                        <div class="d-flex align-items-center justify-content-center bg-success-soft rounded-circle mx-auto" style="width: 80px; height: 80px; background-color: #d1fae5;">
                            <svg class="text-success" style="width: 40px; height: 40px; color: #059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Success Message --}}
                    <h2 class="fw-bold mb-3">Order Confirmed!</h2>
                    <p class="text-muted mb-4">Thank you for shopping with The Secret Boutique. Your order <span class="fw-bold text-dark">#{{ $order->order_number }}</span> has been successfully placed.</p>
                    
                    {{-- Order Summary --}}
                    <div class="bg-light p-3 rounded-3 mb-4 text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Payment Status:</span>
                            <span class="fw-bold text-success">Paid</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Amount:</span>
                            <span class="fw-bold text-dark">&#8377;{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-grid gap-2">
                        <a href="{{ route('orders.details', $order->order_number) }}" class="btn btn-primary btn-lg rounded-pill shadow-sm">View Order Details</a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg rounded-pill border-0">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    .confirmation-section {
        background: #f8fafc;
        min-height: 80vh;
        display: flex;
        align-items: center;
    }
    .card {
        border-radius: 24px !important;
    }
    .btn-primary {
        background-color: #78051F;
        border-color: #78051F;
        font-weight: 600;
    }
    .btn-primary:hover {
        background-color: #5a0417;
        border-color: #5a0417;
    }
    .btn-outline-secondary:hover {
        background-color: #e2e8f0;
        color: #1f2937;
    }
</style>
@endpush
