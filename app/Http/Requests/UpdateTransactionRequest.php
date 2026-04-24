<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'date' => 'sometimes|date',
            'description' => 'nullable|string|max:500',
        ];

        if ($this->transaction->type === 'sale') {
            $rules['items'] = 'sometimes|array|min:1';
            $rules['items.*.product_id'] = 'required_with:items|exists:products,id';
            $rules['items.*.qty'] = 'required_with:items|integer|min:1';
            $rules['items.*.price'] = 'required_with:items|numeric|min:0';
        } else {
            $rules['total'] = 'sometimes|numeric|min:0.01';
        }

        return $rules;
    }
}
