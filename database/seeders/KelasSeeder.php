<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kelas_tb')->insert([
            [
                'id_kelas' => 1,
                'id_matkul' => 1,
                'id_lab' => 1,
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_kelas' => 'KD-A',
                'coordinator' => 1,
                'id_instruktur' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_kelas' => 2,
                'id_matkul' => 1,
                'id_lab' => 1,
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_kelas' => 'KD-B',
                'coordinator' => 1,
                'id_instruktur' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_kelas' => 3,
                'id_matkul' => 1,
                'id_lab' => 1,
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_kelas' => 'KD-C',
                'coordinator' => 1,
                'id_instruktur' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_kelas' => 4,
                'id_matkul' => 1,
                'id_lab' => 1,
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_kelas' => 'KD-D',
                'coordinator' => 1,
                'id_instruktur' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
