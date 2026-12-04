<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners.index', [
            'pageTitle' => 'Banners & Sliders',
            'banners' => Banner::ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'placement' => ['required', 'in:home_hero,home_offer,lgbtq_hero,category_promo'],
            'title' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'button_text' => ['nullable', 'string', 'max:60'],
            'link' => ['nullable', 'string', 'max:255'],
            'desktop_image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        if ($request->hasFile('desktop_image_file')) {
            $validated['desktop_image'] = 'storage/' . $request->file('desktop_image_file')->store('banners', 'public');
        }

        $validated['desktop_image'] = $validated['desktop_image'] ?: 'assets/images/banners/hero-1.jpg';
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active', true);

        Banner::create($validated);

        return back()->with('success', 'Banner created.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return back()->with('success', 'Banner deleted.');
    }
}
