@extends('layouts.app')

@section('page-title', 'Pemesanan Makan')

@section('content')
<style>
    .food-order-page { color: #111827; }
    .food-order-page .card { border: 1px solid #e5e9e7 !important; border-radius: 12px !important; box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04) !important; }
    .food-order-page .period-box { background-color: #f3f7f4 !important; border: 1px solid #d5e2da !important; border-radius: 10px; }
    .food-order-page .period-badge { background-color: #0f442c !important; color: #ffffff !important; border-radius: 7px; font-weight: 600; }
    .food-order-page .menu-box { background-color: #f8faf9 !important; border: 1px solid #e5e9e7 !important; border-radius: 10px; }
    .food-order-page .total-pill { background-color: #eef4f0 !important; color: #0f442c !important; border: 1px solid #d5e2da !important; border-radius: 7px; }
    .food-order-page .summary-metric-box { background-color: #f8faf9; border: 1px solid #e5e9e7; border-radius: 9px; padding: 12px; text-align: center; }
</style>
<div class="food-order-page">
<!-- ================= HEADER HALAMAN & INFO PERIODE ================= -->
<div class="mb-4">
    <div class="page-header-block mb-3">
        <div>
            <h3 class="page-header-title">Pemesanan Makan</h3>
            <p class="page-header-subtitle">Rekap konsumsi pengajian malam SMK Wikrama Bogor oleh perwakilan rombel</p>
        </div>
        @if($periode)
            <span class="period-badge badge px-3 py-2 small">
                <i class="fa-regular fa-clock me-1"></i> Periode: {{ \Carbon\Carbon::parse($periode->tanggal_buka)->translatedFormat('d M') }} – {{ \Carbon\Carbon::parse($periode->tanggal_tutup)->translatedFormat('d M Y') }} (Batas: {{ date('H:i', strtotime($periode->batas_input)) }} WIB)
            </span>
        @endif
    </div>

    <div class="period-box px-3 py-2 d-flex align-items-center gap-2">
        <i class="fa-solid fa-circle-info" style="color: #0f442c;"></i>
        <span class="small fw-medium" style="font-size: 0.82rem; color: #1f3b2c;">
            Silakan input total pemesanan makan untuk konsumsi pengajian malam. Semua pesanan akan direkap oleh panitia DKM untuk diteruskan ke pihak dapur.
        </span>
    </div>
</div>

<div class="row g-4">
    <!-- ================= KOLOM KIRI: FORM & TABEL PESANAN ================= -->
    <div class="col-lg-8">
        <!-- 1. FORM TAMBAH / UPDATE PESANAN -->
        <div class="card mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0 text-dark">
                    {{ $pesananUser ? 'Perbarui Pesanan Rombel' : 'Tambah Pesanan Makan' }}
                </h6>
                <small class="text-muted" style="font-size: 0.75rem;">Formulir rekap pemesanan makan khusus perwakilan rombel.</small>
            </div>

            <div class="card-body px-4 py-4">
                <!-- Info Menu Makanan Pilihan Admin -->
                <div class="menu-box p-3 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0" style="width: 38px; height: 38px; background: #eef4f0; color: #0f442c;">
                            <i class="fa-solid fa-bowl-food"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block" style="font-size: 0.72rem;">Menu Makanan Pengajian Kali Ini (Ditetapkan Panitia)</small>
                            <strong class="text-dark" style="font-size: 0.92rem;">
                                {{ $periode->menu_makanan ?? 'Nasi Kotak Pengajian DKM Wikrama' }}
                            </strong>
                        </div>
                    </div>
                </div>

                <form action="{{ route('pesanan-makan.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <!-- Nama perwakilan disimpan bersama data pesanan -->
                        <div class="col-md-6">
                            <label class="form-label text-dark small fw-semibold mb-1">Nama Perwakilan</label>
                            <input type="text" name="nama_perwakilan" class="form-control @error('nama_perwakilan') is-invalid @enderror" value="{{ old('nama_perwakilan', $pesananUser->nama_perwakilan ?? $user->name) }}" maxlength="255" required>
                            @error('nama_perwakilan')<small class="text-danger mt-1 d-block">{{ $message }}</small>@enderror
                        </div>

                        <!-- Pilih Rombel / Jurusan -->
                        <div class="col-md-6">
                            <label class="form-label text-dark small fw-semibold mb-1">Rombel / Jurusan</label>
                            <select name="rombel_nama" class="form-select @error('rombel_nama') is-invalid @enderror" required>
                                <option value="">Pilih jurusan</option>
                                @foreach($rombelOptions as $option)
                                    <option value="{{ $option }}" @selected(old('rombel_nama', $selectedRombelNama) === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            @error('rombel_nama')<small class="text-danger mt-1 d-block">{{ $message }}</small>@enderror
                        </div>

                        <!-- Jumlah Porsi -->
                        <div class="col-md-4">
                            <label class="form-label text-dark small fw-semibold required mb-1">Jumlah Porsi</label>
                            <div class="input-group">
                                <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" placeholder="Contoh: 32" value="{{ old('jumlah', $pesananUser->jumlah ?? '') }}" min="1" required>
                                <span class="input-group-text bg-light text-muted small">Porsi</span>
                            </div>
                            @error('jumlah')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Catatan Tambahan -->
                        <div class="col-md-8">
                            <label class="form-label text-dark small fw-semibold mb-1">Catatan Tambahan (Opsional)</label>
                            <input type="text" name="catatan" class="form-control" placeholder="Contoh: 2 porsi tidak pedas, menu ayam bakar" value="{{ old('catatan', $pesananUser->catatan ?? '') }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="reset" class="btn btn-inst-outline">Reset</button>
                        <button type="submit" class="btn btn-kurma-primary d-inline-flex align-items-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i> {{ $pesananUser ? 'Perbarui Pesanan' : 'Tambah Pesanan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2. TABEL DAFTAR PESANAN ROMBEL -->
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Daftar Pesanan Rombel</h6>
                    <small class="text-muted" style="font-size: 0.74rem;">Rekap pesanan konsumsi yang telah diajukan oleh perwakilan kelas</small>
                </div>
                <span class="total-pill badge px-3 py-2 fw-semibold" style="font-size: 0.76rem;">
                    Total Rekap: {{ $totalPorsiSemua }} Porsi
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 order-table">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Pemesan</th>
                            <th>Rombel</th>
                            <th>Jumlah</th>
                            <th>Catatan</th>
                            <th>Waktu Pesan</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesananList as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted">{{ $pesananList->firstItem() + $index }}</td>
                                <td class="fw-semibold text-dark">{{ $item->nama_perwakilan ?: ($item->user->name ?? '-') }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">{{ $item->rombel->nama ?? '-' }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold" style="color: #0f442c;">{{ $item->jumlah }} Porsi</span>
                                </td>
                                <td class="text-secondary small">{{ $item->catatan ?: '-' }}</td>
                                <td class="text-muted small text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->updated_at)->translatedFormat('d M H:i') }}
                                </td>
                                <td class="text-center pe-4 text-nowrap">
                                    @if($item->user_id === $user->id || $user->role === 'admin')
                                        <button type="button" class="btn btn-inst-outline btn-sm me-1 btn-edit-pesanan"
                                            data-id="{{ $item->id }}"
                                            data-jumlah="{{ $item->jumlah }}"
                                            data-catatan="{{ $item->catatan }}"
                                            title="Edit pesanan"
                                            style="padding: 4px 8px;">
                                            <i class="fa-solid fa-pen" style="font-size: 0.72rem;"></i>
                                        </button>

                                        <form action="{{ route('pesanan-makan.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus pesanan rombel ini?')" title="Hapus pesanan" style="padding: 4px 8px; border-radius: 6px;">
                                                <i class="fa-solid fa-trash" style="font-size: 0.72rem;"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">&mdash;</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada pesanan masuk untuk periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pesananList->hasPages())
                <div class="px-4 py-3 border-top d-flex justify-content-end">
                    {{ $pesananList->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <!-- ================= KOLOM KANAN: QR CODE & SUMMARY & INFO ================= -->
    <div class="col-lg-4">
        <!-- 1. CARD SCAN QR CODE -->
        <div class="card mb-4 text-center p-4">
            <h6 class="fw-bold mb-1 text-dark">Verifikasi QR Code</h6>
            <p class="text-muted small mb-3" style="font-size: 0.76rem;">Tunjukkan kode ini saat pengambilan konsumsi</p>

            <div class="d-inline-flex justify-content-center align-items-center p-3 rounded-3 mx-auto mb-3" style="background-color: #ffffff; border: 1px solid #e5e9e7;">
                {!! $qrCode !!}
            </div>

            <div class="p-3 rounded-3 text-start small" style="background-color: #f8faf9; border: 1px solid #eef1ef; font-size: 0.78rem;">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Status:</span>
                    <strong style="color: #0f442c;">{{ $pesananUser ? 'Terverifikasi' : 'Belum Ada Pesanan' }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Rombel:</span>
                    <strong class="text-dark">{{ $pesananUser->rombel->nama ?? $selectedRombelDisplay ?? '-' }}</strong>
                </div>
            </div>
        </div>

        <!-- 2. CARD RINGKASAN PESANAN -->
        <div class="card mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0 text-dark">Ringkasan Pesanan</h6>
            </div>
            <div class="card-body px-4 py-3">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="summary-metric-box">
                            <div class="text-muted small" style="font-size: 0.72rem;">Total Porsi</div>
                            <div class="fs-4 fw-bold text-dark" style="font-variant-numeric: tabular-nums;">{{ $pesananUser->jumlah ?? 0 }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="summary-metric-box">
                            <div class="text-muted small" style="font-size: 0.72rem;">Status</div>
                            <div class="fs-6 fw-bold mt-1" style="color: #0f442c;">{{ $pesananUser ? 'Terekam' : 'Menunggu' }}</div>
                        </div>
                    </div>
                </div>
                <div class="p-2 rounded-2 text-muted small" style="background: #f8faf9; border: 1px solid #eef1ef; font-size: 0.74rem;">
                    <i class="fa-solid fa-circle-check me-1" style="color: #0f442c;"></i>
                    Pesanan otomatis tercatat di sistem rekap panitia DKM KURMA.
                </div>
            </div>
        </div>

        <!-- 3. INFORMASI PENTING -->
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0 text-dark">Ketentuan Pemesanan</h6>
            </div>
            <div class="card-body px-4 py-3">
                <ul class="list-unstyled mb-0 small text-secondary" style="font-size: 0.78rem; line-height: 1.65;">
                    <li class="mb-2 d-flex gap-2">
                        <i class="fa-solid fa-check mt-1" style="color: #0f442c;"></i>
                        <span>Pemesanan ditutup setiap hari Kamis pukul 15.00 WIB.</span>
                    </li>
                    <li class="mb-2 d-flex gap-2">
                        <i class="fa-solid fa-check mt-1" style="color: #0f442c;"></i>
                        <span>Setiap rombel hanya memiliki 1 rekap pesanan per periode pengajian.</span>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-check mt-1" style="color: #0f442c;"></i>
                        <span>Pembayaran dana konsumsi dikoordinir oleh bendahara rombel masing-masing.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
</div>

<!-- ================= MODAL EDIT PESANAN ================= -->
<div class="modal fade" id="modalEditPesanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border shadow">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark fs-6">Edit Pesanan Makan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditPesanan" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label required small fw-semibold">Jumlah Porsi</label>
                        <input type="number" id="editJumlah" name="jumlah" class="form-control" min="1" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Catatan Tambahan</label>
                        <input type="text" id="editCatatan" name="catatan" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4">
                    <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kurma-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.btn-edit-pesanan').on('click', function() {
            var id = $(this).data('id');
            var jumlah = $(this).data('jumlah');
            var catatan = $(this).data('catatan');

            $('#editJumlah').val(jumlah);
            $('#editCatatan').val(catatan);
            $('#formEditPesanan').attr('action', '/pemesanan-makan/' + id);

            var modal = new bootstrap.Modal(document.getElementById('modalEditPesanan'));
            modal.show();
        });
    });
</script>
@endpush

