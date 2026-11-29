@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Failed Jobs</h1>

    @if (session('status'))
        <p class="mb-4 text-body-sm font-semibold text-success">{{ session('status') }}</p>
    @endif

    <div class="overflow-x-auto rounded-card border border-border bg-surface shadow-subtle">
        <table class="w-full min-w-[720px] text-left text-body-sm whitespace-nowrap">
            <thead>
                <tr class="border-b border-border text-ink-muted">
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Job</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Queue</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Failed At</th>
                    <th class="px-4 py-3 font-semibold tracking-label uppercase">Exception</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($failedJobs as $failedJob)
                    <tr class="h-16 border-b border-border last:border-b-0 hover:bg-bg">
                        <td class="px-4 py-2 font-medium text-ink">{{ $failedJob->jobName() }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $failedJob->queue }}</td>
                        <td class="px-4 py-2 text-ink-secondary">{{ $failedJob->failed_at }}</td>
                        <td class="px-4 py-2 text-ink-secondary">
                            <span class="text-caption text-danger">{{ Str::limit($failedJob->exceptionSummary(), 80) }}</span>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <form method="POST" action="{{ route('admin.failed-jobs.retry', $failedJob) }}" class="inline">
                                @csrf
                                <x-button type="submit" variant="secondary">Retry</x-button>
                            </form>
                            <form method="POST" action="{{ route('admin.failed-jobs.destroy', $failedJob) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="secondary">Delete</x-button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-ink-muted">No failed jobs.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $failedJobs->links() }}
    </div>
@endsection
