<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNewsletterSubscriberManagementTest extends TestCase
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

    public function test_admin_can_view_the_subscriber_list(): void
    {
        NewsletterSubscriber::factory()->create(['email' => 'jane@example.com']);

        $this->actingAs($this->admin)
            ->get(route('admin.newsletter-subscribers.index'))
            ->assertOk()
            ->assertSee('jane@example.com');
    }

    public function test_admin_can_search_subscribers_by_email(): void
    {
        NewsletterSubscriber::factory()->create(['email' => 'jane@example.com']);
        NewsletterSubscriber::factory()->create(['email' => 'john@example.com']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.newsletter-subscribers.index', ['search' => 'jane']));

        $response->assertSee('jane@example.com');
        $response->assertDontSee('john@example.com');
    }

    public function test_admin_can_remove_a_subscriber(): void
    {
        $subscriber = NewsletterSubscriber::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.newsletter-subscribers.destroy', $subscriber))
            ->assertRedirect();

        $this->assertDatabaseMissing('newsletter_subscribers', ['id' => $subscriber->id]);
    }

    public function test_customer_cannot_access_subscriber_management(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.newsletter-subscribers.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_from_subscriber_management(): void
    {
        $this->get(route('admin.newsletter-subscribers.index'))
            ->assertRedirect(route('admin.login'));
    }
}
