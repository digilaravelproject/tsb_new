<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AttributeController extends Controller
{
    public function __construct(protected MediaUploadService $media) {}

    public function index(): View
    {
        $attributes = Attribute::withCount('attributeValues')->orderBy('name')->get();

        return view('admin.attributes.index', [
            'pageTitle' => 'Attributes',
            'attributes' => $attributes,
        ]);
    }

    public function values(Attribute $attribute): View
    {
        $attribute->load(['attributeValues' => fn ($q) => $q->orderBy('name')]);

        return view('admin.attributes.values', [
            'pageTitle' => $attribute->name.' — Values',
            'attribute' => $attribute,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:text,color,image'],
            'values' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($validated): void {
                $attribute = Attribute::create([
                    'name' => $validated['name'],
                    'type' => $validated['type'],
                ]);

                if (! empty($validated['values'])) {
                    foreach (array_filter(array_map('trim', explode(',', $validated['values']))) as $val) {
                        AttributeValue::create([
                            'attribute_id' => $attribute->id,
                            'name' => $val,
                            'value' => $val,
                        ]);
                    }
                }
            });

            return back()->with('success', 'Attribute created.');
        } catch (\Throwable $e) {
            Log::error('Attribute create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not create attribute.');
        }
    }

    public function update(Request $request, Attribute $attribute): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:text,color,image'],
        ]);

        try {
            $attribute->update($validated);

            return back()->with('success', 'Attribute updated.');
        } catch (\Throwable $e) {
            Log::error('Attribute update failed', ['attribute_id' => $attribute->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update attribute.');
        }
    }

    public function addValue(Request $request, Attribute $attribute): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'value' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $uploaded = null;

        try {
            $value = $validated['value'] ?? $validated['name'];

            if ($attribute->type === 'image' && $request->hasFile('image_file')) {
                $uploaded = $value = $this->media->storePublicFile($request->file('image_file'), 'attributes');
            }

            AttributeValue::create([
                'attribute_id' => $attribute->id,
                'name' => $validated['name'],
                'value' => $value,
            ]);

            return back()->with('success', "Value \"{$validated['name']}\" added to {$attribute->name}.");
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($uploaded);
            Log::error('Attribute value add failed', ['attribute_id' => $attribute->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not add attribute value.');
        }
    }

    public function updateValue(Request $request, AttributeValue $value): RedirectResponse
    {
        $value->loadMissing('attribute');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'value' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $uploaded = null;
        $oldImage = $value->value;

        try {
            $newVal = $validated['value'] ?? $value->value ?? $validated['name'];
            if ($value->attribute?->type === 'image' && $request->hasFile('image_file')) {
                $uploaded = $newVal = $this->media->storePublicFile($request->file('image_file'), 'attributes');
            }

            $value->update([
                'name' => $validated['name'],
                'value' => $newVal,
            ]);

            if ($uploaded && $oldImage && $oldImage !== $uploaded) {
                $this->media->deletePublicFile($oldImage);
            }

            return back()->with('success', "Value \"{$validated['name']}\" updated.");
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($uploaded);
            Log::error('Attribute value update failed', ['value_id' => $value->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update attribute value.');
        }
    }

    public function destroyValue(AttributeValue $value): RedirectResponse
    {
        try {
            $oldVal = $value->value;
            $value->delete();
            $this->media->deletePublicFile($oldVal);

            return back()->with('success', 'Attribute value deleted.');
        } catch (\Throwable $e) {
            Log::error('Attribute value delete failed', ['value_id' => $value->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete attribute value.');
        }
    }

    public function destroy(Attribute $attribute): RedirectResponse
    {
        try {
            $attribute->delete();

            return back()->with('success', 'Attribute deleted.');
        } catch (\Throwable $e) {
            Log::error('Attribute delete failed', ['attribute_id' => $attribute->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete attribute.');
        }
    }
}
