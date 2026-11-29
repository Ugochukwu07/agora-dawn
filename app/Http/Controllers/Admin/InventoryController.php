<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateInventoryRequest;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $threshold = (int) Setting::get('inventory.low_stock_threshold', config('inventory.low_stock_threshold'));

        $products = Product::query()
            ->with('category')
            ->where('stock_quantity', '<=', $threshold)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderBy('stock_quantity')
            ->paginate(20)
            ->withQueryString();

        return view('admin.inventory.index', [
            'products' => $products,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function update(UpdateInventoryRequest $request, Product $product): RedirectResponse
    {
        $product->update(['stock_quantity' => $request->validated('stock_quantity')]);

        return back()->with('status', "Stock updated for {$product->name}.");
    }
}
