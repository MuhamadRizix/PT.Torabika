<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'nama_produk',
        'slug',
        'kategori',
        'kemasan',
        'harga',
        'status',
        'gambar',
        'deskripsi',
    ];
}
