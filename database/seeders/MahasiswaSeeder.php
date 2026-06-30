<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelasList = ['A', 'B', 'C', 'D', 'E'];

        $mahasiswaData = [
            ['npm' => '12345678', 'nama' => 'Anisa Luthfiah', 'nidn' => '19850101', 'kelas' => 'D', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '12346389', 'nama' => 'Siti Aminah', 'nidn' => '19880303', 'kelas' => 'A', 'created_at' => now(), 'updated_at' => now()],
        ];

        for ($i = 3; $i <= 350; $i++) {
        $mahasiswaData[] = [
            'npm' => str_pad($i, 8, '0', STR_PAD_LEFT),
            'nama' => 'Mahasiswa ' . $i,
            'nidn' => '19850101',
            'kelas' => $kelasList[array_rand($kelasList)], 
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

        DB::table('mahasiswas')->insert($mahasiswaData);
    }
}
