<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

        try {
            $coupon = DB::transaction(function () use ($request, $validated): Coupon {
                $coupon = Coupon::create($validated);
                $coupon->categories()->sync($request->input('category_ids', []));
                $coupon->products()->sync($request->input('product_ids', []));

                return $coupon;
            });

            return redirect()->route('admin.coupons.index')->with('success', "Coupon {$coupon->code} created successfully.");
        } catch (\Throwable $e) {
            Log::error('Coupon create failed', ['code' => $validated['code'] ?? null, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not create coupon. Please check your inputs.');
        }
    }

    public function edit(Coupon $coupon): View
    {
        $coupon->load(['categories', 'products']);

        return view('admin.coupons.form', [
            'pageTitle' => 'Edit Coupon: '.$coupon->code,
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

        try {
            DB::transaction(function () use ($request, $coupon, $validated): void {
                $coupon->update($validated);
                $coupon->categories()->sync($request->input('category_ids', []));
                $coupon->products()->sync($request->input('product_ids', []));
            });

            return redirect()->route('admin.coupons.index')->with('success', "Coupon {$coupon->code} updated successfully.");
        } catch (\Throwable $e) {
            Log::error('Coupon update failed', ['coupon_id' => $coupon->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update coupon. Please try again.');
        }
    }

    public function toggleStatus(Coupon $coupon): RedirectResponse
    {
        try {
            $coupon->update(['is_active' => ! $coupon->is_active]);

            return back()->with('success', "Coupon {$coupon->code} ".($coupon->is_active ? 'activated.' : 'paused.'));
        } catch (\Throwable $e) {
            Log::error('Coupon toggleStatus failed', ['coupon_id' => $coupon->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not toggle coupon status.');
        }
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        try {
            $coupon->delete();

            return back()->with('success', 'Coupon deleted.');
        } catch (\Throwable $e) {
            Log::error('Coupon destroy failed', ['coupon_id' => $coupon->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete coupon.');
        }
    }

    protected function validateCoupon(Request $request, ?int $ignoreId = null): array
    {
        if ($request->filled('code')) {
            $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        }

        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code,'.($ignoreId ?? 'NULL')],
            'discount_type' => ['required', 'in:fixed,percent'],
            'amount' => ['required', 'numeric', 'min:0', $request->input('discount_type') === 'percent' ? 'max:100' : 'max:9999999'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'minimum_spend' => ['nullable', 'numeric', 'min:0'],
            'maximum_spend' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'usage_limit_per_customer' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => array_filter(['nullable', 'date', $request->filled('starts_at') ? 'after_or_equal:starts_at' : null]),
            'payment_mode' => ['nullable', 'in:all,prepaid,cod'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'exists:products,id'],
        ], [
            'code.required' => 'Please enter or generate a Coupon Code.',
            'code.unique' => 'This Coupon Code already exists. Please use a different code.',
            'amount.required' => 'Please enter a Discount Amount.',
        ]);

        unset($data['category_ids'], $data['product_ids']);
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
