<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;

class PostDeployTaskRunner
{
    /**
     * Run the artisan tasks needed after a fresh deploy: migrate, seed
     * (idempotent — safe to run on every deploy), then refresh the
     * config/route/view caches so the new code is picked up.
     *
     * @return array{output: string}
     */
    public static function run(): array
    {
        Artisan::call('migrate', ['--force' => true]);
        $output = Artisan::output();

        Artisan::call('db:seed', ['--force' => true]);
        $output .= Artisan::output();

        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');

        return ['output' => $output];
    }
}
