@extends('layouts.app')

@section('page-title', 'Kelola Pengumuman')

@section('content')
<!-- Header Halaman -->
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Kelola Pengumuman</h4>
        <p class="page-header-subtitle">Pengumuman yang disimpan di sini tampil di beranda dan daftar pengumuman pengguna.</p>
    </div>
    <a href="{{ route('admin.pengumumans.create') }}" class="btn btn-kurma-primary d-inline-flex align-items-center gap-1">
        <i class="fa-solid fa-plus"></i> Tambah Pengumuman
    </a>
</div>

<!-- Tabel Data Pengumuman -->
<div class="card">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100" id="table-pengumuman">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th style="width:150px;">Tanggal</th>
                        <th class="text-end" style="width:170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Inisialisasi DataTables Pengumuman
    $(document).ready(function() {
        $('#table-pengumuman').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.pengumumans.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'judul', name: 'judul' },
                { data: 'isi', name: 'isi' },
                { data: 'tanggal', name: 'tanggal' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ],
            order: [],
            language: {
                search: 'Cari pengumuman:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada pengumuman.',
                zeroRecords: 'Pengumuman tidak ditemukan.',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Lanjut', previous: 'Kembali' }
            }
        });
    });
</script>
@endpush
