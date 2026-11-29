<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddressCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_an_address(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('account.addresses.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'phone' => '08012345678',
            'address_line_1' => '1 Test Street',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
        ])->assertRedirect(route('account.addresses.index'));

        $this->assertDatabaseHas('addresses', ['user_id' => $user->id, 'first_name' => 'Jane']);
    }

    public function test_user_can_update_their_own_address(): void
    {
        $user = User::factory()->create();
        $address = Address::factory()->for($user)->create();

        $this->actingAs($user)->put(route('account.addresses.update', $address), [
            'first_name' => 'Updated',
            'last_name' => $address->last_name,
            'phone' => $address->phone,
            'address_line_1' => $address->address_line_1,
            'city' => $address->city,
            'state' => $address->state,
            'country' => $address->country,
        ])->assertRedirect(route('account.addresses.index'));

        $this->assertSame('Updated', $address->fresh()->first_name);
    }

    public function test_user_cannot_edit_another_users_address(): void
    {
        $owner = User::factory()->create();
        $address = Address::factory()->for($owner)->create();

        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->get(route('account.addresses.edit', $address))
            ->assertNotFound();
    }

    public function test_user_cannot_delete_another_users_address(): void
    {
        $owner = User::factory()->create();
        $address = Address::factory()->for($owner)->create();

        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->delete(route('account.addresses.destroy', $address))
            ->assertNotFound();

        $this->assertModelExists($address);
    }

    public function test_guest_cannot_manage_addresses(): void
    {
        $this->get(route('account.addresses.index'))->assertRedirect(route('login'));
    }
}
