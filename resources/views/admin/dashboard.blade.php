@extends('layouts.app')

@section('page-title', 'Dashboard Administrator')

@section('breadcrumb')
    <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Dashboard Admin</li>
@endsection

@push('styles')
<style>
    .admin-stat-card {
        background-color: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 12px;
        padding: 1.15rem 1.25rem;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        transition: border-color 0.15s ease;
    }

    .admin-stat-card:hover {
        border-color: #cbd5d0;
    }

    .admin-stat-label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        margin-bottom: 0.4rem;
    }

    .admin-stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .admin-stat-desc {
        font-size: 0.74rem;
        color: #9ca3af;
        margin-top: 0.3rem;
    }

    .admin-stat-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f3f6f4;
        color: #0f442c;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .quick-action-card {
        background: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 10px;
        padding: 0.85rem 0.95rem;
        text-decoration: none;
        color: #111827;
        display: flex;
        align-items: center;
        gap: 11px;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .quick-action-card:hover {
        border-color: #0f442c;
        background-color: #f8faf9;
        color: #0f442c;
    }

    .quick-action-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #eef4f0;
        color: #0f442c;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<!-- ================= HEADER ADMINISTRATOR ================= -->
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Dashboard Administrator</h4>
        <p class="page-header-subtitle">Pusat monitoring, presensi, notulensi, dan manajemen santri pengajian malam SMK Wikrama Bogor.</p>
    </div>
    <div>
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small fw-semibold">
            <i data-lucide="shield-check" style="width: 14px; height: 14px;" class="me-1"></i> Mode Administrator
        </span>
    </div>
</div>

<!-- ================= 4 KARTU STATISTIK ADMINISTRATOR ================= -->
<div class="row g-3 mb-4">
    <!-- Total Santri -->
    <div class="col-6 col-md-3">
        <div class="admin-stat-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="admin-stat-label mb-0">Total Santri</span>
                <div class="admin-stat-icon"><i data-lucide="users" style="width: 16px; height: 16px;"></i></div>
            </div>
            <div class="admin-stat-value">{{ $totalSantri }}</div>
            <div class="admin-stat-desc">Peserta pengajian terdaftar</div>
        </div>
    </div>

    <!-- Kajian Bulan Ini -->
    <div class="col-6 col-md-3">
        <div class="admin-stat-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="admin-stat-label mb-0">Kajian Bulan Ini</span>
                <div class="admin-stat-icon"><i data-lucide="calendar" style="width: 16px; height: 16px;"></i></div>
            </div>
            <div class="admin-stat-value">{{ $kajianBulanIni }}</div>
            <div class="admin-stat-desc">Sesi pengajian terjadwal</div>
        </div>
    </div>

    <!-- Pesanan Makanan Rombel -->
    <div class="col-6 col-md-3">
        <div class="admin-stat-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="admin-stat-label mb-0">Pesanan Konsumsi</span>
                <div class="admin-stat-icon" style="background: #fdf6e7; color: #9a6708;"><i data-lucide="utensils" style="width: 16px; height: 16px;"></i></div>
            </div>
            <div class="admin-stat-value">{{ $totalPesananPorsi }} <span class="fs-6 text-muted fw-normal">Porsi</span></div>
            <div class="admin-stat-desc">Total akumulasi rombel</div>
        </div>
    </div>

    <!-- Pertanyaan Santri Menunggu -->
    <div class="col-6 col-md-3">
        <div class="admin-stat-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="admin-stat-label mb-0">Tanya Ustadz</span>
                <div class="admin-stat-icon" style="{{ $pertanyaanBelumDijawab > 0 ? 'background:#fef2f2;color:#b91c1c;' : '' }}"><i data-lucide="message-circle" style="width: 16px; height: 16px;"></i></div>
            </div>
            <div class="admin-stat-value {{ $pertanyaanBelumDijawab > 0 ? 'text-danger' : '' }}">{{ $pertanyaanBelumDijawab }}</div>
            <div class="admin-stat-desc">{{ $pertanyaanBelumDijawab > 0 ? 'Menunggu jawaban ustadz' : 'Semua pertanyaan terjawab' }}</div>
        </div>
    </div>
</div>

