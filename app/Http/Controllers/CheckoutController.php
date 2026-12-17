<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentLog;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Services\AddressService;
use App\Services\CartService;
use App\Services\GoKwikService;
use App\Services\OrderService;
use App\Services\RazorpayService;
use App\Services\ShiprocketService;
use App\Services\SmsService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected RazorpayService $razorpayService,
        protected GoKwikService $goKwikService,
        protected SmsService $smsService,
        protected ShiprocketService $shiprocketService,
        protected OrderService $orderService,
        protected AddressService $addressService,
    ) {}

    public function index(): View|RedirectResponse
    {
        $guestCheckoutEnabled = filter_var(Setting::getValue('guest_checkout', true), FILTER_VALIDATE_BOOLEAN);
        if (! $guestCheckoutEnabled && ! auth()->check()) {
            return redirect()->route('user.login')->with('error', 'Please sign in to proceed with checkout.');
        }

        $summary = $this->cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.page')->with('error', 'Your cart is empty.');
        }

        $shippingMethods = ShippingMethod::active()->get();
        $selectedShippingMethod = ShippingMethod::active()->find(session('checkout_shipping_method_id'))
            ?? $shippingMethods->first();
        $shippingCharge = $selectedShippingMethod
            ? $selectedShippingMethod->calculateCharge($summary['subtotal'])
            : 0.0;

        $razorpayEnabled = filter_var(Setting::getValue('razorpay_enabled', false), FILTER_VALIDATE_BOOLEAN);
        $codSetting = Setting::getValue('cod', Setting::getValue('cod_enabled', true));
        $codEnabled = filter_var($codSetting, FILTER_VALIDATE_BOOLEAN);

        $user = auth()->user();
        $savedAddresses = auth()->check() ? $user->addresses()->get() : collect();
        $savedAddr = session('checkout_shipping_address', []);
        if (empty($savedAddr) && $savedAddresses->isNotEmpty()) {
            $defaultAddr = $savedAddresses->firstWhere('is_default', true) ?? $savedAddresses->first();
            $savedAddr = [
                'name' => $defaultAddr->name,
                'mobile' => $defaultAddr->phone,
                'email' => $defaultAddr->email ?? $user?->email ?? '',
                'address' => $defaultAddr->address,
                'city' => $defaultAddr->city,
                'state' => $defaultAddr->state,
                'zip' => $defaultAddr->zip,
                'country' => $defaultAddr->country ?? 'India',
            ];
        } elseif (empty($savedAddr) && $user && ! empty($user->default_shipping_address)) {
            $savedAddr = is_array($user->default_shipping_address)
                ? $user->default_shipping_address
                : (array) $user->default_shipping_address;
        }

        $prefillName = trim((string) ($savedAddr['name'] ?? (($savedAddr['firstname'] ?? '').' '.($savedAddr['lastname'] ?? ''))));
        if ($prefillName === '' && $user) {
            $prefillName = trim((string) ($user->name ?? (($user->firstname ?? '').' '.($user->lastname ?? ''))));
        }

        return view('templates.basic.checkout', [
            'pageTitle' => 'Secure Checkout',
            'cartItems' => $summary['items'],
            'subtotal' => $summary['subtotal'],
            'discount' => $summary['discount'],
            'bogoDiscount' => $summary['bogo_discount'] ?? 0,
            'couponCode' => $summary['coupon_code'] ?? null,
            'total' => $summary['total'],
            'shippingMethods' => $shippingMethods,
            'selectedShippingMethod' => $selectedShippingMethod,
            'shippingCharge' => $shippingCharge,
            'grandTotal' => round($summary['total'] + $shippingCharge, 2),
            'razorpayEnabled' => $razorpayEnabled,
            'codEnabled' => $codEnabled,
            'idempotencyKey' => (string) Str::uuid(),
            'savedAddresses' => $savedAddresses,
            'prefill' => [
                'name' => $prefillName,
                'mobile' => $savedAddr['mobile'] ?? $savedAddr['phone'] ?? $user?->mobile ?? $user?->phone ?? '',
                'email' => $savedAddr['email'] ?? $user?->email ?? '',
                'address' => $savedAddr['address'] ?? '',
                'city' => $savedAddr['city'] ?? '',
                'state' => $savedAddr['state'] ?? '',
                'zip' => $savedAddr['zip'] ?? '',
                'country' => $savedAddr['country'] ?? 'India',
            ],
        ]);
    }

    public function shippingInfo(): View|RedirectResponse
    {
        $summary = $this->cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.page')->with('error', 'Your cart is empty.');
        }

        $pageTitle = 'Checkout — Shipping Information';
        $shippingAddresses = auth()->check() && auth()->user()->default_shipping_address
            ? [auth()->user()->default_shipping_address]
            : [];
        $shippingMethods = ShippingMethod::active()->get();

        return view('templates.basic.checkout_steps.shipping_info', [
            'pageTitle' => $pageTitle,
            'cartItems' => $summary['items'],
            'subtotal' => $summary['subtotal'],
            'discount' => $summary['discount'],
            'total' => $summary['total'],
            'shippingAddresses' => $shippingAddresses,
            'shippingMethods' => $shippingMethods,
            'countries' => getCountries(),
        ]);
    }

    public function storeGuestInfo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:80'],
            'lastname' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:150'],
            'mobile' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'zip' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'country' => ['nullable', 'string', 'max:80'],
        ]);

        $validated['country'] = $validated['country'] ?: 'India';
        session(['checkout_shipping_address' => $validated]);

        return redirect()->route('checkout.delivery.methods');
    }

    public function storeShippingInfo(Request $request): RedirectResponse
    {
        return $this->storeGuestInfo($request);
    }

    public function deliveryMethods(): View|RedirectResponse
    {
        $summary = $this->cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.page');
        }

        $pageTitle = 'Checkout — Delivery Method';
        $shippingMethods = ShippingMethod::active()->get();

        return view('templates.basic.checkout_steps.delivery_method', [
            'pageTitle' => $pageTitle,
            'shippingMethods' => $shippingMethods,
            'subtotal' => $summary['subtotal'],
            'discount' => $summary['discount'],
        ]);
    }

    public function selectDeliveryMethod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_method_id' => ['required', 'exists:shipping_methods,id'],
        ]);

        session(['checkout_shipping_method_id' => (int) $validated['shipping_method_id']]);

        return redirect()->route('checkout.payment.methods');
    }

    public function paymentMethods(): View|RedirectResponse
    {
        $summary = $this->cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.page');
        }

        $pageTitle = 'Checkout — Payment Method';
        $shippingMethod = ShippingMethod::active()->find(session('checkout_shipping_method_id'))
            ?? ShippingMethod::active()->first();
        $shippingCharge = $shippingMethod ? $shippingMethod->calculateCharge($summary['subtotal']) : 0.0;

        return view('templates.basic.checkout_steps.payment_methods', [
            'pageTitle' => $pageTitle,
            'cartItems' => $summary['items'],
            'subtotal' => $summary['subtotal'],
            'discount' => $summary['discount'],
            'shippingCharge' => $shippingCharge,
            'total' => round($summary['total'] + $shippingCharge, 2),
        ]);
    }

    public function complete(Request $request): View|RedirectResponse|JsonResponse
    {
        return $this->placeOrder($request);
    }

    public function placeOrder(Request $request): JsonResponse|RedirectResponse|View
    {
        $guestCheckoutEnabled = filter_var(Setting::getValue('guest_checkout', true), FILTER_VALIDATE_BOOLEAN);
        if (! $guestCheckoutEnabled && ! auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Please sign in to place your order.'], 401);
            }

            return redirect()->route('user.login')->with('error', 'Please sign in to proceed with checkout.');
        }

        $idempotencyKey = trim((string) $request->input('idempotency_key', ''));
        if ($idempotencyKey !== '') {
            $existingOrder = $this->findScopedOrderByIdempotencyKey($idempotencyKey);
            if ($existingOrder) {
                return $this->respondForExistingOrder($request, $existingOrder);
            }
        }

        $summary = $this->cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Your cart is empty.'], 422);
            }

            return redirect()->route('cart.page')->with('error', 'Your cart is empty.');
        }

        $sessionAddr = (array) session('checkout_shipping_address', []);
        $rawAddr = ($request->has('address') || $request->has('name') || empty($sessionAddr))
            ? $request->all()
            : array_merge($sessionAddr, $request->only(['idempotency_key', 'payment_method', 'shipping_method_id', 'save_address']));

        $validated = Validator::make($rawAddr, [
            'name' => ['required_without:firstname', 'nullable', 'string', 'max:160'],
            'firstname' => ['required_without:name', 'nullable', 'string', 'max:80'],
            'lastname' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:150'],
            'mobile' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'zip' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'country' => ['nullable', 'string', 'max:80'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
        ])->validate();

        if (! empty($validated['name']) && empty($validated['firstname'])) {
            $parts = preg_split('/\s+/', trim($validated['name']), 2);
            $validated['firstname'] = $parts[0] ?? 'Guest';
            $validated['lastname'] = $parts[1] ?? '';
        }

        $validated['country'] = ! empty($validated['country']) ? $validated['country'] : 'India';
        $addr = $validated;

        $razorpayEnabled = filter_var(Setting::getValue('razorpay_enabled', false), FILTER_VALIDATE_BOOLEAN);
        $codEnabled = filter_var(Setting::getValue('cod', Setting::getValue('cod_enabled', true)), FILTER_VALIDATE_BOOLEAN);

        $defaultMethod = $razorpayEnabled ? 'razorpay' : 'cod';
        $paymentMethod = $request->input('payment_method', $defaultMethod);
        if (! in_array($paymentMethod, ['razorpay', 'cod'], true)) {
            $paymentMethod = $defaultMethod;
        }

        if ($paymentMethod === 'razorpay' && ! $razorpayEnabled) {
            return $this->paymentErrorResponse($request, 'Razorpay payment is currently unavailable.');
        }
        if ($paymentMethod === 'cod' && ! $codEnabled) {
            return $this->paymentErrorResponse($request, 'Cash on Delivery is currently unavailable.');
        }

        $shippingMethodId = $request->input('shipping_method_id') ?? session('checkout_shipping_method_id');
        $shippingMethod = $shippingMethodId
            ? ShippingMethod::active()->find($shippingMethodId)
            : ShippingMethod::active()->first();

        $shippingCharge = $shippingMethod ? $shippingMethod->calculateCharge($summary['subtotal']) : 0.0;
        $totalAmount = round($summary['total'] + $shippingCharge, 2);

        try {
            $order = $this->orderService->placeCheckoutOrder(
                $summary,
                $addr,
                $paymentMethod,
                $shippingMethod,
                $shippingCharge,
                $totalAmount,
                $idempotencyKey
            );
        } catch (ValidationException $e) {
            $message = collect($e->errors())->flatten()->first() ?? 'Insufficient stock.';

            return $this->paymentErrorResponse($request, $message);
        } catch (QueryException $e) {
            if ($idempotencyKey !== '' && $this->isUniqueConstraintViolation($e)) {
                $existingOrder = $this->findScopedOrderByIdempotencyKey($idempotencyKey);
                if ($existingOrder) {
                    return $this->respondForExistingOrder($request, $existingOrder);
                }
            }

            Log::error('Checkout order creation failed', ['error' => $e->getMessage()]);

            return $this->paymentErrorResponse($request, 'Could not place order. Please try again.');
        }

        if (auth()->check()) {
            try {
                $this->addressService->saveFromCheckout(auth()->user(), $addr, $request->boolean('save_address'));
            } catch (\Throwable $e) {
                Log::warning('Saving checkout address failed', ['user_id' => auth()->id(), 'error' => $e->getMessage()]);
            }
        }

        if ($paymentMethod === 'razorpay') {
            try {
                $razorpayData = $this->razorpayService->createOrder($order);
            } catch (\Throwable $e) {
                Log::error('Razorpay order creation failed', [
                    'order_number' => $order->order_number,
                    'error' => $e->getMessage(),
                ]);

                return $this->paymentErrorResponse($request, 'Unable to initiate Razorpay payment. Please try again.');
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => true,
                    'order_number' => $order->order_number,
                    'razorpay' => $razorpayData,
                ]);
            }

            return view('templates.basic.user.payment.Razorpay', [
                'pageTitle' => 'Complete Payment — Razorpay',
                'order' => $order,
                'razorpay' => $razorpayData,
            ]);
        }

        $this->cartService->clear();
        session()->forget(['checkout_shipping_address', 'checkout_shipping_method_id']);

        if ($order->is_cod) {
            $this->autoPushToShiprocket($order);
        }

        if ($order->customer_phone) {
            try {
                $this->smsService->send(
                    $order->customer_phone,
                    "Order {$order->order_number} confirmed! Total: ₹{$order->total_amount}. Thank you for shopping with The Secret Boutique."
                );
            } catch (\Throwable $e) {
                Log::warning('Order confirmation SMS failed', ['order_number' => $order->order_number, 'error' => $e->getMessage()]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'order_number' => $order->order_number,
                'redirect' => route('checkout.confirmation', $order->order_number),
            ]);
        }

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    public function razorpayVerify(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string'],
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        $valid = $this->razorpayService->verifySignature(
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature']
        );

        if (! $valid) {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Payment signature verification failed.'], 422);
            }

            return redirect()->route('checkout.index')->with('error', 'Payment signature verification failed.');
        }

        try {
            $result = DB::transaction(function () use ($validated) {
                $order = Order::where('order_number', $validated['order_number'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->authorizeOrderAccess($order);

                if ($order->payment_method !== 'razorpay') {
                    return ['mismatch' => true, 'order' => $order, 'shouldPushShiprocket' => false];
                }

                $belongsToOrder = PaymentLog::where('order_id', $order->id)
                    ->where('gateway', 'razorpay')
                    ->where('gateway_order_id', $validated['razorpay_order_id'])
                    ->exists();

                if (! $belongsToOrder) {
                    return ['mismatch' => true, 'order' => $order, 'shouldPushShiprocket' => false];
                }

                $shouldPushShiprocket = empty($order->courier_order_id);

                if ($order->payment_status !== 'paid') {
                    $order->update([
                        'payment_status' => 'paid',
                        'order_status' => $order->order_status === 'pending' ? 'processing' : $order->order_status,
                    ]);
                }

                PaymentLog::updateOrCreate(
                    [
                        'gateway' => 'razorpay',
                        'gateway_order_id' => $validated['razorpay_order_id'],
                    ],
                    [
                        'order_id' => $order->id,
                        'gateway_payment_id' => $validated['razorpay_payment_id'],
                        'amount' => $order->total_amount,
                        'currency' => 'INR',
                        'status' => 'paid',
                        'payload' => $validated,
                    ]
                );

                return [
                    'mismatch' => false,
                    'order' => $order->fresh(),
                    'shouldPushShiprocket' => $shouldPushShiprocket,
                ];
            });
        } catch (\Throwable $e) {
            Log::error('Razorpay verification transaction failed', [
                'order_number' => $validated['order_number'],
                'error' => $e->getMessage(),
            ]);

            return $this->paymentErrorResponse($request, 'Unable to verify payment. Please contact support.');
        }

        if ($result['mismatch']) {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Razorpay order ID does not match this order.'], 403);
            }

            return redirect()->route('checkout.index')->with('error', 'Razorpay order ID does not match this order.');
        }

        $order = $result['order'];
        if ($result['shouldPushShiprocket'] && empty($order->courier_order_id)) {
            $this->autoPushToShiprocket($order);
        }

        $this->cartService->clear();
        session()->forget(['checkout_shipping_address', 'checkout_shipping_method_id']);

        if ($order->customer_phone) {
            try {
                $this->smsService->send(
                    $order->customer_phone,
                    "Payment received for order {$order->order_number}! We are preparing your discreet parcel."
                );
            } catch (\Throwable $e) {
                Log::warning('Payment confirmation SMS failed', ['order_number' => $order->order_number, 'error' => $e->getMessage()]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'redirect' => route('checkout.confirmation', $order->order_number),
            ]);
        }

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    protected function respondForExistingOrder(Request $request, Order $existingOrder): JsonResponse|RedirectResponse|View
    {
        if ($existingOrder->payment_method === 'razorpay' && $existingOrder->payment_status !== 'paid') {
            $log = PaymentLog::where('order_id', $existingOrder->id)
                ->where('gateway', 'razorpay')
                ->whereNotNull('gateway_order_id')
                ->latest()
                ->first();

            $razorpayData = $log ? [
                'razorpay_order_id' => $log->gateway_order_id,
                'key_id' => (string) Setting::getValue('razorpay_key_id', config('services.razorpay.key_id', '')),
                'amount' => (int) round((float) $existingOrder->total_amount * 100),
                'currency' => 'INR',
            ] : $this->razorpayService->createOrder($existingOrder);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => true,
                    'order_number' => $existingOrder->order_number,
                    'razorpay' => $razorpayData,
                ]);
            }

            return view('templates.basic.user.payment.Razorpay', [
                'pageTitle' => 'Complete Payment — Razorpay',
                'order' => $existingOrder,
                'razorpay' => $razorpayData,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'order_number' => $existingOrder->order_number,
                'redirect' => route('checkout.confirmation', $existingOrder->order_number),
            ]);
        }

        return redirect()->route('checkout.confirmation', $existingOrder->order_number);
    }

    protected function paymentErrorResponse(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['status' => false, 'message' => $message], 422);
        }

        return redirect()->route('checkout.index')->with('error', $message);
    }

    protected function autoPushToShiprocket(Order $order): void
    {
        $shiprocketEnabled = filter_var(Setting::getValue('shiprocket_enabled', false), FILTER_VALIDATE_BOOLEAN);
        $autoPushEnabled = filter_var(Setting::getValue('shiprocket_auto_push', false), FILTER_VALIDATE_BOOLEAN);

        if (! $shiprocketEnabled || ! $autoPushEnabled || $order->courier_order_id) {
            return;
        }

        try {
            $this->shiprocketService->createOrder($order);
        } catch (\Throwable $e) {
            Log::warning('Shiprocket auto-push failed on checkout verification', [
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function confirmation(string $orderNumber): View
    {
        $order = Order::with(['items', 'shippingMethod'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $this->authorizeOrderAccess($order);

        $pageTitle = 'Order Confirmed — '.$order->order_number;

        return view('templates.basic.checkout_steps.confirmation', compact('pageTitle', 'order'));
    }

    public function invoice(string $orderNumber): View
    {
        $order = Order::with(['items.product', 'shippingMethod', 'paymentLogs', 'user'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $this->authorizeOrderAccess($order);

        return redirect()->route('admin.orders.invoice', $order->id);
    }

    protected function authorizeOrderAccess(Order $order): void
    {
        $isOwner = (auth()->check() && (int) $order->user_id === (int) auth()->id())
            || ($order->session_id !== null && $order->session_id === session()->getId());

        if (! $isOwner) {
            abort(403, 'You are not authorized to access this order.');
        }
    }

    protected function findScopedOrderByIdempotencyKey(string $idempotencyKey): ?Order
    {
        return Order::where('idempotency_key', $idempotencyKey)
            ->where(function ($query) {
                if (auth()->check()) {
                    $query->where('user_id', auth()->id());
                } else {
                    $query->where('session_id', session()->getId());
                }
            })
            ->first();
    }

    protected function isUniqueConstraintViolation(QueryException $e): bool
    {
        $sqlState = $e->errorInfo[0] ?? $e->getCode();
        $driverCode = $e->errorInfo[1] ?? null;

        return in_array((string) $sqlState, ['23000', '23505'], true)
            || in_array((int) $driverCode, [1062, 19], true);
    }

    public function gokwikSession(Request $request): JsonResponse
    {
        if (! $this->goKwikService->isEnabled()) {
            return response()->json(['status' => false, 'message' => 'GoKwik checkout is disabled.'], 403);
        }

        $summary = $this->cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            return response()->json(['status' => false, 'message' => 'Cart is empty.'], 422);
        }

        $shippingMethodId = $request->input('shipping_method_id') ?? session('checkout_shipping_method_id');
        $shippingMethod = $shippingMethodId ? ShippingMethod::active()->find($shippingMethodId) : null;
        $shippingCharge = $shippingMethod ? $shippingMethod->calculateCharge($summary['subtotal']) : 0.0;

        try {
            $session = $this->goKwikService->createCheckoutSession($summary, auth()->user(), $shippingCharge);

            return response()->json([
                'status' => true,
                'data' => $session,
            ]);
        } catch (\Throwable $e) {
            Log::error('GoKwik session creation failed', ['error' => $e->getMessage()]);

            return response()->json(['status' => false, 'message' => 'Unable to start GoKwik checkout.'], 500);
        }
    }
}
