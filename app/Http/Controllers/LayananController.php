<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;
use App\Models\Admin;
use App\Models\Pertanyaan;
class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $search = $request->search;

    $layanan = \App\Models\Layanan::with('admin')
        ->when($search, function ($query, $search) {
            $query->where('nama_layanan', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('syarat', 'like', "%{$search}%")
                  ->orWhere('alur', 'like', "%{$search}%")
                  ->orWhereHas('admin', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
        })
        ->get();

    return view('home.layanan.index', compact('layanan'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $admin= Admin::all();
        return view('home.layanan.create', compact('admin'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'tgl'=> 'required|date',
            'nama_layanan'=> 'required|max:100',
            'id_admin' => 'nullable',
            'deskripsi'=> 'required',
            'syarat'=> 'required',
            'alur'=> 'required',
        ]);

        Layanan::create([
            'tgl'=> $request->tgl,
            'nama_layanan' => $request->nama_layanan,
            'id_admin' => $request->id_admin,
            'deskripsi' => $request->deskripsi,
            'syarat'=> $request->syarat,
            'alur'=> $request->alur,
        ]);

        return redirect()->route('layanan.index')->with('success', 'Data Berhasil di simpan');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $layanan = Layanan::find($id);
         $admin = Admin::all();
        return view('home.layanan.edit', compact('layanan', 'admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $layanan = Layanan::findOrFail($id);

        $request->validate([
            'tgl' => 'required|date',
            'nama_layanan' => 'required',
            'id_admin' => 'nullable',
            'deskripsi'   => 'required',
            'syarat'    => 'required',
            'alur'    => 'required',
        ]);

        $layanan->update([
            'tgl'=> $request->tgl,
            'nama_layanan' => $request->nama_layanan,
            'id_admin' => $request->id_admin,
            'deskripsi'   => $request->deskripsi,
            'syarat'    => $request->syarat,
            'alur'    => $request->alur,
        ]);

        return redirect()->route('layanan.index')->with('success', 'Data berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $layanan = Layanan::find($id);
        $layanan->delete();

        return redirect()->route('layanan.index')->with('success', 'Data berhasil dihapus');
    }
public function cetak(Request $request)
{
    // ================= PERTANYAAN =================
    if ($request->jenis == 'pertanyaan') {

        $query = Pertanyaan::with(['masyarakat','admin']);

        if ($request->filled('bulan')) {
            $query->whereMonth('tgl', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tgl', $request->tahun);
        }

        if ($request->filled('admin_id')) {
            $query->where('id_admin', $request->admin_id);
        }

        $pertanyaan = $query->get();

        return view('home.cetak.laporan', [
            'pertanyaan' => $pertanyaan,
            'layanan' => collect(), // biar aman
            'jenis' => 'pertanyaan'
        ]);
    }

    // ================= LAYANAN =================
    if ($request->jenis == 'layanan') {

        $query = Layanan::with('admin');

        // 🔥 FIX DI SINI (pakai tgl, bukan created_at)
        if ($request->filled('bulan')) {
            $query->whereMonth('tgl', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tgl', $request->tahun);
        }

        if ($request->filled('admin_id')) {
            $query->where('id_admin', $request->admin_id);
        }

        $layanan = $query->get();

        return view('home.cetak.laporan', [
            'layanan' => $layanan,
            'pertanyaan' => collect(), // biar aman
            'jenis' => 'layanan'
        ]);
    }

    // fallback kalau tidak ada jenis
    return redirect()->back();
}
}
