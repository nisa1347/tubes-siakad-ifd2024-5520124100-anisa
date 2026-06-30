<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dosens = [
            ['nidn' => '19850101', 'nama' => 'Dr. Ahmad Santoso, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19880303', 'nama' => 'Budi Wijaya, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19900202', 'nama' => 'Prof. Siti Nurhaliza, Ph.D', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19870505', 'nama' => 'Dr. Rina Susanti, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19910606', 'nama' => 'Ahmad Fauzi, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19890707', 'nama' => 'Dr. Dewi Lestari, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19920808', 'nama' => 'Bambang Sutrisno, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19860909', 'nama' => 'Dr. Ani Wijaya, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19931010', 'nama' => 'Hendra Gunawan, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19881111', 'nama' => 'Dr. Linda Kusuma, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19941212', 'nama' => 'Yudi Pratama, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19870113', 'nama' => 'Dr. Maya Sari, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19950214', 'nama' => 'Rudi Hartono, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19890315', 'nama' => 'Dr. Fitriani, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19960416', 'nama' => 'Agus Setiawan, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19900517', 'nama' => 'Dr. Nur Aini, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19970618', 'nama' => 'Dedi Kurniawan, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19910719', 'nama' => 'Dr. Wulan Sari, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19980820', 'nama' => 'Eko Prasetyo, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19920921', 'nama' => 'Dr. Ratna Dewi, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19991022', 'nama' => 'Joko Widodo, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19931123', 'nama' => 'Dr. Sari Dewi, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '20001224', 'nama' => 'Fajar Nugroho, MT', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '19940125', 'nama' => 'Dr. Indah Permata, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '20010226', 'nama' => 'Rizky Ramadhan, MT', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('dosens')->insert($dosens);
    }
}
