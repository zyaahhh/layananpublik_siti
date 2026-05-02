<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\Admin;
class FaqController extends Controller
{
   
   public function index(Request $request)
{
    $search = $request->search;

    $faq = \App\Models\Faq::with('admin')
        ->when($search, function ($query, $search) {
            $query->where('pertanyaan_faq', 'like', "%{$search}%")
                  ->orWhere('jawaban_faq', 'like', "%{$search}%")
                  ->orWhereHas('admin', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
        })
        ->get();

    return view('home.faq.index', compact('faq'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $admin = Admin::all();
        return view('home.faq.create', compact('admin'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $request->validate([
            'id_admin' => 'nullable',
            'pertanyaan_faq'=> 'required|max:100',
            'jawaban_faq'=> 'required',
            'tgl_dibuat'=> 'required',
        ]);

        Faq::create([
            'id_admin' => $request->id_admin,
            'pertanyaan_faq' => $request->pertanyaan_faq,
            'jawaban_faq' => $request->jawaban_faq,
            'tgl_dibuat'=> $request->tgl_dibuat,
        ]);

        return redirect()->route('faq.index')->with('success', 'Data Berhasil di simpan');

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
         $faq = Faq::find($id);
         $admin = Admin::all();
        return view('home.faq.edit', compact('faq', 'admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $faq = Faq::findOrFail($id);

        $request->validate([
            'id_admin' => 'nullable',
            'pertanyaan_faq' => 'required',
            'jawaban_faq'   => 'required',
            'tgl_dibuat'    => 'required',
        ]);

        $faq->update([
            'id_admin' => $request->id_admin,
            'pertanyaan_faq' => $request->pertanyaan_faq,
            'jawaban_faq'   => $request->jawaban_faq,
            'tgl_dibuat'    => $request->tgl_dibuat,
        ]);

        return redirect()->route('faq.index')->with('success', 'Data berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $faq = Faq::find($id);
        $faq->delete();

        return redirect()->route('faq.index')->with('success', 'Data berhasil dihapus');
    }
}
