<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(
        protected WishlistService $wishlistService,
        protected CartService $cartService
    ) {}

    public function index(): View
    {
        $pageTitle = 'Wishlist';
        $wishlists = $this->wishlistService->scopedQuery()
            ->with(['product.images', 'product.brand', 'product.activeOffer'])
            ->latest()
            ->get()
            ->filter(fn ($w) => $w->product !== null);

        return view('templates.basic.wishlist', compact('pageTitle', 'wishlists'));
    }

    public function add(Request $request, ?int $productId = null): JsonResponse|RedirectResponse
    {
        $productId = $productId ?: (int) $request->input('product_id');
        if ($productId <= 0) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'Invalid product.'], 422)
                : back()->with('error', 'Invalid product.');
        }

        try {
            $result = $this->wishlistService->add($productId);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => $result['status'],
                    'message' => $result['message'],
                ], $result['code']);
            }

            return back()->with($result['status'] === 'success' ? 'success' : 'error', $result['message']);
        } catch (\Throwable $e) {
            Log::error('Wishlist add failed', ['product_id' => $productId, 'error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Could not add to wishlist.'], 500);
            }

            return back()->with('error', 'Could not add to wishlist.');
        }
    }

    public function remove(Request $request, ?int $id = null): JsonResponse|RedirectResponse
    {
        $id = $id ?: (int) $request->input('id');
        if ($id <= 0) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'Invalid wishlist item.'], 422)
                : back()->with('error', 'Invalid wishlist item.');
        }

        try {
            $this->wishlistService->remove($id);

            if ($request->expectsJson()) {
                return response()->json(['status' => 'success', 'message' => 'Removed from wishlist']);
            }

            return back()->with('success', 'Removed from wishlist.');
        } catch (\Throwable $e) {
            Log::error('Wishlist remove failed', ['id' => $id, 'error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Could not remove from wishlist.'], 500);
            }

            return back()->with('error', 'Could not remove from wishlist.');
        }
    }

    public function itemsCount(): JsonResponse
    {
        return response()->json($this->wishlistService->count());
    }

    public function shortlist(): Response
    {
        $wishlist = $this->wishlistService->scopedQuery()
            ->with(['product.images', 'product.activeOffer'])
            ->latest()
            ->get()
            ->filter(fn ($w) => $w->product !== null);
        $wishlistCount = $wishlist->count();

        $cartVariantImages = $this->cartService->getItems()
            ->filter(fn ($c) => $c->productVariant && ! empty($c->productVariant->image))
            ->mapWithKeys(fn ($c) => [$c->product_id => asset($c->productVariant->image)])
            ->all();

        return response(
            view('templates.basic.partials.wishlist', compact('wishlist', 'wishlistCount', 'cartVariantImages'))->render()
        );
    }

    public function compareAdd(Request $request, ?int $productId = null): JsonResponse
    {
        $pid = $productId ?: (int) $request->input('product_id');
        if ($pid <= 0) {
            return response()->json(['status' => 'error', 'message' => 'Invalid product.'], 422);
        }

        $compare = session()->get('compare_list', []);
        if (! in_array($pid, $compare, true)) {
            $compare[] = $pid;
            session()->put('compare_list', $compare);
            $message = 'Added to compare list.';
        } else {
            $compare = array_values(array_diff($compare, [$pid]));
            session()->put('compare_list', $compare);
            $message = 'Removed from compare list.';
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'count' => count($compare),
            'total' => count($compare),
        ]);
    }

    public function compareCount(): JsonResponse
    {
        $count = count(session()->get('compare_list', []));

        return response()->json(['count' => $count, 'total' => $count]);
    }

    public function compareWishlistCartData(): JsonResponse
    {
        try {
            $cartSummary = $this->cartService->getSummary();

            return response()->json([
                'status' => 'success',
                'compare' => session()->get('compare_list', []),
                'data' => [
                    'compare_products' => count(session()->get('compare_list', [])),
                    'wishlist_products' => $this->wishlistService->count(),
                    'cart_subtotal' => (float) ($cartSummary['subtotal'] ?? 0),
                    'cart_products' => (int) ($cartSummary['count'] ?? 0),
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('compareWishlistCartData failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'Could not load cart and wishlist counts.',
            ], 500);
        }
    }
}
