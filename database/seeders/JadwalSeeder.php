<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dosens = DB::table('dosens')->pluck('nidn')->toArray();
        $matakuliahs = DB::table('matakuliahs')->pluck('kode_matakuliah')->toArray();
        
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $jamList = ['08:00:00', '10:00:00', '13:00:00', '15:00:00'];
        $kelasList = ['A', 'B', 'C', 'D', 'E'];

        $jadwalData = [];

        for ($i = 0; $i < 50; $i++) {
            $jadwalData[] = [
                'kode_matakuliah' => $matakuliahs[array_rand($matakuliahs)],
                'nidn' => $dosens[array_rand($dosens)],
                'kelas' => $kelasList[array_rand($kelasList)],
                'hari' => $hariList[array_rand($hariList)],
                'jam' => $jamList[array_rand($jamList)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('jadwals')->insert($jadwalData);
    }
}
