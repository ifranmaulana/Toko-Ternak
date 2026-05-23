@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-link text-decoration-none text-muted p-0">
        <i class="bi bi-arrow-left"></i> Kembali ke daftar pelanggan
    </a>
    <h4 class="fw-bold mt-2 mb-1" style="color: #0f172a;">
        {{ isset($pelanggan) ? 'Edit Data Pelanggan' : 'Daftarkan Pelanggan Baru' }}
    </h4>
    <p class="text-muted mb-0 small">Masukkan nama dan telepon pelanggan untuk program loyalitas member.</p>
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ isset($pelanggan) ? route('pelanggan.update', $pelanggan->ID_PELANGGAN) : route('pelanggan.store') }}" method="POST">
                    @csrf
                    @if(isset($pelanggan))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="NAMA_PELANGGAN" class="form-label fw-bold">Nama Pelanggan</label>
                        <input type="text" name="NAMA_PELANGGAN" id="NAMA_PELANGGAN" class="form-control @error('NAMA_PELANGGAN') is-invalid @enderror" placeholder="Contoh: Haji Udin" value="{{ old('NAMA_PELANGGAN', $pelanggan->NAMA_PELANGGAN ?? '') }}" required>
                        @error('NAMA_PELANGGAN')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="TELEPON" class="form-label fw-bold">Nomor Telepon</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="TELEPON" id="TELEPON" class="form-control @error('TELEPON') is-invalid @enderror" placeholder="Contoh: 081234567890" value="{{ old('TELEPON', $pelanggan->TELEPON ?? '') }}">
                        </div>
                        @error('TELEPON')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Pelanggan
                        </button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-light" style="border: 1px solid #cbd5e1;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
