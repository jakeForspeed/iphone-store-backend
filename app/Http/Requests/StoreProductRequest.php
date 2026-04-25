<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'base_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',

            'variants' => 'nullable|array',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.sku' => 'nullable|string|unique:product_variants,sku',
            'variants.*.storage' => 'nullable',
            'variants.*.color' => 'nullable|string',
            'variants.*.images' => 'required|array|min:1',
            'variants.*.images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'specs' => 'nullable|array',
            'specs.*.key' => 'required|string',
            'specs.*.value' => 'required|string',
        ];
    }
}
