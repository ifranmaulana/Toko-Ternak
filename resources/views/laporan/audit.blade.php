@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color: #0f172a;">Laporan Audit Log</h4>
    <p class="text-muted mb-0 small">Riwayat otomatis pengawasan perubahan data pakan yang dicatat oleh database trigger.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="m-0 fw-bold d-flex align-items-center gap-2" style="color: #0f172a;">
            <i class="bi bi-shield-lock-fill text-primary"></i> Catatan Keamanan & Audit Trail
        </h5>
    </div>
    <div class="card-body p-0">
        @if($logs->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-shield-slash fs-1 text-muted d-block mb-2"></i>
                Belum ada catatan perubahan data (audit log) yang terekam.
            </div>
        @else
            <div class="table-responsive border-0 rounded-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Log ID</th>
                            <th>Aksi Operasi</th>
                            <th>Akun Pengguna</th>
                            <th>Tanggal & Waktu</th>
                            <th>Keterangan Perubahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td class="fw-bold text-muted">#{{ $log->ID_LOG }}</td>
                                <td>
                                    @if(str_contains(strtoupper($log->AKSI), 'INSERT'))
                                        <span class="badge bg-success bg-opacity-15 text-success px-2.5 py-1.5 rounded-pill">
                                            {{ $log->AKSI }}
                                        </span>
                                    @elseif(str_contains(strtoupper($log->AKSI), 'UPDATE') || str_contains(strtoupper($log->AKSI), 'DELETE'))
                                        <span class="badge bg-warning bg-opacity-15 text-warning px-2.5 py-1.5 rounded-pill">
                                            {{ $log->AKSI }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-15 text-secondary px-2.5 py-1.5 rounded-pill">
                                            {{ $log->AKSI }}
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-semibold text-slate-800">{{ $log->PENGGUNA }}</td>
                                <td class="text-muted small">
                                    <i class="bi bi-clock me-1"></i> {{ $log->WAKTU ? $log->WAKTU->format('d/m/Y H:i:s') : '-' }}
                                </td>
                                <td>
                                    <span class="text-muted font-monospace small">{{ $log->KETERANGAN }}</span>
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
