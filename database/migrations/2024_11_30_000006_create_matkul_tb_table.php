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
        Schema::create('matkul_tb', function (Blueprint $table) {
            $table->id('id_matkul');
            $table->foreignId('id_angkatan')->constrained('angkatan_tb', 'id_angkatan')->onDelete('cascade');
            $table->foreignId('id_semester')->constrained('semester_tb', 'id_semester')->onDelete('cascade');
            $table->string('nama_matkul');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matkul_tb');
    }
};
