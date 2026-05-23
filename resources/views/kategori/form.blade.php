@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-link text-decoration-none text-muted p-0">
        <i class="bi bi-arrow-left"></i> Kembali ke daftar kategori
    </a>
    <h4 class="fw-bold mt-2 mb-1" style="color: #0f172a;">
        {{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
    </h4>
    <p class="text-muted mb-0 small">Masukkan nama kategori pakan dengan tepat.</p>
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ isset($kategori) ? route('kategori.update', $kategori->ID_KATEGORI) : route('kategori.store') }}" method="POST">
                    @csrf
                    @if(isset($kategori))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label for="NAMA_KATEGORI" class="form-label fw-bold">Nama Kategori</label>
                        <input type="text" name="NAMA_KATEGORI" id="NAMA_KATEGORI" class="form-control @error('NAMA_KATEGORI') is-invalid @enderror" placeholder="Contoh: Pakan Unggas" value="{{ old('NAMA_KATEGORI', $kategori->NAMA_KATEGORI ?? '') }}" required>
                        @error('NAMA_KATEGORI')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Data
                        </button>
                        <a href="{{ route('kategori.index') }}" class="btn btn-light" style="border: 1px solid #cbd5e1;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
