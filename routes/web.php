<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    BookController,
    MemberController,
    BorrowController,
    ProfileController,
    DashboardController
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Semua route utama aplikasi perpustakaan.
| Root diarahkan ke halaman login.
| Fitur utama dilindungi oleh middleware 'auth'.
*/

// Redirect root ke halaman login
Route::get('/', fn() => redirect()->route('login'));

// Authentication routes (Laravel Breeze / Jetstream)
require __DIR__ . '/auth.php';

// ============================
// AUTHENTICATED ROUTES
// ============================
Route::middleware(['auth'])->group(function () {

    // ============================
    // DASHBOARD
    // ============================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ============================
    // PROFILE
    // ============================
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // ============================
    // BOOK MANAGEMENT
    // ============================
    Route::prefix('books')->name('books.')->controller(BookController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy'); // ✅ Fitur hapus buku

        // Custom routes
        Route::get('/{id}/details', 'getBookDetails')->name('details');
        Route::get('/{id}/availability', 'checkAvailability')->name('availability');

        // Bulk Actions
        Route::post('/bulk-action', 'bulkAction')->name('bulk-action');

        // ⚠️ Harus paling akhir agar tidak bentrok dengan /create dan /edit
        Route::get('/{id}', 'show')->name('show');
    });

    // ============================
    // MEMBER MANAGEMENT
    // ============================
    Route::prefix('members')->name('members.')->controller(MemberController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');

        // Custom
        Route::get('/{id}/details', 'getMemberDetails')->name('details');
        Route::get('/{memberId}/borrow-history', 'borrowHistory')->name('borrow-history');

        // Bulk Actions
        Route::post('/bulk-action', 'bulkAction')->name('bulk-action');

        // ⚠️ Harus terakhir untuk mencegah konflik route dinamis
        Route::get('/{id}', 'show')->name('show');
    });

    // ============================
    // BORROW MANAGEMENT
    // ============================
    Route::prefix('borrows')->name('borrows.')->controller(BorrowController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');

        // Custom actions
        Route::post('/{id}/return', 'returnBook')->name('return');
        Route::post('/{id}/extend', 'extend')->name('extend');
        Route::get('/member/{memberId}/history', 'memberHistory')->name('member-history');
        Route::get('/book/{bookId}/history', 'bookHistory')->name('book-history');
        Route::get('/report/overview', 'report')->name('report');
        Route::get('/report/export', 'export')->name('export');

        // ⚠️ Taruh paling bawah untuk mencegah bentrok
        Route::get('/{id}', 'show')->name('show');
    });
});

// ============================
// API ROUTES (AJAX)
// ============================
Route::middleware(['auth'])->prefix('api')->name('api.')->group(function () {
    // Books
    Route::get('/books/{id}/details', [BookController::class, 'getBookDetails'])->name('books.details');
    Route::get('/books/{id}/availability', [BookController::class, 'checkAvailability'])->name('books.availability');

    // Members
    Route::get('/members/{id}/details', [MemberController::class, 'getMemberDetails'])->name('members.details');

    // Dashboard
    Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics'])->name('dashboard.statistics');
    Route::get('/dashboard/activities', [DashboardController::class, 'getRecentActivities'])->name('dashboard.activities');

    // Borrows
    Route::get('/borrows/overdue-count', [BorrowController::class, 'getOverdueCount'])->name('borrows.overdue-count');
});

// ============================
// FALLBACK ROUTE
// ============================
Route::fallback(fn() => response()->view('errors.404', [], 404));
