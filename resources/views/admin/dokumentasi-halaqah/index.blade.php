@extends('layouts.app')

@section('page-title', 'Dokumentasi Halaqah')

@section('content')
<!-- Header Halaman -->
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Dokumentasi &amp; Potret Halaqah</h4>
        <p class="page-header-subtitle">Foto dan judul di sini akan ditampilkan di Beranda pengguna.</p>
    </div>
    <a href="{{ route('admin.dokumentasi-halaqah.create') }}" class="btn btn-kurma-primary">
        Tambah Dokumentasi
    </a>
</div>

<!-- Tabel Data Dokumentasi -->
<div class="card">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100" id="table-dokumentasi">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th style="width:130px;">Foto</th>
                        <th>Judul</th>
                        <th style="width:190px;">Ditambahkan</th>
                        <th class="text-end" style="width:180px;">Aksi</th>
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
    // Inisialisasi DataTables Dokumentasi Halaqah
    $(document).ready(function() {
        $('#table-dokumentasi').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.dokumentasi-halaqah.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'foto_tampil', name: 'foto_path', orderable: false, searchable: false },
                { data: 'judul', name: 'judul' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
            ],
            language: {
                search: 'Cari dokumentasi:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada dokumentasi.',
                zeroRecords: 'Dokumentasi tidak ditemukan.',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Lanjut', previous: 'Kembali' }
            }
        });
    });
</script>
@endpush
