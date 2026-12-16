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

        return response()->json(['count' => $query->count()]);
    }

    public function shortlist(): JsonResponse
    {
        $query = Wishlist::with('product');
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $items = $query->latest()->get()->filter(fn ($w) => $w->product !== null);

        return response()->json([
            'status' => true,
            'count' => $items->count(),
            'items' => $items->map(fn ($w) => [
                'id' => $w->id,
                'product_id' => $w->product_id,
                'name' => $w->product->name,
                'slug' => $w->product->slug,
                'image' => getImage($w->product->main_image),
                'price' => showAmount($w->product->effectivePrice()),
            ])->values(),
        ]);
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
