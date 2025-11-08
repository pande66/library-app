<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} - Detail Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Daftar Buku</a></li>
                <li class="breadcrumb-item active">Detail Buku</li>
            </ol>
        </nav>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Detail Buku</h4>
                        <div class="btn-group">
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <h2 class="text-primary">{{ $book->title }}</h2>
                        <p class="text-muted fs-5">oleh <strong>{{ $book->author }}</strong></p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">ISBN</th>
                                        <td>{{ $book->isbn ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penerbit</th>
                                        <td>{{ $book->publisher ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tahun Terbit</th>
                                        <td>{{ $book->publication_year ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="50%">Stok Total</th>
                                        <td><strong>{{ $book->quantity }}</strong> buku</td>
                                    </tr>
                                    <tr>
                                        <th>Sedang Dipinjam</th>
                                        <td><span class="text-warning"><strong>{{ $book->borrowed_count ?? 0 }}</strong> buku</span></td>
                                    </tr>
                                    <tr>
                                        <th>Tersedia</th>
                                        <td>
                                            <span class="{{ $is_available ? 'text-success' : 'text-danger' }}">
                                                <strong>{{ $available_count }}</strong> buku
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if($is_available)
                                                <span class="badge bg-success fs-6">
                                                    <i class="fas fa-check-circle"></i> Tersedia
                                                </span>
                                            @else
                                                <span class="badge bg-danger fs-6">
                                                    <i class="fas fa-times-circle"></i> Tidak Tersedia
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if($book->description)
                        <div class="mt-4">
                            <h5>Deskripsi Buku</h5>
                            <div class="card">
                                <div class="card-body">
                                    <p class="mb-0">{{ $book->description }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($book->cover_image)
                        <div class="mt-4">
                            <h5>Sampul Buku</h5>
                            <img src="{{ Storage::url($book->cover_image) }}" 
                                 alt="{{ $book->title }}" 
                                 class="img-fluid rounded" 
                                 style="max-height: 300px;">
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Peminjaman</h5>
                    </div>
                    <div class="card-body">
                        @if($is_available)
                            <div class="alert alert-success">
                                <h6><i class="fas fa-check-circle"></i> Buku Tersedia</h6>
                                <p class="mb-2">Buku ini dapat dipinjam.</p>
                                <strong>{{ $available_count }}</strong> buku tersedia dari total {{ $book->quantity }}
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="{{ route('borrows.create') }}?book_id={{ $book->id }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-book"></i> Pinjam Buku Ini
                                </a>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle"></i> Buku Tidak Tersedia</h6>
                                <p class="mb-0">Semua buku sedang dipinjam.</p>
                            </div>
                        @endif

                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> 
                                Terakhir diupdate: {{ $book->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>

                @if(isset($recent_borrows) && $recent_borrows->count() > 0)
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-history"></i> Riwayat Peminjaman Terbaru</h6>
                    </div>
                    <div class="card-body">
                        @foreach($recent_borrows as $borrow)
                        <div class="border-bottom pb-2 mb-2">
                            <small class="text-muted">
                                {{ $borrow->created_at->format('d/m/Y') }}
                            </small>
                            <br>
                            <span class="badge bg-{{ $borrow->status == 'returned' ? 'success' : 'warning' }}">
                                {{ $borrow->status }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>