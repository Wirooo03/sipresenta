<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PresensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('presensi_tb')->insert([
            [
                'id_presensi' => 1,
                'id_pertemuan' => 1,
                'id_asisten' => 1,
                'waktu_masuk' => '2024-09-01 08:45:00',
                'waktu_keluar' => '2024-09-01 10:20:00',
                'keterangan' => 'On Time',
                'catatan' => 'Kelas dimulai tepat waktu.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
