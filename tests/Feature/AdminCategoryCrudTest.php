<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCategoryCrudTest extends TestCase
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

    public function test_admin_can_view_the_create_category_form(): void
    {
        $this->actingAs($this->admin)->get(route('admin.categories.create'))->assertOk();
    }

    public function test_admin_can_view_the_edit_category_form(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin)->get(route('admin.categories.edit', $category))->assertOk();
    }

    public function test_admin_can_create_a_category(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'Electronics',
            'description' => 'Gadgets and devices',
            'image' => UploadedFile::fake()->image('category.jpg'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Electronics')->firstOrFail();

        $this->assertSame('electronics', $category->slug);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_admin_can_update_a_category(): void
    {
        $category = Category::factory()->create(['name' => 'Old Name']);

        $this->actingAs($this->admin)->put(route('admin.categories.update', $category), [
            'name' => 'New Name',
            'is_active' => '0',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertSame('New Name', $category->fresh()->name);
        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_admin_can_delete_an_empty_category(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertModelMissing($category);
    }

    public function test_deleting_a_category_with_products_is_blocked(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors('category');

        $this->assertModelExists($category);
    }

    public function test_guest_cannot_manage_categories(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirect(route('admin.login'));
    }

    public function test_customer_cannot_manage_categories(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }
}
