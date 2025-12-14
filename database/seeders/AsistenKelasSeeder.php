<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AsistenKelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('asisten_kelas_tb')->insert([
            [
                'id_asisten_kelas' => 1,
                'id_asisten' => 2,
                'id_kelas' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_asisten_kelas' => 2,
                'id_asisten' => 3,
                'id_kelas' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_asisten_kelas' => 3,
                'id_asisten' => 4,
                'id_kelas' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
