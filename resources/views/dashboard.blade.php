@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-primary">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </h1>
        <div class="text-muted">
            <i class="fas fa-calendar me-1"></i>
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card bg-primary text-white shadow rounded-4">
                <div class="card-body">
                    <h6>Total Buku</h6>
                    <h3>{{ number_format($stats['total_books'] ?? 0) }}</h3>
                    <small><i class="fas fa-boxes me-1"></i> {{ number_format($stats['total_quantity'] ?? 0) }} stok</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card bg-success text-white shadow rounded-4">
                <div class="card-body">
                    <h6>Buku Tersedia</h6>
                    <h3>{{ number_format($stats['available_books'] ?? 0) }}</h3>
                    <small><i class="fas fa-check-circle me-1"></i>
                        {{ number_format(($stats['available_books'] ?? 0) / max(1, ($stats['total_books'] ?? 1)) * 100, 1) }}% tersedia
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card bg-warning text-white shadow rounded-4">
                <div class="card-body">
                    <h6>Total Anggota</h6>
                    <h3>{{ number_format($stats['total_members'] ?? 0) }}</h3>
                    <small><i class="fas fa-user-plus me-1"></i> {{ number_format($stats['new_members_this_month'] ?? 0) }} baru bulan ini</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card bg-info text-white shadow rounded-4">
                <div class="card-body">
                    <h6>Peminjaman Aktif</h6>
                    <h3>{{ number_format($stats['active_borrows'] ?? 0) }}</h3>
                    <small><i class="fas fa-exclamation-triangle me-1"></i> {{ number_format($stats['overdue_borrows'] ?? 0) }} overdue</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="row">
        {{-- Recent Activities --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-history me-2"></i>Aktivitas Terbaru</h6>
                    <a href="{{ route('borrows.index') }}" class="btn btn-light btn-sm">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if(isset($recentBorrows) && $recentBorrows->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($recentBorrows as $borrow)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $borrow->member->name ?? 'Anggota Tidak Dikenal' }}</strong><br>
                                        <small>Meminjam <em>"{{ $borrow->book->title ?? 'Buku Tidak Dikenal' }}"</em></small><br>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>{{ $borrow->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <span class="badge bg-{{ $borrow->status == 'returned' ? 'success' : ($borrow->status == 'overdue' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($borrow->status) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-3x mb-2"></i>
                            <p>Belum ada aktivitas peminjaman</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Low Stock Books + Quick Actions --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow border-0 rounded-4 mb-4">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-exclamation-triangle me-2"></i>Stok Buku Menipis
                </div>
                <div class="card-body">
                    @if(isset($lowStockBooks) && $lowStockBooks->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($lowStockBooks as $book)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $book->title }}</strong><br>
                                        <small class="text-muted">Stok: {{ $book->quantity }}</small>
                                    </div>
                                    <span class="badge bg-{{ $book->quantity == 0 ? 'danger' : 'warning' }}">
                                        {{ $book->quantity == 0 ? 'Habis' : 'Menipis' }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                            <p>Semua stok buku aman</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-bolt me-2"></i>Aksi Cepat
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Tambah Buku
                    </a>
                    <a href="{{ route('members.create') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-user-plus me-1"></i> Tambah Anggota
                    </a>
                    <a href="{{ route('borrows.create') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-book me-1"></i> Peminjaman Baru
                    </a>
                    <a href="{{ route('borrows.index') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-list me-1"></i> Lihat Peminjaman
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
