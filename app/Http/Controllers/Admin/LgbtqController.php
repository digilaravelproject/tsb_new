<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LgbtqCollection;
use App\Models\LgbtqPromoBanner;
use App\Models\Product;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LgbtqController extends Controller
{
    public function __construct(protected MediaUploadService $media) {}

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
            'product_ids.*' => ['integer', 'exists:products,id'],
        ]);

        $banner = null;

        try {
            if ($request->hasFile('banner_file')) {
                $banner = $this->media->storePublicFile($request->file('banner_file'), 'lgbtq/collections');
            }

            LgbtqCollection::create([
                'title' => $validated['title'],
                'slug' => $this->media->resolveUniqueSlug(LgbtqCollection::class, $validated['title']),
                'description' => $validated['description'] ?? null,
                'banner' => $banner,
                'banner_position' => $validated['banner_position'] ?? 'left',
                'product_ids' => array_values(array_map('intval', $validated['product_ids'] ?? [])),
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', true),
            ]);

            return back()->with('success', 'LGBTQ+ collection created.');
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($banner);
            Log::error('LGBTQ collection create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not create LGBTQ+ collection.');
        }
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
            'product_ids.*' => ['integer', 'exists:products,id'],
        ]);

        $newBanner = null;
        $oldBanner = $collection->banner;

        try {
            $data = [
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'banner_position' => $validated['banner_position'] ?? 'left',
                'product_ids' => array_values(array_map('intval', $validated['product_ids'] ?? [])),
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
                'is_active' => $request->boolean('is_active', false),
            ];

            if ($request->hasFile('banner_file')) {
                $newBanner = $data['banner'] = $this->media->storePublicFile($request->file('banner_file'), 'lgbtq/collections');
            }

            $collection->update($data);

            if ($newBanner && $oldBanner && $oldBanner !== $newBanner) {
                $this->media->deletePublicFile($oldBanner);
            }

            return back()->with('success', 'LGBTQ+ collection updated.');
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($newBanner);
            Log::error('LGBTQ collection update failed', ['collection_id' => $collection->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update LGBTQ+ collection.');
        }
    }

    public function destroyCollection(LgbtqCollection $collection): RedirectResponse
    {
        try {
            $oldBanner = $collection->banner;
            $collection->delete();
            $this->media->deletePublicFile($oldBanner);

            return back()->with('success', 'LGBTQ+ collection deleted.');
        } catch (\Throwable $e) {
            Log::error('LGBTQ collection delete failed', ['collection_id' => $collection->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete LGBTQ+ collection.');
        }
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
        $uploaded = [];
        $links = $validated['links'] ?? [];

        try {
            for ($idx = 0; $idx < 3; $idx++) {
                $file = $request->file("image_files.{$idx}");
                if (! $file) {
                    continue;
                }
                $stored = $this->media->storePublicFile($file, 'lgbtq/promos');
                $uploaded[] = $stored;
                $images[] = [
                    'image' => $stored,
                    'link' => trim((string) ($links[$idx] ?? '')) ?: '/lgbtq',
                ];
            }

            LgbtqPromoBanner::create([
                'unique_key' => Str::slug($validated['title']).'_'.Str::lower(Str::random(4)),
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
        } catch (\Throwable $e) {
            $this->media->cleanupStoredFiles($uploaded);
            Log::error('LGBTQ promo banner create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not create LGBTQ+ promo banner.');
        }
    }

    public function updatePromoBanner(Request $request, LgbtqPromoBanner $banner): RedirectResponse
    {
        $validated = $this->validatePromoBanner($request);

        $existing = array_values($banner->images ?? []);
        $links = $validated['links'] ?? [];
        $updatedImages = [];
        $uploaded = [];
        $replaced = [];

        try {
            for ($idx = 0; $idx < 3; $idx++) {
                $file = $request->file("image_files.{$idx}");
                $keepPath = $existing[$idx]['image'] ?? null;
                if ($file) {
                    $path = $this->media->storePublicFile($file, 'lgbtq/promos');
                    $uploaded[] = $path;
                    if ($keepPath) {
                        $replaced[] = $keepPath;
                    }
                } else {
                    $path = $keepPath;
                }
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
            $this->media->cleanupStoredFiles($replaced);

            if ($request->input('redirect_to') === 'banners') {
                return redirect()->route('admin.lgbtq_banners.index')->with('success', 'LGBTQ+ promo banner updated.');
            }

            return back()->with('success', 'LGBTQ+ promo banner updated.');
        } catch (\Throwable $e) {
            $this->media->cleanupStoredFiles($uploaded);
            Log::error('LGBTQ promo banner update failed', ['banner_id' => $banner->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update LGBTQ+ promo banner.');
        }
    }

    private function validatePromoBanner(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'integer', 'in:1,2,3'],
            'sort_order' => ['nullable', 'integer'],
            'image_files' => ['nullable', 'array', 'max:3'],
            'image_files.*' => ['nullable', 'image', 'max:4096'],
            'links' => ['nullable', 'array', 'max:3'],
            'links.*' => ['nullable', 'string', 'max:255'],
        ]);
    }

    public function destroyPromoBanner(LgbtqPromoBanner $banner): RedirectResponse
    {
        try {
            $oldImages = collect($banner->images ?? [])->pluck('image')->filter()->all();
            $banner->delete();
            $this->media->cleanupStoredFiles($oldImages);

            return back()->with('success', 'LGBTQ+ promo banner deleted.');
        } catch (\Throwable $e) {
            Log::error('LGBTQ promo banner delete failed', ['banner_id' => $banner->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete LGBTQ+ promo banner.');
        }
    }
}
