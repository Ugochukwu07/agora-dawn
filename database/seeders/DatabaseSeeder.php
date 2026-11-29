<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([RoleSeeder::class, SettingSeeder::class, LegalDocumentSeeder::class]);

        $customer = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password')],
        );
        $customer->assignRole('customer');

        if (app()->isLocal()) {
            $this->call([AdminUserSeeder::class, CatalogueSeeder::class]);
        }
    }
}
