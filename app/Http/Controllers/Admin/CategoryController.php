<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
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

        $data = [
            'name' => $validated['name'],
            'slug' => ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']) . '-' . Str::lower(Str::random(3)),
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
            $data['image'] = 'storage/' . $request->file('image_file')->store('categories', 'public');
        }
        if ($request->hasFile('icon_file')) {
            $data['icon'] = 'storage/' . $request->file('icon_file')->store('categories/icons', 'public');
        }
        if ($request->hasFile('header_banner_file')) {
            $data['header_banner'] = 'storage/' . $request->file('header_banner_file')->store('categories/banners', 'public');
        }

        Category::create($data);

        return back()->with('success', 'Category created.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', 'unique:categories,slug,' . $category->id],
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
        if ((int) $parentId === $category->id) {
            $parentId = null;
        }

        $data = [
            'name' => $validated['name'],
            'slug' => ! empty($validated['slug']) ? Str::slug($validated['slug']) : $category->slug,
            'parent_id' => $parentId,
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
            $data['image'] = 'storage/' . $request->file('image_file')->store('categories', 'public');
        }
        if ($request->hasFile('icon_file')) {
            $data['icon'] = 'storage/' . $request->file('icon_file')->store('categories/icons', 'public');
        }
        if ($request->hasFile('header_banner_file')) {
            $data['header_banner'] = 'storage/' . $request->file('header_banner_file')->store('categories/banners', 'public');
        }

        $category->update($data);

        return back()->with('success', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}
