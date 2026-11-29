<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_subscribe_to_the_newsletter(): void
    {
        $this->post(route('newsletter.subscribe'), [
            'email' => 'jane@example.com',
        ])->assertRedirect();

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'jane@example.com']);
    }

    public function test_subscribing_requires_a_valid_email(): void
    {
        $this->post(route('newsletter.subscribe'), [
            'email' => 'not-an-email',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }

    public function test_subscribing_twice_with_the_same_email_does_not_create_a_duplicate(): void
    {
        NewsletterSubscriber::factory()->create(['email' => 'jane@example.com']);

        $this->post(route('newsletter.subscribe'), [
            'email' => 'jane@example.com',
        ])->assertRedirect();

        $this->assertDatabaseCount('newsletter_subscribers', 1);
    }
}
