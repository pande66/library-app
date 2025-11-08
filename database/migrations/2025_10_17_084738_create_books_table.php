<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->unique();
            $table->string('publisher')->nullable();
            $table->year('publication_year')->nullable();
            $table->text('description')->nullable();
            $table->integer('quantity')->default(1);
            $table->string('cover_image')->nullable();
            $table->timestamps();
            
            // Index untuk performa
            $table->index('title');
            $table->index('author');
            $table->index('isbn');
            $table->index('publisher');
            $table->index('publication_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};