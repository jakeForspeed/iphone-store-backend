<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|exists:categories,id',
            'base_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',

            'variants' => 'nullable|array',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.sku' => 'nullable|string|distinct',
            'variants.*.storage' => 'nullable|integer',
            'variants.*.color' => 'nullable|string',

            'specs' => 'nullable|array',
            'specs.*.key' => 'required_with:specs|string',
            'specs.*.value' => 'required_with:specs|string',
        ];
    }
}
