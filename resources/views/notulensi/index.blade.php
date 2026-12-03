@extends('layouts.app')

@section('page-title', 'Notulensi & Materi Kajian')

@push('styles')
<style>
    .kategori-pill {
        display: inline-block;
        padding: 0.36rem 0.9rem;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none !important;
        color: #4b5563;
        background-color: #f3f4f6;
        border: 1px solid #e5e7eb;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .kategori-pill:hover {
        background-color: #e5e7eb;
        color: #111827;
    }
    .kategori-pill.active {
        background-color: #0f442c;
        color: #ffffff;
        border-color: #0f442c;
    }
    .notulensi-card {
        border: 1px solid #e5e9e7;
        border-radius: 10px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        background: #ffffff;
        cursor: pointer;
        text-decoration: none !important;
        color: inherit !important;
        display: block;
    }
    .notulensi-card * {
        text-decoration: none !important;
    }
    .notulensi-card:hover {
        box-shadow: 0 4px 12px rgba(16, 24, 40, 0.05);
        border-color: #cbd5d0;
    }
    .notulensi-card.active-item {
        border-color: #0f442c;
        background: #f8faf9;
        position: relative;
    }
    .notulensi-card.active-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 14%;
        bottom: 14%;
        width: 3px;
        background-color: #0f442c;
        border-radius: 0 3px 3px 0;
    }
    .detail-sticky-box {
        position: sticky;
        top: 84px;
    }
    .poin-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 0.6rem;
        font-size: 0.88rem;
        color: #374151;
        line-height: 1.55;
    }
    .poin-item:last-child {
        margin-bottom: 0;
    }
    .poin-icon {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        background-color: #e4ede7;
        color: #0f442c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        flex-shrink: 0;
        margin-top: 2px;
    }
</style>
@endpush

