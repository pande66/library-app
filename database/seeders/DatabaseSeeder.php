<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create sample members
        Member::create([
            'name' => 'Ahmad Santoso',
            'email' => 'ahmad.santoso@email.com',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 123, Jakarta',
            'status' => 'active',
        ]);

        Member::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti.rahayu@email.com',
            'phone' => '081234567891',
            'address' => 'Jl. Sudirman No. 456, Jakarta',
            'status' => 'active',
        ]);

        // Create sample books
        $books = [
            [
                'title' => 'Negeri 5 Menara',
                'author' => 'Ahmad Fuadi',
                'isbn' => '9789792262611',
                'publisher' => 'Gramedia Pustaka Utama',
                'publication_year' => 2009,
                'description' => 'Novel inspiratif tentang perjuangan dan impian anak muda Indonesia di pesantren.',
                'quantity' => 10,
                'available_quantity' => 8,
                'genre' => 'Fiksi',
                'language' => 'id',
                'page_count' => 416,
                'is_active' => true,
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'isbn' => '9789799731234',
                'publisher' => 'Lentera Dipantara',
                'publication_year' => 1980,
                'description' => 'Roman sejarah yang menggambarkan pergulatan manusia pada masa kolonial Belanda.',
                'quantity' => 5,
                'available_quantity' => 3,
                'genre' => 'Fiksi Sejarah',
                'language' => 'id',
                'page_count' => 535,
                'is_active' => true,
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'isbn' => '9789793062792',
                'publisher' => 'Bentang Pustaka',
                'publication_year' => 2005,
                'description' => 'Kisah inspiratif tentang perjuangan sekelompok anak miskin dalam mengejar pendidikan.',
                'quantity' => 8,
                'available_quantity' => 6,
                'genre' => 'Fiksi Inspiratif',
                'language' => 'id',
                'page_count' => 529,
                'is_active' => true,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}