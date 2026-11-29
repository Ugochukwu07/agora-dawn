<?php

use App\Http\Controllers\DeployController;
use App\Http\Controllers\Webhooks\FlutterwaveWebhookController;
use App\Http\Controllers\Webhooks\PaystackWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/deploy/run-tasks', [DeployController::class, 'runTasks'])->middleware('throttle:10,1');

Route::post('/webhooks/paystack', [PaystackWebhookController::class, 'handle'])->middleware('throttle:60,1');
Route::post('/webhooks/flutterwave', [FlutterwaveWebhookController::class, 'handle'])->middleware('throttle:60,1');
