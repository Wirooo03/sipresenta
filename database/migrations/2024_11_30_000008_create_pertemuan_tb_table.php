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
        Schema::create('pertemuan_tb', function (Blueprint $table) {
            $table->id('id_pertemuan');
            $table->foreignId('id_kelas')->constrained('kelas_tb', 'id_kelas')->onDelete('cascade');
            $table->foreignId('id_lab')->constrained('lab_tb', 'id_lab')->onDelete('cascade');
            $table->date('tanggal_kelas');
            $table->time('waktu_masuk');
            $table->time('waktu_keluar');
            $table->string('nama_pertemuan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pertemuan_tb');
    }
};
