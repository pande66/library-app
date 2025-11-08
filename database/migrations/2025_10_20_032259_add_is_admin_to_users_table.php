<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - UNTUK MENAMBAH KOLOM
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')    // Tipe data boolean
                  ->default(false)         // Nilai default: false (bukan admin)
                  ->after('email');        // Opsional: letak kolom (setelah email)
        });
    }

    /**
     * Reverse the migrations - UNTUK MENGEMBALIKAN KE STATE SEBELUMNYA
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin'); // Hapus kolom jika rollback
        });
    }
};