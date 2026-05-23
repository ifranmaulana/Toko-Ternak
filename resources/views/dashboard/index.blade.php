@extends('layouts.app')

@section('content')
<div class="row g-4 mb-4">
    <!-- Total Stok Card -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <span class="opacity-75 text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Total Stok Pakan</span>
                    <h2 class="display-6 fw-bold mt-1 mb-0">{{ number_format($totalStok, 0, ',', '.') }}</h2>
                    <span class="badge bg-white bg-opacity-25 mt-2" style="font-size: 0.75rem;">
                        <i class="bi bi-funnel-fill me-1"></i> HITUNG_TOTAL_STOK()
                    </span>
                </div>
                <div class="rounded-circle bg-white bg-opacity-20 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="bi bi-box-seam-fill fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Kategori Card -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <span class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Kategori Pakan</span>
                    <h2 class="display-6 fw-bold mt-1 mb-0" style="color: #0f172a;">{{ $countKategori }}</h2>
                    <span class="text-muted small mt-2 d-inline-block">Master data kategori</span>
                </div>
                <div class="rounded-circle bg-emerald bg-opacity-10 text-emerald d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="bi bi-tags-fill fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Produk Card -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <span class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Varian Pakan</span>
                    <h2 class="display-6 fw-bold mt-1 mb-0" style="color: #0f172a;">{{ $countPakan }}</h2>
                    <span class="text-muted small mt-2 d-inline-block">Produk pakan ternak</span>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                    <i class="bi bi-egg-fried fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Pelanggan Card -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <span class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05em;">Pelanggan Toko</span>
                    <h2 class="display-6 fw-bold mt-1 mb-0" style="color: #0f172a;">{{ $countPelanggan }}</h2>
                    <span class="text-muted small mt-2 d-inline-block">Pelanggan terdaftar</span>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <i class="bi bi-people-fill fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Main Welcome and Low Stock warning -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1" style="color: #0f172a;">Selamat Datang, {{ session('user_name') }}!</h4>
                <p class="text-muted mb-0">Anda masuk sebagai <strong class="text-emerald">{{ session('user_role') }}</strong>. Gunakan sidebar sebelah kiri untuk menavigasi menu operasional toko pakan ternak.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h5 class="m-0 fw-bold text-danger d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i> Peringatan Stok Tipis
                </h5>
                <span class="badge bg-danger rounded-pill">{{ $lowStockProducts->count() }} Pakan</span>
            </div>
            <div class="card-body p-0">
                @if($lowStockProducts->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-check-circle-fill fs-1 text-success d-block mb-2"></i>
                        Semua stok produk pakan dalam kondisi aman.
                    </div>
                @else
                    <div class="table-responsive border-0 rounded-0">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Nama Pakan</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Sisa Stok</th>
                                    <th>Harga</th>
                                    @if(session('user_role') === 'ADMIN')
                                        <th class="text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockProducts as $product)
                                    <tr>
                                        <td class="fw-semibold">{{ $product->NAMA_PAKAN }}</td>
                                        <td>{{ $product->kategori->NAMA_KATEGORI ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-danger bg-opacity-15 text-danger px-2.5 py-1.5 rounded-pill">
                                                {{ $product->STOK }} Unit
                                            </span>
                                        </td>
                                        <td>Rp {{ number_format($product->HARGA, 0, ',', '.') }}</td>
                                        @if(session('user_role') === 'ADMIN')
                                            <td class="text-center">
                                                <a href="{{ route('pakan.edit', $product->ID_PAKAN) }}" class="btn btn-sm btn-outline-primary py-1 px-2.5">
                                                    <i class="bi bi-pencil-square me-1"></i> Update Stok
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Links Sidebar -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold" style="color: #0f172a;">Menu Cepat</h5>
            </div>
            <div class="card-body p-4 d-flex flex-column gap-3">
                <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-lg py-3 text-start d-flex align-items-center justify-content-between border-0 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <div>
                        <div class="fw-bold" style="font-size: 1.05rem;">Input Penjualan</div>
                        <div class="small opacity-75 fw-normal" style="font-size: 0.8rem;">Buat transaksi baru</div>
                    </div>
                    <i class="bi bi-cart-plus-fill fs-2"></i>
                </a>

                @if(session('user_role') === 'ADMIN')
                    <a href="{{ route('pakan.create') }}" class="btn btn-outline-secondary btn-lg py-3 text-start d-flex align-items-center justify-content-between border-1 shadow-sm bg-white" style="color: #475569; border-color: #cbd5e1;">
                        <div>
                            <div class="fw-bold" style="font-size: 1.05rem; color: #1e293b;">Tambah Produk Pakan</div>
                            <div class="small text-muted fw-normal" style="font-size: 0.8rem;">Input data pakan baru</div>
                        </div>
                        <i class="bi bi-plus-circle-fill text-muted fs-2"></i>
                    </a>

                    <a href="{{ route('pelanggan.create') }}" class="btn btn-outline-secondary btn-lg py-3 text-start d-flex align-items-center justify-content-between border-1 shadow-sm bg-white" style="color: #475569; border-color: #cbd5e1;">
                        <div>
                            <div class="fw-bold" style="font-size: 1.05rem; color: #1e293b;">Tambah Pelanggan</div>
                            <div class="small text-muted fw-normal" style="font-size: 0.8rem;">Daftarkan pelanggan member</div>
                        </div>
                        <i class="bi bi-person-plus-fill text-muted fs-2"></i>
                    </a>
                @endif

                <a href="{{ route('laporan.penjualan') }}" class="btn btn-outline-secondary btn-lg py-3 text-start d-flex align-items-center justify-content-between border-1 shadow-sm bg-white" style="color: #475569; border-color: #cbd5e1;">
                    <div>
                        <div class="fw-bold" style="font-size: 1.05rem; color: #1e293b;">Laporan Penjualan</div>
                        <div class="small text-muted fw-normal" style="font-size: 0.8rem;">Lihat mutasi pemasukan</div>
                    </div>
                    <i class="bi bi-file-earmark-bar-graph-fill text-muted fs-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
