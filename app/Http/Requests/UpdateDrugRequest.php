<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDrugRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'drug_name' => ['required', 'string', 'max:255'],
            'drug_category' => ['nullable', 'string', 'max:100'],
            'batch_number' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:0'],
            'expiry_date' => ['required', 'date'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,expired,disposed'],
            'drug_category_id' => ['nullable', 'exists:drug_categories,id'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'drug_name.required' => 'Drug name is required.',
            'batch_number.required' => 'Batch number is required.',
            'quantity.required' => 'Quantity is required.',
            'quantity.min' => 'Quantity must be at least 0.',
            'expiry_date.required' => 'Expiry date is required.',
            'unit_price.numeric' => 'Unit price must be a valid number.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be active, expired, or disposed.',
            'drug_category_id.exists' => 'Selected drug category does not exist.',
        ];
    }
}
