<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Matakuliah;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $jadwals = Jadwal::with(['dosen', 'matakuliah'])->when($search, function($query, $search) {
            return $query->whereHas('matakuliah', function($q) use ($search) {
                            $q->where('nama_matakuliah', 'LIKE', "%{$search}%");
                        })
                        ->orWhereHas('dosen', function($q) use ($search) {
                            $q->where('nama', 'LIKE', "%{$search}%");
                        })
                        ->orWhere('kelas', 'LIKE', "%{$search}%")
                        ->orWhere('hari', 'LIKE', "%{$search}%");
        })->get();

        return view('admin.jadwal.index', compact('jadwals', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dosens = Dosen::all();
        $matakuliahs = Matakuliah::all();
        return view('admin.jadwal.create', compact('dosens', 'matakuliahs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliahs,kode_matakuliah',
            'nidn' => 'required|exists:dosens,nidn',
            'kelas' => 'required|string|max:11',
            'hari' => 'required|string|max:10',
            'jam' => 'required|date_format:H:i',
        ]);

        Jadwal::create($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Data jadwal berhasil ditambahkan!');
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
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $dosens = Dosen::all();
        $matakuliahs = Matakuliah::all();
        return view('admin.jadwal.edit', compact('jadwal', 'dosens', 'matakuliahs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliahs,kode_matakuliah',
            'nidn' => 'required|exists:dosens,nidn',
            'kelas' => 'required|string|max:11',
            'hari' => 'required|string|max:10',
            'jam' => 'required|date_format:H:i',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Data jadwal berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Data jadwal berhasil dihapus!');
    }

    public function mahasiswaJadwal()
    {
        $jadwals = Jadwal::with(['dosen', 'matakuliah'])->get();
        return view('mahasiswa.jadwal', compact('jadwals'));
    }
}
