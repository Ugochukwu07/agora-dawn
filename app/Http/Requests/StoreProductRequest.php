<?php

namespace App\Http\Requests;

use App\Enums\ProductType;
use App\Http\Requests\Concerns\SanitizesDescription;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    use SanitizesDescription;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['type' => $this->input('type', ProductType::Physical->value)]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'description' => ['nullable', 'string'],
            'type' => ['required', Rule::enum(ProductType::class)],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price'],
            'stock_quantity' => [$this->input('type') === ProductType::Digital->value ? 'nullable' : 'required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120', 'mimes:jpg,jpeg,png,webp'],
            'digital_downloads' => ['nullable', 'array'],
            'digital_downloads.*' => ['file', 'max:512000', 'mimes:pdf,epub,mobi,zip,mp4,mov,webm,mp3,m4a'],
            'digital_reads' => ['nullable', 'array'],
            'digital_reads.*' => ['file', 'max:512000', 'mimes:pdf,epub,mobi,zip,mp4,mov,webm,mp3,m4a'],
        ];
    }
}
