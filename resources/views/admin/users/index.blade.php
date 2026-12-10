@extends('layouts.app')

@section('page-title', 'Manajemen Data Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Manajemen Data Siswa</li>
@endsection

@push('styles')
<style>
    /* Styling Institutional Minimalist Dashboard */
    .stat-card-inst {
        background-color: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 12px;
        padding: 0.9rem 1.05rem;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        transition: border-color 0.15s ease;
    }

    .stat-card-inst:hover {
        border-color: #cbd5d0;
    }

    .stat-card-label {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }

    .stat-card-value {
        font-size: 1.45rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.15;
        font-variant-numeric: tabular-nums;
    }

    .stat-card-sub {
        font-size: 0.7rem;
        color: #9ca3af;
        margin-top: 0.15rem;
    }

    /* Toolbar Controls */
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

    /* Table Institutional Styling */
    .table-inst-card {
        background: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 12px;
        overflow: hidden;
    }

    .table-inst {
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-inst thead th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
        vertical-align: middle;
    }

    .table-inst tbody td {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.84rem;
        vertical-align: middle;
    }

    .table-inst tbody tr:hover td {
        background-color: #fafbfc;
    }

    /* Tabel discroll sendiri, navbar & toolbar tetap diam */
    .table-scroll-siswa {
        max-height: max(240px, calc(100vh - 450px));
        overflow-y: auto;
    }

    #tableSiswa thead th {
        position: sticky;
        top: 0;
        z-index: 2;
    }

    /* Drag & Drop Dropzone */
    .dropzone-import {
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        background-color: #f8fafc;
        padding: 2rem 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .dropzone-import:hover, .dropzone-import.dragover {
        border-color: #0d3824;
        background-color: #f0fdf4;
    }
</style>
@endpush

@section('content')
<!-- ================= HEADER HALAMAN ================= -->
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.4px;">Manajemen Data Siswa</h4>
    <p class="text-muted small mb-0">Kelola informasi dan data seluruh siswa SMK Wikrama yang terdaftar dalam sistem KURMA.</p>
</div>

<!-- ================= A. STATISTIK RINGKAS ================= -->
<div class="row g-3 mb-4">
    <!-- Total Siswa -->
    <div class="col-6 col-md-3">
        <div class="stat-card-inst shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="stat-card-label">Total Siswa</span>
                <i data-lucide="users" style="width: 18px; height: 18px;" class="text-secondary"></i>
            </div>
            <div class="stat-card-value" id="statTotal">{{ $totalSiswa }}</div>
            <div class="stat-card-sub">Total santri terdaftar</div>
        </div>
    </div>

    <!-- Laki-laki -->
    <div class="col-6 col-md-3">
        <div class="stat-card-inst shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="stat-card-label">Laki-laki</span>
                <i data-lucide="user" style="width: 18px; height: 18px;" class="text-primary"></i>
            </div>
            <div class="stat-card-value" id="statLaki">{{ $totalLaki }}</div>
            <div class="stat-card-sub">Santri ikhwan / putra</div>
        </div>
    </div>

    <!-- Perempuan -->
    <div class="col-6 col-md-3">
        <div class="stat-card-inst shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="stat-card-label">Perempuan</span>
                <i data-lucide="user-check" style="width: 18px; height: 18px;" class="text-danger"></i>
            </div>
            <div class="stat-card-value" id="statPerempuan">{{ $totalPerempuan }}</div>
            <div class="stat-card-sub">Santri akhwat / putri</div>
        </div>
    </div>

    <!-- Total Rombel -->
    <div class="col-6 col-md-3">
        <div class="stat-card-inst shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <span class="stat-card-label">Total Rombel</span>
                <i data-lucide="layers" style="width: 18px; height: 18px;" class="text-secondary"></i>
            </div>
            <div class="stat-card-value" id="statRombel">{{ $totalRombel }}</div>
            <div class="stat-card-sub">Daftar rombel aktif</div>
        </div>
    </div>
</div>

<!-- ================= B. TOOLBAR PENCARIAN & FILTER (TANPA RAYON) ================= -->
<div class="toolbar-container shadow-sm mb-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <!-- Area Filter & Search Kiri -->
        <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <!-- Search NIS / Nama -->
            <div class="position-relative" style="min-width: 240px;">
                <i data-lucide="search" style="width: 16px; height: 16px; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);" class="text-muted"></i>
                <input type="text" class="form-control-inst w-100 ps-4" id="searchKeyword" placeholder="Cari NIS atau nama siswa...">
            </div>

            <!-- Filter Kelas -->
            <div style="min-width: 130px;">
                <select class="form-select-inst w-100" id="filterKelas">
                    <option value="">Semua Kelas</option>
                    <option value="10">Kelas 10</option>
                    <option value="11">Kelas 11</option>
                    <option value="12">Kelas 12</option>
                </select>
            </div>

            <!-- Filter Rombel/Jurusan -->
            <div style="min-width: 160px;">
                <select class="form-select-inst w-100" id="filterRombel">
                    <option value="">Semua Rombel</option>
                    @foreach($rombels as $rombel)
                        <option value="{{ $rombel->id }}">{{ $rombel->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Jenis Kelamin -->
            <div style="min-width: 150px;">
                <select class="form-select-inst w-100" id="filterJK">
                    <option value="">Semua Gender</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <!-- Tombol Reset Filter -->
            <button type="button" class="btn btn-inst-outline py-1 px-2" id="btnResetFilter" title="Reset Filter">
                <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
                <span class="d-none d-sm-inline" style="font-size: 0.78rem;">Reset</span>
            </button>
        </div>

        <!-- Tombol Aksi Kanan -->
        <div class="d-flex align-items-center gap-2">
            <!-- Tombol Export Excel -->
            <a href="{{ route('admin.users.export.excel') }}" id="btnExportSiswa" class="btn btn-inst-outline">
                <i data-lucide="file-down" style="width: 16px; height: 16px;" class="text-success"></i>
                <span>Export Excel</span>
            </a>

            <!-- Tombol Import Excel -->
            <button type="button" class="btn btn-inst-outline" data-bs-toggle="modal" data-bs-target="#modalImportExcel">
                <i data-lucide="file-spreadsheet" style="width: 16px; height: 16px;" class="text-success"></i>
                <span>Import Excel</span>
            </button>

            <!-- Tombol Tambah Siswa -->
            <button type="button" class="btn btn-kurma-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
                <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
                <span>Tambah Siswa</span>
            </button>
        </div>
    </div>
</div>

<!-- ================= C. TABEL DATA SISWA (TANPA RAYON) ================= -->
<div class="table-inst-card shadow-sm">
    <div class="table-responsive">
        <table class="table-inst align-middle w-100" id="tableSiswa">
            <thead>
                <tr>
                    <th style="width: 45px;" class="text-center">No.</th>
                    <th style="width: 120px;">NIS</th>
                    <th>Nama Lengkap</th>
                    <th style="width: 90px;">Kelas</th>
                    <th style="width: 140px;">Rombel</th>
                    <th style="width: 130px;">Jenis Kelamin</th>
                    <th style="width: 90px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- ================= D. MODAL IMPORT EXCEL (TANPA RAYON) ================= -->
<div class="modal fade" id="modalImportExcel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            <div class="modal-header border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="file-spreadsheet" style="width: 20px; height: 20px;" class="text-success"></i>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0">Import Data Siswa</h6>
                        <small class="text-muted" style="font-size: 0.75rem;">Unggah file daftar siswa untuk dimasukkan ke database</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-4 py-3">
                <!-- Baris Informasi Format & Download Template -->
                <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-2 border mb-3 flex-wrap gap-2">
                    <div>
                        <strong class="d-block text-dark small">Format file yang didukung:</strong>
                        <span class="text-muted small">File spreadsheet berformat <strong>.xlsx</strong>, <strong>.xls</strong>, atau <strong>.csv</strong> (Maksimal 5 MB).</span>
                    </div>
                    <a href="{{ route('admin.users.template') }}" class="btn btn-inst-outline btn-sm">
                        <i data-lucide="download" style="width: 14px; height: 14px;"></i>
                        <span>Download Template</span>
                    </a>
                </div>

                <!-- Dropzone Area Upload File -->
                <label for="fileExcelInput" class="dropzone-import mb-3 d-block w-100 text-center" id="dropzoneArea" style="cursor: pointer;">
                    <i data-lucide="upload-cloud" style="width: 36px; height: 36px;" class="text-secondary mb-2"></i>
                    <h6 class="fw-semibold text-dark mb-1" style="font-size: 0.9rem;">Tarik & letakkan file di sini atau klik untuk memilih file</h6>
                    <small class="text-muted d-block" style="font-size: 0.75rem;">Mendukung format Microsoft Excel (.xlsx, .xls) dan CSV (.csv)</small>
                </label>
                <input type="file" id="fileExcelInput" accept=".xlsx, .xls, .csv" class="d-none">

                <!-- Informasi File Terpilih -->
                <div id="fileInfoBox" class="alert alert-success border-0 py-2 px-3 small d-none mb-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i data-lucide="file-check" style="width: 18px; height: 18px;" class="text-success"></i>
                            <div>
                                <strong id="fileNameText" class="text-dark">nama_file.xlsx</strong>
                                <span class="text-muted ms-1" id="fileSizeText">(0 KB)</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-link text-danger p-0" id="btnHapusFile">Batal</button>
                    </div>
                </div>

                <!-- Area Preview Tabel Data Siswa -->
                <div id="previewContainer" class="d-none">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <strong class="text-dark small"><i data-lucide="eye" style="width: 15px; height: 15px;" class="me-1"></i> Preview Data Siswa</strong>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" id="previewCountBadge">0 Baris Data</span>
                    </div>
                    <div class="table-responsive border rounded-2" style="max-height: 240px; overflow-y: auto;">
                        <table class="table-inst align-middle w-100" id="previewTable">
                            <thead class="sticky-top">
                                <tr>
                                    <th style="width: 40px;">No.</th>
                                    <th>NIS</th>
                                    <th>Nama Lengkap</th>
                                    <th>Rombel</th>
                                    <th>Jenis Kelamin</th>
                                </tr>
                            </thead>
                            <tbody id="previewTbody" style="font-size: 0.8rem;"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top px-4 py-3">
                <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-inst-outline" id="btnTriggerPreview" disabled>
                    <i data-lucide="eye" style="width: 14px; height: 14px;"></i> Preview Data
                </button>
                <button type="button" class="btn btn-kurma-primary" id="btnSubmitImport" disabled>
                    <i data-lucide="upload" style="width: 14px; height: 14px;"></i> Import Data
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================= E. MODAL TAMBAH SISWA (TANPA RAYON) ================= -->
<div class="modal fade" id="modalTambahSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            <div class="modal-header border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="user-plus" style="width: 18px; height: 18px;" class="text-success"></i>
                    <h6 class="modal-title fw-bold text-dark mb-0">Tambah Data Siswa Baru</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formTambahSiswa">
                @csrf
                <div class="modal-body px-4 py-3">
                    <div id="tambahErrorAlert" class="alert alert-danger py-2 px-3 small d-none mb-3"></div>

                    <!-- NIS -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                        <input type="text" name="nis" class="form-control-inst w-100" placeholder="Contoh: 12309801" required>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control-inst w-100" placeholder="Nama lengkap sesuai data sekolah" required>
                    </div>

                    <!-- Tingkat Kelas -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Tingkat Kelas <span class="text-danger">*</span></label>
                        <select name="kelas" class="form-select-inst w-100" required>
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
                    </div>

                    <!-- Rombel -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Rombel (Rombongan Belajar) <span class="text-danger">*</span></label>
                        <select name="rombel_id" class="form-select-inst w-100" required>
                            <option value="">-- Pilih Rombel --</option>
                            @foreach($rombels as $rb)
                                <option value="{{ $rb->id }}">{{ $rb->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="mb-2">
                        <label class="form-label text-dark fw-semibold small mb-1">Jenis Kelamin <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4 mt-1">
                            <label class="form-check d-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-laki" checked>
                                <span class="small text-dark">Laki-laki</span>
                            </label>
                            <label class="form-check d-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan">
                                <span class="small text-dark">Perempuan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kurma-primary" id="btnSimpanTambah">
                        <i data-lucide="save" style="width: 14px; height: 14px;"></i> Simpan Data Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= E. MODAL EDIT SISWA (TANPA RAYON) ================= -->
<div class="modal fade" id="modalEditSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            <div class="modal-header border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="pencil" style="width: 18px; height: 18px;" class="text-secondary"></i>
                    <h6 class="modal-title fw-bold text-dark mb-0">Edit Data Siswa</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formEditSiswa">
                @csrf
                @method('PUT')
                <input type="hidden" id="editStudentId">

                <div class="modal-body px-4 py-3">
                    <div id="editErrorAlert" class="alert alert-danger py-2 px-3 small d-none mb-3"></div>

                    <!-- NIS -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                        <input type="text" name="nis" id="editNis" class="form-control-inst w-100" required>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editName" class="form-control-inst w-100" required>
                    </div>

                    <!-- Tingkat Kelas -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Tingkat Kelas <span class="text-danger">*</span></label>
                        <select name="kelas" class="form-select-inst w-100" required>
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
                    </div>

                    <!-- Tingkat Kelas -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Tingkat Kelas <span class="text-danger">*</span></label>
                        <select name="kelas" id="editKelas" class="form-select-inst w-100" required>
                            <option value="10">Kelas 10</option>
                            <option value="11">Kelas 11</option>
                            <option value="12">Kelas 12</option>
                        </select>
                    </div>

                    <!-- Rombel -->
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small mb-1">Rombel (Rombongan Belajar) <span class="text-danger">*</span></label>
                        <select name="rombel_id" id="editRombel" class="form-select-inst w-100" required>
                            <option value="">-- Pilih Rombel --</option>
                            @foreach($rombels as $rb)
                                <option value="{{ $rb->id }}">{{ $rb->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="mb-2">
                        <label class="form-label text-dark fw-semibold small mb-1">Jenis Kelamin <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4 mt-1">
                            <label class="form-check d-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="editJkL" value="Laki-laki">
                                <span class="small text-dark">Laki-laki</span>
                            </label>
                            <label class="form-check d-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="editJkP" value="Perempuan">
                                <span class="small text-dark">Perempuan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kurma-primary" id="btnSimpanEdit">
                        <i data-lucide="save" style="width: 14px; height: 14px;"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL KONFIRMASI HAPUS ================= -->
<div class="modal fade" id="modalHapusSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 52px; height: 52px;">
                    <i data-lucide="trash-2" style="width: 24px; height: 24px;"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Hapus Data Siswa?</h6>
                <p class="text-muted small mb-4" id="deleteStudentNameText">Apakah Anda yakin ingin menghapus data siswa ini?</p>
                <input type="hidden" id="deleteStudentId">
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger btn-sm px-3" id="btnConfirmDelete">
                        Ya, Hapus Data
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let dataTableSiswa = null;
    let parsedImportData = [];

    $(document).ready(function() {
        // ================= 1. INISIALISASI DATATABLES DENGAN TOOLBAR FILTER =================
        dataTableSiswa = $('#tableSiswa').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 36,
            lengthMenu: [[36, 72, 108, -1], [36, 72, 108, "Semua"]],
            dom: '<"top">r<"table-scroll-siswa"t><"bottom d-flex align-items-center justify-content-between p-3 border-top flex-wrap gap-2"ip><"clear">',
            ajax: {
                url: "{{ route('admin.users.index') }}",
                data: function(d) {
                    d.search_query = $('#searchKeyword').val();
                    d.filter_kelas  = $('#filterKelas').val();
                    d.filter_rombel = $('#filterRombel').val();
                    d.filter_jk = $('#filterJK').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center text-muted' },
                { data: 'nis', name: 'nis' },
                { data: 'nama_lengkap', name: 'name' },
                { data: 'kelas', name: 'kelas', className: 'text-center' },
                { data: 'rombel', name: 'rombel.nama' },
                { data: 'jenis_kelamin', name: 'jenis_kelamin' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            language: {
                processing: '<div class="spinner-border spinner-border-sm text-success me-1"></div> Memuat data siswa...',
                info: "Menampilkan _START_ sampai _END_ dari total _TOTAL_ siswa",
                infoEmpty: "Menampilkan 0 data",
                zeroRecords: `
                    <div class="text-center py-5 text-muted">
                        <i data-lucide="user-x" style="width: 38px; height: 38px;" class="mb-2 text-secondary opacity-50"></i>
                        <p class="small mb-0">Tidak ada data siswa yang cocok dengan filter atau pencarian Anda.</p>
                    </div>
                `,
                paginate: {
                    first: "«",
                    last: "»",
                    next: "›",
                    previous: "‹"
                }
            },
            drawCallback: function() {
                if (window.lucide) {
                    lucide.createIcons();
                }
            }
        });

        // Trigger Pencarian Real-time (Debounce)
        let searchTimer = null;
        $('#searchKeyword').on('keyup', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                dataTableSiswa.ajax.reload();
            }, 300);
        });

        // Trigger Filter Dropdown
        $('#filterKelas, #filterRombel, #filterJK').on('change', function() {
            dataTableSiswa.ajax.reload();
        });

        // Export Excel sesuai filter yang sedang aktif
        $('#btnExportSiswa').on('click', function(e) {
            e.preventDefault();
            const params = new URLSearchParams();
            if ($('#searchKeyword').val().trim()) params.set('search_query', $('#searchKeyword').val().trim());
            if ($('#filterKelas').val()) params.set('filter_kelas', $('#filterKelas').val());
            if ($('#filterRombel').val()) params.set('filter_rombel', $('#filterRombel').val());
            if ($('#filterJK').val()) params.set('filter_jk', $('#filterJK').val());
            const baseUrl = "{{ route('admin.users.export.excel') }}";
            window.location.href = params.toString() ? baseUrl + '?' + params.toString() : baseUrl;
        });

        // Reset Filter
        $('#btnResetFilter').on('click', function() {
            $('#searchKeyword').val('');
            $('#filterKelas').val('');
            $('#filterRombel').val('');
            $('#filterJK').val('');
            dataTableSiswa.ajax.reload();
        });

        // ================= 2. TAMBAH SISWA BARU (AJAX) =================
        $('#formTambahSiswa').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btnSimpanTambah');
            const originalHtml = btn.html();
            $('#tambahErrorAlert').addClass('d-none').empty();
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            $.ajax({
                url: "{{ route('admin.users.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    btn.prop('disabled', false).html(originalHtml);
                    if (res.success) {
                        $('#modalTambahSiswa').modal('hide');
                        $('#formTambahSiswa')[0].reset();
                        dataTableSiswa.ajax.reload(null, false);
                        alert(res.message);
                        location.reload(); // Refresh counter statistik
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(originalHtml);
                    let errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
                    let msg = 'Terjadi kesalahan saat menyimpan data.';
                    if (errors) {
                        msg = Object.values(errors).flat().join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('#tambahErrorAlert').removeClass('d-none').html(msg);
                }
            });
        });

        // ================= 3. EDIT SISWA (POPULATE & AJAX SUBMIT) =================
        $(document).on('click', '.btn-edit-student', function() {
            const id = $(this).data('id');
            const nis = $(this).data('nis');
            const name = $(this).data('name');
            const kelas = $(this).data('kelas');
            const rombel = $(this).data('rombel');
            const jk = $(this).data('jk');

            $('#editStudentId').val(id);
            $('#editNis').val(nis);
            $('#editName').val(name);
            $('#editKelas').val(kelas || '10');
            $('#editRombel').val(rombel);

            if (jk === 'Perempuan' || jk === 'P') {
                $('#editJkP').prop('checked', true);
            } else {
                $('#editJkL').prop('checked', true);
            }

            $('#editErrorAlert').addClass('d-none').empty();
            $('#modalEditSiswa').modal('show');
        });

        $('#formEditSiswa').on('submit', function(e) {
            e.preventDefault();
            const id = $('#editStudentId').val();
            const btn = $('#btnSimpanEdit');
            const originalHtml = btn.html();
            $('#editErrorAlert').addClass('d-none').empty();
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            $.ajax({
                url: "/admin/users/" + id,
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    btn.prop('disabled', false).html(originalHtml);
                    if (res.success) {
                        $('#modalEditSiswa').modal('hide');
                        dataTableSiswa.ajax.reload(null, false);
                        alert(res.message);
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(originalHtml);
                    let errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
                    let msg = 'Terjadi kesalahan saat memperbarui data.';
                    if (errors) {
                        msg = Object.values(errors).flat().join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('#editErrorAlert').removeClass('d-none').html(msg);
                }
            });
        });

        // ================= 4. HAPUS SISWA =================
        $(document).on('click', '.btn-delete-student', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            $('#deleteStudentId').val(id);
            $('#deleteStudentNameText').text(`Apakah Anda yakin ingin menghapus data siswa "${name}" dari sistem?`);
            $('#modalHapusSiswa').modal('show');
        });

        $('#btnConfirmDelete').on('click', function() {
            const id = $('#deleteStudentId').val();
            const btn = $(this);
            btn.prop('disabled', true).text('Menghapus...');

            $.ajax({
                url: "/admin/users/" + id,
                type: "DELETE",
                data: { _token: "{{ csrf_token() }}" },
                success: function(res) {
                    btn.prop('disabled', false).text('Ya, Hapus Data');
                    $('#modalHapusSiswa').modal('hide');
                    if (res.success) {
                        dataTableSiswa.ajax.reload(null, false);
                        alert(res.message);
                        location.reload(); // Refresh counter statistik
                    } else {
                        alert(res.message);
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).text('Ya, Hapus Data');
                    alert(xhr.responseJSON ? xhr.responseJSON.message : 'Gagal menghapus siswa.');
                }
            });
        });

        // ================= 5. IMPORT EXCEL DENGAN CLIENT PREVIEW (SHEETJS + NATIVE CSV) =================
        const dropzone = $('#dropzoneArea');
        const fileInput = $('#fileExcelInput');

        dropzone.on('dragover dragenter', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.addClass('dragover');
        });

        dropzone.on('dragleave dragend', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.removeClass('dragover');
        });

        dropzone.on('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.removeClass('dragover');
            const files = e.originalEvent.dataTransfer.files;
            if (files && files.length) {
                handleFileSelection(files[0]);
            }
        });

        fileInput.on('change', function(e) {
            if (e.target.files && e.target.files.length) {
                handleFileSelection(e.target.files[0]);
            }
        });

        $('#btnHapusFile').on('click', function() {
            fileInput.val('');
            $('#fileInfoBox').addClass('d-none');
            $('#previewContainer').addClass('d-none');
            $('#btnTriggerPreview').prop('disabled', true);
            $('#btnSubmitImport').prop('disabled', true);
            parsedImportData = [];
        });

        function handleFileSelection(file) {
            if (!file) return;

            const validExtensions = ['xlsx', 'xls', 'csv'];
            const fileExt = file.name.split('.').pop().toLowerCase();

            if (!validExtensions.includes(fileExt)) {
                alert('Format file tidak didukung! Mohon pilih file .xlsx, .xls, atau .csv.');
                fileInput.val('');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file melebihi batas maksimum 5 MB.');
                fileInput.val('');
                return;
            }

            $('#fileNameText').text(file.name);
            $('#fileSizeText').text(`(${(file.size / 1024).toFixed(1)} KB)`);
            $('#fileInfoBox').removeClass('d-none');
            $('#btnTriggerPreview').prop('disabled', false);

            processExcelFile(file);
        }

        function processExcelFile(file) {
            const fileExt = file.name.split('.').pop().toLowerCase();

            // Jika CSV, proses langsung dengan pembaca teks
            if (fileExt === 'csv') {
                const textReader = new FileReader();
                textReader.onload = function(e) {
                    try {
                        const content = e.target.result;
                        parseCsvContent(content);
                    } catch (err) {
                        console.error('Error parse CSV:', err);
                        alert('Gagal membaca isi file CSV. Pastikan kolom sesuai template.');
                    }
                };
                textReader.readAsText(file, 'UTF-8');
                return;
            }

            // Jika XLSX / XLS, gunakan SheetJS
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    if (typeof XLSX === 'undefined') {
                        alert('Library XLSX belum siap. Silakan simpan file Excel Anda sebagai CSV (.csv) lalu upload kembali.');
                        return;
                    }
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const firstSheetName = workbook.SheetNames[0];
                    const worksheet = workbook.Sheets[firstSheetName];
                    const jsonRows = XLSX.utils.sheet_to_json(worksheet, { header: 1 });

                    if (!jsonRows || jsonRows.length <= 1) {
                        alert('File spreadsheet kosong atau tidak memiliki data!');
                        return;
                    }

                    parseMatrixData(jsonRows);
                } catch (err) {
                    console.error("Gagal membaca file spreadsheet:", err);
                    alert("Gagal membaca file spreadsheet. Pastikan format tabel sesuai.");
                }
            };
            reader.readAsArrayBuffer(file);
        }

        function parseCsvContent(text) {
            const lines = text.split(/\r\n|\n/);
            if (lines.length <= 1) {
                alert('File CSV kosong atau hanya berisi baris header!');
                return;
            }

            const matrix = [];
            for (let i = 0; i < lines.length; i++) {
                const line = lines[i].trim();
                if (!line) continue;
                const separator = line.includes(';') ? ';' : ',';
                const cols = line.split(separator).map(c => c.replace(/^["']|["']$/g, '').trim());
                matrix.push(cols);
            }

            parseMatrixData(matrix);
        }

        // Parser Pintar: Deteksi otomatis kolom NIS, Nama, Rombel, JK serta buang baris sampah/rekap
        function parseMatrixData(matrix) {
            if (!matrix || matrix.length === 0) {
                parsedImportData = [];
                renderPreviewTable();
                return;
            }

            let colNis = -1;
            let colName = -1;
            let colRombel = -1;
            let colJk = -1;
            let startRow = 1;

            // Cari baris header yang mengandung kata 'nis' dan 'nama'
            for (let r = 0; r < Math.min(matrix.length, 10); r++) {
                const row = matrix[r];
                if (!row || !Array.isArray(row)) continue;

                row.forEach(function(cell, c) {
                    if (cell === null || cell === undefined) return;
                    const val = cell.toString().toLowerCase().trim();

                    if (val === 'nis' || val === 'nisn' || val.includes('induk') || val.includes('nis/')) {
                        colNis = c;
                    } else if (val === 'nama' || val.includes('nama lengkap') || val.includes('nama siswa') || val.includes('peserta')) {
                        colName = c;
                    } else if (val === 'rombel' || val.includes('kelas') || val.includes('jurusan')) {
                        colRombel = c;
                    } else if (val === 'jk' || val.includes('kelamin') || val === 'l/p' || val === 'gender') {
                        colJk = c;
                    }
                });

                if (colNis !== -1 && colName !== -1) {
                    startRow = r + 1;
                    break;
                }
            }

            // Fallback default jika header tidak terdeteksi otomatis
            if (colNis === -1 || colName === -1) {
                colNis = 0;
                colName = 1;
                colRombel = 2;
                colJk = 3;
                startRow = 1;
            } else {
                if (colRombel === -1) colRombel = colName + 1;
                if (colJk === -1) colJk = colRombel + 1;
            }

            parsedImportData = [];
            const ignoreWords = ['total', 'jumlah', 'keseluruhan', 'rekap', 'wilayah', 'rayon', 'semester', 'tahun', 'smk wikrama'];

            for (let i = startRow; i < matrix.length; i++) {
                const row = matrix[i];
                if (!row || !Array.isArray(row) || row.length === 0) continue;

                const rawNis = row[colNis] !== undefined && row[colNis] !== null ? row[colNis].toString().trim() : '';
                const rawName = row[colName] !== undefined && row[colName] !== null ? row[colName].toString().trim() : '';
                const rawRombel = row[colRombel] !== undefined && row[colRombel] !== null ? row[colRombel].toString().trim() : 'PPLG 1';
                const rawJk = row[colJk] !== undefined && row[colJk] !== null ? row[colJk].toString().trim() : 'Laki-laki';

                // Skip jika NIS atau Nama kosong
                if (!rawNis || !rawName) continue;

                // Skip jika baris berisi kata-kata summary/rekap
                const checkStr = (rawNis + ' ' + rawName).toLowerCase();
                let isIgnore = false;
                for (let k = 0; k < ignoreWords.length; k++) {
                    if (checkStr.includes(ignoreWords[k])) {
                        isIgnore = true;
                        break;
                    }
                }
                if (isIgnore) continue;

                // Pastikan NIS bukan teks keterangan panjang
                if (rawNis.length > 30) continue;

                parsedImportData.push({
                    nis: rawNis,
                    name: rawName,
                    rombel: rawRombel || 'PPLG 1',
                    jenis_kelamin: rawJk || 'Laki-laki'
                });
            }

            renderPreviewTable();
        }

        function renderPreviewTable() {
            const tbody = $('#previewTbody');
            tbody.empty();

            if (parsedImportData.length === 0) {
                $('#previewContainer').addClass('d-none');
                $('#btnSubmitImport').prop('disabled', true);
                return;
            }

            parsedImportData.forEach(function(item, idx) {
                tbody.append(`
                    <tr>
                        <td class="text-center text-muted">${idx + 1}</td>
                        <td class="fw-semibold text-dark">${item.nis}</td>
                        <td>${item.name}</td>
                        <td><span class="badge bg-light text-dark border px-2 py-0">${item.rombel}</span></td>
                        <td><span class="badge ${item.jenis_kelamin.toLowerCase().includes('perempuan') ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary'} px-2 py-0">${item.jenis_kelamin}</span></td>
                    </tr>
                `);
            });

            $('#previewCountBadge').text(`${parsedImportData.length} Baris Data Siap Diimpor`);
            $('#previewContainer').removeClass('d-none');
            $('#btnSubmitImport').prop('disabled', false);

            if (window.lucide) lucide.createIcons();
        }

        $('#btnTriggerPreview').on('click', function() {
            if (parsedImportData.length > 0) {
                renderPreviewTable();
            } else {
                alert('Pilih file spreadsheet terlebih dahulu.');
            }
        });

        $('#btnSubmitImport').on('click', function() {
            if (parsedImportData.length === 0) {
                alert('Tidak ada data siswa yang valid untuk diimpor.');
                return;
            }

            const btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Mengimpor...');

            $.ajax({
                url: "{{ route('admin.users.import') }}",
                type: "POST",
                contentType: "application/json",
                data: JSON.stringify({
                    _token: "{{ csrf_token() }}",
                    data: parsedImportData
                }),
                success: function(res) {
                    btn.prop('disabled', false).html('<i data-lucide="upload" style="width: 14px; height: 14px;"></i> Import Data');
                    if (res.success) {
                        $('#modalImportExcel').modal('hide');
                        alert(res.message);
                        location.reload();
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i data-lucide="upload" style="width: 14px; height: 14px;"></i> Import Data');
                    alert(xhr.responseJSON ? xhr.responseJSON.message : 'Gagal mengimpor data ke server.');
                }
            });
        });
    });
</script>
@endpush
