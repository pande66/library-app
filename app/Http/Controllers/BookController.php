<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    /**
     * 🧾 Tampilkan daftar buku dengan pencarian, filter, dan statistik
     */
    public function index(Request $request)
    {
        try {
            $query = Book::query()
                ->select('books.*')
                ->addSelect(DB::raw('(
                    SELECT COUNT(*) 
                    FROM borrows 
                    WHERE borrows.book_id = books.id 
                    AND borrows.status IN ("borrowed", "overdue")
                ) as borrowed_count'));

            // 🔍 Pencarian
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%");
                });
            }

            // 🔁 Filter ketersediaan
            if ($request->filled('availability')) {
                $availability = $request->availability;
                $query->when($availability === 'available', function ($q) {
                    $q->whereRaw('quantity > (
                        SELECT COUNT(*) 
                        FROM borrows 
                        WHERE borrows.book_id = books.id 
                        AND borrows.status IN ("borrowed", "overdue")
                    )');
                })->when($availability === 'borrowed', function ($q) {
                    $q->whereRaw('(
                        SELECT COUNT(*) 
                        FROM borrows 
                        WHERE borrows.book_id = books.id 
                        AND borrows.status IN ("borrowed", "overdue")
                    ) > 0');
                });
            }

            // ⬆️ Sorting
            $sort = $request->get('sort', 'latest');
            $sortOptions = [
                'oldest' => ['created_at', 'asc'],
                'title_asc' => ['title', 'asc'],
                'title_desc' => ['title', 'desc'],
                'author_asc' => ['author', 'asc'],
                'author_desc' => ['author', 'desc'],
                'latest' => ['created_at', 'desc'],
            ];

            [$sortColumn, $sortOrder] = $sortOptions[$sort] ?? ['created_at', 'desc'];
            $query->orderBy($sortColumn, $sortOrder);

            // 🔢 Pagination
            $books = $query->paginate(12)->withQueryString();

            // 📊 Statistik tambahan
            $stats = [
                'totalBooks' => Book::count(),
                'totalQuantity' => Book::sum('quantity'),
                'availableBooks' => Book::whereRaw('quantity > (
                        SELECT COUNT(*) 
                        FROM borrows 
                        WHERE borrows.book_id = books.id 
                        AND borrows.status IN ("borrowed", "overdue")
                    )')->count(),
                'borrowedBooks' => Borrow::whereIn('status', ['borrowed', 'overdue'])->count(),
                'totalAuthors' => Book::distinct('author')->count('author'),
            ];

            return view('books.index', compact('books', 'stats'))
                ->with('is_available', true);
        } catch (\Exception $e) {
            Log::error('Error in book index: ' . $e->getMessage());
            return redirect()->route('books.index')
                ->with('error', 'Terjadi kesalahan saat memuat data buku.');
        }
    }

    /**
     * 📘 Form tambah buku
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * 💾 Simpan buku baru
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'isbn' => 'required|string|unique:books,isbn',
                'publisher' => 'nullable|string|max:255',
                'publication_year' => 'nullable|integer|min:1000|max:' . (date('Y') + 1),
                'description' => 'nullable|string',
                'quantity' => 'required|integer|min:1|max:1000',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput()
                    ->with('error', 'Terjadi kesalahan validasi.');
            }

            $data = $validator->validated();

            // 📸 Upload cover
            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $request->file('cover_image')->store('book-covers', 'public');
            }

            // Null-kan field opsional
            foreach (['publisher', 'publication_year', 'description'] as $key) {
                $data[$key] = $data[$key] ?? null;
            }

            $book = Book::create($data);

            DB::commit();
            Log::info("Buku ditambahkan: {$book->title}");
            return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error store book: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal menambahkan buku.');
        }
    }

    /**
     * 📄 Detail buku
     */
    public function show($id)
    {
        try {
            $book = Book::select('books.*')
                ->addSelect(DB::raw('(
                    SELECT COUNT(*) 
                    FROM borrows 
                    WHERE borrows.book_id = books.id 
                    AND borrows.status IN ("borrowed", "overdue")
                ) as borrowed_count'))
                ->findOrFail($id);

            $available_count = $book->quantity - $book->borrowed_count;

            $recent_borrows = Borrow::with('member')
                ->where('book_id', $id)
                ->latest()
                ->take(5)
                ->get();

            return view('books.show', compact('book', 'available_count', 'recent_borrows'))
                ->with('is_available', $available_count > 0);
        } catch (\Exception $e) {
            Log::error('Error showing book: ' . $e->getMessage());
            return redirect()->route('books.index')->with('error', 'Buku tidak ditemukan.');
        }
    }

    /**
     * ✏️ Edit buku
     */
    public function edit($id)
    {
        try {
            $book = Book::findOrFail($id);
            return view('books.edit', compact('book'));
        } catch (\Exception $e) {
            Log::error('Error editing book: ' . $e->getMessage());
            return redirect()->route('books.index')->with('error', 'Buku tidak ditemukan.');
        }
    }

    /**
     * 🔄 Update buku
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $book = Book::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'isbn' => 'required|string|unique:books,isbn,' . $book->id,
                'publisher' => 'nullable|string|max:255',
                'publication_year' => 'nullable|integer|min:1000|max:' . (date('Y') + 1),
                'description' => 'nullable|string',
                'quantity' => 'required|integer|min:1|max:1000',
                'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput()
                    ->with('error', 'Validasi gagal.');
            }

            $data = $validator->validated();

            // 🔄 Ganti cover jika diupload ulang
            if ($request->hasFile('cover_image')) {
                if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                    Storage::disk('public')->delete($book->cover_image);
                }
                $data['cover_image'] = $request->file('cover_image')->store('book-covers', 'public');
            }

            // Null-kan data opsional
            foreach (['publisher', 'publication_year', 'description'] as $key) {
                $data[$key] = $data[$key] ?? null;
            }

            $book->update($data);

            DB::commit();
            Log::info("Buku diperbarui: {$book->title}");
            return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating book: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal mengupdate buku.');
        }
    }

    /**
     * 🗑️ Hapus buku
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $book = Book::findOrFail($id);

            // 🚫 Cegah hapus jika masih dipinjam
            $active = Borrow::where('book_id', $book->id)
                ->whereIn('status', ['borrowed', 'overdue'])
                ->count();

            if ($active > 0) {
                return redirect()->route('books.index')
                    ->with('error', "Tidak bisa menghapus buku karena masih ada $active peminjaman aktif.");
            }

            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }

            $title = $book->title;
            $book->delete();

            DB::commit();
            Log::info("Buku dihapus: {$title}");
            return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting book: ' . $e->getMessage());
            return redirect()->route('books.index')->with('error', 'Gagal menghapus buku.');
        }
    }

    /**
     * 📡 API detail buku
     */
    public function getBookDetails($id)
    {
        try {
            $book = Book::select('books.*')
                ->addSelect(DB::raw('(
                    SELECT COUNT(*) 
                    FROM borrows 
                    WHERE borrows.book_id = books.id 
                    AND borrows.status IN ("borrowed", "overdue")
                ) as borrowed_count'))
                ->findOrFail($id);

            $available_count = $book->quantity - $book->borrowed_count;

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'isbn' => $book->isbn,
                    'publisher' => $book->publisher,
                    'publication_year' => $book->publication_year,
                    'description' => $book->description,
                    'quantity' => $book->quantity,
                    'borrowed_count' => $book->borrowed_count,
                    'available_count' => $available_count,
                    'is_available' => $available_count > 0,
                    'cover_image' => $book->cover_image ? Storage::url($book->cover_image) : null,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting book details: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Buku tidak ditemukan'], 404);
        }
    }
}
