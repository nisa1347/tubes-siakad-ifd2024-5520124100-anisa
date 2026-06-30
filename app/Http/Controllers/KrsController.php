<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Barryvdh\DomPDF\Facade\Pdf;


class KrsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::with('dosen')->where('nama', Auth::user()->name)->first();
    
        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan!');
        }

        $krsList = Krs::with(['matakuliah', 'jadwal.dosen'])
            ->where('npm', $mahasiswa->npm)
            ->get();

        $totalSks = $krsList->sum(function($krs) {
            return $krs->matakuliah->sks ?? 0;
        });

        return view('mahasiswa.krs.index', compact('krsList', 'mahasiswa', 'totalSks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mahasiswa = Mahasiswa::where('nama', Auth::user()->name)->first();
    
        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan!');
        }

        $krsDiambil = Krs::where('npm', $mahasiswa->npm)->pluck('kode_matakuliah')->toArray();
        $matakuliahs = Matakuliah::whereNotIn('kode_matakuliah', $krsDiambil)->get();

        return view('mahasiswa.krs.create', compact('matakuliahs', 'mahasiswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliahs,kode_matakuliah',
        ]);

        $mahasiswa = Mahasiswa::where('nama', Auth::user()->name)->first();

        // Cek apakah sudah ambil matkul ini
        $existingKrs = Krs::where('npm', $mahasiswa->npm)
            ->where('kode_matakuliah', $validated['kode_matakuliah'])
            ->first();

        if ($existingKrs) {
            return redirect()->route('mahasiswa.krs.index')
                ->with('error', 'Anda sudah mengambil mata kuliah ini!');
        }

        // Simpan KRS
        Krs::create([
            'npm' => $mahasiswa->npm,
            'kode_matakuliah' => $validated['kode_matakuliah'],
        ]);

        return redirect()->route('mahasiswa.krs.index')
            ->with('success', 'Mata kuliah berhasil diambil!');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $krs = Krs::findOrFail($id);
        
        $mahasiswa = Mahasiswa::where('nama', Auth::user()->name)->first();
        if ($krs->npm !== $mahasiswa->npm) {
            abort(403, 'Akses ditolak!');
        }

        $krs->delete();

        return redirect()->route('mahasiswa.krs.index')
            ->with('success', 'Mata kuliah berhasil di-drop!');
    }

    public function exportPdf()
    {
        $mahasiswa = Mahasiswa::where('nama', Auth::user()->name)->first();
        
        if (!$mahasiswa) {
            return redirect()->back()->with('error', 'Data mahasiswa tidak ditemukan!');
        }

        $krsList = Krs::with('matakuliah')->where('npm', $mahasiswa->npm)->get();
        $totalSks = $krsList->sum(function($krs) {
            return $krs->matakuliah->sks ?? 0;
        });

        $pdf = Pdf::loadView('mahasiswa.krs.pdf', compact('mahasiswa', 'krsList', 'totalSks'));
        
        return $pdf->download('KRS_' . $mahasiswa->nama . '_' . $mahasiswa->npm . '.pdf');
    }   
}
