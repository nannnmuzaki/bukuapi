<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'harga' => $this->harga,
            'jumlah' => $this->jumlah,
            'tanggal_masuk' => $this->tanggal_masuk->format('Y-m-d'),
            'volume' => $this->volume,
            'penulis' => $this->penulis,
            'penerbit' => $this->penerbit,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}