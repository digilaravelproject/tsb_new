<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentLog;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Services\CartService;
use App\Services\GoKwikService;
use App\Services\ShiprocketService;
use App\Services\SmsService;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoKwikController extends Controller
{
    public function __construct(
        protected GoKwikService $goKwikService,
        protected CartService $cartService,
    ) {}

    /**
     * KwikPass Custom Web Contract: POST /api/gokwik/user/login
     */
    public function userLogin(Request $request): JsonResponse
    {
        if (! $this->goKwikService->verifyKwikPassJwt((string) $request->header('Authorization', ''))) {
            return response()->json(['isSuccess' => false, 'error' => 'Unauthorized'], 401);
        }

        $rawPhone = (string) $request->input('phone', '');
        $phone = $this->goKwikService->normalizePhone($rawPhone);

        if (strlen($phone) < 10) {
            return response()->json(['isSuccess' => false, 'error' => 'Invalid phone number'], 200);
        }

        $user = User::where('phone', $phone)->orWhere('phone', $rawPhone)->first();
        if (! $user) {
            // Intentional HTTP 200 per GoKwik Custom Web docs so plugin shows "create user" step
            return response()->json([
                'isSuccess' => false,
                'error' => 'Customer account not found',
            ], 200);
        }

        return response()->json([
            'isSuccess' => true,
            'data' => [
                'email' => $user->email,
                'merchantAuthToken' => $this->goKwikService->issueMerchantAuthToken($user),
                'userId' => (string) $user->id,
                'name' => $user->name,
            ],
        ], 200);
    }

    /**
     * KwikPass Custom Web Contract: POST /api/gokwik/user/create
     */
    public function userCreate(Request $request): JsonResponse
    {
        if (! $this->goKwikService->verifyKwikPassJwt((string) $request->header('Authorization', ''))) {
            return response()->json(['isSuccess' => false, 'error' => 'Unauthorized'], 401);
        }

        $rawPhone = (string) $request->input('phone', '');
        $phone = $this->goKwikService->normalizePhone($rawPhone);

        if (strlen($phone) < 10) {
            return response()->json(['isSuccess' => false, 'error' => 'Invalid phone number'], 200);
        }

        $emailInput = trim((string) $request->input('email', ''));
        $email = filter_var($emailInput, FILTER_VALIDATE_EMAIL)
            ? $emailInput
            : "user_{$phone}@thesecretboutique.in";
        $name = trim((string) $request->input('name', '')) ?: 'Customer '.substr($phone, -4);

        try {
            $user = User::where('phone', $phone)->orWhere('email', $email)->first();
            if (! $user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => Hash::make(Str::random(24)),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('GoKwik userCreate failed', ['phone' => $phone, 'error' => $e->getMessage()]);

            return response()->json(['isSuccess' => false, 'error' => 'Could not create customer account.'], 500);
        }

        return response()->json([
            'isSuccess' => true,
            'data' => [
                'email' => $user->email,
                'merchantAuthToken' => $this->goKwikService->issueMerchantAuthToken($user),
                'userId' => (string) $user->id,
                'name' => $user->name,
            ],
        ], 200);
    }

    /**
     * KwikPass / KwikChat Cart Details Contract: GET /api/gokwik/cart/{cartToken}
     */
    public function cartDetails(string $cartToken): JsonResponse
    {
        $cached = Cache::get("gokwik_cart_session_{$cartToken}");
        if (! $cached) {
            return response()->json(['status' => false, 'message' => 'Cart session not found'], 404);
        }

        $items = collect($cached['items'] ?? [])->map(fn ($item) => [
            'title' => $item['name'] ?? 'Product',
            'price' => (float) ($item['unit_price'] ?? 0),
            'image' => $item['image'] ?? '',
            'variant_id' => (string) ($item['variant_id'] ?? ''),
            'product_id' => (string) ($item['product_id'] ?? ''),
            'quantity' => (int) ($item['quantity'] ?? 1),
        ])->values()->all();

        return response()->json([
            'items' => $items,
            'checkout_url' => $cached['checkout_url'] ?? route('checkout.index'),
            'is_checkout_initiated' => (bool) ($cached['is_checkout_initiated'] ?? true),
            'checkout_initiated_at' => $cached['checkout_initiated_at'] ?? now()->toIso8601String(),
        ]);
    }

    /**
     * Storefront session bridge called after `user_loggedin_merchant` event.
     */
    public function sessionLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'merchantAuthToken' => ['required', 'string'],
        ]);

        $user = $this->goKwikService->verifyMerchantAuthToken($validated['merchantAuthToken']);

        if (! $user) {
            return response()->json(['status' => false, 'message' => 'Invalid merchant auth token.'], 401);
        }

        try {
            $oldSessionId = $request->session()->getId();
            Auth::login($user, true);
            $request->session()->regenerate();

            $this->cartService->mergeGuestCart($oldSessionId, $user->id);
            app(WishlistService::class)->mergeGuestWishlist($oldSessionId, $user->id);
        } catch (\Throwable $e) {
            Log::error('GoKwik sessionLogin failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);

            return response()->json(['status' => false, 'message' => 'Login session failed.'], 500);
        }

        return response()->json([
            'status' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
            ],
        ]);
    }

    /**
     * Frontend checkout completion callback (verifies against server cart & creates/updates order).
     */
    public function verifyPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'merchant_order_id' => ['nullable', 'string', 'max:80'],
            'gokwik_order_id' => ['nullable', 'string', 'max:80'],
            'payment_id' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'string', 'max:30'],
            'signature' => ['required', 'string', 'max:256'],
            'shipping_address' => ['nullable', 'array'],
        ]);

        $statusLower = strtolower($validated['status']);
        if (! in_array($statusLower, ['success', 'paid', 'cod_confirmed', 'confirmed'], true)) {
            return response()->json(['status' => false, 'message' => 'Payment was not completed.'], 422);
        }

        $secret = $this->goKwikService->webhookSecret() ?: $this->goKwikService->appSecret();
        if ($secret === '') {
            return response()->json(['status' => false, 'message' => 'Payment gateway secret is not configured.'], 403);
        }

        $base = ($validated['merchant_order_id'] ?? '').'|'.($validated['payment_id'] ?? $validated['gokwik_order_id'] ?? '');
        if (! hash_equals(hash_hmac('sha256', $base, $secret), $validated['signature'])) {
            return response()->json(['status' => false, 'message' => 'Invalid payment signature.'], 422);
        }

        $summary = $this->cartService->getSummary();
        if ($summary['items']->isEmpty()) {
            $existing = ! empty($validated['gokwik_order_id'])
                ? Order::where('gokwik_order_id', $validated['gokwik_order_id'])->first()
                : null;
            if ($existing) {
                return response()->json([
                    'status' => true,
                    'redirect' => route('checkout.confirmation', $existing->order_number),
                ]);
            }

            return response()->json(['status' => false, 'message' => 'Cart is empty.'], 422);
        }

        $shippingMethodId = session('checkout_shipping_method_id');
        $shippingMethod = $shippingMethodId
            ? ShippingMethod::active()->find($shippingMethodId)
            : ShippingMethod::active()->first();
        $shippingCharge = $shippingMethod ? $shippingMethod->calculateCharge($summary['subtotal']) : 0.0;
        $totalAmount = round($summary['total'] + $shippingCharge, 2);

        $addr = array_merge(
            session('checkout_shipping_address', []),
            auth()->user()?->default_shipping_address ?? [],
            $validated['shipping_address'] ?? []
        );

        $isCod = strtolower((string) ($validated['payment_method'] ?? 'prepaid')) === 'cod' || $statusLower === 'cod_confirmed';
        $paymentStatus = $isCod ? 'pending' : 'paid';
        $orderNumber = $validated['merchant_order_id'] ?: Order::generateOrderNumber();

        try {
            $order = DB::transaction(function () use ($summary, $addr, $shippingMethod, $shippingCharge, $totalAmount, $isCod, $paymentStatus, $orderNumber, $validated) {
                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => auth()->id(),
                    'session_id' => session()->getId(),
                    'customer_name' => trim(($addr['firstname'] ?? auth()->user()?->name ?? 'Guest').' '.($addr['lastname'] ?? '')),
                    'customer_email' => $addr['email'] ?? auth()->user()?->email,
                    'customer_phone' => (string) ($addr['mobile'] ?? $addr['phone'] ?? auth()->user()?->phone ?? ''),
                    'shipping_address' => array_merge(['country' => 'India'], $addr),
                    'shipping_method_id' => $shippingMethod?->id,
                    'subtotal' => $summary['subtotal'],
                    'discount_amount' => $summary['discount'],
                    'shipping_charge' => $shippingCharge,
                    'total_amount' => $totalAmount,
                    'coupon_code' => $summary['coupon_code'],
                    'payment_method' => 'gokwik',
                    'payment_status' => $paymentStatus,
                    'is_cod' => $isCod,
                    'order_status' => 'processing',
                    'gokwik_order_id' => $validated['gokwik_order_id'] ?? $orderNumber,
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

                    if ($cartItem->product_variant_id && $cartItem->productVariant?->track_inventory) {
                        $variant = ProductVariant::where('id', $cartItem->product_variant_id)
                            ->lockForUpdate()
                            ->first();
                        if (! $variant || $variant->in_stock < $cartItem->quantity) {
                            throw new \RuntimeException("Insufficient stock for {$cartItem->product->name}.");
                        }
                        $variant->decrement('in_stock', $cartItem->quantity);
                    } elseif ($cartItem->product->track_inventory) {
                        $product = Product::where('id', $cartItem->product_id)
                            ->lockForUpdate()
                            ->first();
                        if (! $product || $product->in_stock < $cartItem->quantity) {
                            throw new \RuntimeException("Insufficient stock for {$cartItem->product->name}.");
                        }
                        $product->decrement('in_stock', $cartItem->quantity);
                    }
                }

                PaymentLog::create([
                    'order_id' => $order->id,
                    'gateway' => 'gokwik',
                    'gateway_order_id' => $validated['gokwik_order_id'] ?? $order->order_number,
                    'gateway_payment_id' => $validated['payment_id'] ?? null,
                    'amount' => $order->total_amount,
                    'currency' => 'INR',
                    'status' => $paymentStatus,
                    'payload' => $validated,
                ]);

                if (! empty($order->coupon_code)) {
                    Coupon::where('code', $order->coupon_code)->increment('used_count');
                }

                return $order->fresh(['items']);
            });
        } catch (\RuntimeException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            Log::error('GoKwik verifyPayment failed', [
                'merchant_order_id' => $validated['merchant_order_id'],
                'error' => $e->getMessage(),
            ]);

            return response()->json(['status' => false, 'message' => 'Could not verify GoKwik payment.'], 500);
        }

        $this->cartService->clear();
        session()->forget(['checkout_shipping_address', 'checkout_shipping_method_id']);

        if (filter_var(Setting::getValue('gokwik_send_sms', '1'), FILTER_VALIDATE_BOOLEAN) && ! empty($order->customer_phone)) {
            try {
                app(SmsService::class)->send(
                    $order->customer_phone,
                    "Thank you for shopping at The Secret Boutique! Your order {$order->order_number} is confirmed."
                );
            } catch (\Throwable $e) {
                Log::warning('GoKwik order confirmation SMS failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            }
        }

        if (filter_var(Setting::getValue('gokwik_auto_shiprocket', '0'), FILTER_VALIDATE_BOOLEAN) && empty($order->courier_order_id)) {
            try {
                app(ShiprocketService::class)->createOrder($order);
            } catch (\Throwable $e) {
                Log::warning('GoKwik auto-Shiprocket push failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            }
        }

        return response()->json([
            'status' => true,
            'redirect' => route('checkout.confirmation', $order->order_number),
        ]);
    }
}
