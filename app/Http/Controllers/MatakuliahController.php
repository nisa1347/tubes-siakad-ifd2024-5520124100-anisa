<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matakuliah;

class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $matakuliahs = Matakuliah::when($search, function($query, $search) {
            return $query->where('nama_matakuliah', 'LIKE', "%{$search}%")
                        ->orWhere('kode_matakuliah', 'LIKE', "%{$search}%");
        })->get();

        return view('admin.matakuliah.index', compact('matakuliahs', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.matakuliah.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_matakuliah' => 'required|string|max:10|unique:matakuliahs,kode_matakuliah',
            'nama_matakuliah' => 'required|string|max:50',
            'sks' => 'required|integer|min:1|max:6',
        ]);

        Matakuliah::create($validated);

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil ditambahkan!');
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
    public function edit($kode_matakuliah)
    {
        $matakuliah = Matakuliah::findOrFail($kode_matakuliah);
        return view('admin.matakuliah.edit', compact('matakuliah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $kode_matakuliah)
    {
        $validated = $request->validate([
            'nama_matakuliah' => 'required|string|max:50',
            'sks' => 'required|integer|min:1|max:6',
        ]);

        $matakuliah = Matakuliah::findOrFail($kode_matakuliah);
        $matakuliah->update($validated);

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($kode_matakuliah)
    {
        $matakuliah = Matakuliah::findOrFail($kode_matakuliah);
        $matakuliah->delete();

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil dihapus!');
    }
    
}
