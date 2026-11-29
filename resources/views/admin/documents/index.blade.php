@extends('layouts.admin')

@section('content')
    <h1 class="mb-6 text-h3 font-bold tracking-heading text-ink">Legal Pages</h1>

    <div class="overflow-x-auto rounded-card border border-border bg-surface">
        <table class="w-full min-w-[560px] text-body-sm whitespace-nowrap">
            <thead class="bg-surface-alt text-left text-caption font-semibold tracking-label text-ink-muted uppercase">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Last Updated</th>
                    <th class="px-4 py-3">Updated By</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach ($documents as $document)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-ink">{{ $document->title }}</td>
                        <td class="px-4 py-3 text-ink-secondary">{{ $document->updated_at->format('M j, Y g:ia') }}</td>
                        <td class="px-4 py-3 text-ink-secondary">{{ $document->updatedBy?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.documents.edit', $document) }}" class="font-semibold text-navy hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
