<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AsistenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('asisten_tb')->insert([
            [
                'id_asisten' => 1,
                'id_angkatan' => 2,
                'nama_user' => 'Wira Pratama',
                'nim' => '202310370311010',
                'rfid' => '1234567890AB',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