<!-- ================= BANNER KAJIAN AKTIF & MENU CEPAT ADMIN ================= -->
<div class="row g-4 mb-4">
    <!-- Banner Kajian Terdekat -->
    <div class="col-lg-7">
        <div class="card border-0 h-100 p-4" style="background: linear-gradient(135deg, #0d3a25 0%, #124d32 100%); color: #ffffff;">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge px-2 py-1 small fw-semibold" style="background: rgba(255, 255, 255, 0.14); color: #f3e8c8; border: 1px solid rgba(255, 255, 255, 0.18); border-radius: 6px;">
                    <i data-lucide="calendar-check" style="width: 13px; height: 13px;" class="me-1"></i> Sesi Kajian Terdekat
                </span>
                @if($kajianAktif)
                    <span class="badge {{ $kajianAktif->status === 'akan_datang' ? 'bg-warning text-dark' : 'bg-light text-dark' }} rounded-pill px-2 py-1 small">
                        {{ $kajianAktif->status === 'akan_datang' ? 'Akan Datang' : 'Selesai' }}
                    </span>
                @endif
            </div>

            @if($kajianAktif)
                <h5 class="fw-bold mb-2 text-white" style="font-size: 1.25rem; letter-spacing: -0.02em;">{{ $kajianAktif->tema }}</h5>
                <p class="small mb-4" style="color: rgba(255, 255, 255, 0.78);">
                    <i data-lucide="user" style="width: 14px; height: 14px;" class="me-1"></i> {{ $kajianAktif->ustadz->nama ?? 'Ustadz Tamu' }}
                    <span class="mx-2">&bull;</span>
                    <i data-lucide="clock" style="width: 14px; height: 14px;" class="me-1"></i> {{ \Carbon\Carbon::parse($kajianAktif->tanggal)->translatedFormat('l, d M Y') }}
                    <span class="mx-2">&bull;</span>
                    <i data-lucide="map-pin" style="width: 14px; height: 14px;" class="me-1"></i> {{ $kajianAktif->tempat }}
                </p>

                <div class="d-flex align-items-center gap-2 flex-wrap mt-auto pt-3 border-top border-white border-opacity-10">
                    <a href="{{ route('admin.absensis.index', ['jadwal_id' => $kajianAktif->id]) }}" class="btn btn-light btn-sm px-3 fw-semibold text-dark" style="border-radius: 8px;">
                        <i data-lucide="clipboard-check" style="width: 14px; height: 14px; color: #0f442c;" class="me-1"></i> Presensi Santri
                    </a>
                    <a href="{{ route('admin.pesanan-makans.index') }}" class="btn btn-outline-light btn-sm px-3" style="border-radius: 8px;">
                        <i data-lucide="utensils" style="width: 14px; height: 14px;" class="me-1"></i> Konsumsi Rombel
                    </a>
                    <a href="{{ route('admin.notulensis.create', ['jadwal_id' => $kajianAktif->id]) }}" class="btn btn-outline-light btn-sm px-3" style="border-radius: 8px;">
                        <i data-lucide="file-plus" style="width: 14px; height: 14px;" class="me-1"></i> Buat Notulensi
                    </a>
                </div>
            @else
                <p class="text-white-50">Belum ada sesi kajian yang dijadwalkan.</p>
                <a href="{{ route('admin.jadwals.create') }}" class="btn btn-light btn-sm px-3 fw-semibold" style="border-radius: 8px; width: fit-content;">
                    <i data-lucide="plus" style="width: 14px; height: 14px;" class="me-1"></i> Jadwalkan Kajian Baru
                </a>
            @endif
        </div>
    </div>

    <!-- Akses Cepat -->
    <div class="col-lg-5">
        <div class="card h-100 p-3">
            <h6 class="fw-bold text-dark mb-3 small text-uppercase px-1" style="letter-spacing: 0.05em; color: #6b7280 !important;">Akses Cepat Modul</h6>
            <div class="row g-2">
                <div class="col-6">
                    <a href="{{ route('admin.jadwals.index') }}" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i data-lucide="calendar" style="width: 17px; height: 17px;"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark small">Jadwal Kajian</strong>
                            <span class="text-muted" style="font-size: 0.7rem;">Sesi &amp; ruangan</span>
                        </div>
                    </a>
                </div>

                <div class="col-6">
                    <a href="{{ route('admin.pesanan-makans.index') }}" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i data-lucide="utensils" style="width: 17px; height: 17px;"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark small">Pemesanan Makan</strong>
                            <span class="text-muted" style="font-size: 0.7rem;">Rekap konsumsi</span>
                        </div>
                    </a>
                </div>

                <div class="col-6">
                    <a href="{{ route('admin.notulensis.index') }}" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i data-lucide="book-open" style="width: 17px; height: 17px;"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark small">Materi Kajian</strong>
                            <span class="text-muted" style="font-size: 0.7rem;">Notulensi &amp; PDF</span>
                        </div>
                    </a>
                </div>

                <div class="col-6">
                    <a href="{{ route('admin.pertanyaans.index') }}" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i data-lucide="message-circle" style="width: 17px; height: 17px;"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark small">Tanya Ustadz</strong>
                            <span class="text-muted" style="font-size: 0.7rem;">Aspirasi santri</span>
                        </div>
                    </a>
                </div>

                <div class="col-6">
                    <a href="{{ route('admin.absensis.index') }}" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i data-lucide="clipboard-check" style="width: 17px; height: 17px;"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark small">Presensi Santri</strong>
                            <span class="text-muted" style="font-size: 0.7rem;">Catat kehadiran</span>
                        </div>
                    </a>
                </div>

                <div class="col-6">
                    <a href="{{ route('admin.users.index') }}" class="quick-action-card">
                        <div class="quick-action-icon">
                            <i data-lucide="users" style="width: 17px; height: 17px;"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark small">Data Siswa</strong>
                            <span class="text-muted" style="font-size: 0.7rem;">Database santri</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= TABEL JADWAL KAJIAN TERBARU & TANYA USTADZ MENUNGGU ================= -->
