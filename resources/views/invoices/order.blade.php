@php
    $storeName = \App\Models\Setting::getValue('site_name', 'The Secret Boutique');
    $storeAddress = \App\Models\Setting::getValue('site_address', \App\Models\Setting::getValue('store_address', 'Mumbai, Maharashtra, India'));
    $storePhone = \App\Models\Setting::getValue('site_phone', \App\Models\Setting::getValue('contact_phone', ''));
    $storeEmail = \App\Models\Setting::getValue('site_email', \App\Models\Setting::getValue('contact_email', 'care@thesecretboutique.in'));
    $storeGstin = \App\Models\Setting::getValue('gstin', \App\Models\Setting::getValue('gst_number', ''));
    $shippingAddr = is_array($order->shipping_address) ? $order->shipping_address : [];
    $invoiceNumber = 'INV-' . $order->order_number;
    $paidLog = $order->paymentLogs->where('status', 'paid')->sortByDesc('id')->first();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice #{{ $invoiceNumber }} — {{ $storeName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant:ital,wght@0,500;0,600;0,700;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #78051F;
            --brand-deep: #590018;
            --blush: #EAD8D4;
            --ivory: #FAF6F4;
            --ink: #2A1519;
            --muted: #6E565B;
            --border: #E5D4D0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Jost', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--ivory);
            color: var(--ink);
            line-height: 1.55;
            padding: 32px 16px 48px;
            -webkit-font-smoothing: antialiased;
        }

        .toolbar {
            max-width: 860px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .toolbar-note {
            font-size: 13px;
            color: var(--muted);
            letter-spacing: 0.03em;
        }

        .btn-print {
            background: var(--brand);
            color: #FFFFFF;
            border: 1px solid var(--brand-deep);
            padding: 10px 22px;
            font-family: 'Jost', sans-serif;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            border-radius: 4px;
            transition: background 0.2s ease;
        }

        .btn-print:hover {
            background: var(--brand-deep);
        }

        .invoice-sheet {
            max-width: 860px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid var(--border);
            box-shadow: 0 18px 45px rgba(89, 0, 24, 0.08);
            overflow: hidden;
        }

        .invoice-header {
            background: linear-gradient(135deg, var(--brand-deep) 0%, var(--brand) 100%);
            color: #FFFFFF;
            padding: 36px 42px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            border-bottom: 4px solid var(--blush);
        }

        .brand-title {
            font-family: 'Cormorant', Georgia, serif;
            font-size: 34px;
            font-weight: 600;
            letter-spacing: 0.04em;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .store-meta {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.88);
            max-width: 340px;
        }

        .invoice-badge {
            text-align: right;
        }

        .invoice-label {
            font-size: 11px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--blush);
            margin-bottom: 4px;
        }

        .invoice-number {
            font-family: 'Cormorant', Georgia, serif;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 0.03em;
            margin-bottom: 6px;
        }

        .invoice-date {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
        }

        .invoice-body {
            padding: 36px 42px;
        }

        .grid-two {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .info-card {
            background: var(--ivory);
            border: 1px solid var(--border);
            border-left: 3px solid var(--brand);
            padding: 18px 20px;
        }

        .info-heading {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--brand);
            margin-bottom: 10px;
        }

        .info-name {
            font-family: 'Cormorant', Georgia, serif;
            font-size: 21px;
            font-weight: 600;
            color: var(--brand-deep);
            margin-bottom: 4px;
        }

        .info-line {
            font-size: 13.5px;
            color: var(--ink);
            margin-bottom: 2px;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 13.5px;
            padding: 4px 0;
            border-bottom: 1px dashed var(--border);
        }

        .meta-row:last-child {
            border-bottom: none;
        }

        .meta-key {
            color: var(--muted);
        }

        .meta-val {
            font-weight: 500;
            color: var(--ink);
            text-transform: capitalize;
        }

        table.items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }

        table.items-table thead th {
            background: var(--blush);
            color: var(--brand-deep);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            text-align: left;
            padding: 12px 14px;
            border-bottom: 2px solid var(--brand);
        }

        table.items-table thead th.num,
        table.items-table tbody td.num {
            text-align: right;
        }

        table.items-table thead th.center,
        table.items-table tbody td.center {
            text-align: center;
        }

        table.items-table tbody td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: top;
        }

        .item-name {
            font-weight: 500;
            color: var(--ink);
        }

        .item-variant {
            font-size: 12.5px;
            color: var(--muted);
            margin-top: 2px;
        }

        .summary-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
            flex-wrap: wrap;
        }

        .tax-note {
            max-width: 360px;
            font-size: 12.5px;
            color: var(--muted);
        }

        .totals-box {
            width: 100%;
            max-width: 340px;
            margin-left: auto;
            border: 1px solid var(--border);
            background: var(--ivory);
            padding: 16px 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            padding: 5px 0;
        }

        .total-row.discount {
            color: var(--brand);
        }

        .total-row.grand {
            margin-top: 8px;
            padding-top: 10px;
            border-top: 2px solid var(--brand);
            font-family: 'Cormorant', Georgia, serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--brand-deep);
        }

        .invoice-footer {
            background: var(--ivory);
            border-top: 1px solid var(--border);
            padding: 20px 42px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            font-size: 12.5px;
            color: var(--muted);
        }

        @media (max-width: 680px) {
            .invoice-header,
            .invoice-body,
            .invoice-footer {
                padding: 24px 20px;
            }
            .invoice-header {
                flex-direction: column;
            }
            .invoice-badge {
                text-align: left;
            }
            .grid-two {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            body {
                background: #FFFFFF;
                padding: 0;
            }
            .toolbar {
                display: none !important;
            }
            .invoice-sheet {
                border: none;
                box-shadow: none;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <span class="toolbar-note">Tax Invoice &bull; Order #{{ $order->order_number }}</span>
        <button type="button" class="btn-print" onclick="window.print()">Print / Save PDF</button>
    </div>

    <div class="invoice-sheet">
        <header class="invoice-header">
            <div>
                <h1 class="brand-title">{{ $storeName }}</h1>
                <div class="store-meta">
                    @if($storeAddress)
                        <div>{{ $storeAddress }}</div>
                    @endif
                    @if($storePhone)
                        <div>Phone: {{ $storePhone }}</div>
                    @endif
                    @if($storeEmail)
                        <div>Email: {{ $storeEmail }}</div>
                    @endif
                    @if($storeGstin)
                        <div>GSTIN: {{ $storeGstin }}</div>
                    @endif
                </div>
            </div>
            <div class="invoice-badge">
                <div class="invoice-label">GST / Tax Invoice</div>
                <div class="invoice-number">#{{ $invoiceNumber }}</div>
                <div class="invoice-date">Issued: {{ $order->created_at?->format('d M Y, h:i A') }}</div>
                <div class="invoice-date">Order Ref: {{ $order->order_number }}</div>
            </div>
        </header>

        <main class="invoice-body">
            <div class="grid-two">
                <section class="info-card">
                    <div class="info-heading">Billed &amp; Shipped To</div>
                    <div class="info-name">{{ $order->customer_name }}</div>
                    @if(!empty($shippingAddr['address']))
                        <div class="info-line">{{ $shippingAddr['address'] }}</div>
                    @endif
                    <div class="info-line">
                        {{ implode(', ', array_filter([
                            $shippingAddr['city'] ?? null,
                            $shippingAddr['state'] ?? null,
                            $shippingAddr['zip'] ?? null,
                        ])) }}
                    </div>
                    <div class="info-line">{{ $shippingAddr['country'] ?? 'India' }}</div>
                    @if($order->customer_phone)
                        <div class="info-line">Phone: {{ $order->customer_phone }}</div>
                    @endif
                    @if($order->customer_email)
                        <div class="info-line">Email: {{ $order->customer_email }}</div>
                    @endif
                </section>

                <section class="info-card">
                    <div class="info-heading">Payment &amp; Fulfillment</div>
                    <div class="meta-row">
                        <span class="meta-key">Payment Method</span>
                        <span class="meta-val">{{ strtoupper((string) $order->payment_method) }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Payment Status</span>
                        <span class="meta-val">{{ $order->payment_status }}</span>
                    </div>
                    @if($paidLog?->gateway_payment_id)
                        <div class="meta-row">
                            <span class="meta-key">Transaction ID</span>
                            <span class="meta-val">{{ $paidLog->gateway_payment_id }}</span>
                        </div>
                    @endif
                    <div class="meta-row">
                        <span class="meta-key">Order Status</span>
                        <span class="meta-val">{{ $order->order_status }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Shipping Method</span>
                        <span class="meta-val">{{ $order->shippingMethod?->name ?? 'Standard Discreet Delivery' }}</span>
                    </div>
                    @if($order->courier_name || $order->tracking_number)
                        <div class="meta-row">
                            <span class="meta-key">Tracking</span>
                            <span class="meta-val">
                                {{ trim(($order->courier_name ? strtoupper($order->courier_name) . ' · ' : '') . ($order->tracking_number ?? '')) }}
                            </span>
                        </div>
                    @endif
                </section>
            </div>

            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item Description</th>
                        <th>SKU</th>
                        <th class="center">Qty</th>
                        <th class="num">Unit Price</th>
                        <th class="num">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="item-name">{{ $item->product_name }}</div>
                                @if(!empty($item->variant_details['name']))
                                    <div class="item-variant">Variant: {{ $item->variant_details['name'] }}</div>
                                @endif
                            </td>
                            <td>{{ $item->sku ?: '—' }}</td>
                            <td class="center">{{ $item->quantity }}</td>
                            <td class="num">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="num">₹{{ number_format((float) $item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="summary-wrap">
                <div class="tax-note">
                    All prices are inclusive of applicable GST. This is a computer-generated tax invoice and does not require a physical signature.
                </div>

                <div class="totals-box">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span>₹{{ number_format((float) $order->subtotal, 2) }}</span>
                    </div>
                    @if((float) $order->discount_amount > 0)
                        <div class="total-row discount">
                            <span>
                                Discount
                                @if($order->coupon_code)
                                    ({{ $order->coupon_code }})
                                @endif
                            </span>
                            <span>−₹{{ number_format((float) $order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="total-row">
                        <span>Shipping</span>
                        <span>
                            {{ (float) $order->shipping_charge > 0 ? '₹' . number_format((float) $order->shipping_charge, 2) : 'Complimentary' }}
                        </span>
                    </div>
                    <div class="total-row grand">
                        <span>Grand Total</span>
                        <span>₹{{ number_format((float) $order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </main>

        <footer class="invoice-footer">
            <span>Thank you for shopping with {{ $storeName }}.</span>
            <span>Discreet Packaging Guaranteed</span>
        </footer>
    </div>
</body>
</html>
