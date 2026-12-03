@extends('layouts.app')

@section('page-title', 'Laporan Rekap Presensi Pengajian')

@section('breadcrumb')
    <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Laporan</li>
@endsection

@push('styles')
<style>
    .report-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.85rem 1rem;
    }

    .report-label {
        font-size: 0.68rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
    }

    .report-value {
        font-size: 1.35rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }

    #tabelLaporan thead th {
        background: #f8fafc;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475569;
        border-bottom: 1px solid #e2e8f0;
    }

    #tabelLaporan tbody td {
        font-size: 0.84rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .report-table-scroll {
        max-height: min(62vh, 560px);
        min-height: 260px;
        overflow: auto;
        scrollbar-gutter: stable;
    }

    #tabelLaporan thead th {
        position: sticky;
        top: 0;
        z-index: 2;
    }

    @media print {
        .no-print, .sidebar-kurma, .topbar-kurma { display: none !important; }
        main { padding: 0 !important; }
    }
</style>
@endpush

@section('content')
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Laporan Rekap Presensi</h4>
        <p class="page-header-subtitle">Rekap kehadiran santri per sesi pengajian dan rombel.</p>
    </div>
    <div class="d-flex flex-wrap gap-2 no-print">
        <a href="{{ route('admin.laporan.excel', request()->only(['jadwal_id', 'rombel_id'])) }}" class="btn btn-kurma-primary btn-sm d-inline-flex align-items-center gap-1">
            <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px;"></i> Export Excel
        </a>
        <a href="{{ route('admin.laporan.pdf', request()->only(['jadwal_id', 'rombel_id'])) }}" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1" style="border-radius: 7px;">
            <i data-lucide="file-down" style="width: 15px; height: 15px;"></i> Export PDF
        </a>
        <button type="button" class="btn btn-inst-outline btn-sm d-inline-flex align-items-center gap-1" onclick="window.print()">
            <i data-lucide="printer" style="width: 15px; height: 15px;"></i> Cetak Laporan
        </button>
    </div>
</div>

<form method="GET" action="{{ route('admin.laporan.index') }}" class="d-flex flex-wrap align-items-end gap-2 mb-4 no-print">
    <div style="min-width: 280px;">
        <label class="form-label small fw-semibold text-dark mb-1">Sesi Pengajian</label>
        <select name="jadwal_id" class="form-select form-select-sm" onchange="this.form.submit()">
            @forelse($jadwals as $item)
                <option value="{{ $item->id }}" @selected($jadwal && $jadwal->id === $item->id)>
                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }} — {{ \Str::limit($item->tema, 40) }}
                </option>
            @empty
                <option value="">Belum ada sesi pengajian</option>
            @endforelse
        </select>
    </div>

    <div style="min-width: 200px;">
        <label class="form-label small fw-semibold text-dark mb-1">Rombel</label>
        <select name="rombel_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Rombel</option>
            @foreach($rombels as $rombel)
                <option value="{{ $rombel->id }}" @selected((string) request('rombel_id') === (string) $rombel->id)>
                    {{ $rombel->nama }}
                </option>
            @endforeach
        </select>
    </div>
</form>

<div class="row g-2 mb-4">
    <div class="col-6 col-md-2">
        <div class="report-card h-100">
            <div class="report-label">Total Santri</div>
            <div class="report-value">{{ $total }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="report-card h-100">
            <div class="report-label text-success">Hadir</div>
            <div class="report-value text-success">{{ $hadir }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="report-card h-100">
            <div class="report-label text-primary">Izin</div>
            <div class="report-value text-primary">{{ $izin }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="report-card h-100">
            <div class="report-label text-warning">Sakit</div>
            <div class="report-value text-warning">{{ $sakit }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="report-card h-100">
            <div class="report-label text-danger">Alfa</div>
            <div class="report-value text-danger">{{ $alfa }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="report-card h-100">
            <div class="report-label">Kehadiran</div>
            <div class="report-value">{{ $persentase }}%</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <strong class="text-dark">Rincian Kehadiran</strong>
            @if($jadwal)
                <span class="text-muted small ms-1">
                    {{ $jadwal->ustadz->nama ?? '-' }} · {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}
                </span>
                @if(count($pendampingList))
                    <span class="text-muted small d-block">Guru Pendamping: {{ implode(', ', $pendampingList) }}</span>
                @endif
            @endif
        </div>
        <span class="badge bg-light text-secondary border">{{ $belum }} belum tercatat</span>
    </div>
    <div class="table-responsive report-table-scroll">
        <table class="table table-hover align-middle mb-0" id="tabelLaporan">
            <thead>
                <tr>
                    <th class="text-center" style="width: 45px;">No</th>
                    <th>Nama Santri</th>
                    <th style="width: 120px;">NIS</th>
                    <th style="width: 140px;">Rombel</th>
                    <th class="text-center" style="width: 130px;">Status</th>
                    <th class="text-center" style="width: 110px;">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $index => $student)
                    @php
                        $absen = $absensis->get($student->id);
                        $status = $absen->status ?? 'belum';
                    @endphp
                    <tr>
                        <td class="text-center text-muted">{{ $index + 1 }}</td>
                        <td class="fw-semibold text-dark">{{ $student->name }}</td>
                        <td class="text-muted">{{ $student->nis ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-secondary border">{{ $student->rombel->nama ?? '-' }}</span>
                        </td>
                        <td class="text-center">
                            @if($status === 'hadir')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">Hadir</span>
                            @elseif($status === 'izin')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2">Izin</span>
                            @elseif($status === 'sakit')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2">Sakit</span>
                            @elseif($status === 'alfa')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2">Alfa</span>
                            @else
                                <span class="badge bg-light text-secondary border rounded-pill px-2">Belum</span>
                            @endif
                        </td>
                        <td class="text-center text-muted">
                            {{ $absen && $absen->waktu ? date('H:i', strtotime($absen->waktu)) : '--:--' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted small">Belum ada data santri.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
