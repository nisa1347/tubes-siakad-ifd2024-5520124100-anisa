<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $matakuliahs = [];
        $namaMatkul = [
            'Basis Data II', 'Pemrograman Web II', 'Jaringan Komputer', 'Sistem Operasi', 
            'Struktur Data', 'Algoritma', 'Pemrograman Berorientasi Objek', 'Basis Data Lanjut', 
            'Rekayasa Perangkat Lunak', 'Kecerdasan Buatan', 'Machine Learning', 'Data Mining', 
            'Big Data', 'Cloud Computing', 'Internet of Things', 'Mobile Programming', 
            'Web Development', 'UI/UX Design', 'Computer Vision', 'Natural Language Processing',
            'Cyber Security', 'Network Security', 'Blockchain', 'Deep Learning', 'Robotics',
            'Embedded System', 'Digital Signal Processing', 'Computer Graphics', 'Game Development', 'Virtual Reality'
        ];

        $kode = 1;
        foreach ($namaMatkul as $nama) {
            $matakuliahs[] = [
                'kode_matakuliah' => 'IF53' . str_pad($kode, 3, '0', STR_PAD_LEFT),
                'nama_matakuliah' => $nama,
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $kode++;
        }
        
        foreach ($namaMatkul as $nama) {
            $matakuliahs[] = [
                'kode_matakuliah' => 'IF54' . str_pad($kode, 3, '0', STR_PAD_LEFT),
                'nama_matakuliah' => $nama . ' Lanjut',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $kode++;
        }

        DB::table('matakuliahs')->insert($matakuliahs);
    }
}
