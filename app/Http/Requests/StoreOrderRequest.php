<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.grocery_item_id' => ['required', 'integer', 'distinct', 'exists:grocery_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'At least one grocery item is required to place an order.',
            'items.min' => 'At least one grocery item is required to place an order.',
            'items.*.grocery_item_id.exists' => 'One or more grocery items do not exist.',
            'items.*.grocery_item_id.distinct' => 'Duplicate grocery items are not allowed in a single order.',
            'items.*.quantity.min' => 'Quantity must be at least 1.',
        ];
    }
}
