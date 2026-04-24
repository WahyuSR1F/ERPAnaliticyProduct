<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'type' => 'required|in:sale,expense',
            'date' => 'required|date',
            'description' => 'nullable|string|max:500',
        ];

        if ($this->input('type') === 'sale') {
            $rules['items'] = 'required|array|min:1';
            $rules['items.*.product_id'] = 'required|exists:products,id';
            $rules['items.*.qty'] = 'required|integer|min:1';
            $rules['items.*.price'] = 'required|numeric|min:0';
        } else {
            $rules['total'] = 'required|numeric|min:0.01';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Tipe transaksi wajib diisi.',
            'date.required' => 'Tanggal transaksi wajib diisi.',
            'items.required' => 'Item penjualan wajib diisi.',
            'items.min' => 'Minimal 1 item penjualan.',
            'items.*.product_id.required' => 'Produk wajib dipilih.',
            'items.*.product_id.exists' => 'Produk tidak ditemukan.',
            'items.*.qty.required' => 'Jumlah wajib diisi.',
            'items.*.qty.min' => 'Jumlah minimal 1.',
            'total.required' => 'Total pengeluaran wajib diisi.',
            'total.min' => 'Total harus lebih dari 0.',
        ];
    }
}
