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
            'placement' => ['required', 'in:home_hero,home_offer,lgbtq_hero,auth_page,category_promo'],
            'title' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'button_text' => ['nullable', 'string', 'max:60'],
            'link' => ['nullable', 'string', 'max:255'],
            'desktop_image_file' => ['nullable', 'image', 'max:5120'],
            'mobile_image_file' => ['nullable', 'image', 'max:5120'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        if ($request->hasFile('desktop_image_file')) {
            $validated['desktop_image'] = 'storage/' . $request->file('desktop_image_file')->store('banners', 'public');
        } elseif ($request->hasFile('desktop_image')) {
            $validated['desktop_image'] = 'storage/' . $request->file('desktop_image')->store('banners', 'public');
        }

        if ($request->hasFile('mobile_image_file')) {
            $validated['mobile_image'] = 'storage/' . $request->file('mobile_image_file')->store('banners', 'public');
        }

        unset($validated['desktop_image_file'], $validated['mobile_image_file']);

        $validated['desktop_image'] = $validated['desktop_image'] ?? 'assets/images/TSB-Banner1.jpg';
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active', true);

        Banner::create($validated);

        return back()->with('success', 'Banner uploaded successfully.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return back()->with('success', 'Banner deleted.');
    }
}
