<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::firstOrCreate(
            ['key' => 'payment.default_gateway'],
            ['value' => config('payment.default_gateway')],
        );

        Setting::firstOrCreate(
            ['key' => 'shipping.flat_rate'],
            ['value' => config('shipping.flat_rate')],
        );
    }
}
