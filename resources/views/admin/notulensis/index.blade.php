@extends('layouts.app')

@section('page-title', 'Kelola Materi & Notulensi Kajian')

@section('content')
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Materi &amp; Notulensi Kajian</h4>
        <p class="page-header-subtitle">Kelola catatan materi kajian, poin penting, dan lampiran modul PDF</p>
    </div>
    <a href="{{ route('admin.notulensis.create') }}" class="btn btn-kurma-primary d-inline-flex align-items-center gap-1">
        <i class="fa-solid fa-plus"></i> Tulis Notulensi Baru
    </a>
</div>

<!-- ================= STATISTIK NOTULENSI ================= -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:#eef4f0;color:#0f442c;">
                    <i class="fa-solid fa-book-bookmark fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Notulensi Terbit</div>
                    <div class="fs-4 fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $totalNotulensi }} <small class="fs-6 text-muted fw-normal">Kajian</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:#eef4f0;color:#0f442c;">
                    <i class="fa-solid fa-user-tie fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Ustadz Pemateri</div>
                    <div class="fs-4 fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $totalUstadz }} <small class="fs-6 text-muted fw-normal">Ustadz</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:#fef2f2;color:#b91c1c;">
                    <i class="fa-solid fa-file-pdf fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Modul / PDF Terlampir</div>
                    <div class="fs-4 fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $totalPdf }} <small class="fs-6 text-muted fw-normal">Dokumen</small></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= TABEL NOTULENSI DATATABLES ================= -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle w-100" id="table-notulensi">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Judul Kajian</th>
                                <th>Pemateri</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Modul PDF</th>
                                <th class="text-center" style="width: 170px;">Aksi</th>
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
        $('#table-notulensi').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.notulensis.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'judul', name: 'judul', render: function(data) {
                    return '<strong class="text-dark">' + data + '</strong>';
                }},
                { data: 'ustadz_nama', name: 'ustadz.nama' },
                { data: 'kategori_badge', name: 'kategori' },
                { data: 'tanggal', name: 'tanggal' },
                { data: 'file_badge', name: 'file_path', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            language: {
                search: "Cari data:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Tidak ada data notulensi yang cocok",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Lanjut",
                    previous: "Kembali"
                }
            }
        });
    });
</script>
@endpush

