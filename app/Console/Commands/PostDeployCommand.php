<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PostDeployCommand extends Command
{
    protected $signature = 'app:post-deploy';

    protected $description = 'Run post-deployment tasks: migrate, seed, clear and rebuild caches';

    public function handle(): int
    {
        $tasks = [
            ['migrate', ['--force' => true]],
            ['db:seed', ['--force' => true]],
            // ['cache:clear', []],
            ['config:clear', []],
            ['route:clear', []],
            ['view:clear', []],
            ['event:clear', []],
            ['optimize:clear', []],
        ];

        foreach ($tasks as [$command, $args]) {
            $this->call($command, $args);
        }

        $this->info('Post-deploy tasks complete.');

        return self::SUCCESS;
    }
}
