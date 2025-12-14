<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InstrukturSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('instruktur_tb')->insert([
            [
                'id_instruktur' => 2,
                'nama_user' => 'Mahar Faiqurahman',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
