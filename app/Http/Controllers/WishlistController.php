<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $pageTitle = 'Wishlist';

        $query = Wishlist::with(['product.images', 'product.brand', 'product.activeOffer']);
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $wishlists = $query->latest()->get()->filter(fn ($w) => $w->product !== null);

        return view('templates.basic.wishlist', compact('pageTitle', 'wishlists'));
    }

    public function add(Request $request, int $productId): JsonResponse|RedirectResponse
    {
        Product::published()->findOrFail($productId);

        $attributes = auth()->check()
            ? ['user_id' => auth()->id(), 'product_id' => $productId]
            : ['session_id' => session()->getId(), 'product_id' => $productId];

        Wishlist::firstOrCreate($attributes, [
            'user_id' => auth()->id(),
            'session_id' => session()->getId(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Added to wishlist']);
        }

        return back()->with('success', 'Added to wishlist.');
    }

    public function remove(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $query = Wishlist::where('id', $id);
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }
        $query->delete();

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Removed from wishlist']);
        }

        return back()->with('success', 'Removed from wishlist.');
    }

    public function itemsCount(): JsonResponse
    {
        $query = Wishlist::query();
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }

        return response()->json($query->count());
    }

    public function shortlist(): \Illuminate\Http\Response
    {
        $query = Wishlist::with(['product.images', 'product.activeOffer']);
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $wishlist = $query->latest()->get()->filter(fn ($w) => $w->product !== null);
        $wishlistCount = $wishlist->count();

        $cartQuery = \App\Models\Cart::with('productVariant');
        if (auth()->check()) {
            $cartQuery->where('user_id', auth()->id());
        } else {
            $cartQuery->where('session_id', session()->getId());
        }
        $cartVariantImages = $cartQuery->get()
            ->filter(fn ($c) => $c->productVariant && ! empty($c->productVariant->image))
            ->mapWithKeys(fn ($c) => [$c->product_id => asset($c->productVariant->image)])
            ->all();

        return response(
            view('templates.basic.partials.wishlist', compact('wishlist', 'wishlistCount', 'cartVariantImages'))->render()
        );
    }

    public function compareAdd(Request $request, int $productId): JsonResponse
    {
        $compare = session()->get('compare_list', []);
        if (! in_array($productId, $compare, true)) {
            $compare[] = $productId;
            session()->put('compare_list', $compare);
        }

        return response()->json(['status' => true, 'count' => count($compare)]);
    }

    public function compareCount(): JsonResponse
    {
        return response()->json(['count' => count(session()->get('compare_list', []))]);
    }

    public function compareWishlistCartData(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'compare' => session()->get('compare_list', []),
        ]);
    }
}
