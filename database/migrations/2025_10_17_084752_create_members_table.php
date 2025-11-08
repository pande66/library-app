<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->text('address');
            
            // ✅ Gunakan birth_date agar cocok dengan model
            $table->date('birth_date')->nullable();
            
            // ✅ Gunakan enum sesuai pilihan form
            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable();
            
            // ✅ Status default "Aktif"
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            
            // ✅ Gunakan DB::raw untuk default tanggal agar kompatibel di semua DB
            $table->date('join_date')->default(DB::raw('CURRENT_DATE'));
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
