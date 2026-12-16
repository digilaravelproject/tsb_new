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
            'desktop_image' => $request->hasFile('desktop_image') ? ['nullable', 'image', 'max:5120'] : ['nullable', 'string', 'max:255'],
            'desktop_image_file' => ['nullable', 'image', 'max:5120'],
            'mobile_image_file' => ['nullable', 'image', 'max:5120'],
            'width' => ['nullable', 'string', 'max:32'],
            'height' => ['nullable', 'string', 'max:32'],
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
        $validated['width'] = $this->normalizeDimension($validated['width'] ?? null, '100%');
        $validated['height'] = $this->normalizeDimension(
            $validated['height'] ?? null,
            $validated['placement'] === 'home_offer' ? '400px' : null
        );
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active', true);

        Banner::create($validated);

        return back()->with('success', 'Banner uploaded successfully.');
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'width' => ['nullable', 'string', 'max:32'],
            'height' => ['nullable', 'string', 'max:32'],
        ]);

        $banner->update([
            'width' => $this->normalizeDimension($validated['width'] ?? null, '100%'),
            'height' => $this->normalizeDimension(
                $validated['height'] ?? null,
                $banner->placement === 'home_offer' ? '400px' : null
            ),
        ]);

        return back()->with('success', 'Banner dimensions updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return back()->with('success', 'Banner deleted.');
    }

    private function normalizeDimension(?string $value, ?string $default = null): ?string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '') {
            return $default;
        }

        if (is_numeric($trimmed)) {
            return $trimmed . 'px';
        }

        return preg_match('/^\d+(\.\d+)?(px|%|vw|vh|rem|em)$/', $trimmed) ? $trimmed : $default;
    }
}
