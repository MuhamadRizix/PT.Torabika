<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_project' => Artikel::count(),
            'project_selesai' => Artikel::where('status', 'Selesai')->count(),
            'total_produk' => Produk::count(),
            'total_galeri' => Galeri::count(),
        ];

        $latestArtikels = Artikel::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestArtikels'));
    }
}
