@extends('layouts.app')

@section('page-title', 'Kelola Jadwal dan Agenda')

@section('breadcrumb')
    <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Kelola Jadwal dan Agenda</li>
@endsection

@section('content')
<style>
    .schedule-manage { max-width: 1280px; margin: 0 auto; }
    .schedule-card { 
        background: #ffffff; 
        border: 1px solid #e2e8f0; 
        border-radius: 12px; 
        padding: 22px 24px; 
    }
    .schedule-title { 
        font-size: 1.15rem; 
        font-weight: 700; 
        color: #0f172a; 
        margin-bottom: 1.25rem; 
    }
    .form-label-custom { 
        font-size: 0.85rem; 
        font-weight: 600; 
        color: #334155; 
        margin-bottom: 6px; 
    }
    .form-control-custom, .form-select-custom { 
        border: 1px solid #cbd5e1; 
        border-radius: 8px; 
        font-size: 0.88rem; 
        color: #1e293b; 
        min-height: 44px; 
        transition: all 0.15s ease; 
    }
    .form-control-custom:focus, .form-select-custom:focus { 
        border-color: #0d3824; 
        box-shadow: 0 0 0 3px rgba(13, 56, 36, 0.12); 
    }
    .room-table th { 
        background-color: #f8fafc; 
        font-size: 0.78rem; 
        font-weight: 700; 
        text-transform: uppercase; 
        letter-spacing: 0.6px; 
        color: #475569; 
        border-bottom: 1px solid #e2e8f0; 
        padding: 12px 16px; 
    }
    .room-table td { 
        font-size: 0.88rem; 
        color: #1e293b; 
        border-bottom: 1px solid #f1f5f9; 
        padding: 14px 16px; 
    }
    .btn-action-edit { 
        background-color: #ffffff; 
        color: #0d3824; 
        border: 1px solid #cbd5e1; 
        border-radius: 6px; 
        font-size: 0.8rem; 
        font-weight: 600; 
        padding: 4px 12px; 
    }
    .btn-action-edit:hover { 
        background-color: #f1f5f9; 
        border-color: #94a3b8; 
    }
    .btn-action-delete { 
        background-color: #ffffff; 
        color: #ef4444; 
        border: 1px solid #fecaca; 
        border-radius: 6px; 
        font-size: 0.8rem; 
        font-weight: 600; 
        padding: 4px 12px; 
    }
    .btn-action-delete:hover { 
        background-color: #fef2f2; 
        border-color: #f87171; 
    }
</style>

