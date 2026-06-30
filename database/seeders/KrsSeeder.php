<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswas = DB::table('mahasiswas')->get()->toArray();
        $matakuliahs = DB::table('matakuliahs')->get()->toArray();

        $krsData = [];

        foreach ($mahasiswas as $mhs) {
            
            shuffle($matakuliahs);
            
            
            $jumlahMatkul = rand(2, 4);
            $matkulDiambil = array_slice($matakuliahs, 0, $jumlahMatkul);

            foreach ($matkulDiambil as $mk) {
                $krsData[] = [
                    'npm' => $mhs->npm,
                    'kode_matakuliah' => $mk->kode_matakuliah,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('krs')->insert($krsData);
    }
}
