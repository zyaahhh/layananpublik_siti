<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;

class ProfilPerusahaanController extends Controller
{
    /**
     * Tampilkan profil perusahaan
     */
    public function index()
    {
        $profil = ProfilPerusahaan::first();

        return view('home.profil.index', compact('profil'));
    }

    /**
     * Form edit profil (khusus admin/login)
     */
    public function edit()
    {
        $profil = ProfilPerusahaan::first();

        return view('home.profil.edit', compact('profil'));
    }

   public function update(Request $request)
{
    $request->validate([
        'nama_instansi' => 'required|string|max:255',
        'alamat'        => 'nullable|string',
        'deskripsi'     => 'nullable|string',
        'visi'          => 'nullable|string',
        'misi'          => 'nullable|string',
    ]);
    $misiArray = array_filter(array_map('trim', explode("\n", $request->misi)));
    $misiClean = implode("\n", $misiArray);

    // Siapkan data
    $data = [
        'nama_instansi' => $request->nama_instansi,
        'alamat'        => $request->alamat,
        'deskripsi'     => $request->deskripsi,
        'visi'          => $request->visi,
        'misi'          => $misiClean,
    ];
    $profil = ProfilPerusahaan::first();

    if (!$profil) {
        ProfilPerusahaan::create($data);
    } else {
        $profil->update($data);
    }
    return redirect()
        ->route('profil.index')
        ->with('success', 'Profil perusahaan berhasil diperbarui');
}
}