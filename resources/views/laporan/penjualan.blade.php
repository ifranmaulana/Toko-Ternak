@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color: #0f172a;">Laporan Penjualan</h4>
    <p class="text-muted mb-0 small">Analisis dan filter transaksi riwayat penjualan pakan ternak.</p>
</div>

<!-- Date Filter Card -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form action="{{ route('laporan.penjualan') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="start_date" class="form-label small text-muted fw-semibold">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            
            <div class="col-12 col-md-4">
                <label for="end_date" class="form-label small text-muted fw-semibold">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>

            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-filter"></i> Saring Data
                </button>
                <a href="{{ route('laporan.penjualan') }}" class="btn btn-light w-50 py-2" style="border: 1px solid #cbd5e1;">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Profit Summary Widget -->
<div class="card border-0 shadow-sm mb-4" style="background-color: var(--primary-light); color: var(--primary-dark);">
    <div class="card-body p-4 d-flex align-items-center justify-content-between">
        <div>
            <h6 class="text-uppercase fw-bold m-0" style="font-size: 0.8rem; letter-spacing: 0.05em;">Total Pendapatan Terhitung</h6>
            <h2 class="fw-bold mt-1 mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
        </div>
        <div class="fs-1"><i class="bi bi-cash-coin text-emerald"></i></div>
    </div>
</div>

<!-- Reports Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if($transaksi->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-calendar-x fs-1 text-muted d-block mb-2"></i>
                Tidak ditemukan transaksi pada rentang tanggal tersebut.
            </div>
        @else
            <div class="table-responsive border-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal Penjualan</th>
                            <th>Nama Member</th>
                            <th>Item & Varian Pakan</th>
                            <th class="text-end">Total Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi as $item)
                            <tr>
                                <td class="fw-bold text-slate-800">#{{ $item->ID_PENJUALAN }}</td>
                                <td class="text-muted small">
                                    {{ $item->TANGGAL_TRANS ? $item->TANGGAL_TRANS->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-slate-900">{{ $item->pelanggan->NAMA_PELANGGAN ?? 'Pelanggan Umum' }}</div>
                                </td>
                                <td>
                                    <ul class="list-unstyled mb-0 small">
                                        @foreach($item->detailPenjualan as $det)
                                            <li><i class="bi bi-caret-right-fill text-muted"></i> {{ $det->pakan->NAMA_PAKAN ?? 'Produk Dihapus' }} ({{ $det->JUMLAH }} Unit)</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="text-end fw-bold text-emerald">Rp {{ number_format($item->TOTAL_HARGA, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
