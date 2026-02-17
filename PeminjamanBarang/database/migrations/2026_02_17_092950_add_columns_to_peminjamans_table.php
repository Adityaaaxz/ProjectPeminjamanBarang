<?php
// database/migrations/xxxx_add_columns_to_peminjamans_table.php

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
        Schema::table('peminjamans', function (Blueprint $table) {
            // Cek apakah kolom sudah ada sebelum menambah
            if (!Schema::hasColumn('peminjamans', 'tanggal_kembali')) {
                $table->date('tanggal_kembali')->nullable()->after('tanggal_harus_kembali');
            }
            
            // Tambahkan kolom lain jika diperlukan
            if (!Schema::hasColumn('peminjamans', 'denda')) {
                $table->integer('denda')->default(0)->after('tanggal_kembali');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['tanggal_kembali', 'denda']);
        });
    }
};