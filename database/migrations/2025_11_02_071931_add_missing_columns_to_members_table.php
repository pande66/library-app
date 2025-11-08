<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Tambah kolom yang missing
            if (!Schema::hasColumn('members', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('address');
            }
            
            if (!Schema::hasColumn('members', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
            }
            
            if (!Schema::hasColumn('members', 'status')) {
                $table->enum('status', ['active', 'inactive'])->default('active')->after('gender');
            }
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Hapus kolom jika rollback
            $table->dropColumn(['date_of_birth', 'gender', 'status']);
        });
    }
};