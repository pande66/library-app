<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Tambah kolom birth_date jika belum ada
            if (!Schema::hasColumn('members', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('address');
            }

            // Tambah kolom gender jika belum ada
            if (!Schema::hasColumn('members', 'gender')) {
                $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable()->after('birth_date');
            }

            // Tambah kolom status jika belum ada
            if (!Schema::hasColumn('members', 'status')) {
                $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif')->after('gender');
            }

            // Tambah kolom join_date jika belum ada
            if (!Schema::hasColumn('members', 'join_date')) {
                $table->date('join_date')->default(DB::raw('CURRENT_DATE'))->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'birth_date')) {
                $table->dropColumn('birth_date');
            }
            if (Schema::hasColumn('members', 'gender')) {
                $table->dropColumn('gender');
            }
            if (Schema::hasColumn('members', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('members', 'join_date')) {
                $table->dropColumn('join_date');
            }
        });
    }
};
