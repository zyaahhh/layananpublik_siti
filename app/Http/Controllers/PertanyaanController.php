<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pertanyaan;
use App\Models\Masyarakat;
use App\Models\Admin;

class PertanyaanController extends Controller
{
   public function index(Request $request)
{
    $search = $request->search;

    $pertanyaan = \App\Models\Pertanyaan::with(['admin', 'masyarakat'])
        ->when($search, function ($query, $search) {
            $query->where('isi_pertanyaan', 'like', "%{$search}%")
                  ->orWhere('jawaban', 'like', "%{$search}%")
                  ->orWhereHas('masyarakat', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('admin', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
        })
        ->get();

    return view('home.pertanyaan.index', compact('pertanyaan'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $masyarakat= Masyarakat::all();
        $admin= Admin::all();
        return view('home.pertanyaan.create', compact('admin', 'masyarakat'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'tgl' => 'required|date',
        'id_masyarakat' => 'required',
        'id_admin' => 'nullable',
        'isi_pertanyaan' => 'required',
        'jawaban' => 'nullable',
    ]);

    $status = empty($request->jawaban) ? 'menunggu' : 'sudah';

    Pertanyaan::create([
        'tgl' => $request->tgl,
        'id_masyarakat' => $request->id_masyarakat,
        'id_admin' => $request->id_admin,
        'isi_pertanyaan' => $request->isi_pertanyaan,
        'jawaban' => $request->jawaban,
        'status' => $status,
    ]);

    return redirect()->route('pertanyaan.index')
                     ->with('success', 'Pertanyaan berhasil ditambahkan');
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        $masyarakat = Masyarakat::all();
        $admin = Admin::all();

        return view('home.pertanyaan.edit', compact('pertanyaan', 'admin', 'masyarakat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $pertanyaan = Pertanyaan::findOrFail($id);

    $request->validate([
        'tgl' => 'required|date',
        'id_masyarakat' => 'required',
        'id_admin' => 'nullable',
        'isi_pertanyaan' => 'required',
        'jawaban' => 'nullable',
    ]);

    $status = empty($request->jawaban) ? 'menunggu' : 'sudah';

    $pertanyaan->update([
        'tgl' => $request->tgl,
        'id_masyarakat' => $request->id_masyarakat,
        'id_admin' => $request->id_admin,
        'isi_pertanyaan' => $request->isi_pertanyaan,
        'jawaban' => $request->jawaban,
        'status' => $status,
    ]);

    return redirect()->route('pertanyaan.index')
                     ->with('success', 'Data berhasil diperbarui');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pertanyaan = Pertanyaan::findOrFail($id);
        $pertanyaan->delete();

        return redirect()->route('pertanyaan.index')
                         ->with('success', 'Data berhasil dihapus');
    }

    public function laporan()
{
    $admin = Admin::all();

    return view('home.cetak.index', compact('admin'));
}

public function cetak(Request $request)
{
    $query = Pertanyaan::query();

    if($request->bulan){
        $query->whereMonth('tgl', $request->bulan);
    }

    if($request->tahun){
        $query->whereYear('tgl', $request->tahun);
    }

    if($request->id_admin){
        $query->where('id_admin', $request->id_admin);
    }

    $pertanyaan = $query->get();

    return view('home.cetak.laporan', compact('pertanyaan'));
}
}
