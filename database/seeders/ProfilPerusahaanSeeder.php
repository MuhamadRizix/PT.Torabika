<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        ProfilPerusahaan::updateOrCreate(
            ['id' => 1],
            [
                'nama_perusahaan' => 'PT Torabika Eka Semesta',
                'tagline' => 'Bersama Membangun Rasa, Menembus Dunia',
                'tentang' => 'PT Torabika Eka Semesta bergerak di bidang pengolahan kopi dan minuman berkualitas tinggi dengan standar produksi modern.',
                'visi' => 'Menjadi perusahaan kopi dan minuman unggulan bertaraf global.',
                'misi' => 'Menghadirkan inovasi rasa yang konsisten dan selalu ada untuk masyarakat.',
                'alamat' => 'Jl. Raya Serang Km. 12,5, Cikupa, Tangerang, Banten',
                'email' => 'info@torabika.co.id',
                'telepon' => '(021) 5960123',
            ]
        );
    }
}
