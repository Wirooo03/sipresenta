<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LabSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('lab_tb')->insert([
            [
                'id_lab' => 1,
                'nama_lab' => 'Lab A/B',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_lab' => 2,
                'nama_lab' => 'Lab C/D',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_lab' => 3,
                'nama_lab' => 'Lab E/F',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
