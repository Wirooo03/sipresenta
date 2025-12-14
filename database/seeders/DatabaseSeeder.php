<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AngkatanSeeder::class,
            SemesterSeeder::class,
            LabSeeder::class,
            AsistenSeeder::class,
            InstrukturSeeder::class,
            MatkulSeeder::class,
            KelasSeeder::class,
            PertemuanSeeder::class,
            PresensiSeeder::class,
        ]);
    }
}
