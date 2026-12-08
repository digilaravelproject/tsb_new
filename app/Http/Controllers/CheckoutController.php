<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentLog;
use App\Models\ShippingMethod;
use App\Services\CartService;
use App\Services\GoKwikService;
use App\Services\RazorpayService;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected RazorpayService $razorpayService,
        protected GoKwikService $goKwikService,
        protected SmsService $smsService,
    ) {}

    public function index(): View|RedirectResponse
    {
        return $this->shippingInfo();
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
            'zip' => ['required', 'string', 'max:20'],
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
        $shippingMethod = ShippingMethod::find(session('checkout_shipping_method_id'))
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
        $summary = $this->cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Your cart is empty.'], 422);
            }

            return redirect()->route('cart.page')->with('error', 'Your cart is empty.');
        }

        $addr = session('checkout_shipping_address', []);
        if (empty($addr) || $request->has('address')) {
            $addr = $request->validate([
                'firstname' => ['required', 'string', 'max:80'],
                'lastname' => ['nullable', 'string', 'max:80'],
                'email' => ['nullable', 'email', 'max:150'],
                'mobile' => ['required', 'string', 'max:20'],
                'address' => ['required', 'string', 'max:500'],
                'city' => ['required', 'string', 'max:100'],
                'state' => ['required', 'string', 'max:100'],
                'zip' => ['required', 'string', 'max:20'],
                'country' => ['nullable', 'string', 'max:80'],
            ]);
            $addr['country'] = $addr['country'] ?: 'India';
        }

        $paymentMethod = $request->input('payment_method', 'cod');
        if (! in_array($paymentMethod, ['razorpay', 'cod', 'gokwik'], true)) {
            $paymentMethod = 'cod';
        }

        $shippingMethodId = $request->input('shipping_method_id') ?? session('checkout_shipping_method_id');
        $shippingMethod = $shippingMethodId
            ? ShippingMethod::active()->find($shippingMethodId)
            : ShippingMethod::active()->first();

        $shippingCharge = $shippingMethod ? $shippingMethod->calculateCharge($summary['subtotal']) : 0.0;
        $totalAmount = round($summary['total'] + $shippingCharge, 2);

        $order = DB::transaction(function () use ($summary, $addr, $paymentMethod, $shippingMethod, $shippingCharge, $totalAmount) {
            $isCod = $paymentMethod === 'cod';

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'session_id' => session()->getId(),
                'customer_name' => trim(($addr['firstname'] ?? 'Guest') . ' ' . ($addr['lastname'] ?? '')),
                'customer_email' => $addr['email'] ?? auth()->user()?->email,
                'customer_phone' => $addr['mobile'] ?? '',
                'shipping_address' => $addr,
                'shipping_method_id' => $shippingMethod?->id,
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $summary['discount'],
                'shipping_charge' => $shippingCharge,
                'total_amount' => $totalAmount,
                'coupon_code' => $summary['coupon_code'],
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'is_cod' => $isCod,
                'order_status' => $isCod ? 'processing' : 'pending',
            ]);

            foreach ($summary['items'] as $cartItem) {
                $unitPrice = $cartItem->unitPrice();
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_variant_id' => $cartItem->product_variant_id,
                    'product_name' => $cartItem->product->name,
                    'sku' => $cartItem->productVariant?->sku ?? $cartItem->product->sku,
                    'variant_details' => $cartItem->productVariant ? ['name' => $cartItem->productVariant->name] : null,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => round($unitPrice * $cartItem->quantity, 2),
                ]);

                if ($cartItem->productVariant && $cartItem->productVariant->track_inventory) {
                    $cartItem->productVariant->decrement('in_stock', min($cartItem->quantity, $cartItem->productVariant->in_stock));
                } elseif ($cartItem->product->track_inventory) {
                    $cartItem->product->decrement('in_stock', min($cartItem->quantity, $cartItem->product->in_stock));
                }
            }

            if ($isCod) {
                PaymentLog::create([
                    'order_id' => $order->id,
                    'gateway' => 'cod',
                    'gateway_order_id' => $order->order_number,
                    'amount' => $order->total_amount,
                    'currency' => 'INR',
                    'status' => 'pending',
                ]);
            }

            return $order;
        });

        if ($paymentMethod === 'razorpay') {
            $razorpayData = $this->razorpayService->createOrder($order);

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

        if ($order->customer_phone) {
            $this->smsService->send(
                $order->customer_phone,
                "Order {$order->order_number} confirmed! Total: ₹{$order->total_amount}. Thank you for shopping with The Secret Boutique."
            );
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

        $order = Order::where('order_number', $validated['order_number'])->firstOrFail();

        $valid = $this->razorpayService->verifySignature(
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature']
        );

        if (! $valid) {
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Payment signature verification failed.'], 422);
            }

            return redirect()->route('checkout.payment.methods')->with('error', 'Payment signature verification failed.');
        }

        $order->update([
            'payment_status' => 'paid',
            'order_status' => 'processing',
        ]);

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

        $this->cartService->clear();
        session()->forget(['checkout_shipping_address', 'checkout_shipping_method_id']);

        if ($order->customer_phone) {
            $this->smsService->send(
                $order->customer_phone,
                "Payment received for order {$order->order_number}! We are preparing your discreet parcel."
            );
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'redirect' => route('checkout.confirmation', $order->order_number),
            ]);
        }

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber): View
    {
        $order = Order::with(['items', 'shippingMethod'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $pageTitle = 'Order Confirmed — ' . $order->order_number;

        return view('templates.basic.checkout_steps.confirmation', compact('pageTitle', 'order'));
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

        $session = $this->goKwikService->createCheckoutSession($summary, auth()->user(), $shippingCharge);

        return response()->json([
            'status' => true,
            'data' => $session,
        ]);
    }
}
