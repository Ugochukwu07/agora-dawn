<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DigitalDeliveryMethod;
use App\Enums\ProductType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\DigitalAsset;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()->with(['category', 'images'])->latest()->paginate(20),
        ]);
    }

    public function generateSku(): JsonResponse
    {
        return response()->json(['sku' => Product::generateUniqueSku()]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['images', 'digital_downloads', 'digital_reads']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['stock_quantity'] = $data['type'] === ProductType::Digital->value ? 0 : $data['stock_quantity'];

        $product = Product::create($data);

        $this->storeImages($request, $product);
        $this->storeDigitalAssets($request, $product);

        return redirect()->route('admin.products.index');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product->load(['images', 'digitalAssets' => fn ($query) => $query->withCount('accessLogs')]),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except(['images', 'digital_downloads', 'digital_reads', 'remove_digital_assets']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['stock_quantity'] = $data['type'] === ProductType::Digital->value ? 0 : $data['stock_quantity'];

        $product->update($data);

        $this->storeImages($request, $product);
        $this->removeDigitalAssets($request, $product);
        $this->storeDigitalAssets($request, $product);

        return redirect()->route('admin.products.index');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index');
    }

    private function storeImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $sortOrder = $product->images()->count();

        foreach ($request->file('images') as $file) {
            $product->images()->create([
                'path' => $file->store('products', 'public'),
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function storeDigitalAssets(Request $request, Product $product): void
    {
        $sortOrder = $product->digitalAssets()->count();

        foreach ([DigitalDeliveryMethod::Download, DigitalDeliveryMethod::ReadOnline] as $deliveryMethod) {
            $field = $deliveryMethod === DigitalDeliveryMethod::Download ? 'digital_downloads' : 'digital_reads';

            if (! $request->hasFile($field)) {
                continue;
            }

            /** @var UploadedFile $file */
            foreach ($request->file($field) as $file) {
                $product->digitalAssets()->create([
                    'delivery_method' => $deliveryMethod,
                    'path' => $file->store('digital-assets', DigitalAsset::DISK),
                    'original_filename' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                    'sort_order' => $sortOrder++,
                ]);
            }
        }
    }

    private function removeDigitalAssets(Request $request, Product $product): void
    {
        $ids = $request->input('remove_digital_assets', []);

        if ($ids === []) {
            return;
        }

        $assets = $product->digitalAssets()->whereIn('id', $ids)->get();

        foreach ($assets as $asset) {
            $asset->disk()->delete($asset->path);
            $asset->delete();
        }
    }
}
