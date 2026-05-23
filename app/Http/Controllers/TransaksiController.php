<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use App\Models\Pakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Penjualan::with(['pelanggan', 'detailPenjualan.pakan'])->orderBy('ID_PENJUALAN', 'desc')->get();
        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $pakan = Pakan::where('STOK', '>', 0)->get();
        return view('transaksi.create', compact('pelanggan', 'pakan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ID_PELANGGAN' => 'required|exists:PELANGGAN,ID_PELANGGAN',
            'items' => 'required|array|min:1',
            'items.*.ID_PAKAN' => 'required|exists:PAKAN,ID_PAKAN',
            'items.*.JUMLAH' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            // Generate custom transaction ID
            $nextPenjualanId = (Penjualan::max('ID_PENJUALAN') ?? 9000) + 1;

            // Calculate total price first in PHP
            $totalHarga = 0;
            $itemsData = [];
            
            foreach ($request->items as $item) {
                $pakanItem = Pakan::findOrFail($item['ID_PAKAN']);
                $subtotal = $pakanItem->HARGA * $item['JUMLAH'];
                $totalHarga += $subtotal;
                
                $itemsData[] = [
                    'ID_PAKAN' => $item['ID_PAKAN'],
                    'JUMLAH' => $item['JUMLAH'],
                    'SUBTOTAL' => $subtotal,
                    'NAMA_PAKAN' => $pakanItem->NAMA_PAKAN
                ];
            }

            // 1. Call Oracle Stored Procedure TAMBAH_PENJUALAN or insert directly using Eloquent
            if (DB::getDriverName() === 'oracle') {
                DB::statement("BEGIN TAMBAH_PENJUALAN(:id_penjualan, :id_pelanggan, :total); END;", [
                    'id_penjualan' => $nextPenjualanId,
                    'id_pelanggan' => $request->ID_PELANGGAN,
                    'total' => $totalHarga
                ]);
            } else {
                Penjualan::create([
                    'ID_PENJUALAN' => $nextPenjualanId,
                    'ID_PELANGGAN' => $request->ID_PELANGGAN,
                    'TANGGAL_TRANS' => now(),
                    'TOTAL_HARGA' => $totalHarga
                ]);
            }

            // 2. Insert transaction details (this will trigger CEK_STOK_SEBELUM_JUAL and POTONG_STOK_OTOMATIS on Oracle, or manual fallback)
            foreach ($itemsData as $data) {
                $nextDetailId = (DetailPenjualan::max('ID_DETAIL') ?? 0) + 1;

                if (DB::getDriverName() !== 'oracle') {
                    // Manual stock check & deduct for MySQL/SQLite if triggers are not present
                    $pakanItem = Pakan::findOrFail($data['ID_PAKAN']);
                    if ($pakanItem->STOK < $data['JUMLAH']) {
                        throw new \Exception("Stok tidak mencukupi! Sisa stok: " . $pakanItem->STOK);
                    }
                    $pakanItem->decrement('STOK', $data['JUMLAH']);
                }

                DetailPenjualan::create([
                    'ID_DETAIL' => $nextDetailId,
                    'ID_PENJUALAN' => $nextPenjualanId,
                    'ID_PAKAN' => $data['ID_PAKAN'],
                    'JUMLAH' => $data['JUMLAH'],
                    'SUBTOTAL' => $data['SUBTOTAL']
                ]);
            }

            // 3. Call Oracle Function HITUNG_POIN for member point feedback
            $poin = 0;
            try {
                if (DB::getDriverName() === 'oracle') {
                    $poinResult = DB::selectOne("SELECT HITUNG_POIN(:total) AS POIN FROM DUAL", ['total' => $totalHarga]);
                    $poin = $poinResult ? ($poinResult->poin ?? $poinResult->POIN ?? 0) : floor($totalHarga / 10000);
                } else {
                    $poin = floor($totalHarga / 10000);
                }
            } catch (\Exception $ex) {
                $poin = floor($totalHarga / 10000);
            }

            DB::commit();

            $pelangganObj = Pelanggan::find($request->ID_PELANGGAN);

            return redirect()->route('transaksi.index')->with(
                'success', 
                "Transaksi #{$nextPenjualanId} berhasil disimpan! Total Belanja: Rp " . number_format($totalHarga, 0, ',', '.') . ". Pelanggan {$pelangganObj->NAMA_PELANGGAN} mendapatkan {$poin} Poin Member."
            );

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Check for Oracle Custom Exception (-20001) from trigger CEK_STOK_SEBELUM_JUAL
            $errorMessage = $e->getMessage();
            if (str_contains($errorMessage, 'ORA-20001') || str_contains($errorMessage, 'Stok tidak mencukupi')) {
                // Parse a clean message
                preg_match('/Stok tidak mencukupi![^:\n]*/', $errorMessage, $matches);
                $cleanMsg = count($matches) > 0 ? $matches[0] : 'Stok tidak mencukupi untuk salah satu item pakan!';
                return back()->withInput()->with('error', 'Gagal memproses transaksi: ' . $cleanMsg);
            }

            return back()->withInput()->with('error', 'Gagal memproses transaksi: ' . $errorMessage);
        }
    }

    public function show($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'detailPenjualan.pakan'])->findOrFail($id);
        
        // Calculate points
        $poin = 0;
        try {
            if (DB::getDriverName() === 'oracle') {
                $poinResult = DB::selectOne("SELECT HITUNG_POIN(:total) AS POIN FROM DUAL", ['total' => $penjualan->TOTAL_HARGA]);
                $poin = $poinResult ? ($poinResult->poin ?? $poinResult->POIN ?? 0) : floor($penjualan->TOTAL_HARGA / 10000);
            } else {
                $poin = floor($penjualan->TOTAL_HARGA / 10000);
            }
        } catch (\Exception $ex) {
            $poin = floor($penjualan->TOTAL_HARGA / 10000);
        }

        return view('transaksi.show', compact('penjualan', 'poin'));
    }
}