@section('content')
<div>
<!-- ================= HEADER HALAMAN ================= -->
<div class="mb-4">
    <div class="page-header-block mb-3">
        <div>
            <h3 class="page-header-title">Notulensi Kajian</h3>
            <p class="page-header-subtitle">Rangkuman materi dan poin penting kajian malam santri SMK Wikrama Bogor</p>
        </div>

        @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.notulensis.create') }}" class="btn btn-kurma-primary d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus"></i> Tulis Notulensi Baru
            </a>
        @endif
    </div>

    <!-- Filter & Pencarian -->
    <div class="card p-3">
        <div class="row g-3 align-items-center">
            <!-- Search Form -->
            <div class="col-lg-5">
                <form action="{{ route('notulensi.index') }}" method="GET" class="position-relative">
                    @if($selectedKategori && $selectedKategori !== 'Semua')
                        <input type="hidden" name="kategori" value="{{ $selectedKategori }}">
                    @endif
                    <i class="fa-solid fa-magnifying-glass position-absolute top-50 translate-middle-y text-muted" style="left: 14px; font-size: 0.85rem;"></i>
                    <input type="text" name="search" class="form-control ps-5" placeholder="Cari judul, ustadz, atau materi..." value="{{ $search ?? '' }}">
                </form>
            </div>

            <!-- Kategori Horizontal Pills -->
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1" style="scrollbar-width: thin;">
                    @foreach($kategoriList as $kat)
                        <a href="{{ route('notulensi.index', array_merge(request()->query(), ['kategori' => $kat])) }}"
                           class="kategori-pill {{ $selectedKategori === $kat ? 'active' : '' }}">
                            {{ $kat }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= 2 KOLOM KAJIAN ================= -->
<div class="row g-4">
    <!-- KOLOM KIRI: DAFTAR NOTULENSI (LIST CARD) -->
    <div class="col-lg-5">
        <div class="d-flex align-items-center justify-content-between mb-3 px-1">
            <span class="text-muted small fw-semibold">Menampilkan {{ $notulensis->total() }} Notulensi</span>
            @if($search || ($selectedKategori && $selectedKategori !== 'Semua'))
                <a href="{{ route('notulensi.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--kurma-primary);">
                    <i class="fa-solid fa-rotate-left me-1"></i> Reset Filter
                </a>
            @endif
        </div>

        @forelse($notulensis as $item)
            @php
                $isActive = $activeNotulensi && $activeNotulensi->id === $item->id;
            @endphp
            <a href="{{ route('notulensi.index', array_merge(request()->query(), ['detail' => $item->id])) }}"
               class="notulensi-card p-3 mb-3 {{ $isActive ? 'active-item' : '' }}"
               data-judul="{{ $item->judul }}"
               data-kategori="{{ $item->kategori }}"
               data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}"
               data-ustadz="{{ $item->ustadz ? $item->ustadz->nama : 'Ustadz Pemateri' }}"
               data-ringkasan="{{ $item->ringkasan }}"
               data-poin="{{ $item->poin_penting }}"
               data-pdf="{{ $item->file_path ? asset($item->file_path) : '' }}">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.72rem; border-radius: 6px;">
                        {{ $item->kategori }}
                    </span>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                    </small>
                </div>

                <h6 class="fw-bold text-dark mb-1" style="line-height: 1.4; font-size: 0.94rem;">{{ $item->judul }}</h6>

                <p class="text-muted small mb-3" style="font-size: 0.8rem; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ Str::limit($item->ringkasan, 110) }}
                </p>

                <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-light text-secondary border d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 0.68rem;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <span class="text-dark small fw-medium" style="font-size: 0.78rem;">
                            {{ $item->ustadz->nama ?? 'Ustadz Pemateri' }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        @if($item->file_path)
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.68rem;">
                                <i class="fa-solid fa-file-pdf me-1"></i> PDF
                            </span>
                        @endif
                        <button type="button" class="btn btn-inst-outline btn-sm btn-baca-modal fw-semibold" style="font-size: 0.75rem; padding: 3px 10px;">
                            Baca <i class="fa-solid fa-chevron-right ms-1" style="font-size: 0.65rem;"></i>
                        </button>
                    </div>
                </div>
            </a>
        @empty
            <div class="card p-5 text-center">
                <i class="fa-solid fa-book-open text-muted fa-2x mb-3"></i>
                <h6 class="fw-bold text-dark">Belum Ada Notulensi</h6>
                <p class="text-muted small mb-0">Tidak ada notulensi kajian yang sesuai dengan pencarian atau filter kategori ini.</p>
            </div>
        @endforelse

        <div class="mt-3">
            {{ $notulensis->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <!-- KOLOM KANAN: DETAIL NOTULENSI TERPILIH -->
    <div class="col-lg-7">
        <div class="detail-sticky-box">
            @if($activeNotulensi)
                <div class="card p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold" style="font-size: 0.74rem; border-radius: 6px;">
                            {{ $activeNotulensi->kategori }}
                        </span>
                        <span class="text-muted small">
                            <i class="fa-regular fa-calendar me-1"></i>
                            {{ \Carbon\Carbon::parse($activeNotulensi->tanggal)->translatedFormat('l, d F Y') }}
                        </span>
                    </div>

                    <h4 class="fw-bold text-dark mb-3" style="line-height: 1.35; letter-spacing: -0.02em;">
                        {{ $activeNotulensi->judul }}
                    </h4>

                    <!-- Info Ustadz Pemateri -->
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-4" style="background-color: #f8faf9; border: 1px solid #e5e9e7;">
                        <div class="d-flex align-items-center justify-content-center rounded-2 fw-bold" style="width: 40px; height: 40px; background: #eef4f0; color: #0f442c;">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size: 0.7rem;">Ustadz Pemateri</div>
                            <div class="fw-bold text-dark" style="font-size: 0.92rem;">
                                {{ $activeNotulensi->ustadz->nama ?? 'Ustadz' }}
                            </div>
                            <small class="text-muted" style="font-size: 0.74rem;">{{ $activeNotulensi->ustadz->spesialisasi ?? 'Penceramah & Dewan Syariah' }}</small>
                        </div>
                    </div>

                    <!-- 1. Ringkasan Kajian -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-2 small text-uppercase" style="letter-spacing: 0.04em; color: #4b5563 !important;">Ringkasan Materi Kajian</h6>
                        <div class="p-3 rounded-3 text-secondary" style="background-color: #ffffff; border: 1px solid #eef1ef; font-size: 0.9rem; line-height: 1.7;">
                            {!! nl2br(e($activeNotulensi->ringkasan)) !!}
                        </div>
                    </div>

                    <!-- 2. Poin-Poin Penting -->
                    @if($activeNotulensi->poin_penting)
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-2 small text-uppercase" style="letter-spacing: 0.04em; color: #4b5563 !important;">Poin-Poin Penting &amp; Dalil Terkait</h6>

                            @php
                                $poinList = explode("\n", $activeNotulensi->poin_penting);
                            @endphp

                            <div class="p-3 rounded-3" style="background-color: #f8faf9; border: 1px solid #e5e9e7;">
                                @foreach($poinList as $poin)
                                    @if(trim($poin) !== '')
                                        <div class="poin-item">
                                            <div class="poin-icon">
                                                <i class="fa-solid fa-check"></i>
                                            </div>
                                            <div>{{ trim(preg_replace('/^[0-9]+\.\s*/', '', $poin)) }}</div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 3. Dokumen Lampiran PDF -->
                    <div>
                        <h6 class="fw-bold text-dark mb-2 small text-uppercase" style="letter-spacing: 0.04em; color: #4b5563 !important;">Dokumen / Modul Kajian</h6>

                        @if($activeNotulensi->file_path)
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 rounded-3" style="background-color: #fefafa; border: 1px solid #f3d6d6;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-2 bg-danger text-white d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.84rem;">
                                            {{ basename($activeNotulensi->file_path) }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.72rem;">
                                            Modul PDF Resmi Pengajian DKM Wikrama
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ asset($activeNotulensi->file_path) }}" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold" download>
                                    <i class="fa-solid fa-cloud-arrow-down me-1"></i> Unduh PDF
                                </a>
                            </div>
                        @else
                            <div class="p-3 rounded-3 text-center" style="background-color: #f8faf9; border: 1px dashed #d1d5db;">
                                <p class="text-muted small mb-0">Belum ada lampiran modul PDF untuk kajian ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="card p-5 text-center">
                    <i class="fa-solid fa-book-open text-muted fa-2x mb-3"></i>
                    <h6 class="fw-bold text-dark">Pilih Kajian</h6>
                    <p class="text-muted small mb-0">Pilih salah satu notulensi kajian di sebelah kiri untuk melihat ringkasan lengkap.</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- MODAL BACA NOTULENSI LENGKAP --}}
