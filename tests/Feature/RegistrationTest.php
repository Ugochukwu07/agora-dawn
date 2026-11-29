<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registering_assigns_the_customer_role(): void
    {
        $this->seed(RoleSeeder::class);

        $this->post('/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms_accepted' => '1',
        ])->assertRedirect('/account');

        $user = User::where('email', 'jane@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole('customer'));
    }

    public function test_registering_records_when_terms_were_accepted(): void
    {
        $this->seed(RoleSeeder::class);

        $this->post('/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms_accepted' => '1',
        ]);

        $user = User::where('email', 'jane@example.com')->firstOrFail();

        $this->assertNotNull($user->terms_accepted_at);
    }

    public function test_registering_without_accepting_terms_is_rejected(): void
    {
        $this->seed(RoleSeeder::class);

        $this->post('/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('terms_accepted');

        $this->assertDatabaseMissing('users', ['email' => 'jane@example.com']);
    }
}
