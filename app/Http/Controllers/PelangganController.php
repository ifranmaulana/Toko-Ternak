<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NAMA_PELANGGAN' => 'required|max:100',
            'TELEPON' => 'nullable|max:15'
        ]);

        try {
            $nextId = (Pelanggan::max('ID_PELANGGAN') ?? 500) + 1; // Start at 501 like seeders
            
            Pelanggan::create([
                'ID_PELANGGAN' => $nextId,
                'NAMA_PELANGGAN' => $request->NAMA_PELANGGAN,
                'TELEPON' => $request->TELEPON
            ]);

            return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menambahkan pelanggan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NAMA_PELANGGAN' => 'required|max:100',
            'TELEPON' => 'nullable|max:15'
        ]);

        try {
            $pelanggan = Pelanggan::findOrFail($id);
            $pelanggan->update([
                'NAMA_PELANGGAN' => $request->NAMA_PELANGGAN,
                'TELEPON' => $request->TELEPON
            ]);

            return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui pelanggan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $pelanggan = Pelanggan::findOrFail($id);
            
            // Check if has sales transactions
            if ($pelanggan->penjualan()->count() > 0) {
                return redirect()->route('pelanggan.index')->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi.');
            }

            $pelanggan->delete();
            return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('pelanggan.index')->with('error', 'Gagal menghapus pelanggan: ' . $e->getMessage());
        }
    }
}
