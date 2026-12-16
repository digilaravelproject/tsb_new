<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Product;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function __construct(protected MediaUploadService $media) {}

    public function index(Request $request): View
    {
        $query = Offer::withCount('products')->latest();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($status = $request->query('status')) {
            $query->where('is_active', $status === 'active');
        }

        return view('admin.offers.index', [
            'pageTitle' => 'Offers',
            'offers' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.offers.form', [
            'pageTitle' => 'Create New Offer',
            'offer' => new Offer([
                'discount_type' => 'percent',
                'payment_mode' => 'all',
                'show_banner' => true,
                'auto_apply' => true,
                'is_active' => true,
            ]),
            'products' => Product::published()->with('categories:id,name')->orderBy('name')->get(['id', 'name', 'sku', 'regular_price', 'sale_price', 'offer_id', 'main_image']),
            'selectedProductIds' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOffer($request);
        $uploadedBanner = null;

        try {
            if ($request->hasFile('banner_file')) {
                $uploadedBanner = $this->media->storePublicFile($request->file('banner_file'), 'offers');
                $validated['banner_image'] = $uploadedBanner;
            }

            $offer = DB::transaction(function () use ($request, $validated) {
                $offer = Offer::create($validated);
                $productIds = array_values(array_filter(array_map('intval', (array) $request->input('product_ids', []))));
                if ($productIds) {
                    Product::whereIn('id', $productIds)->update(['offer_id' => $offer->id]);
                }

                return $offer;
            });

            return redirect()->route('admin.offers.index')->with('success', "Offer \"{$offer->name}\" created successfully.");
        } catch (\Throwable $e) {
            if ($uploadedBanner) {
                $this->media->deletePublicFile($uploadedBanner);
            }
            Log::error('Offer create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not create offer. Please try again.');
        }
    }

    public function edit(Offer $offer): View
    {
        $offer->load('products:id,offer_id');

        return view('admin.offers.form', [
            'pageTitle' => 'Edit Offer: '.$offer->name,
            'offer' => $offer,
            'products' => Product::published()->with('categories:id,name')->orderBy('name')->get(['id', 'name', 'sku', 'regular_price', 'sale_price', 'offer_id', 'main_image']),
            'selectedProductIds' => $offer->products->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Offer $offer): RedirectResponse
    {
        $validated = $this->validateOffer($request);
        $uploadedBanner = null;
        $oldBanner = $offer->banner_image;

        try {
            if ($request->hasFile('banner_file')) {
                $uploadedBanner = $this->media->storePublicFile($request->file('banner_file'), 'offers');
                $validated['banner_image'] = $uploadedBanner;
            }

            DB::transaction(function () use ($request, $offer, $validated) {
                $offer->update($validated);
                $productIds = array_values(array_filter(array_map('intval', (array) $request->input('product_ids', []))));

                Product::where('offer_id', $offer->id)
                    ->when($productIds, fn ($q) => $q->whereNotIn('id', $productIds))
                    ->update(['offer_id' => null]);

                if ($productIds) {
                    Product::whereIn('id', $productIds)->update(['offer_id' => $offer->id]);
                }
            });

            if ($uploadedBanner && $oldBanner && $oldBanner !== $uploadedBanner) {
                $this->media->deletePublicFile($oldBanner);
            }

            return redirect()->route('admin.offers.index')->with('success', "Offer \"{$offer->name}\" updated successfully.");
        } catch (\Throwable $e) {
            if ($uploadedBanner) {
                $this->media->deletePublicFile($uploadedBanner);
            }
            Log::error('Offer update failed', ['offer_id' => $offer->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update offer. Please try again.');
        }
    }

    public function toggleStatus(Offer $offer): RedirectResponse
    {
        try {
            $offer->update(['is_active' => ! $offer->is_active]);

            return back()->with('success', "Offer \"{$offer->name}\" ".($offer->is_active ? 'activated.' : 'paused.'));
        } catch (\Throwable $e) {
            Log::error('Offer toggleStatus failed', ['offer_id' => $offer->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not toggle offer status.');
        }
    }

    public function destroy(Offer $offer): RedirectResponse
    {
        $oldBanner = $offer->banner_image;

        try {
            DB::transaction(function () use ($offer) {
                Product::where('offer_id', $offer->id)->update(['offer_id' => null]);
                $offer->delete();
            });
            $this->media->deletePublicFile($oldBanner);

            return back()->with('success', 'Offer deleted.');
        } catch (\Throwable $e) {
            Log::error('Offer destroy failed', ['offer_id' => $offer->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete offer.');
        }
    }

    protected function validateOffer(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'discount_type' => ['required', 'in:fixed,percent'],
            'amount' => ['required', 'numeric', 'min:0', $request->input('discount_type') === 'percent' ? 'max:100' : 'max:9999999'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => array_filter(['nullable', 'date', $request->filled('starts_at') ? 'after_or_equal:starts_at' : null]),
            'payment_mode' => ['nullable', 'in:all,prepaid,cod'],
            'banner_file' => ['nullable', 'image', 'max:5120'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'exists:products,id'],
        ], [
            'name.required' => 'Please enter an Offer Name.',
            'amount.required' => 'Please enter a Discount Amount.',
            'banner_file.image' => 'Banner must be a valid PNG, JPG, JPEG, or WEBP image.',
        ]);

        unset($data['product_ids']);

        $data['payment_mode'] = $data['payment_mode'] ?? 'all';
        $data['show_banner'] = $request->boolean('show_banner', false);
        $data['show_countdown'] = $request->boolean('show_countdown', false);
        $data['auto_apply'] = $request->boolean('auto_apply', true);
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
