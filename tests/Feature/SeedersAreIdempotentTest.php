<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\LegalDocument;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CatalogueSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LegalDocumentSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SeedersAreIdempotentTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_can_run_twice_without_error(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::where('email', 'test@example.com')->count());
    }

    public function test_role_seeder_can_run_twice_without_error(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(RoleSeeder::class);

        $this->assertSame(2, Role::count());
    }

    public function test_setting_seeder_can_run_twice_without_error(): void
    {
        $this->seed(SettingSeeder::class);
        $this->seed(SettingSeeder::class);

        $this->assertSame(2, Setting::count());
    }

    public function test_legal_document_seeder_can_run_twice_without_error(): void
    {
        $this->seed(LegalDocumentSeeder::class);
        $this->seed(LegalDocumentSeeder::class);

        $this->assertSame(3, LegalDocument::count());
    }

    public function test_admin_user_seeder_can_run_twice_without_error(): void
    {
        $this->seed(RoleSeeder::class);

        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::where('email', 'admin@example.com')->count());
        $this->assertTrue(User::where('email', 'admin@example.com')->first()->hasRole('admin'));
    }

    public function test_catalogue_seeder_can_run_twice_without_error(): void
    {
        $this->seed(CatalogueSeeder::class);
        $categoryCountAfterFirstRun = Category::count();

        $this->seed(CatalogueSeeder::class);

        $this->assertSame($categoryCountAfterFirstRun, Category::count());
    }
}
