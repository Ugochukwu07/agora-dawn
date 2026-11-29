<?php

namespace App\Http\Controllers;

use App\Services\PostDeployTaskRunner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class DeployController extends Controller
{
    public function runTasks(Request $request): JsonResponse
    {
        if (! hash_equals((string) config('deploy.token'), (string) $request->header('X-Deploy-Token'))) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        try {
            $result = PostDeployTaskRunner::run();

            return response()->json([
                'output' => $result['output'],
                'message' => 'Post-deploy tasks completed successfully.',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'message' => 'Post-deploy tasks failed.',
            ], 500);
        }
    }
}
