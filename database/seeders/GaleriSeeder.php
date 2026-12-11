<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        Galeri::firstOrCreate(
            ['judul' => 'Area Produksi Pabrik'],
            [
                'kategori' => 'Pabrik',
                'gambar' => 'galeri/sample.jpg',
                'keterangan' => 'Dokumentasi fasilitas produksi PT Torabika Eka Semesta.',
            ]
        );
    }
}
