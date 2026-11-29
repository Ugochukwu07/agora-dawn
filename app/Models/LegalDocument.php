<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['slug', 'title', 'body', 'updated_by'])]
class LegalDocument extends Model
{
    public const SLUG_PRIVACY_POLICY = 'privacy-policy';

    public const SLUG_TERMS_CONDITIONS = 'terms-conditions';

    public const SLUG_ABOUT_HYDROGEN = 'about-hydrogen';

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function publicUrl(): string
    {
        $routeName = match ($this->slug) {
            self::SLUG_PRIVACY_POLICY => 'legal.privacy',
            self::SLUG_TERMS_CONDITIONS => 'legal.terms',
            self::SLUG_ABOUT_HYDROGEN => 'pages.about',
            default => null,
        };

        return $routeName ? route($routeName) : url('/');
    }
}
