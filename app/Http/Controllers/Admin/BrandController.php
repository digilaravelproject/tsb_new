<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function __construct(protected MediaUploadService $media) {}

    public function index(): View
    {
        $brands = Brand::withCount('products')->orderBy('name')->get();

        return view('admin.brands.index', [
            'pageTitle' => 'Brands',
            'brands' => $brands,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', 'unique:brands,slug'],
            'logo_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $logo = null;

        try {
            if ($request->hasFile('logo_file')) {
                $logo = $this->media->storePublicFile($request->file('logo_file'), 'brands');
            }

            Brand::create([
                'name' => $validated['name'],
                'slug' => $this->media->resolveUniqueSlug(
                    Brand::class,
                    ! empty($validated['slug']) ? $validated['slug'] : $validated['name'],
                    null,
                    true
                ),
                'logo' => $logo,
                'is_featured' => $request->boolean('is_featured', false),
                'is_active' => $request->boolean('is_active', true),
            ]);

            return back()->with('success', 'Brand created.');
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($logo);
            Log::error('Brand create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not create brand.');
        }
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', 'unique:brands,slug,'.$brand->id],
            'logo_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $newLogo = null;
        $oldLogo = $brand->logo;

        try {
            $data = [
                'name' => $validated['name'],
                'slug' => ! empty($validated['slug'])
                    ? $this->media->resolveUniqueSlug(Brand::class, $validated['slug'], $brand->id, true)
                    : $brand->slug,
                'is_featured' => $request->boolean('is_featured', false),
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->hasFile('logo_file')) {
                $newLogo = $this->media->storePublicFile($request->file('logo_file'), 'brands');
                $data['logo'] = $newLogo;
            }

            $brand->update($data);

            if ($newLogo && $oldLogo && $oldLogo !== $newLogo) {
                $this->media->deletePublicFile($oldLogo);
            }

            return back()->with('success', 'Brand updated.');
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($newLogo);
            Log::error('Brand update failed', ['brand_id' => $brand->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update brand.');
        }
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        try {
            $oldLogo = $brand->logo;
            $brand->delete();
            $this->media->deletePublicFile($oldLogo);

            return back()->with('success', 'Brand deleted.');
        } catch (\Throwable $e) {
            Log::error('Brand delete failed', ['brand_id' => $brand->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete brand.');
        }
    }
}
