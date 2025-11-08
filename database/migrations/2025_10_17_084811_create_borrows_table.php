<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrows', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel buku
            $table->foreignId('book_id')
                  ->constrained('books')
                  ->onDelete('cascade');

            // Relasi ke tabel anggota
            $table->foreignId('member_id')
                  ->constrained('members')
                  ->onDelete('cascade');

            // Tanggal-tanggal peminjaman
            $table->date('borrow_date');
            $table->date('due_date');
            $table->date('return_date')->nullable();

            // Status peminjaman
           $table->enum('status', ['Dipinjam', 'Dikembalikan', 'Terlambat'])->default('Dipinjam');

            // Catatan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();

            // Index untuk mempercepat pencarian
            $table->index(['book_id', 'member_id', 'status']);
            $table->index(['borrow_date', 'due_date', 'return_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrows');
    }
};
