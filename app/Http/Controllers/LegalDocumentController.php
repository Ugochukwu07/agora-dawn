<?php

namespace App\Http\Controllers;

use App\Models\LegalDocument;
use Illuminate\View\View;

class LegalDocumentController extends Controller
{
    public function privacy(): View
    {
        return $this->render(LegalDocument::SLUG_PRIVACY_POLICY);
    }

    public function terms(): View
    {
        return $this->render(LegalDocument::SLUG_TERMS_CONDITIONS);
    }

    public function about(): View
    {
        return $this->render(LegalDocument::SLUG_ABOUT_HYDROGEN);
    }

    private function render(string $slug): View
    {
        return view('legal.show', [
            'document' => LegalDocument::where('slug', $slug)->firstOrFail(),
        ]);
    }
}
