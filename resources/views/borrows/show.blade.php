<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman - Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                @if(isset($borrow))
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Detail Peminjaman</h4>
                        <a href="{{ route('borrows.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Informasi Peminjam</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Nama Peminjam</th>
                                        <td>{{ $borrow->user->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $borrow->user->email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>ID Peminjam</th>
                                        <td>#{{ $borrow->user_id }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5>Informasi Buku</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Judul Buku</th>
                                        <td>{{ $borrow->book->title ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Pengarang</th>
                                        <td>{{ $borrow->book->author ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>ID Buku</th>
                                        <td>#{{ $borrow->book_id }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <h5>Detail Peminjaman</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="50%">Tanggal Pinjam</th>
                                        <td>{{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Kembali</th>
                                        <td>{{ \Carbon\Carbon::parse($borrow->return_date)->format('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Kembali Aktual</th>
                                        <td>
                                            @if($borrow->actual_return_date)
                                                {{ \Carbon\Carbon::parse($borrow->actual_return_date)->format('d F Y') }}
                                            @else
                                                <span class="text-muted">Belum dikembalikan</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5>Status</h5>
                                @php
                                    $statusInfo = [
                                        'pending' => ['class' => 'bg-warning', 'text' => 'Menunggu Konfirmasi'],
                                        'borrowed' => ['class' => 'bg-primary', 'text' => 'Sedang Dipinjam'],
                                        'returned' => ['class' => 'bg-success', 'text' => 'Telah Dikembalikan'],
                                        'overdue' => ['class' => 'bg-danger', 'text' => 'Terlambat Kembali']
                                    ];
                                    $currentStatus = $statusInfo[$borrow->status] ?? ['class' => 'bg-secondary', 'text' => $borrow->status];
                                @endphp
                                
                                <div class="mb-3">
                                    <span class="badge {{ $currentStatus['class'] }} fs-6">{{ $currentStatus['text'] }}</span>
                                </div>

                                @if($borrow->status == 'borrowed')
                                    @php
                                        $daysLeft = \Carbon\Carbon::parse($borrow->return_date)->diffInDays(now(), false);
                                    @endphp
                                    @if($daysLeft > 0)
                                        <div class="alert alert-warning">
                                            <strong>Peringatan!</strong> Peminjaman terlambat {{ $daysLeft }} hari.
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            Sisa waktu: {{ abs($daysLeft) }} hari
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="btn-group" role="group">
                                <a href="{{ route('borrows.edit', $borrow->id) }}" class="btn btn-warning">Edit Data</a>
                                
                                @if($borrow->status == 'borrowed')
                                <form action="{{ route('borrows.return', $borrow->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Yakin buku sudah dikembalikan?')">Tandai Sudah Dikembalikan</button>
                                </form>
                                @endif
                                
                                <form action="{{ route('borrows.destroy', $borrow->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">Hapus Data</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-danger">
                    <h4>Error</h4>
                    <p>Data peminjaman tidak ditemukan.</p>
                    <a href="{{ route('borrows.index') }}" class="btn btn-secondary">Kembali ke Daftar Peminjaman</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>