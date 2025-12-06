<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul',
        'harga',
        'jumlah',
        'tanggal_masuk',
        'volume',
        'penulis',
        'penerbit',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'harga' => 'integer',
        'jumlah' => 'integer',
        'volume' => 'integer',
    ];
}
