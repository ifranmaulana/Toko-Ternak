@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0f172a;">Kategori Pakan</h4>
        <p class="text-muted mb-0 small">Kelola kelompok pakan ternak (Pakan Unggas, Pakan Ruminansia, dll)</p>
    </div>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if($kategori->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-tags fs-1 text-muted d-block mb-2"></i>
                Belum ada data kategori. Silakan tambahkan kategori baru.
            </div>
        @else
            <div class="table-responsive border-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 100px;">ID</th>
                            <th>Nama Kategori</th>
                            <th class="text-center" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategori as $item)
                            <tr>
                                <td class="fw-bold text-muted">#{{ $item->ID_KATEGORI }}</td>
                                <td class="fw-semibold" style="color: #0f172a;">{{ $item->NAMA_KATEGORI }}</td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('kategori.edit', $item->ID_KATEGORI) }}" class="btn btn-sm btn-outline-primary px-2.5 py-1.5" title="Edit">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('kategori.destroy', $item->ID_KATEGORI) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2.5 py-1.5" title="Hapus">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
