<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'paymentDefaultGateway' => Setting::get('payment.default_gateway', config('payment.default_gateway')),
            'shippingFlatRate' => Setting::get('shipping.flat_rate', config('shipping.flat_rate')),
            'inventoryLowStockThreshold' => Setting::get('inventory.low_stock_threshold', config('inventory.low_stock_threshold')),
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        Setting::set('payment.default_gateway', $request->validated('payment_default_gateway'));
        Setting::set('shipping.flat_rate', (string) $request->validated('shipping_flat_rate'));
        Setting::set('inventory.low_stock_threshold', (string) $request->validated('inventory_low_stock_threshold'));

        return redirect()->route('admin.settings.edit')->with('status', 'Settings updated.');
    }
}
