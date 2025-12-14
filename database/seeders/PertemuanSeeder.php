<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PertemuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pertemuan_tb')->insert([
            [
                'id_pertemuan' => 1,
                'id_kelas' => 1,
                'id_lab' => 1,
                'tanggal_kelas' => '2024-09-01',
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_pertemuan' => 'Pertemuan 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pertemuan' => 2,
                'id_kelas' => 1,
                'id_lab' => 1,
                'tanggal_kelas' => '2024-09-08',
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_pertemuan' => 'Pertemuan 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pertemuan' => 3,
                'id_kelas' => 1,
                'id_lab' => 1,
                'tanggal_kelas' => '2024-09-15',
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_pertemuan' => 'Pertemuan 3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pertemuan' => 4,
                'id_kelas' => 1,
                'id_lab' => 1,
                'tanggal_kelas' => '2024-09-22',
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_pertemuan' => 'Pertemuan 4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pertemuan' => 5,
                'id_kelas' => 1,
                'id_lab' => 1,
                'tanggal_kelas' => '2024-09-29',
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_pertemuan' => 'Pertemuan 5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_pertemuan' => 6,
                'id_kelas' => 1,
                'id_lab' => 1,
                'tanggal_kelas' => '2024-10-06',
                'waktu_masuk' => '08:40:00',
                'waktu_keluar' => '10:20:00',
                'nama_pertemuan' => 'Pertemuan 6',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
