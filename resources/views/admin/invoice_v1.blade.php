<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tax Invoice - {{ $order->order_number ?? 'N/A' }} | The Secret Boutique</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_icon/favicon.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #F3F4F8;
            --bg-sheet: #FFFFFF;
            --bg-subtle: #F8F9FC;
            --border-subtle: #ECEEF4;
            --border-strong: #E2E5EF;
            --ink-primary: #111827;
            --ink-secondary: #4B5563;
            --ink-muted: #6B7280;
            --ink-faint: #9CA3AF;
            --brand-accent: #78051F;
            --brand-accent-hover: #5E0418;
            --btn-dark: #14162E;
            --btn-dark-hover: #1F2242;
            --status-paid-bg: #ECFDF5;
            --status-paid-text: #047857;
            --status-paid-border: #A7F3D0;
            --status-pending-bg: #FEF2F2;
            --status-pending-text: #B91C1C;
            --status-pending-border: #FECACA;
        }

        @page {
            size: A4;
            margin: 12mm;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background-color: var(--bg-canvas);
            color: var(--ink-primary);
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
            padding: 28px 20px 56px;
        }

        .page-shell {
            max-width: 880px;
            margin: 0 auto;
        }

        /* Top Utility Bar */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 12px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-secondary);
            text-decoration: none;
            padding: 6px 4px;
            transition: color 0.15s ease;
        }

        .back-link:hover {
            color: var(--ink-primary);
        }

        .print-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: var(--btn-dark);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(20, 22, 46, 0.14);
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .print-btn:hover {
            background-color: var(--btn-dark-hover);
            transform: translateY(-1px);
        }

        /* Invoice Sheet */
        .invoice-sheet {
            background-color: var(--bg-sheet);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(17, 24, 39, 0.05);
            padding: 44px 48px 36px;
        }

        /* Header */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding-bottom: 28px;
            border-bottom: 1px solid var(--border-subtle);
        }

        .brand-block {
            max-width: 56%;
        }

        .brand-logo-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .brand-logo {
            max-height: 44px;
            width: auto;
            object-fit: contain;
        }

        .brand-monogram {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--brand-accent);
            color: #FFFFFF;
            font-weight: 800;
            font-size: 15px;
            letter-spacing: 0.04em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .company-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--ink-primary);
            margin-bottom: 3px;
        }

        .company-meta {
            font-size: 12.5px;
            color: var(--ink-muted);
            line-height: 1.6;
        }

        .invoice-meta {
            text-align: right;
        }

        .invoice-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--brand-accent);
            margin-bottom: 4px;
        }

        .invoice-number {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ink-primary);
            font-variant-numeric: tabular-nums;
            margin-bottom: 10px;
        }

        .invoice-dates {
            font-size: 12.5px;
            color: var(--ink-secondary);
            line-height: 1.65;
            margin-bottom: 12px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .status-badge.is-paid {
            background-color: var(--status-paid-bg);
            color: var(--status-paid-text);
            border: 1px solid var(--status-paid-border);
        }

        .status-badge.is-pending {
            background-color: var(--status-pending-bg);
            color: var(--status-pending-text);
            border: 1px solid var(--status-pending-border);
        }

        /* Billed To & Order Info Grid */
        .parties-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 32px;
            padding: 28px 0 32px;
        }

        .section-kicker {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--ink-faint);
            margin-bottom: 8px;
        }

        .client-name {
            font-size: 17px;
            font-weight: 700;
            color: var(--ink-primary);
            margin-bottom: 4px;
        }

        .client-details {
            font-size: 13px;
            color: var(--ink-secondary);
            line-height: 1.65;
        }

        .order-summary-col {
            text-align: right;
        }

        .order-highlight {
            font-size: 16px;
            font-weight: 700;
            color: var(--brand-accent);
            margin-bottom: 6px;
        }

        .order-meta-list {
            font-size: 13px;
            color: var(--ink-secondary);
            line-height: 1.7;
        }

        .order-meta-list strong {
            color: var(--ink-primary);
            font-weight: 600;
        }

        /* Line Items Table */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            margin-bottom: 32px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table thead tr {
            background-color: var(--bg-subtle);
        }

        .items-table th {
            padding: 13px 16px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--ink-muted);
            text-align: left;
            white-space: nowrap;
        }

        .items-table th:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .items-table th:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .items-table th.num,
        .items-table td.num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .items-table th.center,
        .items-table td.center {
            text-align: center;
            font-variant-numeric: tabular-nums;
        }

        .items-table td {
            padding: 18px 16px;
            font-size: 13.5px;
            color: var(--ink-primary);
            border-bottom: 1px solid var(--border-subtle);
            vertical-align: top;
        }

        .item-title {
            font-weight: 700;
            color: var(--ink-primary);
            margin-bottom: 3px;
        }

        .item-sub {
            font-size: 12px;
            color: var(--ink-muted);
        }

        .item-total {
            font-weight: 700;
            color: var(--ink-primary);
        }

        /* Notes & Totals Split */
        .summary-split {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 40px;
            align-items: start;
            padding-bottom: 36px;
        }

        .notes-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink-primary);
            margin-bottom: 6px;
        }

        .notes-body {
            font-size: 12.5px;
            color: var(--ink-muted);
            line-height: 1.65;
            max-width: 380px;
        }

        .order-note-box {
            margin-top: 12px;
            padding: 10px 12px;
            background-color: var(--bg-subtle);
            border-left: 3px solid var(--brand-accent);
            border-radius: 6px;
            font-size: 12px;
            color: var(--ink-secondary);
        }

        .totals-box {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 0;
            font-size: 13.5px;
        }

        .total-line .label {
            color: var(--ink-muted);
        }

        .total-line .value {
            font-weight: 600;
            color: var(--ink-primary);
            font-variant-numeric: tabular-nums;
        }

        .total-line.is-discount .value {
            color: var(--status-paid-text);
        }

        .total-divider {
            border-top: 1px solid var(--border-strong);
            margin: 10px 0 12px;
        }

        .grand-total-line {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }

        .grand-total-line .label {
            font-size: 15px;
            font-weight: 700;
            color: var(--ink-primary);
        }

        .grand-total-line .value {
            font-size: 20px;
            font-weight: 800;
            color: var(--ink-primary);
            font-variant-numeric: tabular-nums;
        }

        /* Footer */
        .invoice-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-top: 22px;
            border-top: 1px solid var(--border-subtle);
            font-size: 12px;
            color: var(--ink-faint);
        }

        @media (max-width: 720px) {
            body {
                padding: 16px 12px 36px;
            }

            .invoice-sheet {
                padding: 28px 20px 24px;
                border-radius: 14px;
            }

            .invoice-header,
            .invoice-footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .brand-block {
                max-width: 100%;
            }

            .invoice-meta {
                text-align: left;
            }

            .parties-grid,
            .summary-split {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .order-summary-col {
                text-align: left;
            }

            .totals-box {
                max-width: 100%;
            }
        }

        @media print {
            body {
                background: #FFFFFF;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .action-bar {
                display: none !important;
            }

            .page-shell {
                max-width: 100%;
            }

            .invoice-sheet {
                border: none;
                border-radius: 0;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    @php
        $isPaid = strtolower((string) ($order->payment_status ?? '')) === 'paid';
        $paymentMethodLabel = strtoupper((string) ($order->payment_method ?: ($order->is_cod ? 'COD' : 'ONLINE')));
        $shippingAddress = is_array($order->shipping_address) ? $order->shipping_address : [];
        $cityStatePostal = trim(implode(', ', array_filter([
            $shippingAddress['city'] ?? null,
            $shippingAddress['state'] ?? null,
        ])));
        if (!empty($shippingAddress['postal_code'])) {
            $cityStatePostal = trim($cityStatePostal.' '.$shippingAddress['postal_code']);
        }
        $addressLines = array_filter([
            $shippingAddress['address'] ?? ($shippingAddress['address_line1'] ?? null),
            $cityStatePostal ?: null,
            $shippingAddress['country'] ?? 'India',
        ]);
        $taxAmount = (float) ($order->tax_amount ?? 0);
        $discountAmount = (float) ($order->discount_amount ?? 0);
        $shippingCharge = (float) ($order->shipping_charge ?? 0);
    @endphp

    <div class="page-shell">
        <div class="action-bar">
            <a href="javascript:history.back()" class="back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5"/>
                    <path d="M12 19l-7-7 7-7"/>
                </svg>
                Back to Invoices
            </a>
            <button type="button" class="print-btn" onclick="window.print()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                Print / Download PDF
            </button>
        </div>

        <main class="invoice-sheet">
            <header class="invoice-header">
                <div class="brand-block">
                    <div class="brand-logo-wrap">
                        <img
                            src="{{ asset('assets/images/logo_icon/logo_dark.png') }}"
                            alt="The Secret Boutique"
                            class="brand-logo"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                        >
                        <span class="brand-monogram" style="display: none;">TSB</span>
                    </div>
                    <div class="company-name">The Secret Boutique</div>
                    <div class="company-meta">
                        E-commerce &amp; Retail Solutions<br>
                        GSTIN: 24ABCDE1234F1Z5 &bull; info@thesecretboutique.in &bull; +91 98765 43210
                    </div>
                </div>

                <div class="invoice-meta">
                    <div class="invoice-eyebrow">Tax Invoice</div>
                    <div class="invoice-number">{{ $order->order_number ?? 'N/A' }}</div>
                    <div class="invoice-dates">
                        Date of Issue: {{ $order->created_at ? $order->created_at->format('d F, Y') : 'N/A' }}<br>
                        @if($isPaid && $order->created_at)
                            Payment Date: {{ $order->created_at->format('d F, Y') }}
                        @elseif($order->created_at)
                            Due Date: {{ $order->created_at->copy()->addDays(7)->format('d F, Y') }}
                        @endif
                    </div>
                    @if($isPaid)
                        <span class="status-badge is-paid">Paid ({{ $paymentMethodLabel }})</span>
                    @else
                        <span class="status-badge is-pending">{{ strtoupper((string) ($order->payment_status ?? 'Pending')) }} ({{ $paymentMethodLabel }})</span>
                    @endif
                </div>
            </header>

            <section class="parties-grid">
                <div>
                    <div class="section-kicker">Billed To</div>
                    <div class="client-name">{{ $order->customer_name ?? 'Valued Customer' }}</div>
                    <div class="client-details">
                        @if(!empty($addressLines))
                            {!! nl2br(e(implode("\n", $addressLines))) !!}<br>
                        @endif
                        @if($order->customer_email)
                            {{ $order->customer_email }}
                        @endif
                        @if($order->customer_email && $order->customer_phone)
                            &bull;
                        @endif
                        @if($order->customer_phone)
                            {{ $order->customer_phone }}
                        @endif
                    </div>
                </div>

                <div class="order-summary-col">
                    <div class="section-kicker">Order &amp; Fulfillment</div>
                    <div class="order-highlight">{{ ucfirst((string) ($order->order_status ?? 'Confirmed')) }} Order</div>
                    <div class="order-meta-list">
                        Payment Mode: <strong>{{ $order->is_cod ? 'Cash on Delivery' : ucfirst((string) ($order->payment_method ?? 'Prepaid')) }}</strong><br>
                        Shipping: <strong>{{ $order->shippingMethod->name ?? 'Standard Delivery' }}</strong><br>
                        @if($order->tracking_number)
                            Tracking #: <strong>{{ $order->tracking_number }}</strong>
                        @else
                            CIN: <strong>U74999DL2023PTC123456</strong>
                        @endif
                    </div>
                </div>
            </section>

            <div class="table-wrap">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Item &amp; Description</th>
                            <th class="center">Qty</th>
                            <th class="num">Unit Rate</th>
                            <th class="num">Discount</th>
                            <th class="num">Amount (INR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->items as $item)
                            <tr>
                                <td>
                                    <div class="item-title">{{ $item->product->name ?? 'Product' }}</div>
                                    <div class="item-sub">
                                        @if(!empty($item->product->sku))
                                            SKU: {{ $item->product->sku }}
                                        @endif
                                        @if(!empty($item->product->sku) && $item->variant)
                                            &bull;
                                        @endif
                                        @if($item->variant)
                                            Variant: {{ $item->variant->name }}
                                        @endif
                                    </div>
                                </td>
                                <td class="center">{{ $item->quantity }}</td>
                                <td class="num">&#8377;{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="num">
                                    @if((float) ($item->discount_amount ?? 0) > 0)
                                        -&#8377;{{ number_format((float) $item->discount_amount, 2) }}
                                    @else
                                        &#8377;0.00
                                    @endif
                                </td>
                                <td class="num item-total">&#8377;{{ number_format((float) $item->total_price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--ink-muted); padding: 28px 16px;">
                                    No line items found for this order.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <section class="summary-split">
                <div>
                    <div class="notes-title">Notes &amp; Terms:</div>
                    <div class="notes-body">
                        This invoice is digitally generated and valid for all statutory GST tax purposes. Returns are accepted within 7 days of delivery with original tags and packaging. Shipping charges are non-refundable.
                    </div>
                    @if(!empty($order->notes))
                        <div class="order-note-box">
                            <strong>Order Note:</strong> {{ $order->notes }}
                        </div>
                    @endif
                </div>

                <div class="totals-box">
                    <div class="total-line">
                        <span class="label">Subtotal:</span>
                        <span class="value">&#8377;{{ number_format((float) $order->subtotal, 2) }}</span>
                    </div>
                    <div class="total-line">
                        <span class="label">Shipping Charge:</span>
                        <span class="value">
                            @if($shippingCharge > 0)
                                &#8377;{{ number_format($shippingCharge, 2) }}
                            @else
                                Free
                            @endif
                        </span>
                    </div>
                    @if($discountAmount > 0)
                        <div class="total-line is-discount">
                            <span class="label">
                                Discount{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}:
                            </span>
                            <span class="value">-&#8377;{{ number_format($discountAmount, 2) }}</span>
                        </div>
                    @endif
                    <div class="total-line">
                        <span class="label">Tax (GST):</span>
                        <span class="value">&#8377;{{ number_format($taxAmount, 2) }}</span>
                    </div>

                    <div class="total-divider"></div>

                    <div class="grand-total-line">
                        <span class="label">{{ $isPaid ? 'Total Paid:' : 'Total Payable:' }}</span>
                        <span class="value">&#8377;{{ number_format((float) $order->total_amount, 2) }}</span>
                    </div>
                </div>
            </section>

            <footer class="invoice-footer">
                <div>Thank you for shopping with The Secret Boutique.</div>
                <div>Authorized Signatory &bull; The Secret Boutique Finance</div>
            </footer>
        </main>
    </div>
</body>
</html>
