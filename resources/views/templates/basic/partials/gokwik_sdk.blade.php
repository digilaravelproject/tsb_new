@php
    $gkService = app(\App\Services\GoKwikService::class);
    $gkMasterDisabled = $gkService->isMasterDisabled();
    $gkCfg = $gkMasterDisabled ? ['enabled' => false, 'kwikpass_enabled' => false] : $gkService->frontendConfig();
@endphp

@if (! $gkMasterDisabled && ($gkCfg['enabled'] || $gkCfg['kwikpass_enabled']))
    @if ($gkCfg['kwikpass_enabled'] && $gkCfg['merchant_id'] !== '')
        <script id="kwikpass-init">
            window.merchantInfo = {
                ...window.merchantInfo,
                mid: @json($gkCfg['merchant_id']),
                environment: @json($gkCfg['environment']),
                integrationType: "CUSTOM",
                gkPlatform: "custom",
                type: "merchantInfo"
            };
        </script>
        <script id="kwikpass-core" src="{{ $gkCfg['pdp_base_url'] }}/kwikpass/non-shopify-core-functions.min.js" defer></script>
        <script src="{{ $gkCfg['pdp_base_url'] }}/kwikpass/plugin/build/kp-merchant-v2.js" defer
                onload="window.dispatchEvent(new CustomEvent('kp-script-loaded'))"></script>
    @endif

    @if ($gkCfg['enabled'])
        <script src="{{ $gkCfg['checkout_js_url'] }}" defer></script>
    @endif

    @php
        $gkJsConfig = [
            'enabled' => $gkCfg['enabled'],
            'kwikpass_enabled' => $gkCfg['kwikpass_enabled'],
            'environment' => $gkCfg['environment'],
            'merchant_id' => $gkCfg['merchant_id'],
            'session_url' => route('gokwik.session'),
            'verify_url' => route('gokwik.verify_payment'),
            'session_login_url' => route('gokwik.session_login'),
            'checkout_fallback_url' => route('checkout.shipping.info'),
        ];
    @endphp

    <script>
        window.TSB_GOKWIK_CONFIG = @json($gkJsConfig);

        window.tsbCsrfToken = function () {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        };

        window.tsbOpenKwikPassLogin = function () {
            if (typeof handleCustomLogin === 'function') {
                handleCustomLogin(true);
                return;
            }
            if (window.__KP_LOGIN_SDK_INSTANCE__ && typeof window.__KP_LOGIN_SDK_INSTANCE__.handleCustomLogin === 'function') {
                window.__KP_LOGIN_SDK_INSTANCE__.handleCustomLogin(true);
                return;
            }
            alert('KwikPass login modal is still loading or credentials are not active.');
        };

        window.tsbLaunchGoKwikCheckout = async function (btnEl = null, shippingMethodId = null) {
            const cfg = window.TSB_GOKWIK_CONFIG || {};
            if (!cfg.enabled) {
                window.location.href = cfg.checkout_fallback_url;
                return;
            }

            const origHtml = btnEl ? btnEl.innerHTML : null;
            if (btnEl) {
                btnEl.disabled = true;
                btnEl.innerHTML = '<span>Starting GoKwik...</span>';
            }

            try {
                const res = await fetch(cfg.session_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': window.tsbCsrfToken(),
                    },
                    body: JSON.stringify({ shipping_method_id: shippingMethodId }),
                });
                const json = await res.json();
                if (!res.ok || !json.status) {
                    alert(json.message || 'Unable to start GoKwik checkout session.');
                    return;
                }

                const payload = json.data || {};
                const hasGokwikSdk = window.gokwikSdk && typeof window.gokwikSdk.initCheckout === 'function';
                const openModal = window.GoKwikCheckout && typeof window.GoKwikCheckout.open === 'function';

                if (hasGokwikSdk) {
                    window.gokwikSdk.initCheckout({
                        mid: payload.merchant_id,
                        environment: payload.environment,
                        type: 'merchantInfo',
                        requestId: payload.checkout_token,
                        cart_id: payload.checkout_token,
                        order_details: payload.order_payload,
                        merchantParams: {
                            merchantCheckoutId: payload.checkout_token,
                        },
                    });
                } else if (openModal) {
                    window.GoKwikCheckout.open({
                        merchant_id: payload.merchant_id,
                        env: payload.environment,
                        checkout_token: payload.checkout_token,
                        order: payload.order_payload,
                        callback: async function (response) {
                            const verifyRes = await fetch(cfg.verify_url, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': window.tsbCsrfToken(),
                                },
                                body: JSON.stringify({
                                    merchant_order_id: payload.order_payload?.merchant_order_id,
                                    gokwik_order_id: response?.gokwik_order_id || response?.order_id || payload.order_payload?.merchant_order_id,
                                    payment_id: response?.payment_id || response?.transaction_id || null,
                                    payment_method: response?.payment_method || 'gokwik',
                                    status: response?.status || 'success',
                                    signature: response?.signature || null,
                                    shipping_address: response?.shipping_address || null,
                                }),
                            });
                            const verifyJson = await verifyRes.json();
                            if (verifyJson.status && verifyJson.redirect) {
                                window.location.href = verifyJson.redirect;
                            } else {
                                alert(verifyJson.message || 'Payment verification failed.');
                            }
                        }
                    });
                } else {
                    window.location.href = cfg.checkout_fallback_url;
                }
            } catch (err) {
                console.error('GoKwik launch error:', err);
                alert('Error connecting to GoKwik checkout. Redirecting to standard checkout.');
                window.location.href = cfg.checkout_fallback_url;
            } finally {
                if (btnEl && origHtml !== null) {
                    btnEl.disabled = false;
                    btnEl.innerHTML = origHtml;
                }
            }
        };

        window.addEventListener('kp-script-loaded', function () {
            if (typeof kpUpdateDOM === 'function') kpUpdateDOM();

            window.addEventListener('user_loggedin_merchant', async function (event) {
                const detail = event?.detail || {};
                if (!detail.merchantAuthToken) return;
                try {
                    const res = await fetch(window.TSB_GOKWIK_CONFIG.session_login_url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': window.tsbCsrfToken(),
                        },
                        body: JSON.stringify({ merchantAuthToken: detail.merchantAuthToken }),
                    });
                    const data = await res.json();
                    if (data.status) {
                        window.location.reload();
                    }
                } catch (e) {
                    console.error('KwikPass session bridge failed:', e);
                }
            });

            @if (request()->routeIs('product.detail') && isset($product))
                window.dispatchEvent(new CustomEvent('page_view_kp', {
                    detail: {
                        type: 'product',
                        data: {
                            cart_id: @json(session()->getId()),
                            product_id: @json((string) $product->id),
                            variant_id: '',
                            image_url: @json($product->mainImage() ?: ''),
                            name: @json($product->name),
                            price: @json((float) ($product->sale_price ?? $product->regular_price ?? 0)),
                            handle: @json($product->slug ?? '')
                        }
                    }
                }));
            @elseif (request()->routeIs('product.by.category') && isset($category))
                window.dispatchEvent(new CustomEvent('page_view_kp', {
                    detail: {
                        type: 'collection',
                        data: {
                            cart_id: @json(session()->getId()),
                            collection_id: @json((string) $category->id),
                            name: @json($category->name),
                            handle: @json($category->slug ?? '')
                        }
                    }
                }));
            @else
                window.dispatchEvent(new CustomEvent('page_view_kp', {
                    detail: { type: 'other', data: { cart_id: @json(session()->getId()) } }
                }));
            @endif
        });
    </script>
@endif
