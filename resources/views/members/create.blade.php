@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="card mb-4 shadow-sm border-0 rounded-4">
        <div class="card-header text-white d-flex justify-content-between align-items-center py-3 rounded-top-4"
            style="background: linear-gradient(90deg, #5e72e4, #825ee4);">
            <h3 class="card-title mb-0">
                <i class="bi bi-person-plus"></i> Tambah Anggota Baru
            </h3>
            <a href="{{ route('members.index') }}" class="btn btn-light btn-sm rounded-pill">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Form -->
        <div class="card-body">
            <form action="{{ route('members.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <!-- Nama Lengkap -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3"
                            placeholder="Masukkan nama lengkap" required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control rounded-3"
                            placeholder="Masukkan email aktif" required>
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control rounded-3" placeholder="08xxxxxxxxxx"
                            required>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select rounded-3" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <!-- Alamat -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control rounded-3" rows="3"
                            placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="birth_date" class="form-control rounded-3">
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select rounded-3" required>
                            <option value="">Pilih Status</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <!-- Info -->
                <div class="alert alert-info mt-4 rounded-3">
                    <i class="bi bi-info-circle"></i>
                    Tanggal bergabung akan diisi otomatis dengan tanggal hari ini.
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('members.index') }}" class="btn btn-secondary me-2 rounded-pill">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <i class="bi bi-save"></i> Simpan Anggota
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
