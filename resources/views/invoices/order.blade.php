@php
    $storeName = \App\Models\Setting::getValue('site_name', 'The Secret Boutique');
    $storeAddress = \App\Models\Setting::getValue('site_address', \App\Models\Setting::getValue('store_address', 'Mumbai, Maharashtra, India'));
    $storePhone = \App\Models\Setting::getValue('site_phone', \App\Models\Setting::getValue('contact_phone', ''));
    $storeEmail = \App\Models\Setting::getValue('site_email', \App\Models\Setting::getValue('contact_email', 'care@thesecretboutique.in'));
    $storeGstin = \App\Models\Setting::getValue('gstin', \App\Models\Setting::getValue('gst_number', ''));
    $storePan = \App\Models\Setting::getValue('pan_number', '');
    $storeCin = \App\Models\Setting::getValue('cin_number', '');
    
    $shippingAddr = is_array($order->shipping_address) ? $order->shipping_address : [];
    $billingAddr = is_array($order->billing_address) ? $order->billing_address : [];
    
    $invoiceNumber = 'INV-' . $order->order_number;
    $invoiceDate = $order->created_at?->format('d/m/Y') ?? now()->format('d/m/Y');
    $dueDate = $order->created_at?->addDays(30)->format('d/m/Y') ?? now()->addDays(30)->format('d/m/Y');
    
    $paidLog = $order->paymentLogs->where('status', 'paid')->sortByDesc('id')->first();
    
    // Calculate GST breakdown
    $subtotal = (float) ($order->subtotal ?? 0);
    $discount = (float) ($order->discount_amount ?? 0);
    $shipping = (float) ($order->shipping_charge ?? 0);
    $total = (float) ($order->total_amount ?? 0);
    
    // Assuming 18% GST on taxable amount (adjust as per actual GST rates)
    $taxableAmount = $subtotal - $discount + $shipping;
    $gstRate = 18;
    $cgst = round($taxableAmount * ($gstRate / 2) / 100, 2);
    $sgst = round($taxableAmount * ($gstRate / 2) / 100, 2);
    $igst = 0; // For inter-state
    
    // Determine if inter-state (different state)
    $storeState = 'Maharashtra'; // Default store state
    $customerState = $shippingAddr['state'] ?? $billingAddr['state'] ?? '';
    $isInterState = $customerState && strtolower($customerState) !== strtolower($storeState);
    
    if ($isInterState) {
        $igst = round($taxableAmount * $gstRate / 100, 2);
        $cgst = 0;
        $sgst = 0;
    }
    
    $totalGst = $cgst + $sgst + $igst;
    $grandTotal = $taxableAmount + $totalGst;
    
    // Round to nearest rupee
    $roundOff = round($grandTotal) - $grandTotal;
    $grandTotalRounded = round($grandTotal);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice #{{ $invoiceNumber }} — {{ $storeName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a1a2e;
            --primary-dark: #0f0f1a;
            --accent: #78051F;
            --accent-light: #9b1a3a;
            --bg: #ffffff;
            --bg-alt: #f8f9fa;
            --border: #e0e0e0;
            --border-dark: #d0d0d0;
            --text: #1a1a2e;
            --text-muted: #6b7280;
            --text-light: #9ca3af;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        @page {
            size: A4;
            margin: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f5f5f5;
            color: var(--text);
            line-height: 1.5;
            font-size: 12px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            background: var(--bg);
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            min-height: 297mm;
        }

        .page {
            padding: 20mm 15mm 15mm;
        }

        /* Header Section */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--primary);
        }

        .company-info {
            flex: 1;
            max-width: 60%;
        }

        .company-logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .company-tagline {
            font-size: 11px;
            color: var(--text-muted);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .company-details {
            font-size: 10px;
            color: var(--text-muted);
            line-height: 1.7;
        }

        .company-details strong {
            color: var(--text);
            font-weight: 600;
        }

        .invoice-title-section {
            text-align: right;
            flex: 1;
        }

        .invoice-badge {
            background: var(--accent);
            color: white;
            padding: 8px 16px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 12px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .invoice-number-block {
            background: var(--bg-alt);
            border: 1px solid var(--border);
            padding: 16px;
            border-radius: 4px;
        }

        .invoice-number-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 11px;
        }

        .invoice-number-row:last-child {
            margin-bottom: 0;
        }

        .invoice-number-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .invoice-number-value {
            font-weight: 600;
            color: var(--text);
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Address Section */
        .address-section {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        .address-box {
            background: var(--bg-alt);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 16px;
        }

        .address-label {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 10px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .address-name {
            font-weight: 600;
            font-size: 13px;
            color: var(--text);
            margin-bottom: 6px;
        }

        .address-line {
            font-size: 10px;
            color: var(--text-muted);
            line-height: 1.8;
            white-space: pre-line;
        }

        .address-line strong {
            color: var(--text);
            font-weight: 500;
        }

        /* Table Section */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }

        .items-table thead {
            background: var(--primary);
            color: white;
        }

        .items-table th {
            padding: 12px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 10px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-family: 'Space Grotesk', sans-serif;
        }

        .items-table th.text-right,
        .items-table td.text-right {
            text-align: right;
        }

        .items-table th.text-center,
        .items-table td.text-center {
            text-align: center;
        }

        .items-table tbody tr {
            border-bottom: 1px solid var(--border);
        }

        .items-table tbody tr:last-child {
            border-bottom: 2px solid var(--primary);
        }

        .items-table tbody tr:hover {
            background: var(--bg-alt);
        }

        .items-table td {
            padding: 12px 10px;
            vertical-align: top;
        }

        .item-name {
            font-weight: 500;
            color: var(--text);
            margin-bottom: 2px;
        }

        .item-sku {
            font-size: 9px;
            color: var(--text-light);
            font-family: 'Space Grotesk', sans-serif;
        }

        .item-variant {
            font-size: 9.5px;
            color: var(--text-muted);
            font-style: italic;
        }

        /* Totals Section */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .totals-box {
            width: 320px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 11px;
        }

        .totals-row:last-child {
            border-bottom: none;
        }

        .totals-row.subtotal {
            background: var(--bg-alt);
        }

        .totals-row.discount {
            color: var(--accent);
        }

        .totals-row.tax {
            background: #fffbeb;
            color: var(--warning);
        }

        .totals-row.grand {
            background: var(--primary);
            color: white;
            font-weight: 700;
            font-size: 14px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .totals-label {
            font-weight: 500;
        }

        .totals-value {
            font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Tax Breakdown */
        .tax-breakdown {
            margin-top: 16px;
            padding: 16px;
            background: var(--bg-alt);
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 10px;
        }

        .tax-breakdown h4 {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 12px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .tax-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .tax-item {
            background: var(--bg);
            padding: 12px;
            border-radius: 4px;
            border: 1px solid var(--border);
            text-align: center;
        }

        .tax-item-label {
            font-size: 9px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .tax-item-rate {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            font-family: 'Space Grotesk', sans-serif;
            margin-bottom: 2px;
        }

        .tax-item-amount {
            font-size: 11px;
            color: var(--accent);
            font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Footer Section */
        .invoice-footer {
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 24px;
        }

        .footer-section h4 {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 10px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .footer-section p {
            font-size: 10px;
            color: var(--text-muted);
            line-height: 1.8;
        }

        .footer-section p strong {
            color: var(--text);
        }

        .bank-details {
            font-size: 9px;
            line-height: 1.7;
        }

        .bank-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .bank-label {
            color: var(--text-muted);
        }

        .bank-value {
            color: var(--text);
            font-weight: 500;
            font-family: 'Space Grotesk', sans-serif;
        }

        .declaration {
            margin-top: 24px;
            padding: 16px;
            background: var(--bg-alt);
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 9.5px;
            color: var(--text-muted);
            line-height: 1.7;
        }

        .declaration strong {
            color: var(--text);
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px dashed var(--border);
        }

        .signature-box {
            text-align: center;
            width: 180px;
        }

        .signature-line {
            width: 100%;
            height: 1px;
            background: var(--border);
            margin-bottom: 8px;
        }

        .signature-label {
            font-size: 9px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Space Grotesk', sans-serif;
        }

        .watermark {
            position: fixed;
            bottom: 50%;
            right: 10%;
            transform: translateY(50%) rotate(-45deg);
            font-size: 80px;
            font-weight: 700;
            color: rgba(120, 5, 31, 0.03);
            font-family: 'Space Grotesk', sans-serif;
            pointer-events: none;
            z-index: -1;
            white-space: nowrap;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .invoice-container {
                box-shadow: none;
                max-width: 100%;
                min-height: auto;
            }
            .page {
                padding: 15mm 10mm;
            }
            .watermark {
                display: none;
            }
        }

        /* Responsive for screen view */
        @media (max-width: 768px) {
            .address-section {
                grid-template-columns: 1fr;
            }
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .tax-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .totals-box {
                width: 100%;
            }
        }

        /* Amount in Words */
        .amount-words {
            margin-top: 16px;
            padding: 12px 16px;
            background: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 4px;
            font-size: 10px;
            color: #92400e;
        }

        .amount-words strong {
            color: #78350f;
        }
    </style>
</head>
<body>
    <div class="watermark">{{ $storeName }}</div>
    
    <div class="invoice-container">
        <div class="page">
            
            <!-- Header -->
            <header class="invoice-header">
                <div class="company-info">
                    <div class="company-logo">{{ $storeName }}</div>
                    <div class="company-tagline">Intimate Luxury &amp; Wellness</div>
                    <div class="company-details">
                        @if($storeAddress)
                            <div><strong>Address:</strong> {{ $storeAddress }}</div>
                        @endif
                        @if($storePhone)
                            <div><strong>Phone:</strong> {{ $storePhone }}</div>
                        @endif
                        @if($storeEmail)
                            <div><strong>Email:</strong> {{ $storeEmail }}</div>
                        @endif
                        @if($storeGstin)
                            <div><strong>GSTIN:</strong> {{ $storeGstin }}</div>
                        @endif
                        @if($storePan)
                            <div><strong>PAN:</strong> {{ $storePan }}</div>
                        @endif
                        @if($storeCin)
                            <div><strong>CIN:</strong> {{ $storeCin }}</div>
                        @endif
                    </div>
                </div>
                <div class="invoice-title-section">
                    <div class="invoice-badge">Tax Invoice</div>
                    <div class="invoice-number-block">
                        <div class="invoice-number-row">
                            <span class="invoice-number-label">Invoice No.</span>
                            <span class="invoice-number-value">#{{ $invoiceNumber }}</span>
                        </div>
                        <div class="invoice-number-row">
                            <span class="invoice-number-label">Invoice Date</span>
                            <span class="invoice-number-value">{{ $invoiceDate }}</span>
                        </div>
                        <div class="invoice-number-row">
                            <span class="invoice-number-label">Order No.</span>
                            <span class="invoice-number-value">{{ $order->order_number }}</span>
                        </div>
                        <div class="invoice-number-row">
                            <span class="invoice-number-label">Order Date</span>
                            <span class="invoice-number-value">{{ $order->created_at?->format('d/m/Y') }}</span>
                        </div>
                        @if($paidLog)
                        <div class="invoice-number-row">
                            <span class="invoice-number-label">Payment Ref.</span>
                            <span class="invoice-number-value">{{ $paidLog->gateway_payment_id ?? $paidLog->id }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </header>

            <!-- Address Section -->
            <section class="address-section">
                <div class="address-box">
                    <div class="address-label">Bill To</div>
                    <div class="address-name">{{ $order->customer_name }}</div>
                    <div class="address-line">
                        @if(!empty($billingAddr['address']))
                            {{ $billingAddr['address'] }}
                        @elseif(!empty($shippingAddr['address']))
                            {{ $shippingAddr['address'] }}
                        @endif
                        @if(!empty($billingAddr['city']) || !empty($billingAddr['state']) || !empty($billingAddr['zip']))
                            <br>{{ implode(', ', array_filter([
                                $billingAddr['city'] ?? $shippingAddr['city'] ?? null,
                                $billingAddr['state'] ?? $shippingAddr['state'] ?? null,
                                $billingAddr['zip'] ?? $shippingAddr['zip'] ?? null,
                            ])) }}
                        @endif
                        <br>{{ $billingAddr['country'] ?? $shippingAddr['country'] ?? 'India' }}
                        @if($order->customer_phone)
                            <br><strong>Phone:</strong> {{ $order->customer_phone }}
                        @endif
                        @if($order->customer_email)
                            <br><strong>Email:</strong> {{ $order->customer_email }}
                        @endif
                    </div>
                </div>

                <div class="address-box">
                    <div class="address-label">Ship To</div>
                    <div class="address-name">{{ $shippingAddr['name'] ?? $order->customer_name }}</div>
                    <div class="address-line">
                        @if(!empty($shippingAddr['address']))
                            {{ $shippingAddr['address'] }}
                        @endif
                        @if(!empty($shippingAddr['city']) || !empty($shippingAddr['state']) || !empty($shippingAddr['zip']))
                            <br>{{ implode(', ', array_filter([
                                $shippingAddr['city'] ?? null,
                                $shippingAddr['state'] ?? null,
                                $shippingAddr['zip'] ?? null,
                            ])) }}
                        @endif
                        <br>{{ $shippingAddr['country'] ?? 'India' }}
                        @if(!empty($shippingAddr['phone']))
                            <br><strong>Phone:</strong> {{ $shippingAddr['phone'] }}
                        @endif
                    </div>
                </div>

                <div class="address-box">
                    <div class="address-label">Payment &amp; Shipping</div>
                    <div class="address-line">
                        <strong>Payment Mode:</strong> {{ strtoupper($order->payment_method) }}
                        <br><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}
                        @if($order->is_cod)
                            <br><strong>Type:</strong> Cash on Delivery
                        @endif
                        @if($paidLog?->gateway_payment_id)
                            <br><strong>Txn ID:</strong> {{ $paidLog->gateway_payment_id }}
                        @endif
                        <br><strong>Order Status:</strong> {{ ucfirst($order->order_status) }}
                        <br><strong>Shipping:</strong> {{ $order->shippingMethod?->name ?? 'Standard Discreet Delivery' }}
                        @if($order->courier_name || $order->tracking_number)
                            <br><strong>Tracking:</strong> {{ trim(($order->courier_name ? strtoupper($order->courier_name) . ' · ' : '') . ($order->tracking_number ?? '')) }}
                        @endif
                    </div>
                </div>
            </section>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 42%;">Description</th>
                        <th style="width: 12%;" class="text-center">HSN/SAC</th>
                        <th style="width: 8%;" class="text-center">Qty</th>
                        <th style="width: 12%;" class="text-right">Unit Price</th>
                        <th style="width: 8%;" class="text-center">Disc. %</th>
                        <th style="width: 10%;" class="text-right">Taxable Amt</th>
                        <th style="width: 8%;" class="text-center">GST %</th>
                        <th style="width: 10%;" class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $itemIndex = 0;
                    @endphp
                    @foreach($order->items as $item)
                        @php
                            $itemIndex++;
                            $unitPrice = (float) $item->unit_price;
                            $quantity = (int) $item->quantity;
                            $itemDiscount = (float) ($item->discount_amount ?? 0);
                            $discountPercent = $unitPrice > 0 ? round(($itemDiscount / ($unitPrice * $quantity)) * 100, 2) : 0;
                            $taxableAmt = ($unitPrice * $quantity) - $itemDiscount;
                            $itemGstRate = 18; // Default GST rate
                            $itemGstAmt = round($taxableAmt * $itemGstRate / 100, 2);
                            $itemTotal = $taxableAmt + $itemGstAmt;
                        @endphp
                        <tr>
                            <td>
                                <div class="item-name">{{ $itemIndex }}. {{ $item->product_name }}</div>
                                @if($item->sku)
                                    <div class="item-sku">SKU: {{ $item->sku }}</div>
                                @endif
                                @if(!empty($item->variant_details['name']))
                                    <div class="item-variant">{{ $item->variant_details['name'] }}</div>
                                @endif
                            </td>
                            <td class="text-center">961900</td>
                            <td class="text-center">{{ $quantity }}</td>
                            <td class="text-right">₹{{ number_format($unitPrice, 2) }}</td>
                            <td class="text-center">{{ $discountPercent > 0 ? $discountPercent . '%' : '—' }}</td>
                            <td class="text-right">₹{{ number_format($taxableAmt, 2) }}</td>
                            <td class="text-center">{{ $itemGstRate }}%</td>
                            <td class="text-right"><strong>₹{{ number_format($itemTotal, 2) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Tax Breakdown -->
            <section class="tax-breakdown">
                <h4>GST Breakdown</h4>
                <div class="tax-grid">
                    <div class="tax-item">
                        <div class="tax-item-label">Taxable Amount</div>
                        <div class="tax-item-amount">₹{{ number_format($taxableAmount, 2) }}</div>
                    </div>
                    @if($isInterState)
                        <div class="tax-item">
                            <div class="tax-item-label">IGST ({{ $gstRate }}%)</div>
                            <div class="tax-item-rate">{{ $gstRate }}%</div>
                            <div class="tax-item-amount">₹{{ number_format($igst, 2) }}</div>
                        </div>
                        <div class="tax-item">
                            <div class="tax-item-label">CGST</div>
                            <div class="tax-item-rate">0%</div>
                            <div class="tax-item-amount">₹0.00</div>
                        </div>
                        <div class="tax-item">
                            <div class="tax-item-label">SGST</div>
                            <div class="tax-item-rate">0%</div>
                            <div class="tax-item-amount">₹0.00</div>
                        </div>
                    @else
                        <div class="tax-item">
                            <div class="tax-item-label">IGST</div>
                            <div class="tax-item-rate">0%</div>
                            <div class="tax-item-amount">₹0.00</div>
                        </div>
                        <div class="tax-item">
                            <div class="tax-item-label">CGST ({{ $gstRate/2 }}%)</div>
                            <div class="tax-item-rate">{{ $gstRate/2 }}%</div>
                            <div class="tax-item-amount">₹{{ number_format($cgst, 2) }}</div>
                        </div>
                        <div class="tax-item">
                            <div class="tax-item-label">SGST ({{ $gstRate/2 }}%)</div>
                            <div class="tax-item-rate">{{ $gstRate/2 }}%</div>
                            <div class="tax-item-amount">₹{{ number_format($sgst, 2) }}</div>
                        </div>
                    @endif
                </div>
            </section>

            <!-- Totals -->
            <div class="totals-section">
                <div class="totals-box">
                    <div class="totals-row subtotal">
                        <span class="totals-label">Subtotal</span>
                        <span class="totals-value">₹{{ number_format($subtotal, 2) }}</span>
                    </div>
                    @if($discount > 0)
                        <div class="totals-row discount">
                            <span class="totals-label">Discount @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span>
                            <span class="totals-value">− ₹{{ number_format($discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="totals-row">
                        <span class="totals-label">Shipping Charges</span>
                        <span class="totals-value">₹{{ number_format($shipping, 2) }}</span>
                    </div>
                    <div class="totals-row tax">
                        <span class="totals-label">Total GST (@if($isInterState)IGST @else CGST + SGST @endif)</span>
                        <span class="totals-value">₹{{ number_format($totalGst, 2) }}</span>
                    </div>
                    @if($roundOff != 0)
                        <div class="totals-row">
                            <span class="totals-label">Round Off</span>
                            <span class="totals-value">{{ $roundOff > 0 ? '+' : '' }}₹{{ number_format($roundOff, 2) }}</span>
                        </div>
                    @endif
                    <div class="totals-row grand">
                        <span class="totals-label">Grand Total</span>
                        <span class="totals-value">₹{{ number_format($grandTotalRounded, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Amount in Words -->
            <div class="amount-words">
                <strong>Amount in Words:</strong> {{ \App\Helpers\NumberToWords::convert($grandTotalRounded) }} Rupees Only
            </div>

            <!-- Footer -->
            <footer class="invoice-footer">
                <div class="footer-grid">
                    <div class="footer-section">
                        <h4>Terms &amp; Conditions</h4>
                        <p>
                            1. All disputes subject to {{ $storeAddress ? explode(',', $storeAddress)[0] : 'Mumbai' }} jurisdiction only.<br>
                            2. Goods once sold will not be taken back or exchanged.<br>
                            3. Interest @ 18% p.a. will be charged if payment not made within due date.<br>
                            4. This is a computer-generated invoice and does not require physical signature.
                        </p>
                    </div>

                    <div class="footer-section">
                        <h4>Bank Details</h4>
                        <div class="bank-details">
                            @php
                                $bankName = \App\Models\Setting::getValue('bank_name', '');
                                $bankAccount = \App\Models\Setting::getValue('bank_account', '');
                                $bankIfsc = \App\Models\Setting::getValue('bank_ifsc', '');
                                $bankBranch = \App\Models\Setting::getValue('bank_branch', '');
                            @endphp
                            @if($bankName)
                                <div class="bank-row">
                                    <span class="bank-label">Bank:</span>
                                    <span class="bank-value">{{ $bankName }}</span>
                                </div>
                            @endif
                            @if($bankAccount)
                                <div class="bank-row">
                                    <span class="bank-label">A/c No:</span>
                                    <span class="bank-value">{{ $bankAccount }}</span>
                                </div>
                            @endif
                            @if($bankIfsc)
                                <div class="bank-row">
                                    <span class="bank-label">IFSC:</span>
                                    <span class="bank-value">{{ $bankIfsc }}</span>
                                </div>
                            @endif
                            @if($bankBranch)
                                <div class="bank-row">
                                    <span class="bank-label">Branch:</span>
                                    <span class="bank-value">{{ $bankBranch }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="footer-section">
                        <h4>Certification</h4>
                        <p>
                            Certified that the particulars given above are true and correct and the amount indicated represents the price actually charged and there is no flow of additional consideration directly or indirectly from the buyer.
                        </p>
                    </div>
                </div>

                <div class="declaration">
                    <strong>Declaration:</strong> We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct. This invoice is issued in accordance with the provisions of GST Act, 2017.
                </div>

                <div class="signature-section">
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">Authorised Signatory</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">For {{ $storeName }}</div>
                    </div>
                </div>
            </footer>

        </div>
    </div>

    <script>
        // Auto-print on load if ?print=1 in URL
        (function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('print') === '1') {
                window.onload = function() {
                    window.print();
                };
            }
        })();
    </script>
</body>
</html>