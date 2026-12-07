<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(Request $request): View
    {
        $query = Coupon::withCount(['categories', 'products'])->latest();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($mode = $request->query('payment_mode')) {
            $query->where('payment_mode', $mode);
        }

        if ($status = $request->query('status')) {
            $query->where('is_active', $status === 'active');
        }

        return view('admin.coupons.index', [
            'pageTitle' => 'Coupons',
            'coupons' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.coupons.form', [
            'pageTitle' => 'Create New Coupon',
            'coupon' => new Coupon([
                'discount_type' => 'percent',
                'payment_mode' => 'all',
                'show_in_checkout' => true,
                'is_active' => true,
            ]),
            'categories' => Category::active()->ordered()->get(),
            'products' => Product::published()->with('categories:id,name')->orderBy('name')->get(['id', 'name', 'sku', 'regular_price', 'sale_price', 'main_image']),
            'selectedCategoryIds' => [],
            'selectedProductIds' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCoupon($request);

        $coupon = Coupon::create($validated);
        $coupon->categories()->sync($request->input('category_ids', []));
        $coupon->products()->sync($request->input('product_ids', []));

        return redirect()->route('admin.coupons.index')->with('success', "Coupon {$coupon->code} created successfully.");
    }

    public function edit(Coupon $coupon): View
    {
        $coupon->load(['categories', 'products']);

        return view('admin.coupons.form', [
            'pageTitle' => 'Edit Coupon: ' . $coupon->code,
            'coupon' => $coupon,
            'categories' => Category::active()->ordered()->get(),
            'products' => Product::published()->with('categories:id,name')->orderBy('name')->get(['id', 'name', 'sku', 'regular_price', 'sale_price', 'main_image']),
            'selectedCategoryIds' => $coupon->categories->pluck('id')->all(),
            'selectedProductIds' => $coupon->products->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $validated = $this->validateCoupon($request, $coupon->id);

        $coupon->update($validated);
        $coupon->categories()->sync($request->input('category_ids', []));
        $coupon->products()->sync($request->input('product_ids', []));

        return redirect()->route('admin.coupons.index')->with('success', "Coupon {$coupon->code} updated successfully.");
    }

    public function toggleStatus(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        return back()->with('success', "Coupon {$coupon->code} " . ($coupon->is_active ? 'activated.' : 'paused.'));
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    protected function validateCoupon(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code,' . ($ignoreId ?? 'NULL')],
            'discount_type' => ['required', 'in:fixed,percent'],
            'amount' => ['required', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'minimum_spend' => ['nullable', 'numeric', 'min:0'],
            'maximum_spend' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'usage_limit_per_customer' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'payment_mode' => ['nullable', 'in:all,prepaid,cod'],
        ], [
            'code.required' => 'Please enter or generate a Coupon Code.',
            'code.unique' => 'This Coupon Code already exists. Please use a different code.',
            'amount.required' => 'Please enter a Discount Amount.',
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['payment_mode'] = $data['payment_mode'] ?? 'all';
        $data['exclude_sale_items'] = $request->boolean('exclude_sale_items', false);
        $data['auto_apply'] = $request->boolean('auto_apply', false);
        $data['show_in_checkout'] = $request->boolean('show_in_checkout', true);
        $data['first_order_only'] = $request->boolean('first_order_only', false);
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
