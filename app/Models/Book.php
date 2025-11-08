<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'publisher',
        'publication_year',
        'description',
        'quantity',
        'cover_image'
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'quantity' => 'integer',
    ];

    /**
     * Relasi ke model Borrow
     */
    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    /**
     * Scope untuk buku yang tersedia
     */
    public function scopeAvailable($query)
    {
        return $query->where('quantity', '>', 0);
    }

    /**
     * Scope untuk buku dengan stok menipis (kurang dari 5)
     */
    public function scopeLowStock($query, $threshold = 5)
    {
        return $query->where('quantity', '<', $threshold);
    }

    /**
     * Scope untuk mencari buku berdasarkan keyword
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('author', 'like', "%{$keyword}%")
              ->orWhere('isbn', 'like', "%{$keyword}%")
              ->orWhere('publisher', 'like', "%{$keyword}%");
        });
    }

    /**
     * Scope untuk buku oleh penulis tertentu
     */
    public function scopeByAuthor($query, $author)
    {
        return $query->where('author', 'like', "%{$author}%");
    }

    /**
     * Accessor untuk available_count
     */
    public function getAvailableCountAttribute()
    {
        try {
            $borrowed_count = $this->borrows()
                ->whereIn('status', ['borrowed', 'overdue'])
                ->count();
                
            return max(0, $this->quantity - $borrowed_count);
        } catch (\Exception $e) {
            \Log::error('Error calculating available_count for book ' . $this->id . ': ' . $e->getMessage());
            return $this->quantity; // Fallback to total quantity
        }
    }

    /**
     * Accessor untuk is_available
     */
    public function getIsAvailableAttribute()
    {
        return $this->available_count > 0;
    }

    /**
     * Accessor untuk cover_image URL
     */
    public function getCoverImageUrlAttribute()
    {
        if (!$this->cover_image) {
            return asset('images/default-book-cover.jpg'); // Fallback image
        }

        try {
            return Storage::url($this->cover_image);
        } catch (\Exception $e) {
            \Log::error('Error getting cover image URL for book ' . $this->id . ': ' . $e->getMessage());
            return asset('images/default-book-cover.jpg');
        }
    }

    /**
     * Accessor untuk status stok
     */
    public function getStockStatusAttribute()
    {
        if ($this->quantity === 0) {
            return 'out_of_stock';
        } elseif ($this->quantity < 5) {
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }

    /**
     * Accessor untuk status stok text
     */
    public function getStockStatusTextAttribute()
    {
        return [
            'out_of_stock' => 'Stok Habis',
            'low_stock' => 'Stok Menipis',
            'in_stock' => 'Tersedia'
        ][$this->stock_status] ?? 'Tidak Diketahui';
    }

    /**
     * Accessor untuk status stok badge class
     */
    public function getStockStatusBadgeClassAttribute()
    {
        return [
            'out_of_stock' => 'bg-danger',
            'low_stock' => 'bg-warning',
            'in_stock' => 'bg-success'
        ][$this->stock_status] ?? 'bg-secondary';
    }

    /**
     * Accessor untuk excerpt (deskripsi pendek)
     */
    public function getExcerptAttribute()
    {
        return Str::limit($this->description, 150);
    }

    /**
     * Accessor untuk publication year formatted
     */
    public function getPublicationYearFormattedAttribute()
    {
        return $this->publication_year ?: 'Tidak diketahui';
    }

    /**
     * Method untuk mengecek apakah buku bisa dipinjam
     */
    public function canBeBorrowed()
    {
        return $this->is_available && $this->quantity > 0;
    }

    /**
     * Method untuk mengurangi stok
     */
    public function decreaseStock($amount = 1)
    {
        if ($this->quantity >= $amount) {
            $this->decrement('quantity', $amount);
            return true;
        }
        return false;
    }

    /**
     * Method untuk menambah stok
     */
    public function increaseStock($amount = 1)
    {
        $this->increment('quantity', $amount);
        return true;
    }

    /**
     * Method untuk mengembalikan stok
     */
    public function returnStock($amount = 1)
    {
        $this->increment('quantity', $amount);
        return true;
    }

    /**
     * Method untuk menghitung total peminjaman
     */
    public function totalBorrowsCount()
    {
        return $this->borrows()->count();
    }

    /**
     * Method untuk menghitung peminjaman aktif
     */
    public function activeBorrowsCount()
    {
        return $this->borrows()
            ->whereIn('status', ['borrowed', 'overdue'])
            ->count();
    }

    /**
     * Method untuk menghitung peminjaman yang sudah dikembalikan
     */
    public function returnedBorrowsCount()
    {
        return $this->borrows()
            ->where('status', 'returned')
            ->count();
    }

    /**
     * Method untuk mendapatkan riwayat peminjaman
     */
    public function borrowHistory()
    {
        return $this->borrows()
            ->with('member')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Method untuk mengecek apakah ISBN sudah digunakan
     */
    public static function isIsbnUnique($isbn, $ignoreId = null)
    {
        $query = static::where('isbn', $isbn);
        
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }
        
        return !$query->exists();
    }

    /**
     * Method untuk mendapatkan buku populer (paling banyak dipinjam)
     */
    public static function getPopularBooks($limit = 10)
    {
        return static::withCount(['borrows as borrows_count'])
            ->orderBy('borrows_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Method untuk statistik buku
     */
    public static function getStatistics()
    {
        return [
            'total_books' => static::count(),
            'total_quantity' => static::sum('quantity'),
            'available_books' => static::all()->filter(function($book) {
                return $book->is_available;
            })->count(),
            'out_of_stock_books' => static::where('quantity', 0)->count(),
            'low_stock_books' => static::where('quantity', '<', 5)->where('quantity', '>', 0)->count(),
        ];
    }

    /**
     * Boot method untuk logging dan default values
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($book) {
            \Log::info('Creating new book: ' . $book->title);
            
            // Set default values untuk field yang nullable
            if (empty($book->publisher)) {
                $book->publisher = null;
            }
            if (empty($book->publication_year)) {
                $book->publication_year = null;
            }
            if (empty($book->description)) {
                $book->description = null;
            }
            if (empty($book->cover_image)) {
                $book->cover_image = null;
            }

            // Validasi tambahan
            if ($book->quantity < 0) {
                $book->quantity = 0;
            }
        });

        static::created(function ($book) {
            \Log::info('Book created successfully: ' . $book->title . ' (ID: ' . $book->id . ')');
        });

        static::updating(function ($book) {
            \Log::info('Updating book: ' . $book->title . ' (ID: ' . $book->id . ')');
            
            // Prevent negative quantity
            if ($book->quantity < 0) {
                $book->quantity = 0;
            }
        });

        static::updated(function ($book) {
            \Log::info('Book updated successfully: ' . $book->title . ' (ID: ' . $book->id . ')');
        });

        static::deleting(function ($book) {
            \Log::info('Deleting book: ' . $book->title . ' (ID: ' . $book->id . ')');
            
            // Cek apakah buku sedang dipinjam
            $activeBorrows = $book->borrows()
                ->whereIn('status', ['borrowed', 'overdue'])
                ->count();
                
            if ($activeBorrows > 0) {
                \Log::warning('Cannot delete book with active borrows: ' . $book->title);
                throw new \Exception('Tidak dapat menghapus buku yang sedang dipinjam.');
            }
        });

        static::deleted(function ($book) {
            \Log::info('Book deleted: ' . $book->title . ' (ID: ' . $book->id . ')');
            
            // Hapus cover image jika ada
            if ($book->cover_image) {
                try {
                    Storage::delete($book->cover_image);
                } catch (\Exception $e) {
                    \Log::error('Error deleting cover image for book ' . $book->id . ': ' . $e->getMessage());
                }
            }
        });
    }

    /**
     * Method untuk mendapatkan data buku dalam format array
     */
    public function toArray()
    {
        return array_merge(parent::toArray(), [
            'available_count' => $this->available_count,
            'is_available' => $this->is_available,
            'cover_image_url' => $this->cover_image_url,
            'stock_status' => $this->stock_status,
            'stock_status_text' => $this->stock_status_text,
            'stock_status_badge_class' => $this->stock_status_badge_class,
            'excerpt' => $this->excerpt,
            'publication_year_formatted' => $this->publication_year_formatted,
        ]);
    }
}