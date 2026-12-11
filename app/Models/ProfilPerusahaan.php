<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'tagline',
        'tentang',
        'visi',
        'misi',
        'alamat',
        'email',
        'telepon',
        'logo',
        'banner',
    ];
}
