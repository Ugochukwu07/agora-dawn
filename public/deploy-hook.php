<?php

use App\Services\PostDeployTaskRunner;
use Illuminate\Contracts\Console\Kernel;

/**
 * Fallback deploy webhook, reachable directly even if the
 * /api/deploy/run-tasks route or its config cache is broken after a bad
 * deploy. CI replaces __DEPLOY_TOKEN__ below with the real secret at
 * deploy time (see .github/workflows/deploy.yml).
 */
const DEPLOY_HOOK_TOKEN = '__DEPLOY_TOKEN__';

header('Content-Type: application/json');

if (! hash_equals(DEPLOY_HOOK_TOKEN, $_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? '')) {
    http_response_code(401);
    echo json_encode(['message' => 'Unauthorized.']);
    exit;
}

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

try {
    $result = PostDeployTaskRunner::run();

    echo json_encode([
        'output' => $result['output'],
        'message' => 'Post-deploy tasks completed successfully.',
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'message' => 'Post-deploy tasks failed.',
    ]);
}
