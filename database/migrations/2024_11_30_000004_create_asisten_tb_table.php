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
        Schema::create('asisten_tb', function (Blueprint $table) {
            $table->id('id_asisten');
            $table->foreignId('id_angkatan')->constrained('angkatan_tb', 'id_angkatan')->onDelete('cascade');
            $table->string('nama_user');
            $table->string('nim');
            $table->string('rfid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asisten_tb');
    }
};
