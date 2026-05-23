@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0f172a;">Produk Pakan</h4>
        <p class="text-muted mb-0 small">Kelola data produk pakan, jumlah stok gudang, dan harga jual.</p>
    </div>
    <a href="{{ route('pakan.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle"></i> Tambah Produk Pakan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if($pakan->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                Belum ada data produk pakan. Silakan tambahkan produk baru.
            </div>
        @else
            <div class="table-responsive border-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Nama Produk Pakan</th>
                            <th>Kategori</th>
                            <th>Harga Jual</th>
                            <th class="text-center">Stok Gudang</th>
                            <th class="text-center" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pakan as $item)
                            <tr>
                                <td class="fw-bold text-muted">#{{ $item->ID_PAKAN }}</td>
                                <td>
                                    <div class="fw-semibold" style="color: #0f172a;">{{ $item->NAMA_PAKAN }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded">
                                        {{ $item->kategori->NAMA_KATEGORI ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-emerald">Rp {{ number_format($item->HARGA, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($item->STOK <= 0)
                                        <span class="badge bg-danger bg-opacity-15 text-danger px-2.5 py-1.5 rounded-pill">
                                            Habis (0 Unit)
                                        </span>
                                    @elseif($item->STOK < 50)
                                        <span class="badge bg-warning bg-opacity-15 text-warning px-2.5 py-1.5 rounded-pill">
                                            Kritis ({{ $item->STOK }} Unit)
                                        </span>
                                    @else
                                        <span class="badge bg-success bg-opacity-15 text-success px-2.5 py-1.5 rounded-pill">
                                            {{ $item->STOK }} Unit
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('pakan.edit', $item->ID_PAKAN) }}" class="btn btn-sm btn-outline-primary px-2.5 py-1.5" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit / Stok
                                        </a>
                                        
                                        <form action="{{ route('pakan.destroy', $item->ID_PAKAN) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" class="d-inline">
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
