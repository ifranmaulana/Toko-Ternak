@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-link text-decoration-none text-muted p-0">
        <i class="bi bi-arrow-left"></i> Kembali ke riwayat penjualan
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <!-- Invoice Card -->
        <div class="card border-0 shadow-lg" style="border-radius: 16px;">
            <!-- Decorative Invoice Header -->
            <div class="card-header bg-emerald text-white py-4 px-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="m-0 fw-bold"><i class="bi bi-receipt me-2"></i> NOTA PENJUALAN</h3>
                        <span class="opacity-75 small">Sistem Operasional Toko Ternak</span>
                    </div>
                    <div class="text-end">
                        <h4 class="m-0 fw-bold">#{{ $penjualan->ID_PENJUALAN }}</h4>
                        <span class="opacity-75 small">{{ $penjualan->TANGGAL_TRANS ? $penjualan->TANGGAL_TRANS->format('d M Y H:i') : '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Customer & Invoice Info -->
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <span class="text-muted text-uppercase small d-block mb-1">Informasi Toko:</span>
                        <h5 class="fw-bold m-0" style="color: #0f172a;">Toko Pakan Ternak</h5>
                        <p class="text-muted small mb-0">Jl. Raya Utama Ternak No. 10, Indramayu</p>
                        <p class="text-muted small mb-0"><i class="bi bi-telephone"></i> +62 812-3456-7890</p>
                    </div>

                    <div class="col-12 col-md-6 text-md-end">
                        <span class="text-muted text-uppercase small d-block mb-1">Penerima (Pelanggan Member):</span>
                        <h5 class="fw-bold m-0 text-emerald">{{ $penjualan->pelanggan->NAMA_PELANGGAN ?? 'Pelanggan Umum' }}</h5>
                        @if($penjualan->pelanggan)
                            <p class="text-muted small mb-0"><i class="bi bi-telephone"></i> {{ $penjualan->pelanggan->TELEPON ?? '-' }}</p>
                            <p class="text-muted small mb-0">Member ID: #{{ $penjualan->pelanggan->ID_PELANGGAN }}</p>
                        @else
                            <p class="text-muted small mb-0">Non-Member / Umum</p>
                        @endif
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive mb-4 border" style="border-radius: 10px;">
                    <table class="table align-middle">
                        <thead>
                            <tr class="table-light">
                                <th>Nama Produk Pakan</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualan->detailPenjualan as $detail)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-slate-800">{{ $detail->pakan->NAMA_PAKAN ?? 'Produk Dihapus' }}</div>
                                        <span class="text-muted small" style="font-size: 0.75rem;">ID Produk: #{{ $detail->ID_PAKAN }}</span>
                                    </td>
                                    <td class="text-end">Rp {{ number_format($detail->pakan->HARGA ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $detail->JUMLAH }} Unit</td>
                                    <td class="text-end fw-semibold text-slate-900">Rp {{ number_format($detail->SUBTOTAL, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary Row -->
                <div class="row justify-content-end mb-4">
                    <div class="col-12 col-md-6 col-lg-5">
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                            <span class="text-muted">Total Belanja</span>
                            <span class="fw-semibold text-slate-900">Rp {{ number_format($penjualan->TOTAL_HARGA, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <span class="text-muted">Perolehan Poin Member</span>
                            <span class="badge bg-warning bg-opacity-20 text-warning px-2.5 py-1.5 fw-bold rounded-pill" style="color: #d97706 !important;">
                                <i class="bi bi-star-fill"></i> +{{ $poin }} Poin
                            </span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold m-0" style="color: #0f172a;">Total Bayar</h5>
                            <h4 class="fw-bold text-emerald m-0">Rp {{ number_format($penjualan->TOTAL_HARGA, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Invoice Footer -->
                <div class="text-center py-3 border-top mt-5 text-muted small">
                    <p class="mb-1 fw-semibold"><i class="bi bi-heart-fill text-danger"></i> Terima Kasih Atas Kepercayaan Anda Berbelanja Di Toko Kami!</p>
                    <p class="mb-0">Dokumen ini merupakan bukti transaksi sah Toko Pakan Ternak.</p>
                </div>
            </div>

            <!-- Print Actions -->
            <div class="card-footer bg-light py-3 px-4 d-flex align-items-center justify-content-between">
                <button onclick="window.print();" class="btn btn-outline-primary d-flex align-items-center gap-2">
                    <i class="bi bi-printer"></i> Cetak Nota
                </button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-primary">
                    <i class="bi bi-check2-circle"></i> Selesai
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    @media print {
        .sidebar, .top-navbar, .top-navbar *, .card-footer, .mb-4, .btn-outline-primary {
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
