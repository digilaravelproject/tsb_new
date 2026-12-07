<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LgbtqCollection;
use App\Models\LgbtqPromoBanner;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LgbtqController extends Controller
{
    public function index(): View
    {
        $collections = LgbtqCollection::ordered()->get()->map(function (LgbtqCollection $c) {
            $c->products_count = count($c->product_ids ?? []);

            return $c;
        });

        $promoBanners = LgbtqPromoBanner::ordered()->get();
        $products = Product::published()->orderBy('name')->get(['id', 'name', 'is_lgbtq']);

        return view('admin.lgbtq.index', [
            'pageTitle' => 'LGBTQ+ Page Manager',
            'collections' => $collections,
            'promoBanners' => $promoBanners,
            'products' => $products,
        ]);
    }

    public function storeCollection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'banner_position' => ['nullable', 'in:left,right'],
            'sort_order' => ['nullable', 'integer'],
            'banner_file' => ['nullable', 'image', 'max:4096'],
            'product_ids' => ['nullable', 'array'],
        ]);

        $banner = null;
        if ($request->hasFile('banner_file')) {
            $banner = 'storage/' . $request->file('banner_file')->store('lgbtq/collections', 'public');
        }

        LgbtqCollection::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(3)),
            'description' => $validated['description'] ?? null,
            'banner' => $banner,
            'banner_position' => $validated['banner_position'] ?? 'left',
            'product_ids' => array_values(array_map('intval', $validated['product_ids'] ?? [])),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'LGBTQ+ collection created.');
    }

    public function updateCollection(Request $request, LgbtqCollection $collection): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'banner_position' => ['nullable', 'in:left,right'],
            'sort_order' => ['nullable', 'integer'],
            'banner_file' => ['nullable', 'image', 'max:4096'],
            'product_ids' => ['nullable', 'array'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'banner_position' => $validated['banner_position'] ?? 'left',
            'product_ids' => array_values(array_map('intval', $validated['product_ids'] ?? [])),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', false),
        ];

        if ($request->hasFile('banner_file')) {
            $data['banner'] = 'storage/' . $request->file('banner_file')->store('lgbtq/collections', 'public');
        }

        $collection->update($data);

        return back()->with('success', 'LGBTQ+ collection updated.');
    }

    public function destroyCollection(LgbtqCollection $collection): RedirectResponse
    {
        $collection->delete();

        return back()->with('success', 'LGBTQ+ collection deleted.');
    }

    public function bannersIndex(): View
    {
        return view('admin.lgbtq.banners.index', [
            'pageTitle' => 'LGBTQ Promotional Banners',
            'promoBanners' => LgbtqPromoBanner::ordered()->get(),
        ]);
    }

    public function bannersCreate(): View
    {
        return view('admin.lgbtq.banners.form', [
            'pageTitle' => 'Add LGBTQ Promotional Banner',
            'banner' => new LgbtqPromoBanner(['type' => 1, 'sort_order' => 0, 'is_active' => true, 'images' => []]),
        ]);
    }

    public function bannersEdit(LgbtqPromoBanner $banner): View
    {
        return view('admin.lgbtq.banners.form', [
            'pageTitle' => 'Edit LGBTQ Promotional Banner',
            'banner' => $banner,
        ]);
    }

    public function storePromoBanner(Request $request): RedirectResponse
    {
        $validated = $this->validatePromoBanner($request);

        $images = [];
        $links = $validated['links'] ?? [];
        for ($idx = 0; $idx < 3; $idx++) {
            $file = $request->file("image_files.{$idx}");
            if (! $file) {
                continue;
            }
            $images[] = [
                'image' => 'storage/' . $file->store('lgbtq/promos', 'public'),
                'link' => trim((string) ($links[$idx] ?? '')) ?: '/lgbtq',
            ];
        }

        LgbtqPromoBanner::create([
            'unique_key' => Str::slug($validated['title']) . '_' . Str::lower(Str::random(4)),
            'title' => $validated['title'],
            'type' => (int) $validated['type'],
            'images' => $images,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->input('redirect_to') === 'banners') {
            return redirect()->route('admin.lgbtq_banners.index')->with('success', 'LGBTQ+ promo banner created.');
        }

        return back()->with('success', 'LGBTQ+ promo banner created.');
    }

    public function updatePromoBanner(Request $request, LgbtqPromoBanner $banner): RedirectResponse
    {
        $validated = $this->validatePromoBanner($request);

        $existing = array_values($banner->images ?? []);
        $links = $validated['links'] ?? [];
        $updatedImages = [];

        for ($idx = 0; $idx < 3; $idx++) {
            $file = $request->file("image_files.{$idx}");
            $keepPath = $existing[$idx]['image'] ?? null;
            $path = $file ? ('storage/' . $file->store('lgbtq/promos', 'public')) : $keepPath;
            if (! $path) {
                continue;
            }
            $updatedImages[] = [
                'image' => $path,
                'link' => trim((string) ($links[$idx] ?? ($existing[$idx]['link'] ?? ''))) ?: '/lgbtq',
            ];
        }

        $banner->update([
            'title' => $validated['title'],
            'type' => (int) $validated['type'],
            'images' => $updatedImages,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', false),
        ]);

        if ($request->input('redirect_to') === 'banners') {
            return redirect()->route('admin.lgbtq_banners.index')->with('success', 'LGBTQ+ promo banner updated.');
        }

        return back()->with('success', 'LGBTQ+ promo banner updated.');
    }

    private function validatePromoBanner(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'integer', 'in:1,2,3'],
            'sort_order' => ['nullable', 'integer'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['nullable', 'image', 'max:4096'],
            'links' => ['nullable', 'array'],
            'links.*' => ['nullable', 'string', 'max:255'],
        ]);
    }

    public function destroyPromoBanner(LgbtqPromoBanner $banner): RedirectResponse
    {
        $banner->delete();

        return back()->with('success', 'LGBTQ+ promo banner deleted.');
    }
}
