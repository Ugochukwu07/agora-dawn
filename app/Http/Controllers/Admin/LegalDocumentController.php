<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateLegalDocumentRequest;
use App\Models\LegalDocument;
use App\Models\User;
use App\Notifications\LegalDocumentUpdatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class LegalDocumentController extends Controller
{
    public function index(): View
    {
        return view('admin.documents.index', [
            'documents' => LegalDocument::orderBy('title')->get(),
        ]);
    }

    public function edit(LegalDocument $legalDocument): View
    {
        return view('admin.documents.edit', [
            'document' => $legalDocument,
        ]);
    }

    public function update(UpdateLegalDocumentRequest $request, LegalDocument $legalDocument): RedirectResponse
    {
        $legalDocument->update([
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
            'updated_by' => auth()->id(),
        ]);

        $status = 'Document updated.';

        if ($request->boolean('notify_subscribers')) {
            $consentingCustomers = User::whereNotNull('terms_accepted_at')->get();

            Notification::send($consentingCustomers, new LegalDocumentUpdatedNotification($legalDocument));

            $status .= " Notified {$consentingCustomers->count()} customer(s).";
        }

        return redirect()->route('admin.documents.edit', $legalDocument)->with('status', $status);
    }
}
