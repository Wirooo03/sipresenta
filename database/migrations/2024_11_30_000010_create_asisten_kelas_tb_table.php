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
        Schema::create('asisten_kelas_tb', function (Blueprint $table) {
            $table->id('id_asisten_kelas');
            $table->foreignId('id_asisten')->constrained('asisten_tb', 'id_asisten')->onDelete('cascade');
            $table->foreignId('id_kelas')->constrained('kelas_tb', 'id_kelas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asisten_kelas_tb');
    }
};
