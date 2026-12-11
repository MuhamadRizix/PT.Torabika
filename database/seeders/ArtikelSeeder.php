<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'judul' => 'Sistem Inventaris Perusahaan',
                'kategori' => 'Project',
                'status' => 'Selesai',
                'teknologi' => 'Laravel & MySQL',
                'ringkasan' => 'Pengelolaan data inventaris barang di PT Torabika Eka Semesta.',
                'konten' => 'Aplikasi pengelolaan stok bahan baku, kemasan, dan distribusi barang secara terstruktur.',
            ],
            [
                'judul' => 'Aplikasi Penjualan Online',
                'kategori' => 'Project',
                'status' => 'Proses',
                'teknologi' => 'PHP & MySQL',
                'ringkasan' => 'Aplikasi e-commerce produk Torabika dengan sistem pembayaran online.',
                'konten' => 'Platform pemesanan produk Torabika secara online dengan alur transaksi terintegrasi.',
            ],
            [
                'judul' => 'Sistem Monitoring Produksi',
                'kategori' => 'Project',
                'status' => 'Selesai',
                'teknologi' => 'Laravel & IoT',
                'ringkasan' => 'Monitoring proses produksi minuman Torabika secara real-time.',
                'konten' => 'Pemantauan lini produksi agar kualitas produk terjaga setiap saat.',
            ],
        ];

        foreach ($projects as $project) {
            Artikel::updateOrCreate(
                ['slug' => Str::slug($project['judul'])],
                [...$project, 'slug' => Str::slug($project['judul'])]
            );
        }
    }
}
