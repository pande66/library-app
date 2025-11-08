@extends('layouts.app')

@section('title', 'Data Peminjaman Buku')

@section('content')
<div class="container-fluid">

    {{-- 🔔 Alert: pesan sukses/error/info --}}
    @foreach (['success' => 'check-circle', 'error' => 'exclamation-triangle', 'info' => 'info-circle'] as $type => $icon)
        @if(session($type))
            <div class="alert alert-{{ $type == 'error' ? 'danger' : $type }} alert-dismissible fade show" role="alert">
                <i class="bi bi-{{ $icon }}"></i> {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h3 class="card-title mb-0">
                <i class="bi bi-journal-bookmark"></i> Data Peminjaman Buku
            </h3>
            <a href="{{ route('borrows.create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Peminjaman
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Pengembalian</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($borrows as $borrow)
                            <tr>
                                {{-- No urut --}}
                                <td class="text-center">{{ $loop->iteration }}</td>

                                {{-- Nama Anggota --}}
                                <td>{{ $borrow->member->name ?? '-' }}</td>

                                {{-- Judul Buku --}}
                                <td>{{ $borrow->book->title ?? '-' }}</td>

                                {{-- Tanggal Pinjam --}}
                                <td>
                                    {{ $borrow->borrow_date ? \Carbon\Carbon::parse($borrow->borrow_date)->translatedFormat('d M Y') : '-' }}
                                </td>

                                {{-- Jatuh Tempo --}}
                                <td>
                                    {{ $borrow->due_date ? \Carbon\Carbon::parse($borrow->due_date)->translatedFormat('d M Y') : '-' }}
                                </td>

                                {{-- Tanggal Pengembalian --}}
                                <td>
                                    @if($borrow->return_date)
                                        {{ \Carbon\Carbon::parse($borrow->return_date)->translatedFormat('d M Y') }}
                                    @else
                                        <span class="text-muted">Belum dikembalikan</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="text-center">
                                    @switch($borrow->status)
                                        @case('Dikembalikan')
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Dikembalikan
                                            </span>
                                            @break
                                        @case('Dipinjam')
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-hourglass-split"></i> Dipinjam
                                            </span>
                                            @break
                                        @case('Terlambat')
                                            <span class="badge bg-danger">
                                                <i class="bi bi-exclamation-octagon"></i> Terlambat
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ ucfirst($borrow->status) }}</span>
                                    @endswitch
                                </td>

                                {{-- Tombol Aksi --}}
                                <td class="text-center">

                                    {{-- Edit --}}
                                    <a href="{{ route('borrows.edit', $borrow->id) }}" 
                                       class="btn btn-sm btn-outline-primary me-1" title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('borrows.destroy', $borrow->id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    {{-- Kembalikan Buku --}}
                                    @if($borrow->status === 'Dipinjam')
                                        <form action="{{ route('borrows.return', $borrow->id) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Tandai buku ini sudah dikembalikan?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Kembalikan Buku">
                                                <i class="bi bi-arrow-return-left"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">
                                    <i class="bi bi-inbox"></i> Belum ada data peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $borrows->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
