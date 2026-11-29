<?php

namespace App\Http\Requests;

use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCheckoutRequest extends FormRequest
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
        $requiresShipping = app(CheckoutService::class)->cartRequiresShipping(app(CartService::class)->current());
        $addressRule = $requiresShipping ? 'required_without:address_id' : 'nullable';

        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address_id' => [
                'nullable',
                auth()->check()
                    ? Rule::exists('addresses', 'id')->where('user_id', auth()->id())
                    : 'prohibited',
            ],
            'address_line_1' => [$addressRule, 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => [$addressRule, 'string', 'max:255'],
            'state' => [$addressRule, 'string', 'max:255'],
            'country' => [$addressRule, 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            'terms_accepted' => auth()->check() ? ['nullable', 'boolean'] : ['required', 'accepted'],
        ];
    }
}
