@extends('layouts.app')

@section('page-title', 'Kelola Pemesanan Makan & Periode')

@section('content')
<div class="page-header-block">
    <div>
        <h4 class="kurma-title">Kelola Pemesanan Makan &amp; Periode</h4>
        <p class="kurma-subtitle">Atur periode pembukaan konsumsi dan pantau rekap pesanan per rombel</p>
    </div>
</div>

<div class="kurma-summary-strip mb-4" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Total Porsi Terpesan</div>
        <div class="fs-5 fw-bold text-dark">{{ $totalPorsi }} porsi</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Rombel Sudah Input</div>
        <div class="fs-5 fw-bold text-dark">{{ $totalRombelMemesan }} kelas</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Menu Pengajian Aktif</div>
        <div class="fw-bold text-dark text-truncate" title="{{ $periode->menu_makanan ?? 'Belum Ditentukan' }}">{{ $periode->menu_makanan ?? 'Belum Ditentukan' }}</div>
        <div class="kurma-subtitle">Batas: {{ $periode ? date('H:i', strtotime($periode->batas_input)) . ' WIB' : '-' }}</div>
    </div>
</div>

<div class="row g-4">
    <!-- FORM BUKA / ATUR PERIODE MAKAN BARU -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0 text-dark">Atur Periode Makan Baru</h6>
            </div>
            <div class="card-body px-4 py-4">
                <form action="{{ route('admin.periode-makans.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label required small fw-semibold">Tanggal Buka</label>
                        <input type="date" name="tanggal_buka" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required small fw-semibold">Tanggal Tutup</label>
                        <input type="date" name="tanggal_tutup" class="form-control" value="{{ date('Y-m-d', strtotime('+3 days')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required small fw-semibold">Batas Jam Input (WIB)</label>
                        <input type="time" name="batas_input" class="form-control" value="15:00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required small fw-semibold">Menu Makanan Pengajian Kali Ini</label>
                        <input type="text" name="menu_makanan" class="form-control" placeholder="Contoh: Nasi Ayam Bakar Madu + Lalapan" value="{{ old('menu_makanan', $periode->menu_makanan ?? '') }}" required>
                        <small class="text-muted" style="font-size: 0.72rem;">Menu ini tampil otomatis di akun santri.</small>
                    </div>
                    <button type="submit" class="btn btn-kurma-primary w-100 mt-1">
                        <i class="fa-solid fa-save me-1"></i> Aktifkan Periode
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- TABEL REKAP PESANAN MAKAN SELURUH ROMBEL -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Rekap Seluruh Pesanan Makan</h6>
                    <small class="text-muted">Pemesanan makan santri per rombel</small>
                </div>
                <form action="{{ route('admin.pesanan-makans.export.excel') }}" method="GET" class="d-flex align-items-center gap-2">
                    <select name="periode_makan_id" class="form-select form-select-sm" aria-label="Pilih periode untuk ekspor" required>
                        <option value="">Pilih periode</option>
                        @foreach ($periodes as $opsiPeriode)
                            <option value="{{ $opsiPeriode->id }}">
                                {{ \Carbon\Carbon::parse($opsiPeriode->tanggal_buka)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($opsiPeriode->tanggal_tutup)->translatedFormat('d M Y') }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-kurma-primary btn-sm text-nowrap" {{ $periodes->isEmpty() ? 'disabled' : '' }}>
                        <i class="fa-solid fa-file-excel me-1"></i> Export Excel
                    </button>
                </form>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle w-100" id="table-admin-pesanan">
                        <thead>
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th>Perwakilan</th>
                                <th>Rombel</th>
                                <th>Makanan</th>
                                <th>Porsi</th>
                                <th>Catatan</th>
                                <th>Waktu Masuk</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#table-admin-pesanan').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.pesanan-makans.index') }}",
            language: {
                search: "Cari data:",
                lengthMenu: "Tampilkan _MENU_",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                zeroRecords: "Belum ada pesanan masuk"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'pemesan', name: 'user.name' },
                { data: 'rombel_nama', name: 'rombel.nama' },
                { data: 'nama_makanan', name: 'nama_makanan' },
                { data: 'jumlah', name: 'jumlah' },
                { data: 'catatan', name: 'catatan' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ]
        });
    });
</script>
@endpush

