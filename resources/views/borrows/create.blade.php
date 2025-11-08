@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<div class="container-fluid">

    {{-- ✅ Pesan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error!</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ✅ Pesan error umum --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Peminjaman</h5>
            <a href="{{ route('borrows.index') }}" class="btn btn-light btn-sm">Kembali</a>
        </div>

        <div class="card-body">
            <form action="{{ route('borrows.store') }}" method="POST">
                @csrf

                {{-- 🔹 Pilih Anggota --}}
                <div class="mb-3">
                    <label for="member_id" class="form-label">Anggota</label>
                    <select name="member_id" id="member_id" class="form-select" required>
                        <option value="">-- Pilih anggota --</option>
                        @forelse($members as $member)
                            <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->name }} 
                                @if(!empty($member->email)) - {{ $member->email }} @endif
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada data anggota tersedia</option>
                        @endforelse
                    </select>
                </div>

                {{-- 🔹 Pilih Buku --}}
                <div class="mb-3">
                    <label for="book_id" class="form-label">Buku</label>
                    <select name="book_id" id="book_id" class="form-select" required>
                        <option value="">-- Pilih buku --</option>
                        @forelse($books as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->title }}
                                @if(!empty($book->author)) - {{ $book->author }} @endif
                            </option>
                        @empty
                            <option value="" disabled>Tidak ada data buku tersedia</option>
                        @endforelse
                    </select>
                </div>

                {{-- 🔹 Tanggal Pinjam & Jatuh Tempo --}}
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label for="borrow_date" class="form-label">Tanggal Pinjam</label>
                        <input 
                            type="date" 
                            name="borrow_date" 
                            id="borrow_date"
                            class="form-control" 
                            value="{{ old('borrow_date', date('Y-m-d')) }}" 
                            required>
                    </div>

                    <div class="col-md-6">
                        <label for="due_date" class="form-label">Tanggal Jatuh Tempo (Due Date)</label>
                        <input 
                            type="date" 
                            name="due_date" 
                            id="due_date"
                            class="form-control" 
                            value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" 
                            required>
                            {{-- Default: 14 hari setelah tanggal pinjam --}}
                    </div>
                </div>

                {{-- 🔹 (Opsional) Tanggal Kembali --}}
                <div class="mb-3">
                    <label for="return_date" class="form-label">Tanggal Kembali (Opsional)</label>
                    <input 
                        type="date" 
                        name="return_date" 
                        id="return_date"
                        class="form-control" 
                        value="{{ old('return_date') }}">
                </div>

                {{-- 🔹 Tombol Simpan --}}
                <div class="d-flex justify-content-end">
                    <a href="{{ route('borrows.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-success">Simpan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
