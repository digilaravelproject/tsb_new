<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Invoice - {{ $order->order_number ?? 'N/A' }} — The Secret Boutique</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_icon/favicon.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @page {
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: "Jost", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .invoice-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px;
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #E5E7EB;
        }
        
        .logo-section {
            width: 40%;
        }
        
        .logo-box {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #78051F 0%, #A93226 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: #78051F;
            font-family: "Jost", sans-serif;
        }
        
        .company-name {
            font-size: 18px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 4px;
        }
        
        .company-address {
            font-size: 14px;
            color: #6B7280;
            line-height: 1.5;
        }
        
        .invoice-info {
            text-align: right;
        }
        
        .invoice-title {
            font-size: 32px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 8px;
        }
        
        .invoice-number {
            font-size: 14px;
            color: #6B7280;
        }
        
        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            padding: 20px;
            background: #F9FAFB;
            border-radius: 8px;
        }
        
        .details-box {
            width: 48%;
        }
        
        .details-title {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }
        
        .details-value {
            font-size: 16px;
            font-weight: 500;
            color: #1F2937;
        }
        
        .details-value.small {
            font-size: 14px;
            color: #4B5563;
        }
        
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        
        .invoice-table th, .invoice-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .invoice-table th {
            background: #F9FAFB;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .invoice-table td {
            font-size: 14px;
            color: #374151;
        }
        
        .product-name {
            max-width: 300px;
        }
        
        .product-sku {
            color: #9CA3AF;
            font-size: 12px;
        }
        
        .amount-cell {
            text-align: right;
            font-family: "SF Mono", "Monaco", "Andale Mono", monospace;
        }
        
        .total-section {
            background: #F9FAFB;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 40px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }
        
        .total-label {
            font-size: 14px;
            color: #374151;
        }
        
        .total-value {
            font-size: 16px;
            font-weight: 600;
            color: #1F2937;
        }
        
        .total-value.large {
            font-size: 20px;
            color: #78051F;
        }
        
        .payment-section {
            margin-bottom: 40px;
        }
        
        .payment-title {
            font-size: 16px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 12px;
        }
        
        .payment-method {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #F0FDF4;
            border: 11px solid #22C55E;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        
        .payment-icon {
            width: 40px;
            height: 40px;
            background: #22C55E;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }
        
        .payment-details {
            flex: 1;
        }
        
        .payment-method-name {
            font-size: 14px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 4px;
        }
        
        .payment-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .paid-status {
            background: #D1FAE5;
            color: #065F46;
            border: 1px solid #34D399;
        }
        
        .pending-status {
            background: #FEE2E2;
            color: #991B1C;
            border: 1px solid #F87171;
        }
        
        .footer-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #E5E7EB;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        
        .terms {
            font-size: 12px;
            color: #6B7280;
        }
        
        .terms strong {
            font-weight: 600;
            color: #374151;
        }
        
        .download-btn {
            display: inline-block;
            padding: 12px 24px;
            background: #78051F;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .download-btn:hover {
            background: #A93226;
            transform: translateY(-1px);
        }
        
        @media print {
            body {
                background: #fff;
            }
            .download-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div class="logo-section">
                <div class="logo-box">
                    <span class="logo-text">TSB</span>
                </div>
                <div class="company-name">The Secret Boutique</div>
                <div class="company-address">
                    E-commerce & Retail Solutions<br>
                    GSTIN: 24ABCDE1234F1Z5<br>
                    CIN: U74999DL2023PTC123456
                </div>
            </div>
            <div class="invoice-info">
                <h1 class="invoice-title">Invoice</h1>
                <div class="invoice-number">
                    Invoice #: {{ $order->order_number }}<br>
                    Date: {{ $order->created_at->format('d M Y') }}<br>
                    Due Date: {{ $order->created_at->addDays(7)->format('d M Y') }}
                </div>
            </b>
        </div>
        
        <div class="invoice-details">
            <div class="details-box">
                <div class="details-title">Bill To</div>
                <div class="details-value">{{ $order->customer_name }}</div>
                <div class="details-value small">{{ $order->customer_email }}</div>
                <div class="details-value small">{{ $order->customer_phone }}</div>
                <div class="details-value small mt-2">
                    {{ $order->shipping_address['address'] ?? '' }}<br>
                    {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['postal_code'] ?? '' }}<br>
                    {{ $order->shipping_address['country'] ?? 'India' }}
                </div>
            </div>
            <div class="details-box">
                <div class="details-title">From</div>
                <div class="details-value">The Secret Boutique</div>
                <div class="details-value small">GST Reg. No: 24ABCDE1234F1Z5</div>
                <div class="details-value small">Phone: +91 98765 43210</div>
                <div class="details-value small">Email: info@thesecretboutique.in</div>
            </div>
        </div>
        
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Discount</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div class="product-name">{{ $item->product->name }}</div>
                            @if($item->variant)
                                <div class="product-sku">Variant: {{ $item->variant->name }}</div>
                            @endif
                        </td>
                        <td>{{ $item->product->sku }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="amount-cell">&#8377;{{ number_format($item->unit_price, 2) }}</td>
                        <td class="amount-cell">-&#8377;{{ number_format($item->discount_amount, 2) }}</td>
                        <td class="amount-cell">&#8377;{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="total-section">
            <div class="total-row">
                <div class="total-label">Subtotal</div>
                <div class="total-value">&#8377;{{ number_format($order->subtotal, 2) }}</div>
            </div>
            <div class="total-row">
                <div class="total-label">Shipping Charge</div>
                <div class="total-value">&#8377;{{ number_format($order->shipping_charge, 2) }}</div>
            </div>
            <div class="total-row">
                <div class="total-label">Discount Applied</div>
                <div class="total-value">-&#8377;{{ number_format($order->discount_amount, 2) }}</div>
            </div>
            <div class="total-row">
                <div class="total-label">Tax (GST)</div>
                <div class="total-value">&#8377;{{ number_format($order->tax_amount ?? 0, 2) }}</div>
            </div>
            <div class="total-row">
                <div class="total-label"><strong>Total Amount Due</strong></div>
                <div class="total-value large"><strong>&#8377;{{ number_format($order->total_amount, 2) }}</strong></div>
            </div>
        </div>
        
        <div class="payment-section">
            <div class="payment-title">Payment Information</div>
            <div class="payment-method">
                <div class="payment-icon">
                    @if($order->payment_method === 'razorpay')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 011 18 0z"/></svg>
                    @elseif($order->payment_method === 'gokwik')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h10m-5 4h5m-5-4h5m-5-4v12"/></svg>
                    @endif
                </div>
                <div class="payment-details">
                    <div class="payment-method-name">{{ ucfirst($order->payment_method) }} Payment</div>
                    @if($order->payment_status === 'paid')
                        <div class="payment-status paid-status">✓ Paid on {{ is_countable($order->payment_logs) ? $order->payment_logs->first()?->created_at->format('d M Y, h:i A') : 'Payment processed' }}</div>
                    @else
                        <div class="payment-status pending-status">⏳ Pending Payment</div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="footer-section">
            <div class="terms">
                <strong>Terms & Conditions:</strong><br>
                • Payment due within 7 days<br>
                • GST invoice will be issued on payment confirmation<br>
                • Returns accepted within 7 days with original packaging<br>
                • Shipping charges non-refundable
            </div>
            <div>
                <button class="download-btn" onclick="window.print()">Download/Print Invoice</button>
            </div>
        </div>
    </div>
</body>
</html>