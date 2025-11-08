@extends('layouts.app')

@section('title', 'Edit Peminjaman Buku')

@section('content')
<div class="container">
    <h3>Edit Peminjaman</h3>
    <form action="{{ route('borrows.update', $borrow->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Anggota</label>
            <select name="member_id" class="form-control">
                @foreach($members as $member)
                    <option value="{{ $member->id }}" {{ $borrow->member_id == $member->id ? 'selected' : '' }}>
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Buku</label>
            <select name="book_id" class="form-control">
                @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ $borrow->book_id == $book->id ? 'selected' : '' }}>
                        {{ $book->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="borrow_date" class="form-control" value="{{ $borrow->borrow_date->format('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Jatuh Tempo</label>
            <input type="date" name="due_date" class="form-control" value="{{ $borrow->due_date->format('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Dipinjam" {{ $borrow->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="Dikembalikan" {{ $borrow->status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('borrows.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
