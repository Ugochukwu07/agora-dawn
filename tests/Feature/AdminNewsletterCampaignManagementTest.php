<?php

namespace Tests\Feature;

use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use App\Notifications\NewsletterCampaignNotification;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminNewsletterCampaignManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_the_new_campaign_form(): void
    {
        NewsletterSubscriber::factory()->count(3)->create();

        $this->actingAs($this->admin)
            ->get(route('admin.newsletter-campaigns.create'))
            ->assertOk()
            ->assertSee('3');
    }

    public function test_admin_can_send_a_campaign_to_all_subscribers(): void
    {
        Notification::fake();

        $subscribers = NewsletterSubscriber::factory()->count(3)->create();

        $this->actingAs($this->admin)->post(route('admin.newsletter-campaigns.store'), [
            'subject' => 'New Products Just Landed',
            'body' => 'Check out what just arrived in the store.',
        ])->assertRedirect(route('admin.newsletter-campaigns.index'));

        $campaign = NewsletterCampaign::firstOrFail();
        $this->assertSame('New Products Just Landed', $campaign->subject);
        $this->assertSame(3, $campaign->recipients_count);
        $this->assertSame($this->admin->id, $campaign->sent_by);

        foreach ($subscribers as $subscriber) {
            Notification::assertSentTo($subscriber, NewsletterCampaignNotification::class);
        }
    }

    public function test_campaign_requires_subject_and_body(): void
    {
        $this->actingAs($this->admin)->post(route('admin.newsletter-campaigns.store'), [
            'subject' => '',
            'body' => '',
        ])->assertSessionHasErrors(['subject', 'body']);

        $this->assertDatabaseCount('newsletter_campaigns', 0);
    }

    public function test_admin_can_view_campaign_history(): void
    {
        $campaign = NewsletterCampaign::create([
            'subject' => 'Welcome Back',
            'body' => 'Thanks for subscribing.',
            'sent_by' => $this->admin->id,
            'recipients_count' => 5,
            'sent_at' => now(),
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.newsletter-campaigns.index'))
            ->assertOk()
            ->assertSee('Welcome Back');

        $this->actingAs($this->admin)
            ->get(route('admin.newsletter-campaigns.show', $campaign))
            ->assertOk()
            ->assertSee('Thanks for subscribing.');
    }

    public function test_customer_cannot_access_campaign_management(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.newsletter-campaigns.create'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_from_campaign_management(): void
    {
        $this->get(route('admin.newsletter-campaigns.index'))
            ->assertRedirect(route('admin.login'));
    }
}
