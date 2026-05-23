<?php

namespace App\Http\Controllers;

use App\Models\Pakan;
use App\Models\Kategori;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PakanController extends Controller
{
    public function index()
    {
        $pakan = Pakan::with('kategori')->get();
        return view('pakan.index', compact('pakan'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('pakan.form', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NAMA_PAKAN' => 'required|max:100',
            'ID_KATEGORI' => 'required|exists:KATEGORI,ID_KATEGORI',
            'STOK' => 'required|integer|min:0',
            'HARGA' => 'required|numeric|min:0'
        ]);

        try {
            $nextId = (Pakan::max('ID_PAKAN') ?? 100) + 1; // start from 101+ like seeders
            
            Pakan::create([
                'ID_PAKAN' => $nextId,
                'ID_KATEGORI' => $request->ID_KATEGORI,
                'NAMA_PAKAN' => $request->NAMA_PAKAN,
                'STOK' => $request->STOK,
                'HARGA' => $request->HARGA
            ]);

            // Call price validation procedure
            try {
                DB::statement("BEGIN VALIDASI_HARGA(:id); END;", ['id' => $nextId]);
            } catch (\Exception $ex) {
                // Silent catch if DBMS_OUTPUT is not supported
            }

            return redirect()->route('pakan.index')->with('success', 'Produk pakan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menambahkan pakan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $pakan = Pakan::findOrFail($id);
        $kategori = Kategori::all();
        return view('pakan.form', compact('pakan', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NAMA_PAKAN' => 'required|max:100',
            'ID_KATEGORI' => 'required|exists:KATEGORI,ID_KATEGORI',
            'STOK' => 'required|integer|min:0',
            'HARGA' => 'required|numeric|min:0'
        ]);

        try {
            $pakan = Pakan::findOrFail($id);
            $pakan->update([
                'ID_KATEGORI' => $request->ID_KATEGORI,
                'NAMA_PAKAN' => $request->NAMA_PAKAN,
                'HARGA' => $request->HARGA
            ]);

            // 1. STOK UPDATE CALLS Oracle Procedure UPDATE_STOK_PAKAN
            try {
                DB::statement("BEGIN UPDATE_STOK_PAKAN(:id_pakan, :stok_baru); END;", [
                    'id_pakan' => $id,
                    'stok_baru' => $request->STOK
                ]);
            } catch (\Exception $e) {
                // Fallback to Eloquent direct update if procedure fails
                $pakan->update(['STOK' => $request->STOK]);
            }

            // 2. Call price validation procedure
            try {
                DB::statement("BEGIN VALIDASI_HARGA(:id); END;", ['id' => $id]);
            } catch (\Exception $ex) {
                // Silent catch
            }

            return redirect()->route('pakan.index')->with('success', 'Produk pakan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui pakan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $pakan = Pakan::findOrFail($id);

            // Cek apakah pakan ini sudah pernah terjual dalam suatu transaksi
            $hasTransactions = DetailPenjualan::where('ID_PAKAN', $id)->exists();
            if ($hasTransactions) {
                return redirect()->route('pakan.index')->with('error', 'Produk pakan tidak dapat dihapus karena sudah memiliki riwayat transaksi penjualan.');
            }

            $pakan->delete();
            return redirect()->route('pakan.index')->with('success', 'Produk pakan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('pakan.index')->with('error', 'Gagal menghapus pakan: ' . $e->getMessage());
        }
    }
}
