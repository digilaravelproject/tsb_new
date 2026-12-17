<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ShippingMethodController extends Controller
{
    public function index(): View
    {
        return view('admin.shipping.index', [
            'pageTitle' => 'Shipping Methods',
            'shippingMethods' => ShippingMethod::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'charge' => ['required', 'numeric', 'min:0'],
            'free_above_amount' => ['nullable', 'numeric', 'min:0'],
            'estimated_days' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $validated['is_active'] = $request->boolean('is_active', true);
            ShippingMethod::create($validated);

            return back()->with('success', 'Shipping method added.');
        } catch (\Throwable $e) {
            Log::error('Shipping method create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not add shipping method.');
        }
    }

    public function edit(ShippingMethod $shippingMethod): View
    {
        return view('admin.shipping.edit', [
            'pageTitle' => 'Edit Shipping Method',
            'shippingMethod' => $shippingMethod,
        ]);
    }

    public function update(Request $request, ShippingMethod $shippingMethod): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'charge' => ['required', 'numeric', 'min:0'],
            'free_above_amount' => ['nullable', 'numeric', 'min:0'],
            'estimated_days' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $validated['is_active'] = $request->boolean('is_active', true);
            $shippingMethod->update($validated);

            return back()->with('success', 'Shipping method updated.');
        } catch (\Throwable $e) {
            Log::error('Shipping method update failed', ['id' => $shippingMethod->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update shipping method.');
        }
    }

    public function destroy(ShippingMethod $shippingMethod): RedirectResponse
    {
        try {
            $shippingMethod->delete();

            return back()->with('success', 'Shipping method removed.');
        } catch (\Throwable $e) {
            Log::error('Shipping method delete failed', ['id' => $shippingMethod->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not remove shipping method.');
        }
    }
}
