<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'pageTitle' => 'Pages',
            'pages' => Page::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'content' => ['nullable', 'string'],
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['title']);

        Page::updateOrCreate(
            ['slug' => $slug],
            [
                'title' => $validated['title'],
                'content' => $validated['content'] ?? '',
                'is_active' => $request->boolean('is_active', true),
            ]
        );

        return back()->with('success', 'Page saved.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return back()->with('success', 'Page deleted.');
    }
}
