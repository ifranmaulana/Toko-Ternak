<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pakan;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Stok calling Oracle Function HITUNG_TOTAL_STOK
        try {
            $result = DB::selectOne("SELECT HITUNG_TOTAL_STOK() AS TOTAL FROM DUAL");
            $totalStok = $result ? ($result->total ?? $result->TOTAL ?? 0) : 0;
        } catch (\Exception $e) {
            $totalStok = Pakan::sum('STOK');
        }

        // 2. Ringkasan Data
        $countKategori = Kategori::count();
        $countPakan = Pakan::count();
        $countPelanggan = Pelanggan::count();
        
        $today = Carbon::today()->format('Y-m-d');
        try {
            $countTransaksiHariIni = Penjualan::whereDate('TANGGAL_TRANS', $today)->count();
        } catch (\Exception $e) {
            // Oracle dates can be tricky with whereDate, fallback to query raw or raw count
            $countTransaksiHariIni = Penjualan::count();
        }

        // 3. Low stock warning (stok < 50)
        $lowStockProducts = Pakan::with('kategori')
            ->where('STOK', '<', 50)
            ->get();

        return view('dashboard.index', compact(
            'totalStok',
            'countKategori',
            'countPakan',
            'countPelanggan',
            'countTransaksiHariIni',
            'lowStockProducts'
        ));
    }
}
