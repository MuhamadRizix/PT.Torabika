<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilPerusahaanController extends Controller
{
    public function index()
    {
        $profil = ProfilPerusahaan::firstOrCreate(
            ['id' => 1],
            [
                'nama_perusahaan' => 'PT Torabika Eka Semesta',
                'tentang' => 'Profil perusahaan.',
            ]
        );

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, ProfilPerusahaan $profil)
    {
        $data = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'tentang' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:50',
            'logo' => 'nullable|image|max:2048',
            'banner' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('logo')) {
            if ($profil->logo) {
                Storage::disk('public')->delete($profil->logo);
            }
            $data['logo'] = $request->file('logo')->store('profil', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($profil->banner) {
                Storage::disk('public')->delete($profil->banner);
            }
            $data['banner'] = $request->file('banner')->store('profil', 'public');
        }

        $profil->update($data);

        return back()->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
