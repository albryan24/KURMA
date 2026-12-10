@extends('layouts.app')

@section('page-title', 'Presensi Santri Pengajian Malam')

@push('styles')
<style>
    /* Styling Presensi Bersih & Profesional (Human-Crafted UI) */
    .avatar-santri {
        width: 36px;
        height: 36px;
        object-fit: cover;
        border-radius: 50%;
    }

    .stat-card-clean {
        background: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 12px;
        padding: 1rem 1.1rem;
        min-height: 102px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .attendance-stat-icon {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 1.1rem;
    }
    .attendance-stat-copy { min-width: 0; }
    .attendance-stat-label { color: #6b7280; font-size: .78rem; font-weight: 600; line-height: 1.25; }
    .attendance-stat-value { color: #111827; font-size: 1.45rem; line-height: 1.15; font-weight: 700; margin-top: 3px; font-variant-numeric: tabular-nums; }
    .attendance-stat-value small { color: #6b7280; font-size: .73rem; font-weight: 400; }
    .attendance-stat-note { font-size: .74rem; margin-top: 3px; line-height: 1.25; }
    @media (max-width: 575.98px) {
        .stat-card-clean { min-height: 92px; padding: .85rem; gap: 10px; }
        .attendance-stat-icon { width: 40px; height: 40px; flex-basis: 40px; font-size: 1rem; }
        .attendance-stat-value { font-size: 1.3rem; }
    }

    /* Toolbar Controls (sama seperti Manajemen Data Siswa) */
    .toolbar-container {
        background: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 10px;
        padding: 0.85rem 1rem;
    }

    .form-control-inst, .form-select-inst {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.84rem;
        color: #111827;
        padding: 0.45rem 0.75rem;
        transition: all 0.15s ease;
    }

    .form-control-inst:focus, .form-select-inst:focus {
        border-color: #0f442c;
        box-shadow: 0 0 0 3px rgba(15, 68, 44, 0.1);
        outline: none;
    }

    .btn-inst-outline {
        background-color: #ffffff;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.84rem;
        font-weight: 500;
        padding: 0.45rem 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }

    .btn-inst-outline:hover {
        background-color: #f9fafb;
        border-color: #9ca3af;
        color: #111827;
    }

    /* Quick Filter Pills Gender */
    .gender-pill-btn {
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #4b5563;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.35rem 0.85rem;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .gender-pill-btn:hover {
        background: #f3f4f6;
        color: #111827;
    }
    .gender-pill-btn.active {
        background: #0f442c !important;
        color: #ffffff !important;
        border-color: #0f442c !important;
    }
    .gender-pill-btn.pill-putra.active {
        background: #1e40af !important;
        border-color: #1e40af !important;
    }
    .gender-pill-btn.pill-putri.active {
        background: #9d174d !important;
        border-color: #9d174d !important;
    }

    /* Badges Jenis Kelamin */
    .badge-jk-putra {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.28rem 0.65rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-jk-putri {
        background-color: #fdf2f8;
        color: #be185d;
        border: 1px solid #fbcfe8;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.28rem 0.65rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* Tabel scroll */
    .table-responsive-absensi {
        max-height: max(320px, calc(100vh - 460px));
        overflow-y: auto;
    }

    #tableKehadiran thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #f8fafc;
        box-shadow: inset 0 -1px 0 #e2e8f0;
    }
</style>
@endpush

@section('content')
<!-- ================= HEADER HALAMAN ================= -->
<div class="mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Absensi Santri Pengajian Malam</h3>
            <p class="text-muted small mb-0">Pencatatan presensi kehadiran santri per rombel, kelas, dan jenis kelamin.</p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.absensis.export.excel') }}" id="btnExportAbsensi" class="btn btn-inst-outline btn-sm d-inline-flex align-items-center gap-1">
                <i data-lucide="file-spreadsheet" style="width:15px;height:15px;" class="text-success"></i>
                <span>Export Excel</span>
            </a>

            <div class="d-flex align-items-center gap-2 flex-wrap px-3 py-2 rounded-3 border bg-white">
                <i data-lucide="calendar-check" class="text-success" style="width:16px;height:16px;"></i>
                @if($jadwal)
                    <span class="small text-muted">Sesi absensi otomatis:</span>
                    <strong class="small text-dark">
                        {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}
                        — {{ $jadwal->tema }}
                    </strong>
                @else
                    <strong class="small text-muted">Belum ada jadwal pengajian. Tambahkan jadwal terlebih dahulu.</strong>
                @endif
            </div>
        </div>
    </div>
</div>

@if($jadwal)
<div class="card border-light-subtle mb-3">
    <div class="card-body py-3 px-3">
        <form method="POST" action="{{ route('admin.absensis.update-pendamping', $jadwal) }}" class="row g-2 align-items-end">
            @csrf
            @method('PUT')
            <div class="col-12 col-lg-9">
                @include('admin.jadwals._pendamping', ['selectedPendamping' => $jadwal->pendamping, 'gurus' => $gurus])
            </div>
            <div class="col-12 col-lg-3">
                <button type="submit" class="btn btn-kurma-primary text-white w-100 mb-1">Simpan Pendamping</button>
            </div>
        </form>
    </div>
</div>

@if($jadwal->pendampingGurus->isNotEmpty())
<div class="card border-light-subtle mb-3">
    <div class="card-header bg-white py-2 px-3">
        <strong class="small">Kehadiran Guru Pendamping</strong>
        <span class="text-muted small">— {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}</span>
    </div>
    <div class="card-body p-3">
        <form method="POST" action="{{ route('admin.absensis.update-kehadiran-pendamping', $jadwal) }}">
            @csrf
            @method('PUT')
            <div class="row g-2">
                @foreach($jadwal->pendampingGurus as $guru)
                    @php $statusPendamping = $absensiPendamping->firstWhere('guru_id', $guru->id); @endphp
                    <div class="col-12 col-md-6 col-xl-4">
                        <label class="form-label small fw-semibold mb-1">{{ $guru->nama }}</label>
                        <select name="status[{{ $guru->id }}]" class="form-select form-select-sm" required>
                            <option value="" {{ !$statusPendamping ? 'selected' : '' }} disabled>Pilih status</option>
                            @foreach(['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alfa' => 'Alfa'] as $value => $label)
                                <option value="{{ $value }}" {{ ($statusPendamping->status ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-outline-success btn-sm mt-3">Simpan Kehadiran Pendamping</button>
        </form>
    </div>
</div>
@endif
@endif

<!-- ================= 4 RINGKASAN DATA PRESENSI (DINAMIS SESUAI FILTER) ================= -->
<div class="kurma-summary-strip mb-4">
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Total Santri</div>
        <div class="fs-5 fw-bold text-dark"><span id="statTotal">{{ $totalPeserta }}</span> <small class="fs-6 fw-normal text-muted">Santri</small></div>
        <div class="kurma-subtitle" id="statTotalDesc">Santri sesuai filter</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Sudah Hadir</div>
        <div class="fs-5 fw-bold text-dark"><span id="statHadir">{{ $hadirCount }}</span> <small class="fs-6 fw-normal text-muted">Santri</small></div>
        <div class="kurma-subtitle">Tercatat hadir</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Belum Hadir</div>
        <div class="fs-5 fw-bold text-dark"><span id="statBelumHadir">{{ $belumHadirCount }}</span> <small class="fs-6 fw-normal text-muted">Santri</small></div>
        <div class="kurma-subtitle">Belum mengisi presensi</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Izin / Sakit / Alfa</div>
        <div class="fs-5 fw-bold text-dark"><span id="statLain">{{ $izinCount + $sakitCount + $alfaCount }}</span> <small class="fs-6 fw-normal text-muted">Santri</small></div>
        <div class="kurma-subtitle">Keterangan berhalangan</div>
    </div>
</div>

<!-- ================= TOOLBAR FILTER & PENCARIAN ================= -->
<div class="toolbar-container shadow-sm mb-3">
    <!-- Baris 1: Filter Cepat Gender (Pill Tabs) -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-2 mb-2 border-bottom">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="small fw-bold text-secondary text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Filter Gender:</span>
            <button type="button" class="gender-pill-btn active" data-gender="" id="pillAll">
                <i class="fa-solid fa-venus-mars"></i> Semua (<span id="countPillAll">{{ $totalSantriAll }}</span>)
            </button>
            <button type="button" class="gender-pill-btn pill-putra" data-gender="Laki-laki" id="pillPutra">
                <i class="fa-solid fa-mars"></i> Laki-laki / Putra (<span id="countPillPutra">{{ $totalPutra }}</span>)
            </button>
            <button type="button" class="gender-pill-btn pill-putri" data-gender="Perempuan" id="pillPutri">
                <i class="fa-solid fa-venus"></i> Perempuan / Putri (<span id="countPillPutri">{{ $totalPutri }}</span>)
            </button>
        </div>

        <div class="text-muted small">
            <span id="filterSummary">Menampilkan semua santri</span>
        </div>
    </div>

    <!-- Baris 2: Input Pencarian & Dropdown Filters -->
    <div class="d-flex flex-wrap align-items-center gap-2">
        <!-- Pencarian Nama / NIS -->
        <div class="position-relative flex-grow-1" style="min-width: 220px;">
            <i data-lucide="search" style="width: 16px; height: 16px; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);" class="text-muted"></i>
            <input type="text" class="form-control-inst w-100 ps-4" id="searchTableInput" placeholder="Cari NIS atau nama santri..." value="{{ $searchQuery }}">
        </div>

        <!-- FILTER KELAS -->
        <div style="min-width: 130px;">
            <select class="form-select-inst w-100" id="filterKelas">
                <option value="">Semua Kelas</option>
                <option value="10" {{ $selectedKelas === '10' ? 'selected' : '' }}>Kelas 10</option>
                <option value="11" {{ $selectedKelas === '11' ? 'selected' : '' }}>Kelas 11</option>
                <option value="12" {{ $selectedKelas === '12' ? 'selected' : '' }}>Kelas 12</option>
            </select>
        </div>

        <!-- FILTER ROMBEL -->
        <div style="min-width: 170px;">
            <select class="form-select-inst w-100" id="filterRombelSelect">
                <option value="">Semua Rombel</option>
                @foreach($rombels as $r)
                    <option value="{{ $r->nama }}" {{ $selectedRombelNama === $r->nama ? 'selected' : '' }}>{{ $r->nama }}</option>
                @endforeach
            </select>
        </div>

        <!-- FILTER JENIS KELAMIN (Dropdown Lengkap) -->
        <div style="min-width: 170px;">
            <select class="form-select-inst w-100" id="filterJK">
                <option value="">Semua Gender</option>
                <option value="Laki-laki" {{ $selectedJK === 'Laki-laki' ? 'selected' : '' }}>Laki-laki (Putra)</option>
                <option value="Perempuan" {{ $selectedJK === 'Perempuan' ? 'selected' : '' }}>Perempuan (Putri)</option>
            </select>
        </div>

        <!-- TOMBOL RESET FILTER -->
        <button type="button" class="btn btn-inst-outline py-1 px-3" id="btnResetFilter" title="Reset Semua Filter">
            <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
            <span>Reset</span>
        </button>
    </div>
</div>

<!-- ================= DAFTAR SANTRI ================= -->
<div id="attendanceFeedback" class="alert d-none mb-3" role="status" aria-live="polite"></div>

<div class="kurma-card overflow-hidden">
    <!-- Header Tabel -->
    <div class="card-header bg-white border-bottom py-3 px-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <h6 class="kurma-section-title">Daftar Kehadiran Santri</h6>
                <span class="kurma-badge" id="filterCountBadge">
                    {{ $allStudents->count() }} dari {{ $allStudents->count() }} santri
                </span>
            </div>

            <div class="d-flex align-items-center gap-3 small text-muted">
                <span>Putra: <strong>{{ $totalPutra }}</strong></span>
                <span>Putri: <strong>{{ $totalPutri }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Tabel Data Santri -->
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-absensi">
            <table class="table table-hover align-middle w-100 mb-0" id="tableKehadiran">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 45px;">No.</th>
                        <th>Santri</th>
                        <th style="width: 95px;">Kelas</th>
                        <th style="width: 120px;">Rombel</th>
                        <th style="width: 135px;">Jenis Kelamin</th>
                        <th style="width: 110px;">Waktu Hadir</th>
                        <th class="text-center" style="width: 120px;">Status</th>
                        <th class="text-center" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.84rem;">
                    @forelse($allStudents as $index => $student)
                        @php
                            $absen = $absensis->firstWhere('user_id', $student->id);
                            $status = $absen ? $absen->status : 'belum';
                            $waktu = ($absen && $absen->waktu) ? date('H:i', strtotime($absen->waktu)) . ' WIB' : '--:--';
                            $rombelName = $student->rombel->nama ?? '-';
                            $avatarUrl = $student->avatar_url;
                            $jk = $student->jenis_kelamin ?? 'Laki-laki';
                        @endphp
                        <tr class="student-attendance-row" id="row-student-{{ $student->id }}" 
                            data-rombel="{{ $rombelName }}" 
                            data-kelas="{{ $student->kelas ?? '' }}" 
                            data-jk="{{ $jk }}"
                            data-status="{{ $status }}">
                            <td class="text-center text-muted row-number">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($avatarUrl)
                                        <img src="{{ $avatarUrl }}" class="avatar-santri border" alt="{{ $student->name }}">
                                    @else
                                        <div class="avatar-santri-badge text-white d-flex align-items-center justify-content-center fw-bold shadow-sm" style="background-color: {{ $student->avatar_color }}; width: 36px; height: 36px; border-radius: 50%; font-size: 0.75rem; flex-shrink: 0;">
                                            {{ $student->initials }}
                                        </div>
                                    @endif
                                    <div>
                                        <span class="fw-semibold text-dark d-block student-name" style="font-size: 0.86rem;">{{ $student->name }}</span>
                                        <small class="text-muted student-nis" style="font-size: 0.72rem;">NIS: {{ $student->nis ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border fw-medium" style="font-size: 0.74rem;">
                                    Kelas {{ $student->kelas ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border student-rombel-cell fw-semibold" style="font-size: 0.74rem;">
                                    {{ $rombelName }}
                                </span>
                            </td>
                            <td>
                                @if($jk === 'Perempuan')
                                    <span class="kurma-badge kurma-badge-danger">Perempuan</span>
                                @else
                                    <span class="kurma-badge kurma-badge-info">Laki-laki</span>
                                @endif
                            </td>
                            <td class="student-waktu text-secondary" style="font-size: 0.8rem;">{{ $waktu }}</td>
                            <td class="text-center student-status">
                                @if($status === 'hadir')
                                    <span class="kurma-badge kurma-badge-success">Hadir</span>
                                @elseif($status === 'izin')
                                    <span class="kurma-badge kurma-badge-info">Izin</span>
                                @elseif($status === 'sakit')
                                    <span class="kurma-badge kurma-badge-warning">Sakit</span>
                                @elseif($status === 'alfa')
                                    <span class="kurma-badge kurma-badge-danger">Alfa</span>
                                @else
                                    <span class="kurma-badge">Belum Hadir</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    @if($jadwal)
                                        <!-- Tombol Hadir Cepat -->
                                        <form action="{{ route('admin.absensis.manual') }}" method="POST" class="d-inline form-hadir {{ in_array($status, ['hadir', 'izin']) ? 'd-none' : '' }}">
                                            @csrf
                                            <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
                                            <input type="hidden" name="user_id" value="{{ $student->id }}">
                                            <input type="hidden" name="status" value="hadir">
                                            <button type="submit" class="btn btn-kurma-primary btn-sm" title="Tandai Hadir">
                                                Hadir
                                            </button>
                                        </form>

                                        <!-- Tombol Ubah Status Manual (Izin/Sakit/Alfa/Reset) -->
                                        <button type="button"
                                                class="btn btn-inst-outline btn-sm btn-edit-status"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditStatus"
                                                data-id="{{ $student->id }}"
                                                data-nama="{{ $student->name }}"
                                                data-current="{{ $status }}"
                                                data-record-id="{{ $absen->id ?? '' }}"
                                                data-reset-url="{{ $absen ? route('admin.absensis.destroy', $absen) : '' }}"
                                                title="Ubah status presensi"
                                                aria-label="Ubah status presensi">
                                            <i data-lucide="more-vertical"></i>
                                        </button>
                                    @else
                                        <span class="small text-muted">Pilih sesi</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div id="noMatchesRow" class="text-center py-4 text-muted small" style="display:none;">
            <i class="fa-solid fa-filter-circle-xmark me-1 text-secondary"></i>
            Tidak ada santri yang cocok dengan filter yang dipilih.
        </div>
    </div>
</div>

<!-- ================= MODAL UBAH STATUS MANUAL ================= -->
<div class="modal fade" id="modalEditStatus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-3 border-0 shadow">
            <div class="modal-header border-0 pb-0 px-3 pt-3">
                <h6 class="modal-title fw-bold text-dark">Ubah Status Kehadiran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="attendanceStatusForm" action="{{ route('admin.absensis.manual') }}" method="POST">
                @csrf
                <input type="hidden" name="jadwal_id" value="{{ $jadwal->id ?? '' }}">
                <input type="hidden" name="user_id" id="modalUserId">

                <div class="modal-body px-3 py-3">
                    <p class="text-muted small mb-2">Santri: <strong class="text-dark" id="modalNamaSantri">-</strong></p>

                    <div class="d-flex flex-column gap-2">
                        <label class="form-check p-2 rounded-3 border d-flex align-items-center gap-2 cursor-pointer mb-0">
                            <input class="form-check-input ms-0 me-2" type="radio" name="status" value="hadir" id="optHadir" required>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">Hadir</span>
                            <span class="small text-secondary">Tepat Waktu</span>
                        </label>
                        <label class="form-check p-2 rounded-3 border d-flex align-items-center gap-2 cursor-pointer mb-0">
                            <input class="form-check-input ms-0 me-2" type="radio" name="status" value="izin" id="optIzin">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2">Izin</span>
                            <span class="small text-secondary">Ada Surat / Konfirmasi</span>
                        </label>
                        <label class="form-check p-2 rounded-3 border d-flex align-items-center gap-2 cursor-pointer mb-0">
                            <input class="form-check-input ms-0 me-2" type="radio" name="status" value="sakit" id="optSakit">
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2">Sakit</span>
                            <span class="small text-secondary">Kondisi Kurang Sehat</span>
                        </label>
                        <label class="form-check p-2 rounded-3 border d-flex align-items-center gap-2 cursor-pointer mb-0">
                            <input class="form-check-input ms-0 me-2" type="radio" name="status" value="alfa" id="optAlfa">
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2">Alfa</span>
                            <span class="small text-secondary">Tanpa Keterangan</span>
                        </label>
                    </div>
                </div>

                <div class="modal-footer border-0 px-3 pb-3 pt-0">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 me-auto d-none" id="btnResetStatus">
                        Reset Kehadiran
                    </button>
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kurma btn-sm rounded-pill px-3" {{ !$jadwal ? 'disabled' : '' }}>Simpan Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Inisialisasi DataTables untuk sorting kolom absensi tanpa mengganggu filter toolbar
        if ($.fn.DataTable) {
            $('#tableKehadiran').DataTable({
                paging: false,
                info: false,
                searching: false,
                columnDefs: [
                    { orderable: false, targets: [0, 7] }
                ],
                language: {
                    emptyTable: 'Belum ada data santri yang terdaftar.'
                }
            });
        }

        // Ikutkan filter aktif saat tombol Export Excel Absensi diklik
        $('#btnExportAbsensi').on('click', function(e) {
            e.preventDefault();
            const params = new URLSearchParams();
            if ($('#filterKelas').val()) params.set('kelas', $('#filterKelas').val());
            if ($('#filterRombelSelect').val()) params.set('rombel', $('#filterRombelSelect').val());
            if ($('#filterJK').val()) params.set('jenis_kelamin', $('#filterJK').val());
            if ($('#searchTableInput').val().trim()) params.set('search', $('#searchTableInput').val().trim());
            const baseUrl = "{{ route('admin.absensis.export.excel') }}";
            window.location.href = params.toString() ? baseUrl + '?' + params.toString() : baseUrl;
        });

        const $tableScroller = $('.table-responsive-absensi');
        const totalStudents = $('#tableKehadiran tbody .student-attendance-row').length;

        function normalizedClass(value) {
            const normalized = String(value || '').trim().toUpperCase().replace(/^KELAS\s*/, '');
            const roman = { X: '10', XI: '11', XII: '12' };
            return roman[normalized] || (normalized.match(/\d{1,2}/) || [''])[0];
        }

        // ================= PENGHITUNGAN DINAMIS & FILTER =================
        function updateTableDisplay(resetScroll = true) {
            const kelas = $('#filterKelas').val();
            const rombel = String($('#filterRombelSelect').val() || '').trim().toLocaleLowerCase('id');
            const jk = $('#filterJK').val();
            const query = String($('#searchTableInput').val() || '').trim().toLocaleLowerCase('id');

            let countVisible = 0;
            let countHadir = 0;
            let countBelum = 0;
            let countLain = 0;

            $('#tableKehadiran tbody .student-attendance-row').each(function() {
                const $row = $(this);
                const rowKelas = normalizedClass($row.attr('data-kelas'));
                const rowRombel = String($row.attr('data-rombel') || '').trim().toLocaleLowerCase('id');
                const rowJk = String($row.attr('data-jk') || '').trim();
                const rowStatus = String($row.attr('data-status') || 'belum').trim();
                const name = $row.find('.student-name').text().trim().toLocaleLowerCase('id');
                const nis = $row.find('.student-nis').text().replace(/^NIS:\s*/i, '').trim().toLocaleLowerCase('id');

                const visible = (!kelas || rowKelas === kelas)
                    && (!rombel || rowRombel === rombel)
                    && (!jk || rowJk === jk)
                    && (!query || name.includes(query) || nis.includes(query));

                $row.toggle(visible);
                if (visible) {
                    countVisible++;
                    $row.find('.row-number').text(countVisible);

                    // Hitung status real-time untuk santri yang sedang tampil
                    if (rowStatus === 'hadir') {
                        countHadir++;
                    } else if (rowStatus === 'izin' || rowStatus === 'sakit' || rowStatus === 'alfa') {
                        countLain++;
                    } else {
                        countBelum++;
                    }
                }
            });

            // Update Angka di Stat Card secara dinamis sesuai filter
            $('#statTotal').text(countVisible);
            $('#statHadir').text(countHadir);
            $('#statBelumHadir').text(countBelum);
            $('#statLain').text(countLain);

            // Update badge jumlah santri
            $('#filterCountBadge').text(countVisible + ' dari ' + totalStudents + ' santri');
            $('#noMatchesRow').toggle(totalStudents > 0 && countVisible === 0);

            // Update teks ringkasan filter aktif
            const selectedFilters = [];
            if (kelas) selectedFilters.push('Kelas ' + kelas);
            if (rombel) selectedFilters.push($('#filterRombelSelect option:selected').text().trim());
            if (jk) selectedFilters.push(jk === 'Laki-laki' ? 'Putra (Laki-laki)' : 'Putri (Perempuan)');
            if (query) selectedFilters.push('Pencarian: “' + $('#searchTableInput').val().trim() + '”');
            $('#filterSummary').text(selectedFilters.length ? 'Filter aktif: ' + selectedFilters.join(' · ') : 'Menampilkan semua santri');

            // Sinkronkan active state pada tombol pill gender
            $('.gender-pill-btn').removeClass('active');
            if (!jk) {
                $('#pillAll').addClass('active');
            } else if (jk === 'Laki-laki') {
                $('#pillPutra').addClass('active');
            } else if (jk === 'Perempuan') {
                $('#pillPutri').addClass('active');
            }

            if (resetScroll) $tableScroller.scrollTop(0);
        }

        // Event listener filter
        $('#filterKelas, #filterRombelSelect, #filterJK').on('change', function() { updateTableDisplay(); });
        $('#searchTableInput').on('input', function() { updateTableDisplay(); });

        // Event listener klik Pill Tabs Gender
        $('.gender-pill-btn').on('click', function() {
            const gender = $(this).data('gender');
            $('#filterJK').val(gender);
            updateTableDisplay();
        });

        // Event listener Reset Filter
        $('#btnResetFilter').on('click', function() {
            $('#filterKelas, #filterRombelSelect, #filterJK').val('');
            $('#searchTableInput').val('');
            $('.gender-pill-btn').removeClass('active');
            $('#pillAll').addClass('active');
            updateTableDisplay();
            $('#searchTableInput').trigger('focus');
        });

        function showFeedback(message, isError = false) {
            $('#attendanceFeedback')
                .toggleClass('alert-danger', isError)
                .toggleClass('alert-success', !isError)
                .removeClass('d-none')
                .text(message);
        }

        function renderAttendance($row, status, waktu, absensiId = '', resetUrl = '') {
            const styles = {
                hadir: 'bg-success-subtle text-success border-success-subtle',
                izin: 'bg-primary-subtle text-primary border-primary-subtle',
                sakit: 'bg-warning-subtle text-warning border-warning-subtle',
                alfa: 'bg-danger-subtle text-danger border-danger-subtle',
                belum: 'bg-light text-secondary'
            };
            const labels = { hadir: 'Hadir', izin: 'Izin', sakit: 'Sakit', alfa: 'Alfa', belum: 'Belum Hadir' };
            const $badge = $('<span>').addClass('badge border px-2 py-1 rounded-pill ' + (styles[status] || styles.belum)).css('font-size', '.72rem');
            if (status === 'hadir') $badge.append($('<i>').addClass('fa-solid fa-check me-1'));
            $badge.append(document.createTextNode(labels[status] || labels.belum));

            $row.attr('data-status', status);
            $row.find('.student-status').empty().append($badge);
            $row.find('.student-waktu').text(waktu ? waktu + ' WIB' : '--:--');
            $row.find('.form-hadir').toggleClass('d-none', status === 'hadir' || status === 'izin');

            const $editButton = $row.find('.btn-edit-status');
            $editButton.attr('data-current', status).data('current', status);
            $editButton.attr('data-record-id', absensiId || '').data('record-id', absensiId || '');
            $editButton.attr('data-reset-url', resetUrl || '').data('reset-url', resetUrl || '');

            // Re-evaluasi stat cards
            updateTableDisplay(false);
        }

        function handleAttendanceError(xhr) {
            showFeedback(xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Perubahan absensi gagal disimpan. Coba lagi.', true);
        }

        // Tandai Hadir secara instan AJAX
        $(document).on('submit', '.form-hadir', function(event) {
            event.preventDefault();
            const $form = $(this);
            const $button = $form.find('button[type="submit"]').prop('disabled', true);
            const $row = $form.closest('.student-attendance-row');

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                success: function(response) {
                    renderAttendance($row, response.status, response.waktu, response.absensi_id, response.reset_url);
                    showFeedback('Kehadiran santri berhasil dicatat.');
                },
                error: handleAttendanceError,
                complete: function() { $button.prop('disabled', false); }
            });
        });

        let activeAttendanceRow = null;
        $('#modalEditStatus').on('show.bs.modal', function(event) {
            const $trigger = $(event.relatedTarget);
            activeAttendanceRow = $trigger.closest('.student-attendance-row');
            const current = $trigger.attr('data-current');

            $('#modalUserId').val($trigger.attr('data-id'));
            $('#modalNamaSantri').text($trigger.attr('data-nama'));
            $('input[name="status"]').prop('checked', false);
            if (current !== 'belum') {
                $('#opt' + current.charAt(0).toUpperCase() + current.slice(1)).prop('checked', true);
            }

            const resetUrl = $trigger.attr('data-reset-url');
            $('#btnResetStatus').toggleClass('d-none', !resetUrl).data('url', resetUrl || '');
        });

        $('#attendanceStatusForm').on('submit', function(event) {
            event.preventDefault();
            const $form = $(this);
            const $submit = $form.find('button[type="submit"]').prop('disabled', true);

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                success: function(response) {
                    renderAttendance(activeAttendanceRow, response.status, response.waktu, response.absensi_id, response.reset_url);
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditStatus')).hide();
                    showFeedback('Status kehadiran diperbarui menjadi ' + response.status_label + '.');
                },
                error: handleAttendanceError,
                complete: function() { $submit.prop('disabled', false); }
            });
        });

        $('#btnResetStatus').on('click', function() {
            const $button = $(this).prop('disabled', true);
            const resetUrl = $button.data('url');
            const token = $('#attendanceStatusForm input[name="_token"]').val();

            $.ajax({
                url: resetUrl,
                method: 'DELETE',
                data: { _token: token },
                dataType: 'json',
                success: function(response) {
                    renderAttendance(activeAttendanceRow, 'belum', null);
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditStatus')).hide();
                    showFeedback(response.message);
                },
                error: handleAttendanceError,
                complete: function() { $button.prop('disabled', false); }
            });
        });

        // Inisialisasi awal
        updateTableDisplay(false);
    });
</script>
@endpush
