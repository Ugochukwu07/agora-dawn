<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentVerificationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FlutterwaveWebhookController extends Controller
{
    public function handle(Request $request, PaymentVerificationService $verification): Response
    {
        abort_unless(
            hash_equals((string) config('services.flutterwave.webhook_secret_hash'), (string) $request->header('verif-hash')),
            401
        );

        $txRef = $request->input('data.tx_ref');
        $transactionId = (string) $request->input('data.id');
        $order = Order::where('order_number', $txRef)->where('payment_gateway', 'flutterwave')->first();

        if ($order) {
            $verification->confirm($order, $transactionId);
        }

        return response()->noContent();
    }
}
