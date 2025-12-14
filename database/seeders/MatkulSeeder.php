<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatkulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('matkul_tb')->insert([
            [
                'id_matkul' => 1,
                'id_angkatan' => 2,
                'id_semester' => 3,
                'nama_matkul' => 'Komunikasi Data',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_matkul' => 2,
                'id_angkatan' => 2,
                'id_semester' => 3,
                'nama_matkul' => 'Pemrograman Lanjut',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
