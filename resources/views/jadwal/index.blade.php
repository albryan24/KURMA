@extends('layouts.app')

@section('page-title', 'Jadwal Pengajian Malam')

@section('breadcrumb')
    <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Jadwal Pengajian</li>
@endsection

@section('content')
<style>
    .public-schedule { max-width: 1280px; margin: 0 auto; }
    .public-schedule .event-banner {
        background: linear-gradient(135deg, #0d3a25 0%, #124d32 100%);
        border-radius: 12px;
        border: 0;
    }
    .public-schedule .summary-stat-card {
        min-height: 86px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 16px;
    }
    .public-schedule .stat-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.12);
        color: #e4b44a;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.95rem;
    }
    .public-schedule .stat-content {
        min-width: 0;
    }
    .public-schedule .stat-label {
        font-size: 0.68rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: rgba(255, 255, 255, 0.68);
        margin-bottom: 3px;
    }
    .public-schedule .stat-value {
        font-size: 0.92rem;
        font-weight: 600;
        color: #ffffff;
        line-height: 1.3;
    }

    .public-schedule .room-card-item {
        border: 1px solid #e5e9e7;
        border-radius: 10px;
        background: #ffffff;
        padding: 16px;
        height: 100%;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .public-schedule .room-card-item:hover {
        border-color: #cbd5d0;
        box-shadow: 0 4px 12px rgba(16, 24, 40, 0.06);
    }
    .public-schedule .room-name {
        font-size: 0.98rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 8px;
    }
    .public-schedule .room-badge {
        display: inline-block;
        background-color: #f3f6f4;
        color: #0f442c;
        border: 1px solid #dce6df;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 6px;
        margin-bottom: 10px;
    }
    .public-schedule .room-teacher {
        font-size: 0.78rem;
        color: #6b7280;
        line-height: 1.45;
    }
</style>

<div class="public-schedule pb-5">
    <!-- ================= 1. BANNER KAJIAN TERDEKAT ================= -->
    <div class="card overflow-hidden event-banner text-white mb-4">
        <div class="card-body p-4">
            @if($kajianTerdekat)
                @php
                    $pendampingKajian = $kajianTerdekat->pendamping ?? [];
                    $pendampingStr = count($pendampingKajian) ? implode(', ', $pendampingKajian) : ($kajianTerdekat->penanggung_jawab ?: 'Belum ditentukan');
                @endphp

                <div class="mb-2">
                    <span class="badge px-2 py-1 fw-semibold" style="background: rgba(255, 255, 255, 0.14); color: #f3e8c8; border: 1px solid rgba(255, 255, 255, 0.18); font-size: 0.68rem; letter-spacing: 0.04em; border-radius: 6px;">
                        JADWAL PENGAJIAN PEKAN INI / TERDEKAT
                    </span>
                </div>

                <h2 class="fw-bold text-white mb-2" style="font-size: 1.45rem; letter-spacing: -0.02em;">
                    Pengajian Malam SMK Wikrama Bogor (TP {{ $kajianTerdekat->tahun_pelajaran ?? '2026/2027' }})
                </h2>

                <div class="mb-4" style="color: rgba(255, 255, 255, 0.78); font-size: 0.85rem;">
                    <i class="fa-regular fa-calendar me-1" style="color: #e4b44a;"></i>
                    {{ \Carbon\Carbon::parse($kajianTerdekat->tanggal)->translatedFormat('l, d F Y') }}
                    <span class="mx-2">&bull;</span>
                    <i class="fa-regular fa-clock me-1" style="color: #e4b44a;"></i>
                    {{ date('H:i', strtotime($kajianTerdekat->waktu_mulai)) }}–{{ date('H:i', strtotime($kajianTerdekat->waktu_selesai)) }} WIB
                    <span class="mx-2">&bull;</span>
                    <i class="fa-solid fa-location-dot me-1" style="color: #e4b44a;"></i>
                    {{ $kajianTerdekat->tempat }}
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="summary-stat-card">
                            <div class="stat-icon-box"><i class="fa-solid fa-users"></i></div>
                            <div class="stat-content">
                                <div class="stat-label">Peserta</div>
                                <div class="stat-value">{{ $kajianTerdekat->peserta ?: 'Putra XI' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="summary-stat-card">
                            <div class="stat-icon-box"><i class="fa-solid fa-user-tie"></i></div>
                            <div class="stat-content">
                                <div class="stat-label">Pemateri</div>
                                <div class="stat-value">{{ $kajianTerdekat->ustadz->nama ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="summary-stat-card">
                            <div class="stat-icon-box"><i class="fa-solid fa-chalkboard-user"></i></div>
                            <div class="stat-content">
                                <div class="stat-label">Pendamping</div>
                                <div class="stat-value" style="font-size: 0.85rem;">{{ $pendampingStr }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="py-4 text-center text-white-50">
                    <i class="fa-regular fa-calendar-xmark fs-2 mb-2"></i>
                    <p class="mb-0">Belum ada pengumuman jadwal pengajian terdekat.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- ================= 2. GRID PEMBAGIAN RUANGAN & ROMBEL ================= -->
    <div class="mb-4" id="pembagian-ruangan">
        @php
            $totalRombel = 0;
            foreach ($pembagianRuangans as $r) {
                if ($r->rombel_1) $totalRombel++;
                if ($r->rombel_2) $totalRombel++;
            }
        @endphp
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold text-dark mb-0" style="font-size: 1.15rem; letter-spacing: -0.02em;">
                Pembagian Ruangan &amp; Rombel <span class="fw-normal text-muted" style="font-size: 0.9rem;">(Total {{ $totalRombel ?: $pembagianRuangans->count() }} Rombel)</span>
            </h3>
        </div>

        <div class="row g-3">
            @forelse($pembagianRuangans as $ruangan)
                <div class="col-6 col-sm-6 col-lg-3">
                    <article class="room-card-item">
                        <div class="room-name">{{ $ruangan->nama_ruang }}</div>
                        <div>
                            @if($ruangan->rombel_1 || $ruangan->rombel_2)
                                <span class="room-badge">
                                    {{ $ruangan->rombel_1 ?: '-' }}{{ $ruangan->rombel_2 ? ' & ' . $ruangan->rombel_2 : '' }}
                                </span>
                            @else
                                <span class="room-badge text-muted">Belum ada rombel</span>
                            @endif
                        </div>
                        <div class="room-teacher">
                            Sesi: <span class="text-dark fw-medium">
                                {{ $ruangan->jadwal ? \Carbon\Carbon::parse($ruangan->jadwal->tanggal)->translatedFormat('d M Y') . ' — ' . $ruangan->jadwal->tema : 'Semua sesi' }}
                            </span>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="card p-4 text-center text-muted">
                        <i class="fa-solid fa-door-closed fs-4 mb-2 d-block text-secondary"></i>
                        Data pembagian ruangan pengajian belum tersedia.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ================= 3. DAFTAR SELURUH JADWAL PENGAJIAN & FILTER ================= -->
    <div class="card">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="fw-bold mb-0 text-dark" style="font-size: 1rem;">Agenda Kajian Lainnya</h5>
            </div>
            <form action="{{ route('jadwal.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted" style="border-color: #d1d5db;">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari tema kajian, ustadz, tempat..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="akan_datang" {{ $status == 'akan_datang' ? 'selected' : '' }}>Akan Datang</option>
                        <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-kurma-primary d-inline-flex align-items-center gap-1">
                        <i class="fa-solid fa-filter"></i> Filter
                    </button>
                    @if($search || $status)
                        <a href="{{ route('jadwal.index') }}" class="btn btn-inst-outline">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-santri-jadwal">
                    <thead>
                        <tr>
                            <th class="ps-4">Tanggal &amp; Waktu</th>
                            <th>Tema Kajian</th>
                            <th>Ustadz Pemateri</th>
                            <th>Peserta</th>
                            <th>Tempat</th>
                            <th class="text-center pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $j)
                            <tr>
                                <td class="ps-4 text-dark fw-medium py-3">
                                    {{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d M Y') }}
                                    <div class="text-muted small">{{ date('H:i', strtotime($j->waktu_mulai)) }} - {{ date('H:i', strtotime($j->waktu_selesai)) }} WIB</div>
                                </td>
                                <td class="text-dark fw-semibold py-3">{{ $j->tema }}</td>
                                <td class="text-secondary py-3">{{ $j->ustadz->nama ?? '-' }}</td>
                                <td class="text-secondary py-3">
                                    <span class="badge bg-light text-dark border">{{ $j->peserta ?: 'Semua' }}</span>
                                </td>
                                <td class="text-secondary py-3">{{ $j->tempat }}</td>
                                <td class="text-center py-3 pe-4">
                                    @php
                                        $jadwalSudahSelesai = $j->status === 'selesai'
                                            || \Carbon\Carbon::parse($j->tanggal . ' ' . $j->waktu_selesai)->lt(now());
                                    @endphp
                                    @if(!$jadwalSudahSelesai)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">Akan Datang</span>
                                    @else
                                        <span class="badge bg-light text-secondary border px-2 py-1 rounded-pill">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($jadwals->hasPages())
                <div class="px-4 py-3 border-top">
                    {{ $jadwals->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('#table-santri-jadwal').DataTable({
                paging: false,
                info: false,
                language: {
                    search: 'Cari jadwal:',
                    zeroRecords: 'Jadwal tidak ditemukan.',
                    emptyTable: 'Belum ada agenda jadwal lainnya.'
                }
            });
        }
    });
</script>
@endpush
