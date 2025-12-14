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
        Schema::table('presensi_tb', function (Blueprint $table) {
            // Drop old column if exists
            if (Schema::hasColumn('presensi_tb', 'id_user')) {
                $table->dropColumn('id_user');
            }
            
            // Add new column with FK constraint if not exists
            if (!Schema::hasColumn('presensi_tb', 'id_asisten')) {
                $table->foreignId('id_asisten')
                    ->after('id_pertemuan')
                    ->constrained('asisten_tb', 'id_asisten')
                    ->onDelete('cascade');
            }
            
            // Add soft deletes if not exists
            if (!Schema::hasColumn('presensi_tb', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presensi_tb', function (Blueprint $table) {
            // Drop FK and column
            if (Schema::hasColumn('presensi_tb', 'id_asisten')) {
                $table->dropForeign(['id_asisten']);
                $table->dropColumn('id_asisten');
            }
            
            // Add back old column
            if (!Schema::hasColumn('presensi_tb', 'id_user')) {
                $table->unsignedBigInteger('id_user')->after('id_pertemuan');
            }
            
            // Drop soft deletes
            if (Schema::hasColumn('presensi_tb', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
