<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsletterSubscriptionRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterSubscriptionController extends Controller
{
    public function store(StoreNewsletterSubscriptionRequest $request): RedirectResponse
    {
        NewsletterSubscriber::firstOrCreate(
            ['email' => $request->validated('email')],
            ['subscribed_at' => now()],
        );

        return back()->with('status', "Thanks for subscribing! We'll keep you posted.");
    }
}
