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
<!-- Header Halaman & Tombol Export -->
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
    </div>
</div>

<!-- Filter Sesi Pengajian & Rombel -->
<form method="GET" action="{{ route('admin.laporan.index') }}" class="d-flex flex-wrap align-items-end gap-2 mb-4 no-print">
    <div style="min-width: 280px;">
        <label class="form-label small fw-semibold text-dark mb-1">Sesi Pengajian</label>
        <select name="jadwal_id" class="form-select form-select-sm" onchange="this.form.submit()">
            @forelse($jadwals as $item)
                <option value="{{ $item->id }}" {{ $jadwal && $jadwal->id === $item->id ? 'selected' : '' }}>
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
                <option value="{{ $rombel->id }}" {{ request('rombel_id') == $rombel->id ? 'selected' : '' }}>
                    {{ $rombel->nama }}
                </option>
            @endforeach
        </select>
    </div>
</form>

<!-- Kartu Ringkasan Statistik Kehadiran -->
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

<div class="kurma-card overflow-hidden">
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
                        $absen = $absensis->firstWhere('user_id', $student->id);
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
                                <span class="kurma-badge kurma-badge-success">Hadir</span>
                            @elseif($status === 'izin')
                                <span class="kurma-badge kurma-badge-info">Izin</span>
                            @elseif($status === 'sakit')
                                <span class="kurma-badge kurma-badge-warning">Sakit</span>
                            @elseif($status === 'alfa')
                                <span class="kurma-badge kurma-badge-danger">Alfa</span>
                            @else
                                <span class="kurma-badge">Belum</span>
                            @endif
                        </td>
                        <td class="text-center text-muted">
                            {{ $absen && $absen->waktu ? date('H:i', strtotime($absen->waktu)) : '--:--' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('#tabelLaporan').DataTable({
                language: {
                    search: 'Cari santri:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ santri',
                    infoEmpty: 'Belum ada data santri.',
                    zeroRecords: 'Data santri tidak ditemukan.',
                    paginate: { first: 'Awal', last: 'Akhir', next: 'Lanjut', previous: 'Kembali' }
                }
            });
        }
    });
</script>
@endpush
