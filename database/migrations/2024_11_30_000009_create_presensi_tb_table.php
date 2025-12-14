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
        Schema::create('presensi_tb', function (Blueprint $table) {
            $table->id('id_presensi');
            $table->foreignId('id_pertemuan')->constrained('pertemuan_tb', 'id_pertemuan')->onDelete('cascade');
            $table->foreignId('id_asisten')->constrained('asisten_tb', 'id_asisten')->onDelete('cascade');
            $table->dateTime('waktu_masuk');
            $table->dateTime('waktu_keluar')->nullable();
            $table->string('keterangan');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_tb');
    }
};
