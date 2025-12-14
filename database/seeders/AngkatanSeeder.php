<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AngkatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('angkatan_tb')->insert([
            [
                'id_angkatan' => 1,
                'nama_angkatan' => 'Angkatan 2022',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_angkatan' => 2,
                'nama_angkatan' => 'Angkatan 2023',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_angkatan' => 3,
                'nama_angkatan' => 'Angkatan 2024',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
