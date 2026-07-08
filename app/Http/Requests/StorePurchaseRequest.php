<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'supplier_id'          => 'nullable|exists:suppliers,id',
            'date'                 => 'required|date',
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
            'date.required'               => 'Tanggal pembelian wajib diisi.',
            'items.required'              => 'Minimal satu item barang harus ditambahkan.',
            'items.*.product_id.required' => 'Produk wajib dipilih.',
            'items.*.qty.required'        => 'Jumlah wajib diisi.',
            'items.*.qty.min'             => 'Jumlah minimal 1.',
            'items.*.price.required'      => 'Harga wajib diisi.',
        ];
    }
}
