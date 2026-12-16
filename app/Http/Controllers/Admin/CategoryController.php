<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(protected MediaUploadService $media) {}

    public function index(): View
    {
        $rootCategories = Category::whereNull('parent_id')
            ->withCount('products')
            ->with([
                'children' => fn ($q) => $q->withCount('products')->ordered()->with([
                    'children' => fn ($q2) => $q2->withCount('products')->ordered(),
                ]),
            ])
            ->ordered()
            ->get();

        $categories = Category::with('parent')->withCount('products')->ordered()->get();

        return view('admin.categories.index', [
            'pageTitle' => 'Categories',
            'rootCategories' => $rootCategories,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', 'unique:categories,slug'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'icon_file' => ['nullable', 'image', 'max:2048'],
            'header_banner_file' => ['nullable', 'image', 'max:5120'],
        ]);

        $uploaded = [];

        try {
            $data = [
                'name' => $validated['name'],
                'slug' => $this->media->resolveUniqueSlug(
                    Category::class,
                    ! empty($validated['slug']) ? $validated['slug'] : $validated['name'],
                    null,
                    true
                ),
                'parent_id' => $validated['parent_id'] ?? null,
                'description' => $validated['description'] ?? null,
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
                'meta_title' => $validated['meta_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'meta_keywords' => $validated['meta_keywords'] ?? null,
                'is_featured' => $request->boolean('is_featured', false),
                'feature_in_banner' => $request->boolean('feature_in_banner', false),
                'is_active' => $request->boolean('is_active', true),
            ];

            if ($request->hasFile('image_file')) {
                $uploaded[] = $data['image'] = $this->media->storePublicFile($request->file('image_file'), 'categories');
            }
            if ($request->hasFile('icon_file')) {
                $uploaded[] = $data['icon'] = $this->media->storePublicFile($request->file('icon_file'), 'categories/icons');
            }
            if ($request->hasFile('header_banner_file')) {
                $uploaded[] = $data['header_banner'] = $this->media->storePublicFile($request->file('header_banner_file'), 'categories/banners');
            }

            Category::create($data);

            return back()->with('success', 'Category created.');
        } catch (\Throwable $e) {
            $this->media->cleanupStoredFiles($uploaded);
            Log::error('Category create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not create category.');
        }
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', 'unique:categories,slug,'.$category->id],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'icon_file' => ['nullable', 'image', 'max:2048'],
            'header_banner_file' => ['nullable', 'image', 'max:5120'],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId) {
            $descendantIds = method_exists($category, 'allSubcategories')
                ? $category->allSubcategories()->pluck('id')->all()
                : [];
            if ((int) $parentId === $category->id || in_array((int) $parentId, $descendantIds, true)) {
                $parentId = $category->parent_id;
            }
        }

        $uploaded = [];
        $replaced = [];

        try {
            $data = [
                'name' => $validated['name'],
                'slug' => ! empty($validated['slug'])
                    ? $this->media->resolveUniqueSlug(Category::class, $validated['slug'], $category->id, true)
                    : $category->slug,
                'parent_id' => $parentId,
                'description' => $validated['description'] ?? null,
                'sort_order' => (int) ($validated['sort_order'] ?? 0),
                'meta_title' => $validated['meta_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'meta_keywords' => $validated['meta_keywords'] ?? null,
                'is_featured' => $request->boolean('is_featured', false),
                'feature_in_banner' => $request->boolean('feature_in_banner', false),
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->hasFile('image_file')) {
                $replaced[] = $category->image;
                $uploaded[] = $data['image'] = $this->media->storePublicFile($request->file('image_file'), 'categories');
            }
            if ($request->hasFile('icon_file')) {
                $replaced[] = $category->icon;
                $uploaded[] = $data['icon'] = $this->media->storePublicFile($request->file('icon_file'), 'categories/icons');
            }
            if ($request->hasFile('header_banner_file')) {
                $replaced[] = $category->header_banner;
                $uploaded[] = $data['header_banner'] = $this->media->storePublicFile($request->file('header_banner_file'), 'categories/banners');
            }

            $category->update($data);
            $this->media->cleanupStoredFiles($replaced);

            return back()->with('success', 'Category updated.');
        } catch (\Throwable $e) {
            $this->media->cleanupStoredFiles($uploaded);
            Log::error('Category update failed', ['category_id' => $category->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update category.');
        }
    }

    public function destroy(Category $category): RedirectResponse
    {
        try {
            $oldFiles = [$category->image, $category->icon, $category->header_banner];
            $category->delete();
            $this->media->cleanupStoredFiles($oldFiles);

            return back()->with('success', 'Category deleted.');
        } catch (\Throwable $e) {
            Log::error('Category delete failed', ['category_id' => $category->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete category.');
        }
    }
}
