<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Produk;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $profil = ProfilPerusahaan::first();

        $artikels = Artikel::query()
            ->when($q, function ($query, $q) {
                $query->where('judul', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%")
                    ->orWhere('teknologi', 'like', "%{$q}%");
            })
            ->latest()
            ->get();

        $produks = Produk::query()
            ->when($q, function ($query, $q) {
                $query->where('nama_produk', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            })
            ->latest()
            ->get();

        $galeris = Galeri::latest()->take(6)->get();

        return view('home', compact('profil', 'artikels', 'produks', 'galeris', 'q'));
    }

    public function detailArtikel(string $slug)
    {
        $profil = ProfilPerusahaan::first();
        $artikel = Artikel::where('slug', $slug)->firstOrFail();

        return view('detail-artikel', compact('profil', 'artikel'));
    }

    public function detailProduk(string $slug)
    {
        $profil = ProfilPerusahaan::first();
        $produk = Produk::where('slug', $slug)->firstOrFail();

        return view('detail-produk', compact('profil', 'produk'));
    }
}
