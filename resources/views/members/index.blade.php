@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
<div class="container-fluid">

    <!-- Header Statistik -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-1">Total Anggota</h5>
                    <h2 class="fw-bold text-primary">{{ $totalMembers ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-1">Anggota Aktif</h5>
                    <h2 class="fw-bold text-success">{{ $activeMembers ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-1">Anggota Nonaktif</h5>
                    <h2 class="fw-bold text-danger">{{ $inactiveMembers ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-1">Baru Bergabung</h5>
                    <h2 class="fw-bold text-info">{{ $newMembers ?? 0 }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Tombol Tambah -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <h4 class="fw-bold mb-2"><i class="bi bi-people"></i> Daftar Anggota</h4>
                <a href="{{ route('members.create') }}" class="btn btn-primary rounded-pill">
                    <i class="bi bi-person-plus"></i> Tambah Anggota
                </a>
            </div>

            <!-- Form Pencarian -->
            <form method="GET" action="{{ route('members.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-3" placeholder="Cari nama, email, atau telepon...">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select rounded-3">
                            <option value="">Semua Status</option>
                            <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-primary rounded-pill" type="submit">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data Anggota -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Jenis Kelamin</th>
                        <th>Status</th>
                        <th>Tanggal Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $index => $member)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone }}</td>
                            <td>{{ $member->gender }}</td>
                            <td>
                                <span class="badge {{ $member->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $member->status }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($member->created_at)->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-warning rounded-pill">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill" onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                <i class="bi bi-info-circle"></i> Belum ada anggota terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-3">
                {{ $members->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
