<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FailedJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class FailedJobController extends Controller
{
    public function index(): View
    {
        return view('admin.failed-jobs.index', [
            'failedJobs' => FailedJob::latest('failed_at')->paginate(20),
        ]);
    }

    public function retry(FailedJob $failedJob): RedirectResponse
    {
        Artisan::call('queue:retry', ['id' => [$failedJob->uuid]]);

        return back()->with('status', 'Job queued for retry.');
    }

    public function destroy(FailedJob $failedJob): RedirectResponse
    {
        Artisan::call('queue:forget', ['id' => $failedJob->uuid]);

        return back()->with('status', 'Failed job removed.');
    }
}
