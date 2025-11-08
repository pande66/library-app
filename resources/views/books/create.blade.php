@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="container mt-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('books.index') }}" class="text-decoration-none">
                    <i class="fas fa-book"></i> Daftar Buku
                </a>
            </li>
            <li class="breadcrumb-item active">
                <i class="fas fa-plus"></i> Tambah Buku
            </li>
        </ol>
    </nav>

    <div class="form-container mx-auto" style="max-width: 800px;">
        <div class="card shadow-lg">
            <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Tambah Buku Baru</h4>
            </div>

            <div class="card-body p-4">
                {{-- Alert Messages --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-circle me-2"></i> Terdapat kesalahan dalam form:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Tambah Buku --}}
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" id="bookForm">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-label">Judul Buku</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}" placeholder="Masukkan judul buku" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label required-label">Penulis</label>
                            <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                                   value="{{ old('author') }}" placeholder="Masukkan nama penulis" required>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required-label">ISBN</label>
                            <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                                   value="{{ old('isbn') }}" placeholder="Masukkan ISBN unik" required>
                            @error('isbn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label required-label">Jumlah Stok</label>
                            <input type="number" name="quantity" min="1" max="1000"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', 1) }}" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Penerbit</label>
                            <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
                                   value="{{ old('publisher') }}" placeholder="Masukkan nama penerbit">
                            @error('publisher')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" name="publication_year"
                                   class="form-control @error('publication_year') is-invalid @enderror"
                                   value="{{ old('publication_year') }}" min="1000" max="{{ date('Y') + 1 }}">
                            @error('publication_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Buku</label>
                        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Deskripsi singkat buku">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Upload Gambar --}}
                    <div class="mb-4">
                        <label class="form-label">Sampul Buku</label>
                        <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror"
                               accept="image/*" id="cover_image">
                        @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div id="imagePreview" class="mt-3 text-center" style="display: none;">
                            <p class="text-muted mb-2">Preview Gambar:</p>
                            <img id="preview" src="#" alt="Preview" class="img-thumbnail shadow" style="max-height: 200px;">
                        </div>
                    </div>

                    {{-- Loading Indicator --}}
                    <div id="loading" class="alert alert-info loading text-center" style="display:none;">
                        <div class="spinner-border me-2" role="status"></div> Menyimpan data buku...
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3">
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-1"></i> Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Quick Tips --}}
        <div class="card mt-4 border-warning">
            <div class="card-header bg-warning text-dark">
                <i class="fas fa-lightbulb me-1"></i> Tips Cepat
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li><strong>Wajib:</strong> Judul Buku, Penulis, ISBN, Jumlah Stok</li>
                    <li><strong>Opsional:</strong> Penerbit, Tahun Terbit, Deskripsi, Sampul Buku</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview Gambar
    document.getElementById('cover_image').addEventListener('change', function (e) {
        const preview = document.getElementById('preview');
        const container = document.getElementById('imagePreview');
        const file = e.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = event => {
                preview.src = event.target.result;
                container.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            container.style.display = 'none';
        }
    });

    // Loading indicator saat submit
    document.getElementById('bookForm').addEventListener('submit', function() {
        document.getElementById('loading').style.display = 'block';
        document.getElementById('submitBtn').disabled = true;
    });
</script>
@endpush
