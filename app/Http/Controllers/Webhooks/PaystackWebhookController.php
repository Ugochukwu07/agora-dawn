<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentVerificationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaystackWebhookController extends Controller
{
    public function handle(Request $request, PaymentVerificationService $verification): Response
    {
        $expected = hash_hmac('sha512', $request->getContent(), (string) config('services.paystack.secret_key'));

        abort_unless(hash_equals($expected, (string) $request->header('x-paystack-signature')), 401);

        $reference = $request->input('data.reference');
        $order = Order::where('order_number', $reference)->where('payment_gateway', 'paystack')->first();

        if ($order) {
            $verification->confirm($order, $reference);
        }

        return response()->noContent();
    }
}
