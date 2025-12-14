<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SemesterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('semester_tb')->insert([
            [
                'id_semester' => 1,
                'id_angkatan' => 2,
                'nama_semester' => 'Semester 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_semester' => 2,
                'id_angkatan' => 2,
                'nama_semester' => 'Semester 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_semester' => 3,
                'id_angkatan' => 2,
                'nama_semester' => 'Semester 3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
