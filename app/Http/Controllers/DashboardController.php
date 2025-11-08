<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama
     */
    public function index()
    {
        try {
            // Statistik utama
            $totalBooks = Book::count();
            $totalMembers = Member::count();
            $totalQuantity = Book::sum('quantity');

            // Buku tersedia (stok > jumlah dipinjam)
            $availableBooks = Book::withCount(['borrows as borrowed_count' => function ($query) {
                $query->whereIn('status', ['borrowed', 'overdue']);
            }])->get()->filter(function ($book) {
                return $book->quantity > $book->borrowed_count;
            })->count();

            // Jumlah peminjaman aktif & overdue
            $activeBorrows = Borrow::whereIn('status', ['borrowed', 'overdue'])->count();
            $overdueBorrows = Borrow::where('status', 'overdue')->count();

            // Peminjaman dan anggota bulan ini
            $currentMonthBorrows = Borrow::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count();

            $newMembersThisMonth = Member::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count();

            // Aktivitas terbaru (pastikan relasi member dan book ada)
            $recentBorrows = Borrow::with(['member', 'book'])
                ->latest()
                ->take(5)
                ->get();

            // Buku stok menipis
            $lowStockBooks = Book::where('quantity', '<', 5)
                ->orderBy('quantity', 'asc')
                ->take(5)
                ->get();

            // Statistik dikirim ke view
            $stats = [
                'total_books' => $totalBooks,
                'total_members' => $totalMembers,
                'total_quantity' => $totalQuantity,
                'available_books' => $availableBooks,
                'active_borrows' => $activeBorrows,
                'overdue_borrows' => $overdueBorrows,
                'current_month_borrows' => $currentMonthBorrows,
                'new_members_this_month' => $newMembersThisMonth,
            ];

            return view('dashboard', compact('stats', 'recentBorrows', 'lowStockBooks'));
        } catch (\Throwable $e) {
            Log::error('Dashboard error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $stats = [
                'total_books' => 0,
                'total_members' => 0,
                'total_quantity' => 0,
                'available_books' => 0,
                'active_borrows' => 0,
                'overdue_borrows' => 0,
                'current_month_borrows' => 0,
                'new_members_this_month' => 0,
            ];

            return view('dashboard', [
                'stats' => $stats,
                'recentBorrows' => collect(),
                'lowStockBooks' => collect(),
                'error' => 'Terjadi kesalahan saat memuat dashboard.'
            ]);
        }
    }

    /**
     * API Statistik singkat
     */
    public function getStatistics()
    {
        try {
            $totalBooks = Book::count();
            $totalMembers = Member::count();
            $totalQuantity = Book::sum('quantity');

            $availableBooks = Book::withCount(['borrows as borrowed_count' => function ($query) {
                $query->whereIn('status', ['borrowed', 'overdue']);
            }])->get()->filter(function ($book) {
                return $book->quantity > $book->borrowed_count;
            })->count();

            $activeBorrows = Borrow::whereIn('status', ['borrowed', 'overdue'])->count();
            $overdueBorrows = Borrow::where('status', 'overdue')->count();

            $statistics = [
                'total_books' => $totalBooks,
                'total_members' => $totalMembers,
                'total_quantity' => $totalQuantity,
                'available_books' => $availableBooks,
                'active_borrows' => $activeBorrows,
                'overdue_borrows' => $overdueBorrows,
            ];

            return response()->json(['success' => true, 'data' => $statistics]);
        } catch (\Throwable $e) {
            Log::error('Get statistics error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data statistik'
            ], 500);
        }
    }

    /**
     * API Aktivitas terbaru
     */
    public function getRecentActivities()
    {
        try {
            $activities = Borrow::with(['member', 'book'])
                ->latest()
                ->take(10)
                ->get()
                ->map(function ($borrow) {
                    return [
                        'id' => $borrow->id,
                        'member_name' => $borrow->member->name ?? 'Tidak diketahui',
                        'book_title' => $borrow->book->title ?? 'Tidak diketahui',
                        'status' => $borrow->status,
                        'created_at' => $borrow->created_at->format('d/m/Y H:i'),
                        'type' => 'peminjaman',
                    ];
                });

            return response()->json(['success' => true, 'data' => $activities]);
        } catch (\Throwable $e) {
            Log::error('Get activities error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data aktivitas'
            ], 500);
        }
    }

    /**
     * Statistik bulanan untuk grafik
     */
    public function getMonthlyStatistics()
    {
        try {
            $monthlyBorrows = Borrow::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
                ->whereYear('created_at', now()->year)
                ->groupBy('month')
                ->orderBy('month', 'asc')
                ->get();

            $monthlyMembers = Member::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
                ->whereYear('created_at', now()->year)
                ->groupBy('month')
                ->orderBy('month', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'borrows' => $monthlyBorrows,
                    'members' => $monthlyMembers,
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Get monthly statistics error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data statistik bulanan',
            ], 500);
        }
    }
}
