<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(protected MediaUploadService $media) {}

    public function index(): View
    {
        return view('admin.banners.index', [
            'pageTitle' => 'Banners & Sliders',
            'banners' => Banner::ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.banners.create', [
            'pageTitle' => 'Add Banner',
            'placements' => Banner::PLACEMENTS,
            'defaultDimensions' => Banner::DEFAULT_DIMENSIONS,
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

        $uploaded = [];

        try {
            if ($request->hasFile('desktop_image_file')) {
                $uploaded[] = $validated['desktop_image'] = $this->media->storePublicFile($request->file('desktop_image_file'), 'banners');
            } elseif ($request->hasFile('desktop_image')) {
                $uploaded[] = $validated['desktop_image'] = $this->media->storePublicFile($request->file('desktop_image'), 'banners');
            }

            if ($request->hasFile('mobile_image_file')) {
                $uploaded[] = $validated['mobile_image'] = $this->media->storePublicFile($request->file('mobile_image_file'), 'banners');
            }

            unset($validated['desktop_image_file'], $validated['mobile_image_file']);

            $validated['desktop_image'] = ! empty($validated['desktop_image']) ? $validated['desktop_image'] : 'assets/images/TSB-Banner1.jpg';
            if ($validated['placement'] === 'home_hero') {
                $validated['width'] = '1600px';
                $validated['height'] = '679px';
            } else {
                $validated['width'] = $this->normalizeDimension($validated['width'] ?? null, '100%');
                $validated['height'] = $this->normalizeDimension(
                    $validated['height'] ?? null,
                    $validated['placement'] === 'home_offer' ? '400px' : null
                );
            }
            $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
            $validated['is_active'] = $request->boolean('is_active', false);

            Banner::create($validated);

            return back()->with('success', 'Banner uploaded successfully.');
        } catch (\Throwable $e) {
            $this->media->cleanupStoredFiles($uploaded);
            Log::error('Banner create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not upload banner.');
        }
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', [
            'pageTitle' => 'Edit Banner',
            'banner' => $banner,
            'placements' => Banner::PLACEMENTS,
            'defaultDimensions' => Banner::DEFAULT_DIMENSIONS,
        ]);
    }

    public function update(Request $request, Banner $banner): RedirectResponse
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

        $uploaded = [];

        try {
            if ($request->hasFile('desktop_image_file')) {
                $uploaded[] = $validated['desktop_image'] = $this->media->storePublicFile($request->file('desktop_image_file'), 'banners');
            } elseif ($request->hasFile('desktop_image')) {
                $uploaded[] = $validated['desktop_image'] = $this->media->storePublicFile($request->file('desktop_image'), 'banners');
            }

            if ($request->hasFile('mobile_image_file')) {
                $uploaded[] = $validated['mobile_image'] = $this->media->storePublicFile($request->file('mobile_image_file'), 'banners');
            }

            unset($validated['desktop_image_file'], $validated['mobile_image_file']);

            $validated['desktop_image'] = ! empty($validated['desktop_image']) ? $validated['desktop_image'] : $banner->desktop_image;
            if ($validated['placement'] === 'home_hero') {
                $validated['width'] = '1600px';
                $validated['height'] = '679px';
            } else {
                $validated['width'] = $this->normalizeDimension($validated['width'] ?? null, '100%');
                $validated['height'] = $this->normalizeDimension(
                    $validated['height'] ?? null,
                    $validated['placement'] === 'home_offer' ? '400px' : null
                );
            }
            $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
            $validated['is_active'] = $request->boolean('is_active', false);

            $banner->update($validated);

            return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully.');
        } catch (\Throwable $e) {
            $this->media->cleanupStoredFiles($uploaded);
            Log::error('Banner update failed', ['banner_id' => $banner->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update banner.');
        }
    }

    public function toggle(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            $newState = ! $banner->is_active;
            $banner->update(['is_active' => $newState]);

            return back()->with('success', $newState ? 'Banner enabled.' : 'Banner disabled.');
        } catch (\Throwable $e) {
            Log::error('Banner toggle failed', ['banner_id' => $banner->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not toggle banner status.');
        }
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        try {
            $oldFiles = [$banner->desktop_image, $banner->mobile_image];
            $banner->delete();
            $this->media->cleanupStoredFiles($oldFiles);

            return back()->with('success', 'Banner deleted.');
        } catch (\Throwable $e) {
            Log::error('Banner delete failed', ['banner_id' => $banner->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete banner.');
        }
    }

    private function normalizeDimension(?string $value, ?string $default = null): ?string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '') {
            return $default;
        }

        if (is_numeric($trimmed)) {
            return $trimmed.'px';
        }

        return preg_match('/^\d+(\.\d+)?(px|%|vw|vh|rem|em)$/', $trimmed) ? $trimmed : $default;
    }
}
