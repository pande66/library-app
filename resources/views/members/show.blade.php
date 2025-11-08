@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-person"></i> Detail Anggota</h4>
        <a href="{{ route('members.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Lengkap</th>
                        <td>{{ $member->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $member->email }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $member->phone }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $member->address }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Bergabung</th>
                        <td>{{ date('d F Y', strtotime($member->join_date)) }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-success">Aktif</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('Hapus anggota {{ $member->name }}?')">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection