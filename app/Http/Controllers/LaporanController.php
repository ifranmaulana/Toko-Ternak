<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pakan;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Penjualan::with(['pelanggan', 'detailPenjualan.pakan']);

        if ($startDate && $endDate) {
            $query->whereBetween('TANGGAL_TRANS', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $transaksi = $query->orderBy('TANGGAL_TRANS', 'desc')->get();
        $totalPendapatan = $transaksi->sum('TOTAL_HARGA');

        return view('laporan.penjualan', compact('transaksi', 'totalPendapatan', 'startDate', 'endDate'));
    }

    public function stok()
    {
        $pakan = Pakan::with('kategori')->orderBy('STOK', 'asc')->get();
        return view('laporan.stok', compact('pakan'));
    }

    public function auditLog()
    {
        $logs = AuditLog::orderBy('WAKTU', 'desc')->get();
        return view('laporan.audit', compact('logs'));
    }
}
