<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Masyarakat;
class MasyarakatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $search = $request->search;

    $masyarakat = \App\Models\Masyarakat::when($search, function ($query, $search) {
        return $query->where('nama', 'like', "%{$search}%")
                     ->orWhere('alamat', 'like', "%{$search}%")
                     ->orWhere('no_telp', 'like', "%{$search}%");
    })->get();

    return view('home.masyarakat.index', compact('masyarakat'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.masyarakat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'nama'=> 'required|max:100',
            'alamat'=> 'required',
            'no_telp'=> 'required|regex:/^[0-9]{10,12}$/',
        ]);

        Masyarakat::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_telp'=> $request->no_telp
        ]);

        return redirect()->route('masyarakat.index')->with('success', 'Data Berhasil di simpan');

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
         $masyarakat = Masyarakat::find($id);
        return view('home.masyarakat.edit', compact('masyarakat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $masyarakat = Masyarakat::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'alamat'   => 'required',
            'no_telp'    => 'required',
        ]);

        $masyarakat->update([
            'nama' => $request->nama,
            'alamat'   => $request->alamat,
            'no_telp'    => $request->no_telp,
        ]);

        return redirect()->route('masyarakat.index')->with('success', 'Data berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $masyarakat = Masyarakat::find($id);
        $masyarakat->delete();

        return redirect()->route('masyarakat.index')->with('success', 'Data berhasil dihapus');
    }
}
