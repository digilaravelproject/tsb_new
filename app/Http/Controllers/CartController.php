<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use App\Services\ProductCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected ProductCatalogService $catalogService
    ) {}

    public function index(): View
    {
        $pageTitle = 'Shopping Cart';
        $summary = $this->cartService->getSummary();

        return view('templates.basic.cart', [
            'pageTitle' => $pageTitle,
            'cartData' => $summary['items'],
            'cartItems' => $summary['items'],
            'subtotal' => $summary['subtotal'],
            'discount' => $summary['discount'],
            'couponCode' => $summary['coupon_code'],
            'total' => $summary['total'],
        ]);
    }

    public function partial(Request $request): JsonResponse
    {
        $summary = $this->cartService->getSummary();
        $context = $this->extractUpsellContext($request);

        return response()->json([
            'status' => true,
            'cartItemCount' => $summary['count'],
            'cartSubtotal' => $summary['subtotal'],
            'partialCartData' => $this->renderPartialCart($summary, $context),
        ]);
    }

    /**
     * @param  array<string, mixed>  $summary
     * @param  array<string, mixed>  $context
     */
    protected function renderPartialCart(array $summary, array $context = []): string
    {
        $upsells = $this->cartService->resolveUpsells($summary, $context, 6);

        return view('templates.basic.partials.smart_cart_drawer', [
            'summary' => $summary,
            'upsells' => $upsells,
        ])->render();
    }

    /**
     * @return array{type: string, id: int, slug: string}
     */
    protected function extractUpsellContext(Request $request): array
    {
        $type = strtolower(trim((string) $request->input('ctx_type', 'home')));
        if (! in_array($type, ['home', 'products', 'category', 'product'], true)) {
            $type = 'home';
        }

        return [
            'type' => $type,
            'id' => max(0, (int) $request->input('ctx_id', 0)),
            'slug' => trim((string) $request->input('ctx_slug', '')),
        ];
    }

    public function add(Request $request, ?int $productId = null): JsonResponse|RedirectResponse
    {
        $productId = $productId ?: (int) $request->input('product_id');
        if ($productId <= 0) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Invalid product selected.'], 422);
            }

            return back()->with('error', 'Invalid product selected.');
        }

        $validated = $request->validate([
            'product_variant_id' => ['nullable', 'integer'],
            'variant_id' => ['nullable', 'integer'],
            'attribute_values' => ['nullable', 'array'],
            'attribute_values.*' => ['integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $variantId = $validated['product_variant_id'] ?? $validated['variant_id'] ?? null;
        if (! $variantId && ! empty($validated['attribute_values'])) {
            $product = Product::find($productId);
            $variantId = $product
                ? $this->catalogService->findVariantByAttributes($product, $validated['attribute_values'])?->id
                : null;
        }
        $qty = (int) ($validated['quantity'] ?? 1);

        try {
            $cart = $this->cartService->add($productId, $variantId, $qty);
            $summary = $this->cartService->getSummary();

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Added to cart',
                    'cart_item_id' => $cart->id,
                    'count' => $summary['count'],
                    'cartItemCount' => $summary['count'],
                    'subtotal' => $summary['subtotal'],
                    'cartSubtotal' => $summary['subtotal'],
                    'partialCartData' => $this->renderPartialCart($summary, $this->extractUpsellContext($request)),
                ]);
            }

            return back()->with('success', 'Product added to cart.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Cart add failed', ['product_id' => $productId, 'error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Could not add product to cart.'], 422);
            }

            return back()->with('error', 'Could not add product to cart.');
        }
    }

    public function update(Request $request, ?int $id = null): JsonResponse|RedirectResponse
    {
        $id = $id ?: (int) $request->input('id');
        if ($id <= 0) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'Invalid cart item.'], 422)
                : back()->with('error', 'Invalid cart item.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        try {
            $this->cartService->updateQuantity($id, (int) $validated['quantity']);
            $summary = $this->cartService->getSummary();

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Cart updated',
                    'count' => $summary['count'],
                    'cartItemCount' => $summary['count'],
                    'subtotal' => $summary['subtotal'],
                    'discount' => $summary['discount'],
                    'total' => $summary['total'],
                ]);
            }

            return back()->with('success', 'Cart updated.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Cart update failed', ['cart_id' => $id, 'error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Could not update cart.'], 422);
            }

            return back()->with('error', 'Could not update cart.');
        }
    }

    public function remove(Request $request, ?int $id = null): JsonResponse|RedirectResponse
    {
        $id = $id ?: (int) $request->input('id');
        if ($id <= 0) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'Invalid cart item.'], 422)
                : back()->with('error', 'Invalid cart item.');
        }

        try {
            $this->cartService->remove($id);
            $summary = $this->cartService->getSummary();

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Item removed from cart',
                    'count' => $summary['count'],
                    'cartItemCount' => $summary['count'],
                    'subtotal' => $summary['subtotal'],
                    'total' => $summary['total'],
                ]);
            }

            return back()->with('success', 'Item removed from cart.');
        } catch (\Throwable $e) {
            Log::error('Cart remove failed', ['cart_id' => $id, 'error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Could not remove item from cart.'], 422);
            }

            return back()->with('error', 'Could not remove item from cart.');
        }
    }

    public function shortlist(): JsonResponse
    {
        $summary = $this->cartService->getSummary();

        return response()->json([
            'status' => true,
            'count' => $summary['count'],
            'subtotal' => $summary['subtotal'],
            'formatted_subtotal' => showAmount($summary['subtotal']),
            'items' => $summary['items']->map(fn ($item) => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $item->product->name,
                'slug' => $item->product->slug,
                'image' => getImage($item->product->main_image),
                'quantity' => $item->quantity,
                'unit_price' => $item->unitPrice(),
                'formatted_price' => showAmount($item->unitPrice()),
            ])->values(),
        ]);
    }

    public function itemsCount(): JsonResponse
    {
        $summary = $this->cartService->getSummary();

        return response()->json(['count' => $summary['count']]);
    }

    public function subtotal(): JsonResponse
    {
        $summary = $this->cartService->getSummary();

        return response()->json([
            'subtotal' => $summary['subtotal'],
            'formatted' => showAmount($summary['subtotal']),
        ]);
    }

    public function applyCoupon(Request $request): JsonResponse|RedirectResponse
    {
        if (! $request->filled('coupon_code') && $request->filled('code')) {
            $request->merge(['coupon_code' => $request->input('code')]);
        }

        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:50'],
        ]);

        try {
            $coupon = $this->cartService->applyCoupon($validated['coupon_code']);
            $summary = $this->cartService->getSummary();

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => "Coupon {$coupon->code} applied!",
                    'coupon_code' => $coupon->code,
                    'amount' => $summary['discount'],
                    'discount' => $summary['discount'],
                    'total' => $summary['total'],
                ]);
            }

            return back()->with('success', "Coupon {$coupon->code} applied!");
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Coupon apply failed', ['code' => $validated['coupon_code'], 'error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Could not apply coupon.'], 422);
            }

            return back()->with('error', 'Could not apply coupon.');
        }
    }

    public function removeCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $this->cartService->removeCoupon();

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Coupon removed.']);
        }

        return back()->with('success', 'Coupon removed.');
    }
}
