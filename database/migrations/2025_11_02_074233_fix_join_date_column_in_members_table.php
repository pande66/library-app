<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cek jika kolom join_date sudah ada
        if (Schema::hasColumn('members', 'join_date')) {
            // Update kolom existing untuk tambah default value
            Schema::table('members', function (Blueprint $table) {
                $table->date('join_date')->default(DB::raw('CURRENT_DATE'))->change();
            });
        } else {
            // Jika belum ada, buat kolom baru dengan default value
            Schema::table('members', function (Blueprint $table) {
                $table->date('join_date')->default(DB::raw('CURRENT_DATE'))->after('address');
            });
        }

        // Update record yang sudah ada yang join_date-nya null
        DB::table('members')->whereNull('join_date')->update(['join_date' => DB::raw('CURRENT_DATE')]);
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Kembalikan ke nullable jika rollback
            $table->date('join_date')->nullable()->change();
        });
    }
};