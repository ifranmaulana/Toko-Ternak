<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NAMA_KATEGORI' => 'required|max:50'
        ]);

        try {
            // Generate sequence ID or select max + 1
            $nextId = (Kategori::max('ID_KATEGORI') ?? 0) + 1;
            
            Kategori::create([
                'ID_KATEGORI' => $nextId,
                'NAMA_KATEGORI' => $request->NAMA_KATEGORI
            ]);

            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menambahkan kategori: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.form', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NAMA_KATEGORI' => 'required|max:50'
        ]);

        try {
            $kategori = Kategori::findOrFail($id);
            $kategori->update([
                'NAMA_KATEGORI' => $request->NAMA_KATEGORI
            ]);

            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui kategori: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $kategori = Kategori::findOrFail($id);
            
            // Check if category is used in pakan
            if ($kategori->pakan()->count() > 0) {
                return redirect()->route('kategori.index')->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk pakan.');
            }

            $kategori->delete();
            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('kategori.index')->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
