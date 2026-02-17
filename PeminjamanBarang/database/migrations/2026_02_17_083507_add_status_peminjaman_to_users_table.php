<?php
// database/migrations/xxxx_add_status_peminjaman_to_users_table.php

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
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom status_peminjaman dengan default 'sudah_kembali'
            $table->enum('status_peminjaman', ['sedang_pinjam', 'telat', 'sudah_kembali'])
                  ->default('sudah_kembali')
                  ->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status_peminjaman');
        });
    }
};