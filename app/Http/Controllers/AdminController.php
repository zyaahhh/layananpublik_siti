<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index(Request $request)
{
    $search = $request->search;

    $admin = Admin::when($search, function ($query, $search) {
        $query->where('nama', 'like', "%{$search}%")
              ->orWhere('username', 'like', "%{$search}%")
              ->orWhere('no_telp', 'like', "%{$search}%");
    })
    ->latest()
    ->paginate(10)
    ->withQueryString(); // supaya search tetap saat pindah halaman

    return view('home.admin.index', compact('admin'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'=> 'required|max:100',
            'username'=> 'required',
            'password'=> 'required',
            'no_telp'=> 'required|regex:/^[0-9]{10,12}$/',
        ]);

        Admin::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'no_telp'=> $request->no_telp
        ]);

        return redirect()->route('admin.index')->with('success', 'Data Berhasil di simpan');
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
          $admin = Admin::find($id);
        return view('home.admin.edit', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $admin = Admin::findOrFail($id);

    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'username' => 'required|string|max:255',
        'password' => 'nullable|min:6',
        'no_telp'  => 'required|regex:/^[0-9]{10,12}$/',
    ]);

    if ($request->filled('password')) {
        $validated['password'] = bcrypt($request->password);
    } else {
        unset($validated['password']);
    }

    $admin->update($validated);

    return redirect()->route('admin.index')->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $admin = Admin::find($id);
        $admin->delete();

        return redirect()->route('admin.index')->with('success', 'Data berhasil dihapus');
    }
}
