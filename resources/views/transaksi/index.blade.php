@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0f172a;">Transaksi Penjualan</h4>
        <p class="text-muted mb-0 small">Daftar pencatatan riwayat transaksi penjualan pakan ternak.</p>
    </div>
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-cart-plus"></i> Input Transaksi Baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if($transaksi->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-cart-x fs-1 text-muted d-block mb-2"></i>
                Belum ada transaksi penjualan yang dicatat.
            </div>
        @else
            <div class="table-responsive border-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal & Waktu</th>
                            <th>Pelanggan Member</th>
                            <th>Total Belanja</th>
                            <th class="text-center">Item Dibeli</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi as $item)
                            <tr>
                                <td class="fw-bold text-slate-800">#{{ $item->ID_PENJUALAN }}</td>
                                <td class="text-muted small">
                                    <i class="bi bi-clock me-1"></i> {{ $item->TANGGAL_TRANS ? $item->TANGGAL_TRANS->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-slate-900">{{ $item->pelanggan->NAMA_PELANGGAN ?? 'Umum' }}</div>
                                    @if($item->pelanggan)
                                        <span class="text-muted small" style="font-size: 0.75rem;">Member ID: #{{ $item->pelanggan->ID_PELANGGAN }}</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-emerald">Rp {{ number_format($item->TOTAL_HARGA, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $item->detailPenjualan->count() }} Variasi
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('transaksi.show', $item->ID_PENJUALAN) }}" class="btn btn-sm btn-outline-primary px-3 py-1.5">
                                        <i class="bi bi-eye"></i> Detail Nota
                                    </a>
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
