@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('pakan.index') }}" class="btn btn-sm btn-link text-decoration-none text-muted p-0">
        <i class="bi bi-arrow-left"></i> Kembali ke daftar produk
    </a>
    <h4 class="fw-bold mt-2 mb-1" style="color: #0f172a;">
        {{ isset($pakan) ? 'Edit Produk Pakan' : 'Tambah Produk Pakan Baru' }}
    </h4>
    <p class="text-muted mb-0 small">Masukkan informasi detail produk pakan ternak di bawah ini.</p>
</div>

<div class="row">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ isset($pakan) ? route('pakan.update', $pakan->ID_PAKAN) : route('pakan.store') }}" method="POST">
                    @csrf
                    @if(isset($pakan))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="NAMA_PAKAN" class="form-label fw-bold">Nama Produk Pakan</label>
                        <input type="text" name="NAMA_PAKAN" id="NAMA_PAKAN" class="form-control @error('NAMA_PAKAN') is-invalid @enderror" placeholder="Contoh: Pur Ayam BR-1" value="{{ old('NAMA_PAKAN', $pakan->NAMA_PAKAN ?? '') }}" required>
                        @error('NAMA_PAKAN')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="ID_KATEGORI" class="form-label fw-bold">Kategori</label>
                        <select name="ID_KATEGORI" id="ID_KATEGORI" class="form-select @error('ID_KATEGORI') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $cat)
                                <option value="{{ $cat->ID_KATEGORI }}" {{ (old('ID_KATEGORI', $pakan->ID_KATEGORI ?? '') == $cat->ID_KATEGORI) ? 'selected' : '' }}>
                                    {{ $cat->NAMA_KATEGORI }}
                                </option>
                            @endforeach
                        </select>
                        @error('ID_KATEGORI')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <label for="HARGA" class="form-label fw-bold">Harga Jual (Rupiah)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="HARGA" id="HARGA" class="form-control @error('HARGA') is-invalid @enderror" placeholder="0" min="0" value="{{ old('HARGA', $pakan->HARGA ?? '') }}" required>
                            </div>
                            @error('HARGA')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label for="STOK" class="form-label fw-bold">Stok Gudang</label>
                            <input type="number" name="STOK" id="STOK" class="form-control @error('STOK') is-invalid @enderror" placeholder="0" min="0" value="{{ old('STOK', $pakan->STOK ?? '') }}" required>
                            @error('STOK')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if(isset($pakan))
                                <div class="text-muted small mt-1"><i class="bi bi-info-circle"></i> Update stok memanggil procedure <code>UPDATE_STOK_PAKAN</code></div>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Produk
                        </button>
                        <a href="{{ route('pakan.index') }}" class="btn btn-light" style="border: 1px solid #cbd5e1;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
