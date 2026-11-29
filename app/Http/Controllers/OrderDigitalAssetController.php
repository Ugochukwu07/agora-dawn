<?php

namespace App\Http\Controllers;

use App\Enums\DigitalDeliveryMethod;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\DigitalAccessLog;
use App\Models\DigitalAsset;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderDigitalAssetController extends Controller
{
    public function show(Request $request, Order $order, DigitalAsset $digitalAsset): StreamedResponse|View
    {
        $this->authorizeAccess($order, $digitalAsset);

        $this->logAccess($request, $order, $digitalAsset);

        if ($digitalAsset->delivery_method === DigitalDeliveryMethod::Download) {
            return $digitalAsset->disk()->download($digitalAsset->path, $digitalAsset->original_filename);
        }

        return view('orders.digital-assets.read', [
            'order' => $order,
            'asset' => $digitalAsset,
            'streamUrl' => URL::temporarySignedRoute(
                'orders.digital-assets.stream',
                now()->addMinutes(30),
                ['order' => $order->order_number, 'digitalAsset' => $digitalAsset->id],
            ),
        ]);
    }

    public function stream(Order $order, DigitalAsset $digitalAsset): StreamedResponse
    {
        $this->authorizeAccess($order, $digitalAsset);

        return $digitalAsset->disk()->response($digitalAsset->path, $digitalAsset->original_filename);
    }

    private function authorizeAccess(Order $order, DigitalAsset $digitalAsset): void
    {
        abort_unless(
            $order->user_id === null
                || $order->user_id === auth()->id()
                || (auth()->check() && auth()->user()->hasRole('admin')),
            403
        );

        abort_unless($order->payment_status === PaymentStatus::Paid, 403);
        abort_if(in_array($order->status, [OrderStatus::Cancelled, OrderStatus::Refunded], true), 403);

        abort_unless($order->items()->where('product_id', $digitalAsset->product_id)->exists(), 404);
    }

    private function logAccess(Request $request, Order $order, DigitalAsset $digitalAsset): void
    {
        DigitalAccessLog::create([
            'order_id' => $order->id,
            'digital_asset_id' => $digitalAsset->id,
            'user_id' => auth()->id(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
