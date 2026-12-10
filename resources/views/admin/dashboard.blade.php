@extends('layouts.app')

@section('page-title', 'Dashboard Administrator')

@section('breadcrumb')
    <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Dashboard Admin</li>
@endsection

@section('content')
<div class="page-header-block">
    <div>
        <h4 class="kurma-title">Dashboard Administrator</h4>
        <p class="kurma-subtitle">Ringkasan operasional pengajian malam SMK Wikrama Bogor.</p>
    </div>
    <div>
        <a href="{{ route('admin.jadwals.create') }}" class="btn btn-kurma-primary">Tambah Jadwal</a>
    </div>
</div>

<!-- ================= PRIORITAS TINDAKAN: PERTANYAAN MENUNGGU JAWABAN ================= -->
<div class="kurma-card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div>
            <h6 class="kurma-section-title">Perlu Tindakan: Pertanyaan Menunggu Jawaban ({{ $pertanyaanBelumDijawab }})</h6>
        </div>
        <a href="{{ route('admin.pertanyaans.index') }}" class="small fw-semibold text-decoration-none">Kelola Pertanyaan</a>
    </div>
    <div class="card-body p-3">
        @forelse($pertanyaanTerbaru as $p)
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 py-2 border-bottom">
                <div>
                    <span class="fw-semibold text-dark small">{{ $p->is_anonim ? 'Santri (Anonim)' : ($p->user->name ?? 'Santri') }}</span>
                    <span class="kurma-subtitle ms-2">{{ $p->created_at->diffForHumans() }}</span>
                    <div class="small text-muted mt-1">{{ Str::limit($p->isi, 95) }}</div>
                </div>
                <a href="{{ route('admin.pertanyaans.index') }}" class="btn btn-kurma-primary btn-sm">Jawab</a>
            </div>
        @empty
            <div class="kurma-empty py-2">Semua pertanyaan santri sudah dijawab.</div>
        @endforelse
    </div>
</div>

<!-- ================= RINGKASAN ANGKA ================= -->
<div class="kurma-summary-strip mb-4">
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Total Santri</div>
        <div class="fs-5 fw-bold text-dark">{{ number_format($totalSantri, 0, ',', '.') }}</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Kajian Bulan Ini</div>
        <div class="fs-5 fw-bold text-dark">{{ number_format($kajianBulanIni, 0, ',', '.') }}</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Pesanan Konsumsi</div>
        <div class="fs-5 fw-bold text-dark">{{ number_format($totalPesananPorsi, 0, ',', '.') }} porsi</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Pertanyaan Menunggu</div>
        <div class="fs-5 fw-bold {{ $pertanyaanBelumDijawab > 0 ? 'text-danger' : 'text-dark' }}">{{ $pertanyaanBelumDijawab }}</div>
    </div>
</div>

<div class="kurma-card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div>
            <h6 class="kurma-section-title mb-1">Kehadiran Sesi Kajian</h6>
            <div class="kurma-subtitle">
                {{ $kajianAktif ? $kajianAktif->tema : 'Belum ada sesi kajian' }}
            </div>
        </div>
        @if($kajianAktif)
            <a href="{{ route('admin.absensis.index', ['jadwal_id' => $kajianAktif->id]) }}" class="small fw-semibold text-decoration-none">Lihat Presensi</a>
        @endif
    </div>
    <div class="card-body d-flex flex-wrap align-items-center gap-4">
        <div style="width: 190px; height: 190px;">
            <canvas id="attendanceChart" aria-label="Grafik kehadiran sesi kajian" role="img"></canvas>
        </div>
        <div>
            <div class="fw-semibold text-dark">{{ number_format($totalAbsenHadir, 0, ',', '.') }} hadir</div>
            <div class="kurma-subtitle">dari {{ number_format($totalSantri, 0, ',', '.') }} murid terdaftar</div>
            <div class="mt-2 text-success fw-semibold">{{ $persenAbsen }}% kehadiran</div>
            @if (!$kajianAktif)
                <div class="kurma-subtitle mt-2">Grafik akan terisi setelah ada jadwal kajian.</div>
            @endif
        </div>
    </div>
</div>

<!-- ================= SESI KAJIAN TERDEKAT & JADWAL TERKINI ================= -->
<div class="row g-3">
    <div class="col-lg-5">
        <div class="kurma-agenda-hero h-100 d-flex flex-column justify-content-between">
            @if($kajianAktif)
                <div>
                    <div class="small text-uppercase mb-2" style="color: rgba(255,255,255,0.75);">Sesi Kajian Terdekat</div>
                    <h5 class="fw-bold text-white mb-2">{{ $kajianAktif->tema }}</h5>
                    <p class="hero-meta mb-3">
                        {{ $kajianAktif->ustadz->nama ?? 'Ustadz Tamu' }} | {{ \Carbon\Carbon::parse($kajianAktif->tanggal)->translatedFormat('l, d M Y') }} | {{ $kajianAktif->tempat }}
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2 pt-2 border-top border-white border-opacity-25">
                    <a href="{{ route('admin.absensis.index', ['jadwal_id' => $kajianAktif->id]) }}" class="btn btn-light btn-sm fw-semibold">Presensi Santri</a>
                    <a href="{{ route('admin.pesanan-makans.index') }}" class="btn btn-outline-light btn-sm">Konsumsi Rombel</a>
                    <a href="{{ route('admin.notulensis.create', ['jadwal_id' => $kajianAktif->id]) }}" class="btn btn-outline-light btn-sm">Buat Notulensi</a>
                </div>
            @else
                <div>
                    <div class="small text-uppercase mb-1" style="color: rgba(255,255,255,0.75);">Sesi Kajian Terdekat</div>
                    <p class="text-white mb-3">Belum ada sesi kajian yang dijadwalkan.</p>
                    <a href="{{ route('admin.jadwals.create') }}" class="btn btn-light btn-sm fw-semibold">Jadwalkan Kajian Baru</a>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="kurma-card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="kurma-section-title">Jadwal Pengajian Terkini</h6>
                <a href="{{ route('admin.jadwals.index') }}" class="small fw-semibold text-decoration-none">Kelola Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="table-dashboard-jadwal">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tema Kajian</th>
                            <th>Penceramah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $j)
                            <tr>
                                <td class="text-nowrap">{{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d M Y') }}</td>
                                <td>
                                    <span class="fw-semibold text-dark d-block">{{ Str::limit($j->tema, 36) }}</span>
                                    <span class="kurma-subtitle">{{ $j->tempat }}</span>
                                </td>
                                <td class="text-muted">{{ $j->ustadz->nama ?? '-' }}</td>
                                <td>
                                    @if($j->status === 'akan_datang')
                                        <span class="kurma-badge kurma-badge-warning">Akan Datang</span>
                                    @else
                                        <span class="kurma-badge kurma-badge-success">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('attendanceChart'), {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Belum hadir'],
            datasets: [{
                data: @json([(int) $totalAbsenHadir, max(0, (int) $totalSantri - (int) $totalAbsenHadir)]),
                backgroundColor: ['#16834a', '#e5e7eb'],
                borderWidth: 0,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: { legend: { position: 'bottom' } },
        },
    });

    if ($.fn.DataTable) {
        $('#table-dashboard-jadwal').DataTable({
            paging: false,
            info: false,
            language: {
                search: 'Cari:',
                zeroRecords: 'Jadwal tidak ditemukan.',
                emptyTable: 'Belum ada data jadwal kajian.'
            }
        });
    }
</script>
@endpush
