<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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

        $slug = Str::slug($validated['slug'] ?: $validated['title']) ?: 'page-'.Str::lower(Str::random(6));

        try {
            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $validated['title'],
                    'content' => $validated['content'] ?? '',
                    'is_active' => $request->boolean('is_active', true),
                ]
            );

            return back()->with('success', 'Page saved.');
        } catch (\Throwable $e) {
            Log::error('Admin page save failed', ['slug' => $slug, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not save page.');
        }
    }

    public function destroy(Page $page): RedirectResponse
    {
        try {
            $page->delete();

            return back()->with('success', 'Page deleted.');
        } catch (\Throwable $e) {
            Log::error('Admin page delete failed', ['page_id' => $page->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete page.');
        }
    }
}
