<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id'          => 'nullable|exists:customers,id',
            'payment_method'       => 'required|in:cash,transfer,qris',
            'cash_received'        => 'nullable|numeric|min:0',
            'discount'             => 'nullable|numeric|min:0',
            'notes'                => 'nullable|string|max:500',
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.qty'          => 'required|integer|min:1',
            'items.*.price'        => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'       => 'Metode pembayaran tidak valid.',
            'items.required'          => 'Minimal satu item barang harus ditambahkan.',
            'items.*.product_id.required' => 'Produk wajib dipilih.',
            'items.*.qty.required'    => 'Jumlah wajib diisi.',
            'items.*.qty.min'         => 'Jumlah minimal 1.',
            'items.*.price.required'  => 'Harga wajib diisi.',
        ];
    }
}
