<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminFailedJobManagementTest extends TestCase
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

    private function insertFailedJob(): string
    {
        $uuid = (string) Str::uuid();

        DB::table('failed_jobs')->insert([
            'uuid' => $uuid,
            'connection' => 'database',
            'queue' => 'default',
            'payload' => json_encode(['displayName' => 'App\\Notifications\\OrderConfirmationNotification']),
            'exception' => "Some\\Exception: Something went wrong\nstack trace line 2",
            'failed_at' => now(),
        ]);

        return $uuid;
    }

    public function test_guest_is_redirected_from_failed_jobs_index(): void
    {
        $this->get(route('admin.failed-jobs.index'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_failed_jobs_index(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.failed-jobs.index'))
            ->assertForbidden();
    }

    public function test_index_lists_failed_jobs(): void
    {
        $this->insertFailedJob();

        $this->actingAs($this->admin)
            ->get(route('admin.failed-jobs.index'))
            ->assertOk()
            ->assertSee('OrderConfirmationNotification')
            ->assertSee('Something went wrong');
    }

    public function test_admin_can_retry_a_failed_job(): void
    {
        $uuid = $this->insertFailedJob();
        $failedJobId = DB::table('failed_jobs')->where('uuid', $uuid)->value('id');

        $this->actingAs($this->admin)
            ->post(route('admin.failed-jobs.retry', $failedJobId))
            ->assertRedirect();

        $this->assertDatabaseMissing('failed_jobs', ['uuid' => $uuid]);
    }

    public function test_admin_can_delete_a_failed_job(): void
    {
        $uuid = $this->insertFailedJob();
        $failedJobId = DB::table('failed_jobs')->where('uuid', $uuid)->value('id');

        $this->actingAs($this->admin)
            ->delete(route('admin.failed-jobs.destroy', $failedJobId))
            ->assertRedirect();

        $this->assertDatabaseMissing('failed_jobs', ['uuid' => $uuid]);
    }
}
