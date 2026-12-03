@extends('layouts.app')

@section('page-title', 'Kelola Tanya Ustadz & Aspirasi')

@section('content')
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Kelola Tanya Ustadz &amp; Aspirasi</h4>
        <p class="page-header-subtitle">Jawab pertanyaan santri agar tampil di halaman Tanya Ustadz</p>
    </div>
    @if($totalMenunggu > 0)
        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill fw-semibold">
            <i class="fa-solid fa-bell me-1"></i>{{ $totalMenunggu }} Menunggu Jawaban
        </span>
    @endif
</div>

<!-- ================= STATISTIK ================= -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:#eef4f0;color:#0f442c;">
                    <i class="fa-regular fa-comments fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pertanyaan Masuk</div>
                    <div class="fs-4 fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $totalPertanyaan }} <small class="fs-6 text-muted fw-normal">Pertanyaan</small></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:#fdf6e7;color:#9a6708;">
                    <i class="fa-solid fa-clock fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Menunggu Dijawab</div>
                    <div class="fs-4 fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $totalMenunggu }} <small class="fs-6 text-muted fw-normal">Pertanyaan</small></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:#eef4f0;color:#0f442c;">
                    <i class="fa-solid fa-check-circle fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">Sudah Dijawab</div>
                    <div class="fs-4 fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $totalDijawab }} <small class="fs-6 text-muted fw-normal">Pertanyaan</small></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= TABEL PERTANYAAN ================= -->
<div class="card">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark">Daftar Pertanyaan Santri</h6>
            <small class="text-muted">Klik tombol Jawab untuk memberikan tanggapan ustadz</small>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100" id="table-pertanyaan">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Penanya</th>
                        <th>Pertanyaan</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL JAWAB PERTANYAAN ================= -->
<div class="modal fade" id="modalJawab" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-3 border shadow">
            <div class="modal-header border-bottom py-3 px-4">
                <h6 class="modal-title fw-bold text-dark">Jawab Pertanyaan Santri</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <div class="p-3 rounded-3 mb-3" style="background:#f8faf9;border:1px solid #e5e9e7;border-left:3px solid #0f442c;">
                    <div class="text-muted small mb-1">Pertanyaan dari santri:</div>
                    <p class="text-dark mb-0 fw-medium" id="modalIsiPertanyaan" style="line-height:1.6;"></p>
                    <span class="badge mt-2" style="background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;font-weight:500;font-size:0.74rem;" id="modalKategori"></span>
                </div>

                <form id="formJawab" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark required">Ustadz yang Menjawab</label>
                        <select name="ustadz_id" class="form-select" id="selectUstadz" required>
                            <option value="">-- Pilih Ustadz --</option>
                            @foreach($ustadzs as $u)
                                <option value="{{ $u->id }}">{{ $u->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-semibold text-dark required">Isi Jawaban</label>
                        <textarea name="isi" id="isiJawaban" rows="5" class="form-control"
                            placeholder="Tulis jawaban ustadz yang jelas dan bermanfaat bagi santri..." required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top py-2 px-4">
                <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-kurma-primary" id="btnSubmitJawab">
                    <i class="fa-solid fa-paper-plane me-1"></i> Simpan Jawaban
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    // DataTables
    var table = $('#table-pertanyaan').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.pertanyaans.index') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'penanya', name: 'user.name' },
            { data: 'isi', name: 'isi' },
            { data: 'kategori_badge', name: 'kategori', orderable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'status_badge', name: 'status', className: 'text-center', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: {
            search: "Cari data:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            zeroRecords: "Tidak ada pertanyaan yang cocok",
            paginate: { first: "Awal", last: "Akhir", next: "Lanjut", previous: "Kembali" }
        }
    });

    // Klik tombol Jawab / Lihat
    $(document).on('click', '.btn-jawab', function () {
        var id       = $(this).data('id');
        var isi      = $(this).data('isi');
        var kategori = $(this).data('kategori');
        var jawaban  = $(this).data('jawaban') || '';

        $('#modalIsiPertanyaan').text(isi);
        $('#modalKategori').text(kategori);
        $('#isiJawaban').val(jawaban);
        $('#formJawab').attr('action', '/admin/pertanyaans/' + id + '/jawab');

        $('#modalJawab').modal('show');
    });

    // Submit jawaban
    $('#btnSubmitJawab').on('click', function () {
        $('#formJawab').submit();
    });
});
</script>
@endpush

