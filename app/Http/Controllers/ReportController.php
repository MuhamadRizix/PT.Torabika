<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Produk;
use App\Models\ProfilPerusahaan;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest()->get();
        $produks = Produk::latest()->get();

        return view('admin.report.index', compact('artikels', 'produks'));
    }

    public function exportPdf()
    {
        $profil = ProfilPerusahaan::first();
        $artikels = Artikel::latest()->get();
        $produks = Produk::latest()->get();

        $pdf = Pdf::loadView('admin.report.pdf', compact('profil', 'artikels', 'produks'));
        return $pdf->download('laporan-pt-torabika-' . date('Y-m-d') . '.pdf');
    }
}