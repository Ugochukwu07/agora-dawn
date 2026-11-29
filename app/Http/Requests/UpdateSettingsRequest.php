<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'payment_default_gateway' => ['required', 'in:paystack,flutterwave'],
            'shipping_flat_rate' => ['required', 'numeric', 'min:0'],
            'inventory_low_stock_threshold' => ['required', 'integer', 'min:0'],
        ];
    }
}
