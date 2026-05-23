@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0f172a;">Pelanggan Toko</h4>
        <p class="text-muted mb-0 small">Daftar pelanggan terdaftar / member toko pakan ternak.</p>
    </div>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-person-plus"></i> Tambah Pelanggan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if($pelanggan->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-people fs-1 text-muted d-block mb-2"></i>
                Belum ada data pelanggan. Silakan daftarkan pelanggan baru.
            </div>
        @else
            <div class="table-responsive border-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 100px;">ID Pelanggan</th>
                            <th>Nama Lengkap</th>
                            <th>No. Telepon</th>
                            <th class="text-center" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelanggan as $item)
                            <tr>
                                <td class="fw-bold text-muted">#{{ $item->ID_PELANGGAN }}</td>
                                <td class="fw-semibold" style="color: #0f172a;">{{ $item->NAMA_PELANGGAN }}</td>
                                <td>
                                    <span class="text-muted"><i class="bi bi-telephone me-1"></i> {{ $item->TELEPON ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('pelanggan.edit', $item->ID_PELANGGAN) }}" class="btn btn-sm btn-outline-primary px-2.5 py-1.5" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('pelanggan.destroy', $item->ID_PELANGGAN) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2.5 py-1.5" title="Hapus">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
