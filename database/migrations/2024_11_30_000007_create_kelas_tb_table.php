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
        Schema::create('kelas_tb', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->foreignId('id_matkul')->constrained('matkul_tb', 'id_matkul')->onDelete('cascade');
            $table->foreignId('id_lab')->constrained('lab_tb', 'id_lab')->onDelete('cascade');
            $table->time('waktu_masuk');
            $table->time('waktu_keluar');
            $table->string('nama_kelas');
            $table->foreignId('coordinator')->constrained('asisten_tb', 'id_asisten')->onDelete('cascade');
            $table->foreignId('id_instruktur')->constrained('instruktur_tb', 'id_instruktur')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas_tb');
    }
};
