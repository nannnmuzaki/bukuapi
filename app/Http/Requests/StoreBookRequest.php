<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'jumlah' => 'required|integer|min:0',
            'tanggal_masuk' => 'required|date',
            'volume' => 'nullable|integer|min:1',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
        ];
    }
}