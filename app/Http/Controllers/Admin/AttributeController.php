<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttributeController extends Controller
{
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
            'pageTitle' => $attribute->name . ' — Values',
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

        return back()->with('success', 'Attribute created.');
    }

    public function update(Request $request, Attribute $attribute): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:text,color,image'],
        ]);

        $attribute->update($validated);

        return back()->with('success', 'Attribute updated.');
    }

    public function addValue(Request $request, Attribute $attribute): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'value' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $value = $validated['value'] ?? $validated['name'];

        if ($attribute->type === 'image' && $request->hasFile('image_file')) {
            $value = 'storage/' . $request->file('image_file')->store('attributes', 'public');
        }

        AttributeValue::create([
            'attribute_id' => $attribute->id,
            'name' => $validated['name'],
            'value' => $value,
        ]);

        return back()->with('success', "Value \"{$validated['name']}\" added to {$attribute->name}.");
    }

    public function updateValue(Request $request, AttributeValue $value): RedirectResponse
    {
        $value->loadMissing('attribute');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'value' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $newVal = $validated['value'] ?? $value->value ?? $validated['name'];
        if ($value->attribute?->type === 'image' && $request->hasFile('image_file')) {
            $newVal = 'storage/' . $request->file('image_file')->store('attributes', 'public');
        }

        $value->update([
            'name' => $validated['name'],
            'value' => $newVal,
        ]);

        return back()->with('success', "Value \"{$validated['name']}\" updated.");
    }

    public function destroyValue(AttributeValue $value): RedirectResponse
    {
        $value->delete();

        return back()->with('success', 'Attribute value deleted.');
    }

    public function destroy(Attribute $attribute): RedirectResponse
    {
        $attribute->delete();

        return back()->with('success', 'Attribute deleted.');
    }
}
