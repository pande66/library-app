@extends('layouts.app')

@section('title', 'Koleksi Buku')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Koleksi Buku</li>
@endsection

@section('header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2 mb-1 text-gradient">
                <i class="bi bi-book me-2"></i>Koleksi Buku
            </h1>
            <p class="text-muted mb-0">Kelola dan jelajahi seluruh koleksi buku perpustakaan</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('books.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Tambah Buku
            </a>
            <button class="btn btn-outline-primary" id="exportBtn">
                <i class="bi bi-download me-1"></i>Ekspor
            </button>
        </div>
    </div>
@endsection

@section('content')

    {{-- Pesan Sukses / Error --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @elseif (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title text-primary mb-1">{{ $totalBooks ?? 0 }}</h3>
                            <p class="card-text text-muted mb-0">Total Buku</p>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-book text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-success">
                            <i class="bi bi-arrow-up-short"></i> {{ $totalQuantity ?? 0 }} total eksemplar
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buku Tersedia -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title text-success mb-1">{{ $availableBooks ?? 0 }}</h3>
                            <p class="card-text text-muted mb-0">Buku Tersedia</p>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-check-circle text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buku Dipinjam -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title text-warning mb-1">{{ $borrowedBooks ?? 0 }}</h3>
                            <p class="card-text text-muted mb-0">Sedang Dipinjam</p>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-bookmark-check text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Penulis -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title text-info mb-1">{{ $totalAuthors ?? 0 }}</h3>
                            <p class="card-text text-muted mb-0">Total Penulis</p>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-pen text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Buku -->
    @if($books->count() > 0)
        <div class="row" id="booksGrid">
            @foreach($books as $book)
                @php
                    $borrowed_count = $book->borrowed_count ?? 0;
                    $available_count = $book->quantity - $borrowed_count;
                    $is_available = $available_count > 0;
                @endphp
                <div class="col-xxl-3 col-xl-4 col-lg-4 col-md-6 mb-4">
                    <div class="card book-card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            @if($book->cover_image)
                                <img src="{{ Storage::url($book->cover_image) }}" 
                                     class="card-img-top book-cover" 
                                     alt="{{ $book->title }}"
                                     style="height: 250px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <div class="text-center text-muted">
                                        <i class="bi bi-book display-4"></i>
                                        <p class="mt-2 small">No Cover</p>
                                    </div>
                                </div>
                            @endif

                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge {{ $is_available ? 'bg-success' : 'bg-danger' }}">
                                    <i class="bi {{ $is_available ? 'bi-check-circle' : 'bi-x-circle' }}"></i>
                                    {{ $is_available ? 'Tersedia' : 'Habis' }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-dark mb-2 line-clamp-2" style="min-height: 3rem;">
                                {{ $book->title }}
                            </h6>
                            <p class="card-text text-muted small mb-1">
                                <i class="bi bi-person me-1"></i>{{ $book->author }}
                            </p>
                            @if($book->publisher)
                                <p class="card-text text-muted small mb-1">
                                    <i class="bi bi-building me-1"></i>{{ $book->publisher }}
                                </p>
                            @endif
                            @if($book->publication_year)
                                <p class="card-text text-muted small mb-3">
                                    <i class="bi bi-calendar me-1"></i>Terbit {{ $book->publication_year }}
                                </p>
                            @endif

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-stack me-1"></i>Stok: {{ $book->quantity }}
                                    </span>
                                    <span class="badge bg-primary">
                                        <i class="bi bi-check-circle me-1"></i>Tersedia: {{ $available_count }}
                                    </span>
                                </div>

                                <div class="btn-group w-100">
                                    <a href="{{ route('books.show', $book->id) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('books.edit', $book->id) }}" 
                                       class="btn btn-outline-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($is_available)
                                        <a href="{{ route('borrows.create') }}?book_id={{ $book->id }}" 
                                           class="btn btn-outline-success btn-sm">
                                            <i class="bi bi-bookmark-plus"></i>
                                        </a>
                                    @endif
                                    <form action="{{ route('books.destroy', $book->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $books->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="bi bi-book display-4 text-muted"></i>
                <h5 class="mt-3">Belum ada buku</h5>
                <p class="text-muted">Tambahkan buku pertama Anda sekarang!</p>
                <a href="{{ route('books.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Buku
                </a>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
});
</script>

<style>
.book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
