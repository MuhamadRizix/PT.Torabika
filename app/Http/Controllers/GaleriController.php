<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(12);
        return view('admin.galeri.index', compact('galeris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
            'gambar' => 'required|image|max:3072',
        ]);

        $data['gambar'] = $request->file('gambar')->store('galeri', 'public');
        Galeri::create($data);

        return back()->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function destroy(Galeri $galeri)
    {
        if ($galeri->gambar) {
            Storage::disk('public')->delete($galeri->gambar);
        }
        $galeri->delete();

        return back()->with('success', 'Galeri berhasil dihapus.');
    }
}