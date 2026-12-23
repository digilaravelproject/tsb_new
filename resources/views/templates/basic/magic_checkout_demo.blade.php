<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Razorpay Magic Checkout Demo</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6fb;
            color: #111827;
            padding: 24px 16px;
        }
        .wrap { max-width: 820px; margin: 0 auto; }
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 18px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        h1 { font-size: 22px; margin: 0; }
        h2 { font-size: 16px; margin: 0 0 12px; }
        .sub { color: #6b7280; font-size: 14px; margin: 6px 0 0; }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-warn { background: #fef3c7; color: #92400e; }
        .badge-err { background: #fee2e2; color: #991b1b; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #374151; }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }
        input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 16px;
            padding: 12px 22px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn:hover { background: #1d4ed8; }
        .btn:disabled { opacity: 0.6; cursor: not-allowed; }
        .url-row {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        .url-label { font-size: 12px; font-weight: 700; color: #374151; width: 175px; flex-shrink: 0; }
        .url-box {
            flex: 1;
            min-width: 220px;
            padding: 8px 10px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            border-radius: 6px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            color: #111827;
        }
        .copy-btn {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            background: #fff;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .copy-btn:hover { background: #f3f4f6; }
        pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 14px;
            border-radius: 10px;
            overflow-x: auto;
            font-size: 12px;
            line-height: 1.5;
            margin: 12px 0 0;
        }
        .note {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <div class="header">
            <div>
                <h1>Razorpay Magic Checkout Demo</h1>
                <p class="sub">Isolated test page — live checkout aur Shiprocket order flow untouched hai.</p>
            </div>
            <div>
                @if(!$isConfigured)
                    <span class="badge badge-err">Razorpay Keys Missing</span>
                @elseif($isTestMode)
                    <span class="badge badge-warn">Test Mode ({{ $keyIdMasked }})</span>
                @else
                    <span class="badge badge-ok">Live Mode ({{ $keyIdMasked }})</span>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <h2>1. Try Magic Checkout Popup</h2>
        <div class="grid">
            <div>
                <label for="item_name">Demo Item Name</label>
                <input id="item_name" type="text" value="Magic Checkout Demo Product">
            </div>
            <div>
                <label for="amount_inr">Unit Price (INR)</label>
                <input id="amount_inr" type="number" min="1" step="1" value="100">
            </div>
            <div>
                <label for="quantity">Quantity</label>
                <input id="quantity" type="number" min="1" max="10" value="1">
            </div>
            <div>
                <label for="phone">Mobile Number (Optional Prefill)</label>
                <input id="phone" type="tel" placeholder="9876543210">
            </div>
            <div>
                <label for="email">Email (Optional Prefill)</label>
                <input id="email" type="email" placeholder="customer@example.com">
            </div>
        </div>

        <button id="start-demo-btn" class="btn" {{ $isConfigured ? '' : 'disabled' }}>
            Open Magic Checkout Demo
        </button>

        <div id="status-msg" class="sub" style="margin-top: 12px;"></div>
        <pre id="result-output" style="display:none;"></pre>
    </div>

    <div class="card">
        <h2>2. Razorpay Dashboard URLs (Copy-Paste)</h2>
        <p class="sub" style="margin-bottom: 14px;">
            Apne Razorpay Magic Checkout Dashboard me yeh URLs daal sakte hain (public HTTPS domain par):
        </p>

        @foreach([
            'Shipping Info URL' => $urls['shipping_info'],
            'URL for get promotions' => $urls['get_promotions'],
            'URL for apply promotions' => $urls['apply_promotions'],
            'Abandoned webhook URL' => $urls['abandoned_webhook'],
        ] as $label => $url)
            <div class="url-row">
                <span class="url-label">{{ $label }}</span>
                <input class="url-box" type="text" readonly value="{{ $url }}">
                <button type="button" class="copy-btn" onclick="copyText('{{ $url }}', this)">Copy</button>
            </div>
        @endforeach

        <div class="note" style="margin-top: 14px;">
            <strong>Note:</strong> Razorpay ke servers `localhost` ko call nahi kar sakte.
            Cross-merchant saved addresses + coupons ko fully test karne ke liye yeh demo kisi live/staging HTTPS domain (ya ngrok URL) par open karein aur wahi URL Razorpay Dashboard me dalein.
            Demo coupon code: <strong>DEMO50</strong> (₹50 off).
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/magic-checkout.js"></script>
<script>
    function copyText(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const old = btn.textContent;
            btn.textContent = 'Copied!';
            setTimeout(() => { btn.textContent = old; }, 1200);
        });
    }

    const btn = document.getElementById('start-demo-btn');
    const statusMsg = document.getElementById('status-msg');
    const resultOutput = document.getElementById('result-output');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function showResult(label, data) {
        statusMsg.textContent = label;
        resultOutput.style.display = 'block';
        resultOutput.textContent = JSON.stringify(data, null, 2);
    }

    btn.addEventListener('click', async () => {
        btn.disabled = true;
        statusMsg.textContent = 'Creating Razorpay demo order...';
        resultOutput.style.display = 'none';

        try {
            const createRes = await fetch('{{ route("magic.demo.order") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    item_name: document.getElementById('item_name').value,
                    amount_inr: document.getElementById('amount_inr').value,
                    quantity: document.getElementById('quantity').value,
                    phone: document.getElementById('phone').value,
                    email: document.getElementById('email').value,
                }),
            });

            const orderData = await createRes.json();
            if (!createRes.ok || !orderData.ok) {
                showResult('Order creation failed:', orderData);
                btn.disabled = false;
                return;
            }

            const options = {
                key: orderData.key_id,
                order_id: orderData.order_id,
                amount: orderData.amount,
                currency: orderData.currency,
                name: 'Magic Checkout Demo',
                description: 'Demo Order ' + orderData.receipt,
                one_click_checkout: true,
                show_coupons: true,
                prefill: {
                    contact: orderData.prefill.contact || '',
                    email: orderData.prefill.email || '',
                },
                theme: { color: '#2563eb' },
                handler: async function (response) {
                    statusMsg.textContent = 'Verifying payment signature & fetching customer address...';
                    const verifyRes = await fetch('{{ route("magic.demo.verify") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(response),
                    });
                    const verifyData = await verifyRes.json();
                    showResult(
                        verifyData.signature_verified
                            ? 'Success! Payment verified & Razorpay order fetched:'
                            : 'Verification failed:',
                        verifyData
                    );
                    btn.disabled = false;
                },
                modal: {
                    ondismiss: function () {
                        statusMsg.textContent = 'Checkout popup closed by user.';
                        btn.disabled = false;
                    }
                }
            };

            const rzp = new Razorpay(options);
            rzp.on('payment.failed', function (err) {
                showResult('Payment failed:', err.error || err);
                btn.disabled = false;
            });
            rzp.open();
            statusMsg.textContent = 'Magic Checkout modal opened.';
        } catch (err) {
            showResult('Unexpected error:', { message: err.message });
            btn.disabled = false;
        }
    });
</script>
</body>
</html>
