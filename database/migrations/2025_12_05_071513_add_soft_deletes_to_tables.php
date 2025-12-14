<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'angkatan_tb',
            'semester_tb',
            'lab_tb',
            'asisten_tb',
            'instruktur_tb',
            'matkul_tb',
            'kelas_tb',
            'pertemuan_tb',
            'asisten_kelas_tb'
        ];

        foreach ($tables as $table) {
            if (!Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->softDeletes();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'angkatan_tb',
            'semester_tb',
            'lab_tb',
            'asisten_tb',
            'instruktur_tb',
            'matkul_tb',
            'kelas_tb',
            'pertemuan_tb',
            'asisten_kelas_tb'
        ];

        foreach ($tables as $table) {
            if (Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->dropSoftDeletes();
                });
            }
        }
    }
};
