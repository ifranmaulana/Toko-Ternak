@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-link text-decoration-none text-muted p-0">
        <i class="bi bi-arrow-left"></i> Kembali ke riwayat penjualan
    </a>
    <h4 class="fw-bold mt-2 mb-1" style="color: #0f172a;">Input Transaksi Penjualan</h4>
    <p class="text-muted mb-0 small">Catat transaksi penjualan pakan ternak. Stok pakan berkurang otomatis via database trigger.</p>
</div>

<form action="{{ route('transaksi.store') }}" method="POST" id="transactionForm">
    @csrf

    <div class="row g-4">
        <!-- Main Form Column -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 fw-bold" style="color: #0f172a;">Pilih Item Belanja</h5>
                </div>
                <div class="card-body">
                    <!-- Items Wrapper -->
                    <div id="itemsContainer">
                        <!-- Dynamic rows will go here -->
                    </div>

                    <button type="button" class="btn btn-outline-primary d-flex align-items-center gap-2 mt-3" id="addItemBtn">
                        <i class="bi bi-plus-circle"></i> Tambah Baris Produk
                    </button>
                </div>
            </div>
        </div>

        <!-- Checkout Summary Sidebar -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 fw-bold" style="color: #0f172a;">Rincian & Checkout</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label for="ID_PELANGGAN" class="form-label fw-bold">Pelanggan Member</label>
                        <select name="ID_PELANGGAN" id="ID_PELANGGAN" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($pelanggan as $member)
                                <option value="{{ $member->ID_PELANGGAN }}">
                                    {{ $member->NAMA_PELANGGAN }} ({{ $member->TELEPON ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="border-secondary opacity-25">

                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted">Total Jumlah</span>
                        <span class="fw-semibold" id="totalQty">0 Item</span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted">Potensi Poin</span>
                        <span class="fw-semibold text-warning" id="potentialPoints">0 Poin</span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold m-0" style="color: #0f172a;">Total Bayar</h5>
                        <h4 class="fw-bold text-emerald m-0" id="totalPriceDisplay">Rp 0</h4>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 border-0 d-flex align-items-center justify-content-center gap-2" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="bi bi-wallet2"></i> Proses Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Template for Dynamic Row -->
<template id="itemRowTemplate">
    <div class="row g-3 align-items-end item-row mb-3 pb-3 border-bottom border-light">
        <div class="col-12 col-md-5">
            <label class="form-label small text-muted fw-semibold">Nama Produk Pakan</label>
            <select class="form-select pakan-select" required>
                <option value="">-- Pilih Pakan --</option>
                @foreach($pakan as $p)
                    <option value="{{ $p->ID_PAKAN }}" data-harga="{{ $p->HARGA }}" data-stok="{{ $p->STOK }}">
                        {{ $p->NAMA_PAKAN }} (Stok: {{ $p->STOK }})
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="col-6 col-md-2">
            <label class="form-label small text-muted fw-semibold">Harga</label>
            <input type="text" class="form-control bg-light price-input" value="Rp 0" readonly>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label small text-muted fw-semibold">Jumlah</label>
            <input type="number" class="form-control qty-input" min="1" value="1" required disabled>
            <div class="text-danger small stock-warning d-none">Melebihi stok!</div>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label small text-muted fw-semibold">Subtotal</label>
            <input type="text" class="form-control bg-light subtotal-input" value="Rp 0" readonly>
        </div>

        <div class="col-6 col-md-1 text-end">
            <button type="button" class="btn btn-outline-danger border-0 remove-row-btn" title="Hapus Baris">
                <i class="bi bi-trash-fill fs-5"></i>
            </button>
        </div>
    </div>
</template>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('itemsContainer');
        const addBtn = document.getElementById('addItemBtn');
        const template = document.getElementById('itemRowTemplate');
        
        let rowIndex = 0;

        function formatRupiah(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
        }

        function calculateInvoice() {
            let grandTotal = 0;
            let totalQty = 0;

            document.querySelectorAll('.item-row').forEach(row => {
                const select = row.querySelector('.pakan-select');
                const qtyInput = row.querySelector('.qty-input');
                const subtotalInput = row.querySelector('.subtotal-input');
                
                const selectedOption = select.options[select.selectedIndex];
                if (selectedOption && selectedOption.value) {
                    const price = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
                    const qty = parseInt(qtyInput.value) || 0;
                    const subtotal = price * qty;
                    
                    subtotalInput.value = formatRupiah(subtotal);
                    grandTotal += subtotal;
                    totalQty += qty;
                } else {
                    subtotalInput.value = 'Rp 0';
                }
            });

            document.getElementById('totalPriceDisplay').innerText = formatRupiah(grandTotal);
            document.getElementById('totalQty').innerText = totalQty + ' Item';
            
            // Poin Member: 10,000 belanja = 1 poin
            const potentialPoints = Math.floor(grandTotal / 10000);
            document.getElementById('potentialPoints').innerText = potentialPoints + ' Poin';
        }

        function addNewRow() {
            const clone = template.content.cloneNode(true);
            const row = clone.querySelector('.item-row');
            
            // Name attributes based on rowIndex
            const select = row.querySelector('.pakan-select');
            const qtyInput = row.querySelector('.qty-input');
            const priceInput = row.querySelector('.price-input');
            const warning = row.querySelector('.stock-warning');
            
            select.name = `items[${rowIndex}][ID_PAKAN]`;
            qtyInput.name = `items[${rowIndex}][JUMLAH]`;
            
            select.addEventListener('change', function () {
                const selected = select.options[select.selectedIndex];
                if (selected && selected.value) {
                    const price = parseFloat(selected.getAttribute('data-harga'));
                    const maxStock = parseInt(selected.getAttribute('data-stok'));
                    
                    priceInput.value = formatRupiah(price);
                    qtyInput.disabled = false;
                    qtyInput.max = maxStock;
                    qtyInput.value = 1;
                    
                    // Stock warnings
                    if (qtyInput.value > maxStock) {
                        warning.classList.remove('d-none');
                    } else {
                        warning.classList.add('d-none');
                    }
                } else {
                    priceInput.value = 'Rp 0';
                    qtyInput.disabled = true;
                    qtyInput.value = '';
                    warning.classList.add('d-none');
                }
                calculateInvoice();
            });

            qtyInput.addEventListener('input', function () {
                const selected = select.options[select.selectedIndex];
                if (selected) {
                    const maxStock = parseInt(selected.getAttribute('data-stok'));
                    const val = parseInt(qtyInput.value) || 0;
                    
                    if (val > maxStock) {
                        warning.classList.remove('d-none');
                    } else {
                        warning.classList.add('d-none');
                    }
                }
                calculateInvoice();
            });

            row.querySelector('.remove-row-btn').addEventListener('click', function () {
                row.remove();
                calculateInvoice();
            });

            container.appendChild(row);
            rowIndex++;
            calculateInvoice();
        }

        addBtn.addEventListener('click', addNewRow);
        
        // Add one starting row
        addNewRow();

        // Prevent submit if stock exceeds
        document.getElementById('transactionForm').addEventListener('submit', function (e) {
            let valid = true;
            document.querySelectorAll('.item-row').forEach(row => {
                const select = row.querySelector('.pakan-select');
                const qtyInput = row.querySelector('.qty-input');
                
                const selected = select.options[select.selectedIndex];
                if (selected && selected.value) {
                    const maxStock = parseInt(selected.getAttribute('data-stok'));
                    const qty = parseInt(qtyInput.value) || 0;
                    if (qty > maxStock) {
                        valid = false;
                    }
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Terdapat kesalahan! Pastikan jumlah barang yang dibeli tidak melebihi stok yang tersedia.');
            }
        });
    });
</script>
@endsection
