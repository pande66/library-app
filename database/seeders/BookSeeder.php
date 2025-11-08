<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Create book categories
        $categories = [
            [
                'name' => 'Fiksi',
                'slug' => 'fiksi',
                'description' => 'Buku-buku fiksi dan sastra',
                'color' => '#3b82f6',
                'sort_order' => 1
            ],
            [
                'name' => 'Non-Fiksi',
                'slug' => 'non-fiksi',
                'description' => 'Buku-buku non-fiksi dan referensi',
                'color' => '#10b981',
                'sort_order' => 2
            ],
            [
                'name' => 'Sains & Teknologi',
                'slug' => 'sains-teknologi',
                'description' => 'Buku sains, teknologi, dan komputer',
                'color' => '#8b5cf6',
                'sort_order' => 3
            ],
            [
                'name' => 'Sejarah & Biografi',
                'slug' => 'sejarah-biografi',
                'description' => 'Buku sejarah dan biografi',
                'color' => '#f59e0b',
                'sort_order' => 4
            ],
            [
                'name' => 'Pendidikan',
                'slug' => 'pendidikan',
                'description' => 'Buku pendidikan dan pembelajaran',
                'color' => '#ef4444',
                'sort_order' => 5
            ],
        ];

        foreach ($categories as $category) {
            BookCategory::create($category);
        }

        // Sample books data
        $books = [
            [
                'title' => 'Negeri 5 Menara',
                'author' => 'Ahmad Fuadi',
                'isbn' => '9789792262611',
                'isbn13' => '978-979-226-261-1',
                'publisher' => 'Gramedia Pustaka Utama',
                'publication_year' => 2009,
                'edition' => '1st',
                'language' => 'id',
                'description' => 'Novel inspiratif tentang perjuangan dan impian anak muda Indonesia di pesantren.',
                'summary' => 'Kisah perjuangan anak pesantren yang mengajarkan tentang pentingnya mimpi dan kerja keras.',
                'page_count' => 416,
                'genre' => 'Fiksi Inspiratif',
                'categories' => json_encode(['novel', 'indonesia', 'pesantren']),
                'quantity' => 10,
                'available_quantity' => 8,
                'min_quantity' => 2,
                'price' => 85000.00,
                'format' => 'Paperback',
                'dimensions' => '20x13x2 cm',
                'weight' => 350.50,
                'status' => 'available',
                'is_featured' => true,
                'acquired_at' => now()->subMonths(6),
                'source' => 'Purchase',
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'isbn' => '9789799731234',
                'isbn13' => '978-979-973-123-4',
                'publisher' => 'Lentera Dipantara',
                'publication_year' => 1980,
                'edition' => 'Reprint',
                'language' => 'id',
                'description' => 'Roman sejarah yang menggambarkan pergulatan manusia pada masa kolonial Belanda.',
                'summary' => 'Kisah Minke, pribumi terpelajar yang berjuang melawan ketidakadilan sistem kolonial.',
                'page_count' => 535,
                'genre' => 'Fiksi Sejarah',
                'categories' => json_encode(['sejarah', 'kolonial', 'klasik']),
                'quantity' => 5,
                'available_quantity' => 3,
                'min_quantity' => 1,
                'price' => 95000.00,
                'format' => 'Paperback',
                'dimensions' => '21x14x3 cm',
                'weight' => 450.00,
                'status' => 'available',
                'is_featured' => true,
                'acquired_at' => now()->subYear(),
                'source' => 'Donation',
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'title' => 'Perahu Kertas',
                'author' => 'Dee Lestari',
                'isbn' => '9786028258752',
                'isbn13' => '978-602-825-875-2',
                'publisher' => 'Bentang Pustaka',
                'publication_year' => 2009,
                'edition' => '1st',
                'language' => 'id',
                'description' => 'Kisah cinta dan persahabatan yang terjalin melalui seni dan impian.',
                'summary' => 'Perjalanan Kugy dan Keenan dalam menemukan jati diri dan cinta sejati melalui seni.',
                'page_count' => 444,
                'genre' => 'Romance',
                'categories' => json_encode(['romance', 'seni', 'persahabatan']),
                'quantity' => 8,
                'available_quantity' => 6,
                'min_quantity' => 2,
                'price' => 79000.00,
                'format' => 'Paperback',
                'dimensions' => '20x13x2 cm',
                'weight' => 380.00,
                'status' => 'available',
                'is_featured' => false,
                'acquired_at' => now()->subMonths(3),
                'source' => 'Purchase',
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'isbn' => '9789793062792',
                'isbn13' => '978-979-306-279-2',
                'publisher' => 'Bentang Pustaka',
                'publication_year' => 2005,
                'edition' => '1st',
                'language' => 'id',
                'description' => 'Kisah inspiratif tentang perjuangan sekelompok anak miskin dalam mengejar pendidikan.',
                'summary' => 'Kisah 10 anak Belitung yang bersekolah di SD Muhammadiyah dengan penuh keterbatasan.',
                'page_count' => 529,
                'genre' => 'Fiksi Inspiratif',
                'categories' => json_encode(['pendidikan', 'inspiratif', 'indonesia']),
                'quantity' => 12,
                'available_quantity' => 10,
                'min_quantity' => 3,
                'price' => 88000.00,
                'format' => 'Paperback',
                'dimensions' => '20x13x2 cm',
                'weight' => 400.00,
                'status' => 'available',
                'is_featured' => true,
                'acquired_at' => now()->subMonths(9),
                'source' => 'Purchase',
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'isbn' => '9786024248105',
                'isbn13' => '978-602-424-810-5',
                'publisher' => 'Kompas',
                'publication_year' => 2018,
                'edition' => '1st',
                'language' => 'id',
                'description' => 'Filsafat Stoicism untuk kehidupan modern yang lebih tenang dan bermakna.',
                'summary' => 'Pengenalan praktis filosofi Stoa yang dapat diterapkan dalam kehidupan sehari-hari.',
                'page_count' => 346,
                'genre' => 'Filsafat',
                'categories' => json_encode(['filsafat', 'pengembangan-diri', 'stoisisme']),
                'quantity' => 6,
                'available_quantity' => 4,
                'min_quantity' => 2,
                'price' => 98000.00,
                'format' => 'Hardcover',
                'dimensions' => '21x15x3 cm',
                'weight' => 520.00,
                'status' => 'available',
                'is_featured' => false,
                'acquired_at' => now()->subMonths(2),
                'source' => 'Purchase',
                'created_by' => 1,
                'updated_by' => 1,
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Attach categories to books
        $fiksiCategory = BookCategory::where('slug', 'fiksi')->first();
        $nonFiksiCategory = BookCategory::where('slug', 'non-fiksi')->first();
        $pendidikanCategory = BookCategory::where('slug', 'pendidikan')->first();

        Book::whereIn('title', ['Negeri 5 Menara', 'Bumi Manusia', 'Perahu Kertas', 'Laskar Pelangi'])
            ->get()
            ->each(function ($book) use ($fiksiCategory) {
                $book->categories()->attach($fiksiCategory->id);
            });

        Book::where('title', 'Filosofi Teras')->first()->categories()->attach($nonFiksiCategory->id);
        Book::where('title', 'Laskar Pelangi')->first()->categories()->attach($pendidikanCategory->id);
    }
}