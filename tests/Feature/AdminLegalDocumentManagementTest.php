<?php

namespace Tests\Feature;

use App\Models\LegalDocument;
use App\Models\User;
use App\Notifications\LegalDocumentUpdatedNotification;
use Database\Seeders\LegalDocumentSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminLegalDocumentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        $this->seed(LegalDocumentSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_the_documents_list(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.documents.index'))
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Terms & Conditions')
            ->assertSee('About Hydrogen');
    }

    public function test_admin_can_update_a_document(): void
    {
        $document = LegalDocument::where('slug', LegalDocument::SLUG_PRIVACY_POLICY)->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.documents.update', $document), [
            'title' => 'Privacy Policy',
            'body' => 'Updated privacy policy content.',
        ])->assertRedirect(route('admin.documents.edit', $document));

        $this->assertSame('Updated privacy policy content.', $document->fresh()->body);
        $this->assertSame($this->admin->id, $document->fresh()->updated_by);
    }

    public function test_admin_can_notify_consenting_customers_when_updating_a_document(): void
    {
        Notification::fake();

        $consentingCustomer = User::factory()->create(['terms_accepted_at' => now()]);
        $nonConsentingCustomer = User::factory()->create(['terms_accepted_at' => null]);

        $document = LegalDocument::where('slug', LegalDocument::SLUG_TERMS_CONDITIONS)->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.documents.update', $document), [
            'title' => 'Terms & Conditions',
            'body' => 'Updated terms.',
            'notify_subscribers' => '1',
        ]);

        Notification::assertSentTo($consentingCustomer, LegalDocumentUpdatedNotification::class);
        Notification::assertNotSentTo($nonConsentingCustomer, LegalDocumentUpdatedNotification::class);
    }

    public function test_admin_can_update_without_sending_notifications(): void
    {
        Notification::fake();

        $consentingCustomer = User::factory()->create(['terms_accepted_at' => now()]);
        $document = LegalDocument::where('slug', LegalDocument::SLUG_ABOUT_HYDROGEN)->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.documents.update', $document), [
            'title' => 'About Hydrogen',
            'body' => 'Updated about page.',
        ]);

        Notification::assertNothingSent();
        $this->assertNotNull($consentingCustomer);
    }

    public function test_customer_cannot_access_document_management(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $document = LegalDocument::where('slug', LegalDocument::SLUG_PRIVACY_POLICY)->firstOrFail();

        $this->actingAs($customer)
            ->get(route('admin.documents.edit', $document))
            ->assertForbidden();
    }
}