<div class="schedule-manage pb-5">
    <div class="page-header-block">
        <div>
            <h2 class="page-header-title">Kelola Jadwal dan Agenda</h2>
            <p class="page-header-subtitle">Atur pemateri, peserta, guru pendamping, dan pembagian ruangan kajian malam</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.jadwals.export.excel') }}" class="btn btn-inst-outline d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-file-excel text-success"></i>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.jadwals.create') }}" class="btn btn-kurma-primary d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Jadwal Baru</span>
            </a>
            <a href="#pembagian-ruangan" class="btn btn-inst-outline d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-door-open" style="color: #0f442c;"></i>
                <span>Kelola Pembagian Ruangan</span>
            </a>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 mb-3" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- ================= CARD 1: PENGATURAN PESERTA & PENDAMPING KAJIAN (SCREENSHOT 2) ================= -->
    <div class="schedule-card shadow-sm mb-4">
        <h3 class="schedule-title">Pengaturan Peserta &amp; Pendamping Kajian</h3>

        @if($jadwalAktif)
            <form action="{{ route('admin.jadwals.pengaturan') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="jadwal_id" value="{{ $jadwalAktif->id }}">

                <!-- Row 1: Peserta, Pemateri, Penanggung Jawab -->
                <div class="row g-3 mb-3">
                    <!-- Peserta -->
                    <div class="col-md-4">
                        <label class="form-label-custom" for="peserta">Peserta</label>
                        <select class="form-select form-select-custom w-100" id="peserta" name="peserta" required>
                            @php $pesertaVal = old('peserta', $jadwalAktif->peserta ?? 'Putra XI'); @endphp
                            <option value="Putra XI" {{ $pesertaVal == 'Putra XI' ? 'selected' : '' }}>Putra XI</option>
                            <option value="Putri XI" {{ $pesertaVal == 'Putri XI' ? 'selected' : '' }}>Putri XI</option>
                            <option value="Putra X" {{ $pesertaVal == 'Putra X' ? 'selected' : '' }}>Putra X</option>
                            <option value="Putri X" {{ $pesertaVal == 'Putri X' ? 'selected' : '' }}>Putri X</option>
                            <option value="Putra XII" {{ $pesertaVal == 'Putra XII' ? 'selected' : '' }}>Putra XII</option>
                            <option value="Putri XII" {{ $pesertaVal == 'Putri XII' ? 'selected' : '' }}>Putri XII</option>
                            <option value="Semua Santri" {{ $pesertaVal == 'Semua Santri' ? 'selected' : '' }}>Semua Santri</option>
                        </select>
                    </div>

                    <!-- Pemateri -->
                    <div class="col-md-4">
                        <label class="form-label-custom" for="ustadz_id">Pemateri</label>
                        <select class="form-select form-select-custom w-100" id="ustadz_id" name="ustadz_id" required>
                            @foreach($ustadzs as $ustadz)
                                <option value="{{ $ustadz->id }}" {{ old('ustadz_id', $jadwalAktif->ustadz_id) == $ustadz->id ? 'selected' : '' }}>
                                    {{ $ustadz->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Penanggung Jawab -->
                    <div class="col-md-4">
                        <label class="form-label-custom" for="penanggung_jawab">Penanggung Jawab</label>
                        <select class="form-select form-select-custom w-100" id="penanggung_jawab" name="penanggung_jawab" required>
                            @php $pjVal = old('penanggung_jawab', $jadwalAktif->penanggung_jawab ?? 'Koordinator Putra'); @endphp
                            <option value="Koordinator Putra" {{ $pjVal == 'Koordinator Putra' ? 'selected' : '' }}>Koordinator Putra</option>
                            <option value="Koordinator Putri" {{ $pjVal == 'Koordinator Putri' ? 'selected' : '' }}>Koordinator Putri</option>
                            <option value="Ketua DKM" {{ $pjVal == 'Ketua DKM' ? 'selected' : '' }}>Ketua DKM</option>
                            <option value="Panitia Pengajian" {{ $pjVal == 'Panitia Pengajian' ? 'selected' : '' }}>Panitia Pengajian</option>
                        </select>
                    </div>
                </div>

                <!-- Row 2: Pendamping Utama (Komponen Chips & Opsi 2 Dropdown) -->
                <div class="mb-3">
                    @php 
                        $currentPendamping = old('pendamping', $jadwalAktif->pendamping); 
                    @endphp
                    @include('admin.jadwals._pendamping', ['selectedPendamping' => $currentPendamping, 'gurus' => $gurus])
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-kurma-primary text-white px-4 py-2 rounded-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Pengaturan</span>
                    </button>
                </div>
            </form>
        @else
            <div class="alert alert-info mb-0 rounded-3">
                <i class="fa-solid fa-circle-info me-2"></i> Belum ada jadwal aktif. Silakan tambahkan jadwal terlebih dahulu.
            </div>
        @endif
    </div>

    <!-- ================= CARD 2: KELOLA PEMBAGIAN RUANGAN (SCREENSHOT 2) ================= -->
    <div class="schedule-card shadow-sm" id="pembagian-ruangan">
        @php
            $totalRombel = 0;
            foreach ($pembagianRuangans as $r) {
                if ($r->rombel_1) $totalRombel++;
                if ($r->rombel_2) $totalRombel++;
            }
        @endphp
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h3 class="schedule-title mb-0">
                Kelola Pembagian Ruangan <span class="fw-normal text-muted" style="font-size: 1rem;">(Total {{ $totalRombel ?: $pembagianRuangans->count() }} Rombel)</span>
            </h3>
        </div>

        <div class="table-responsive rounded-3 border mb-3">
            <table class="table room-table align-middle w-100 mb-0" id="table-ruangan">
                <thead>
                    <tr>
                        <th style="width: 180px;">RUANGAN</th>
                        <th>ROMBEL 1 &amp; ROMBEL 2</th>
                        <th>SESI KAJIAN</th>
                        <th class="text-center" style="width: 140px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pembagianRuangans as $ruangan)
                        <tr>
                            <td class="fw-bold text-dark">{{ $ruangan->nama_ruang }}</td>
                            <td>
                                @if($ruangan->rombel_1 || $ruangan->rombel_2)
                                    <span class="badge bg-light text-dark border px-2 py-1 fw-medium" style="font-size: 0.82rem;">
                                        {{ $ruangan->rombel_1 ?: '-' }}{{ $ruangan->rombel_2 ? ' & ' . $ruangan->rombel_2 : '' }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($ruangan->jadwal)
                                    {{ \Carbon\Carbon::parse($ruangan->jadwal->tanggal)->translatedFormat('d M Y') }} — {{ $ruangan->jadwal->tema }}
                                @else
                                    <span class="text-muted">Semua sesi</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-action-edit me-1" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEditRuangan" 
                                    data-id="{{ $ruangan->id }}" 
                                    data-jadwalid="{{ $ruangan->jadwal_id }}"
                                    data-name="{{ $ruangan->nama_ruang }}" 
                                    data-rombel1="{{ $ruangan->rombel_1 }}" 
                                    data-rombel2="{{ $ruangan->rombel_2 }}">
                                    Edit
                                </button>
                                <form action="{{ route('admin.pembagian-ruangans.destroy', $ruangan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ruangan ini?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="button" class="btn btn-kurma-primary text-white px-3 py-2 rounded-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahRuangan" style="font-size: 0.88rem;">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Ruangan</span>
        </button>
    </div>

    <!-- ================= CARD 3: DAFTAR JADWAL PENGAJIAN (DATATABLES) ================= -->
    <div class="schedule-card shadow-sm mt-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h3 class="schedule-title mb-0">Daftar Jadwal Pengajian</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100" id="table-jadwal">
                <thead>
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>Tema Kajian</th>
                        <th>Ustadz Pemateri</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tempat</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Jadwal -->
<div class="modal fade" id="modalDetailJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark">Detail Jadwal Pengajian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 py-3 small">
                <div class="mb-2"><span class="text-muted d-block">Tema Kajian</span><strong id="detailTema">-</strong></div>
                <div class="mb-2"><span class="text-muted d-block">Ustadz Pemateri</span><strong id="detailUstadz">-</strong></div>
                <div class="mb-2"><span class="text-muted d-block">Tanggal &amp; Waktu</span><strong id="detailTanggal">-</strong> (<span id="detailWaktu">-</span>)</div>
                <div class="mb-2"><span class="text-muted d-block">Tempat</span><strong id="detailTempat">-</strong></div>
                <div><span class="text-muted d-block">Status</span><strong id="detailStatus">-</strong></div>
            </div>
            <div class="modal-footer border-top px-4 py-2">
                <button type="button" class="btn btn-inst-outline btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH RUANGAN ================= -->
<div class="modal fade" id="modalTambahRuangan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="fa-solid fa-door-open text-success"></i>
                    Tambah Pembagian Ruangan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.pembagian-ruangans.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label-custom">Nama / Nomor Ruangan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-custom w-100" name="nama_ruang" placeholder="Contoh: Ruang 01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Sesi Kajian</label>
                        <select class="form-select form-control-custom" name="jadwal_id">
                            <option value="">Semua sesi</option>
                            @foreach($jadwals as $jadwal)
                                <option value="{{ $jadwal->id }}">{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }} — {{ $jadwal->tema }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label-custom">Rombel 1</label>
                            <input type="text" class="form-control form-control-custom w-100" name="rombel_1" placeholder="PPLG XI-1">
                        </div>
                        <div class="col-6">
                            <label class="form-label-custom">Rombel 2</label>
                            <input type="text" class="form-control form-control-custom w-100" name="rombel_2" placeholder="PPLG XI-2">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kurma-primary text-white">Simpan Ruangan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL EDIT RUANGAN ================= -->
<div class="modal fade" id="modalEditRuangan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-success"></i>
                    Edit Pembagian Ruangan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formEditRuangan">
                @csrf
                @method('PUT')
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label-custom">Nama / Nomor Ruangan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-custom w-100" name="nama_ruang" id="editNamaRuang" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Sesi Kajian</label>
                        <select class="form-select form-control-custom" name="jadwal_id" id="editJadwalRuangan">
                            <option value="">Semua sesi</option>
                            @foreach($jadwals as $jadwal)
                                <option value="{{ $jadwal->id }}">{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }} — {{ $jadwal->tema }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label-custom">Rombel 1</label>
                            <input type="text" class="form-control form-control-custom w-100" name="rombel_1" id="editRombel1">
                        </div>
                        <div class="col-6">
                            <label class="form-label-custom">Rombel 2</label>
                            <input type="text" class="form-control form-control-custom w-100" name="rombel_2" id="editRombel2">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kurma-primary text-white">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi DataTables Pembagian Ruangan
    if ($.fn.DataTable) {
        $('#table-ruangan').DataTable({
            language: {
                search: 'Cari ruangan:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ ruangan',
                infoEmpty: 'Belum ada data pembagian ruangan.',
                zeroRecords: 'Data ruangan tidak ditemukan.',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Lanjut', previous: 'Kembali' }
            }
        });

        // Inisialisasi DataTables Daftar Jadwal Pengajian
        $('#table-jadwal').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.jadwals.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'tema', name: 'tema' },
                { data: 'ustadz_nama', name: 'ustadz.nama', orderable: false },
                { data: 'tanggal', name: 'tanggal' },
                { data: 'waktu', name: 'waktu_mulai', searchable: false },
                { data: 'tempat', name: 'tempat' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end text-nowrap' }
            ],
            order: [[3, 'desc']],
            language: {
                search: 'Cari jadwal:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ jadwal',
                infoEmpty: 'Belum ada jadwal pengajian.',
                zeroRecords: 'Jadwal tidak ditemukan.',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Lanjut', previous: 'Kembali' }
            },
            drawCallback: function() {
                if (typeof lucide !== 'undefined') lucide.createIcons();
            }
        });
    }

    // Isi modal detail jadwal saat tombol Detail diklik
    $(document).on('click', '.btn-detail', function() {
        $('#detailTema').text($(this).data('tema') || '-');
        $('#detailUstadz').text($(this).data('ustadz') || '-');
        $('#detailTanggal').text($(this).data('tanggal') || '-');
        $('#detailWaktu').text($(this).data('waktu') || '-');
        $('#detailTempat').text($(this).data('tempat') || '-');
        $('#detailStatus').text($(this).data('status') || '-');
        new bootstrap.Modal(document.getElementById('modalDetailJadwal')).show();
    });

    const editModal = document.getElementById('modalEditRuangan');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function(event) {
            const btn = event.relatedTarget;
            const form = document.getElementById('formEditRuangan');
            form.action = "{{ url('/admin/pembagian-ruangans') }}/" + btn.dataset.id;
            document.getElementById('editJadwalRuangan').value = btn.dataset.jadwalid || '';
            document.getElementById('editNamaRuang').value = btn.dataset.name || '';
            document.getElementById('editRombel1').value = btn.dataset.rombel1 || '';
            document.getElementById('editRombel2').value = btn.dataset.rombel2 || '';
        });
    }
});
</script>
@endpush
