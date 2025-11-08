<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class BorrowController extends Controller
{
    /**
     * Menampilkan daftar peminjaman buku.
     */
    public function index()
    {
        // Ambil semua data peminjaman lengkap dengan relasi buku & anggota
        $borrows = Borrow::with(['book', 'member'])
            ->orderBy('borrow_date', 'desc')
            ->paginate(10);

        return view('borrows.index', compact('borrows'));
    }

    /**
     * Menampilkan form tambah peminjaman.
     */
    public function create()
    {
        try {
            // ✅ Ambil buku yang masih tersedia (jika kolom is_available ada)
            $books = Book::query()
                ->when(
                    Schema::hasColumn('books', 'is_available'),
                    fn($q) => $q->where('is_available', true)
                )
                ->orderBy('title')
                ->get();

            // ✅ Ambil semua anggota dari tabel members
            $members = Member::orderBy('name')->get();

            return view('borrows.create', compact('books', 'members'));
        } catch (\Throwable $e) {
            Log::error('Error load borrow.create: ' . $e->getMessage());

            return view('borrows.create', [
                'books' => collect(),
                'members' => collect(),
            ])->withErrors('Terjadi kesalahan saat memuat form peminjaman.');
        }
    }

    /**
     * Menyimpan data peminjaman baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'book_id.required' => 'Buku wajib dipilih.',
            'borrow_date.required' => 'Tanggal pinjam wajib diisi.',
            'due_date.required' => 'Tanggal jatuh tempo wajib diisi.',
            'due_date.after_or_equal' => 'Tanggal jatuh tempo harus setelah tanggal pinjam.',
        ]);

        try {
            $borrow = Borrow::create([
                'member_id' => $request->member_id,
                'book_id' => $request->book_id,
                'borrow_date' => $request->borrow_date,
                'due_date' => $request->due_date,
                'status' => 'Dipinjam',
            ]);

            // ✅ Set buku menjadi tidak tersedia jika kolomnya ada
            $book = Book::find($request->book_id);
            if ($book && Schema::hasColumn('books', 'is_available')) {
                $book->update(['is_available' => false]);
            }

            return redirect()->route('borrows.index')
                ->with('success', 'Data peminjaman berhasil ditambahkan!');
        } catch (\Throwable $e) {
            Log::error('Error saat menyimpan peminjaman: ' . $e->getMessage());

            return back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data.')
                ->withInput();
        }
    }

    /**
     * Menampilkan form edit peminjaman.
     */
    public function edit($id)
    {
        $borrow = Borrow::findOrFail($id);
        $books = Book::orderBy('title')->get();
        $members = Member::orderBy('name')->get();

        return view('borrows.edit', compact('borrow', 'books', 'members'));
    }

    /**
     * Update data peminjaman.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
            'status' => 'required|string',
        ]);

        $borrow = Borrow::findOrFail($id);
        $borrow->update([
            'member_id' => $request->member_id,
            'book_id' => $request->book_id,
            'borrow_date' => $request->borrow_date,
            'due_date' => $request->due_date,
            'status' => $request->status,
        ]);

        return redirect()->route('borrows.index')
            ->with('success', 'Data peminjaman berhasil diperbarui!');
    }

    /**
     * Hapus data peminjaman.
     */
    public function destroy($id)
    {
        $borrow = Borrow::findOrFail($id);

        // ✅ Ubah status buku jadi tersedia lagi
        if ($borrow->book && Schema::hasColumn('books', 'is_available')) {
            $borrow->book->update(['is_available' => true]);
        }

        $borrow->delete();

        return redirect()->route('borrows.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }

    /**
     * Tandai peminjaman sebagai dikembalikan.
     */
    public function returnBook($id)
    {
        $borrow = Borrow::findOrFail($id);

        if ($borrow->status === 'Dikembalikan') {
            return redirect()->route('borrows.index')
                ->with('info', 'Buku ini sudah dikembalikan.');
        }

        $borrow->update([
            'status' => 'Dikembalikan',
            'return_date' => Carbon::now(),
        ]);

        // ✅ Ubah status buku menjadi tersedia
        if ($borrow->book && Schema::hasColumn('books', 'is_available')) {
            $borrow->book->update(['is_available' => true]);
        }

        return redirect()->route('borrows.index')
            ->with('success', 'Buku berhasil dikembalikan!');
    }
}
