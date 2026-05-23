@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0f172a;">Laporan Stok Pakan</h4>
        <p class="text-muted mb-0 small">Kondisi ketersediaan barang real-time di dalam gudang toko.</p>
    </div>
    <button onclick="window.print();" class="btn btn-outline-primary d-flex align-items-center gap-2">
        <i class="bi bi-printer"></i> Cetak Laporan
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if($pakan->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                Tidak ditemukan data produk pakan.
            </div>
        @else
            <div class="table-responsive border-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 100px;">ID Pakan</th>
                            <th>Nama Pakan</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-center" style="width: 250px;">Status Ketersediaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pakan as $item)
                            <tr>
                                <td class="fw-bold text-muted">#{{ $item->ID_PAKAN }}</td>
                                <td class="fw-semibold" style="color: #0f172a;">{{ $item->NAMA_PAKAN }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded">
                                        {{ $item->kategori->NAMA_KATEGORI ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="text-end fw-semibold text-slate-800">Rp {{ number_format($item->HARGA, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($item->STOK <= 0)
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <span class="badge bg-danger bg-opacity-15 text-danger px-2.5 py-1.5 rounded-pill w-75">
                                                Habis Total
                                            </span>
                                        </div>
                                    @elseif($item->STOK < 50)
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <span class="badge bg-warning bg-opacity-15 text-warning px-2.5 py-1.5 rounded-pill w-75">
                                                Tipis ({{ $item->STOK }} Unit)
                                            </span>
                                        </div>
                                    @else
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <span class="badge bg-success bg-opacity-15 text-success px-2.5 py-1.5 rounded-pill w-75">
                                                Aman ({{ $item->STOK }} Unit)
                                            </span>
                                        </div>
                                    @endif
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

@section('styles')
<style>
    @media print {
        .sidebar, .top-navbar, .top-navbar *, .btn-outline-primary, .mb-4 {
            display: none !important;
        }
        .main-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
        }
        .content-area {
            padding: 0 !important;
        }
        .card {
            border: 0 !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection
