<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsletterCampaignRequest;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Notifications\NewsletterCampaignNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class NewsletterCampaignController extends Controller
{
    public function index(): View
    {
        return view('admin.newsletter-campaigns.index', [
            'campaigns' => NewsletterCampaign::with('sentBy')->latest('sent_at')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.newsletter-campaigns.create', [
            'subscriberCount' => NewsletterSubscriber::count(),
        ]);
    }

    public function show(NewsletterCampaign $newsletterCampaign): View
    {
        return view('admin.newsletter-campaigns.show', [
            'campaign' => $newsletterCampaign->load('sentBy'),
        ]);
    }

    public function store(StoreNewsletterCampaignRequest $request): RedirectResponse
    {
        $subscribers = NewsletterSubscriber::all();

        $campaign = NewsletterCampaign::create([
            'subject' => $request->validated('subject'),
            'body' => $request->validated('body'),
            'sent_by' => auth()->id(),
            'recipients_count' => $subscribers->count(),
            'sent_at' => now(),
        ]);

        Notification::send($subscribers, new NewsletterCampaignNotification($campaign));

        return redirect()->route('admin.newsletter-campaigns.index')
            ->with('status', "Campaign sent to {$subscribers->count()} subscriber(s).");
    }
}