<div class="modal fade" id="modalBacaNotulensi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-3 border shadow">
            <div class="modal-header border-bottom py-3 px-4 bg-light">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small" id="mBacaKategori">Kategori</span>
                    <small class="text-muted" id="mBacaTanggal"><i class="fa-regular fa-calendar me-1"></i> -</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <h4 class="fw-bold text-dark mb-3" id="mBacaJudul" style="line-height: 1.4;"></h4>

                <div class="d-flex align-items-center gap-2 p-3 rounded-3 mb-4 bg-light border">
                    <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: #0f442c; color: #fff;">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size: 0.7rem;">Ustadz Pemateri</div>
                        <div class="fw-bold text-dark small" id="mBacaUstadz"></div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-2 small text-uppercase">Ringkasan Materi Kajian</h6>
                    <div class="p-3 rounded-3 bg-white border text-secondary" id="mBacaRingkasan" style="line-height: 1.75; font-size: 0.92rem; white-space: pre-line;"></div>
                </div>

                <div class="mb-4" id="mBacaPoinContainer">
                    <h6 class="fw-bold text-dark mb-2 small text-uppercase">Poin-Poin Penting &amp; Dalil</h6>
                    <div class="p-3 rounded-3 border text-dark" id="mBacaPoin" style="background: #f8faf9; line-height: 1.7; font-size: 0.9rem; white-space: pre-line;"></div>
                </div>

                <div id="mBacaPdfContainer" style="display: none;">
                    <h6 class="fw-bold text-dark mb-2 small text-uppercase">Modul Lampiran</h6>
                    <a href="#" target="_blank" class="btn btn-outline-danger btn-sm" id="mBacaPdfLink">
                        <i class="fa-solid fa-download me-1"></i> Unduh Modul PDF Kajian
                    </a>
                </div>
            </div>
            <div class="modal-footer border-top py-2 px-4">
                <button type="button" class="btn btn-kurma-primary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $(document).on('click', '.btn-baca-modal', function(e) {
            e.preventDefault();
            e.stopPropagation();

            var card = $(this).closest('.notulensi-card');
            $('#mBacaJudul').text(card.data('judul'));
            $('#mBacaKategori').text(card.data('kategori'));
            $('#mBacaTanggal').html('<i class="fa-regular fa-calendar me-1"></i> ' + card.data('tanggal'));
            $('#mBacaUstadz').text(card.data('ustadz'));
            $('#mBacaRingkasan').text(card.data('ringkasan'));

            var poin = card.data('poin');
            if (poin && String(poin).trim().length > 0) {
                $('#mBacaPoin').text(poin);
                $('#mBacaPoinContainer').show();
            } else {
                $('#mBacaPoinContainer').hide();
            }

            var pdf = card.data('pdf');
            if (pdf && String(pdf).length > 0) {
                $('#mBacaPdfLink').attr('href', pdf);
                $('#mBacaPdfContainer').show();
            } else {
                $('#mBacaPdfContainer').hide();
            }

            var modalEl = document.getElementById('modalBacaNotulensi');
            if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else if ($.fn.modal) {
                $('#modalBacaNotulensi').modal('show');
            }
        });
    });
</script>
@endpush

