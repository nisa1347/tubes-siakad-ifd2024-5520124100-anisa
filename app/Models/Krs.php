<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Krs extends Model
{
    use HasFactory;

    protected $fillable = [
        'npm',
        'kode_matakuliah',
    ];

    // Relasi: KRS milik 1 Mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'npm', 'npm');
    }

    // Relasi: KRS milik 1 Mata Kuliah
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'kode_matakuliah', 'kode_matakuliah');
    }

    public function jadwal()
    {
        return $this->hasOne(Jadwal::class, 'kode_matakuliah', 'kode_matakuliah');
    }
}
