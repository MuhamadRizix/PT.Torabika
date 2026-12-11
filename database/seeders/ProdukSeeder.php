<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_produk' => 'Torabika Cappuccino',
                'kategori' => 'Instan Coffee',
                'kemasan' => '12rc x 10sc x 25gr',
                'harga' => 132000,
                'status' => 'Tersedia',
                'deskripsi' => 'Kopi cappuccino dengan buih lembut dan choco granule.',
            ],
            [
                'nama_produk' => 'Torabika Jahe Susu',
                'kategori' => 'Coffee RnG',
                'kemasan' => '12rc x 10sc x 20gr',
                'harga' => 132000,
                'status' => 'Tersedia',
                'deskripsi' => 'Perpaduan kopi, susu creamy, dan ekstrak jahe hangat.',
            ],
            [
                'nama_produk' => 'Torabika Duo',
                'kategori' => 'Coffee RnG',
                'kemasan' => '12rc x 10sc x 25gr',
                'harga' => 132000,
                'status' => 'Tersedia',
                'deskripsi' => 'Kopi hitam mantap dengan takaran gula pas.',
            ],
        ];

        foreach ($items as $item) {
            Produk::updateOrCreate(
                ['slug' => Str::slug($item['nama_produk'])],
                [...$item, 'slug' => Str::slug($item['nama_produk'])]
            );
        }
    }
}