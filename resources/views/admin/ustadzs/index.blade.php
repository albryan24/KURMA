@extends('layouts.app')

@section('page-title', 'Kelola Data Ustadz')

@section('content')
<!-- Header Halaman -->
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Data Ustadz Pemateri</h4>
        <p class="page-header-subtitle">Kelola nama, bio, dan foto ustadz yang mengisi kajian</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-light text-dark border px-3 py-2">
            {{ $totalUstadz }} ustadz
        </span>
        <a href="{{ route('admin.ustadzs.create') }}" class="btn btn-kurma-primary">
            Tambah Ustadz
        </a>
    </div>
</div>

<!-- Tabel Data Ustadz -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle w-100" id="table-ustadz">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th style="width: 60px;">Foto</th>
                                <th>Nama Ustadz</th>
                                <th>Bio</th>
                                <th class="text-center">Jadwal</th>
                                <th class="text-center" style="width: 190px;">Aksi</th>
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
    // Inisialisasi DataTables Ustadz
    $(document).ready(function() {
        $('#table-ustadz').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.ustadzs.index') }}",
            language: {
                search: "Cari ustadz:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Lanjut",
                    previous: "Sebelum"
                },
                zeroRecords: "Tidak ada data ustadz ditemukan",
                processing: "Memuat data ustadz..."
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'foto_tampil', name: 'foto', orderable: false, searchable: false },
                { data: 'nama', name: 'nama' },
                { data: 'bio', name: 'bio', orderable: false },
                { data: 'jumlah_jadwal', name: 'jadwals_count', orderable: false, searchable: false, className: 'text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ]
        });
    });
</script>
@endpush
