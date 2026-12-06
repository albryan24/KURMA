@extends('layouts.app')

@section('page-title', 'Kelola Materi & Notulensi Kajian')

@section('content')
<div class="page-header-block">
    <div>
        <h4 class="kurma-title">Materi &amp; Notulensi Kajian</h4>
        <p class="kurma-subtitle">Kelola catatan materi kajian, poin penting, dan lampiran modul PDF</p>
    </div>
    <a href="{{ route('admin.notulensis.create') }}" class="btn btn-kurma-primary">
        Tulis Notulensi Baru
    </a>
</div>

<div class="kurma-summary-strip mb-4" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Total Notulensi Terbit</div>
        <div class="fs-5 fw-bold text-dark">{{ $totalNotulensi }} kajian</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Ustadz Pemateri</div>
        <div class="fs-5 fw-bold text-dark">{{ $totalUstadz }} ustadz</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Modul PDF Terlampir</div>
        <div class="fs-5 fw-bold text-dark">{{ $totalPdf }} dokumen</div>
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

