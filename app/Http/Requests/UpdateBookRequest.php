<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => 'sometimes|required|string|max:255',
            'harga' => 'sometimes|required|integer|min:0',
            'jumlah' => 'sometimes|required|integer|min:0',
            'tanggal_masuk' => 'sometimes|required|date',
            'volume' => 'nullable|integer|min:1',
            'penulis' => 'sometimes|required|string|max:255',
            'penerbit' => 'sometimes|required|string|max:255',
        ];
    }
}