<div class="row g-4">
    <!-- Tabel 5 Jadwal Pengajian -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-3 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0 text-dark">Jadwal Pengajian Terkini</h6>
                <a href="{{ route('admin.jadwals.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--kurma-primary);">
                    Kelola Semua <i data-lucide="arrow-right" style="width: 13px; height: 13px;"></i>
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 w-100">
                        <thead>
                            <tr>
                                <th class="ps-3">Tanggal</th>
                                <th>Tema Kajian</th>
                                <th>Penceramah</th>
                                <th class="text-center pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwals as $j)
                                <tr>
                                    <td class="ps-3 text-secondary fw-medium text-nowrap">
                                        {{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d M Y') }}
                                    </td>
                                    <td>
                                        <strong class="text-dark d-block">{{ Str::limit($j->tema, 32) }}</strong>
                                        <small class="text-muted">{{ $j->tempat }}</small>
                                    </td>
                                    <td class="text-secondary">{{ $j->ustadz->nama ?? '-' }}</td>
                                    <td class="text-center pe-3">
                                        @if($j->status === 'akan_datang')
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2 py-1" style="font-size: 0.72rem;">Akan Datang</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1" style="font-size: 0.72rem;">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">Belum ada data jadwal kajian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tanya Ustadz Menunggu Jawaban -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white border-bottom py-3 px-3 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0 text-dark">Pertanyaan Menunggu Jawaban</h6>
                <a href="{{ route('admin.pertanyaans.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--kurma-primary);">
                    Lihat Semua
                </a>
            </div>

            <div class="card-body p-3">
                @forelse($pertanyaanTerbaru as $p)
                    <div class="p-3 mb-2 rounded-3 border" style="background: #f8faf9; border-color: #e5e9e7 !important;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <strong class="small text-dark">{{ $p->is_anonim ? 'Santri (Anonim)' : ($p->user->name ?? 'Santri') }}</strong>
                            <small class="text-muted" style="font-size: 0.7rem;">{{ $p->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="small text-secondary mb-2" style="font-size: 0.8rem; line-height: 1.45;">
                            "{{ Str::limit($p->isi, 70) }}"
                        </p>
                        <a href="{{ route('admin.pertanyaans.index') }}" class="btn btn-kurma-primary btn-sm" style="font-size: 0.74rem;">
                            <i data-lucide="message-square" style="width: 12px; height: 12px;" class="me-1"></i> Jawab Pertanyaan
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i data-lucide="check-circle" style="width: 28px; height: 28px; color: #0f442c;" class="mb-2 opacity-50"></i>
                        <p class="small mb-0">Semua pertanyaan santri telah dijawab.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
