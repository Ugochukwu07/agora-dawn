<?php

namespace App\Http\Requests\Concerns;

use Stevebauman\Purify\Facades\Purify;

trait SanitizesDescription
{
    protected function prepareForValidation(): void
    {
        if ($this->has('description')) {
            $this->merge([
                'description' => Purify::clean((string) $this->input('description')),
            ]);
        }
    }
}
