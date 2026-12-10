@extends('layouts.app')

@section('page-title', 'Pengumuman')

@section('breadcrumb')
    <li class="breadcrumb-item active">Pengumuman</li>
@endsection

@section('content')
<!-- Header Halaman Pengumuman -->
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Pengumuman</h4>
        <p class="page-header-subtitle">Informasi terbaru dan ketentuan resmi kegiatan pengajian malam KURMA</p>
    </div>
</div>

<!-- Daftar Pengumuman Kegiatan -->
<div class="card">
    <div class="card-body p-3 p-md-4">
        @foreach($pengumumans as $pengumuman)
            @if(strtolower($pengumuman->judul) === 'tata tertib pengajian malam wikrama')
                @continue
            @endif
            <article class="py-3 border-bottom">
                <div class="d-flex align-items-start gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0" style="width:36px;height:36px;background:#eef4f0;color:#0f442c;">
                        <i class="fa-regular fa-bell"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                            <h5 class="fw-semibold text-dark mb-0" style="font-size:0.98rem;">{{ $pengumuman->judul }}</h5>
                            <time class="text-muted small" datetime="{{ \Carbon\Carbon::parse($pengumuman->tanggal)->format('Y-m-d') }}">{{ \Carbon\Carbon::parse($pengumuman->tanggal)->translatedFormat('d F Y') }}</time>
                        </div>
                        <p class="text-secondary small mb-0" style="line-height:1.6;">{{ $pengumuman->isi }}</p>
                    </div>
                </div>
            </article>
        @endforeach

        <!-- Kartu Tata Tertib Pengajian -->
        <article class="py-3">
            <div class="d-flex align-items-start gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0" style="width:36px;height:36px;background:#eef4f0;color:#0f442c;">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                        <h5 class="fw-semibold mb-0" style="font-size:0.98rem;">
                            <a href="{{ route('tata-tertib.index') }}" data-open-tata-tertib class="text-dark text-decoration-none">Tata Tertib Pengajian Malam Wikrama</a>
                        </h5>
                        <span class="badge bg-light text-secondary border small">Panduan Kegiatan</span>
                    </div>
                    <p class="text-secondary small mb-0" style="line-height:1.6;">Buka untuk melihat ketentuan peserta dan susunan acara pengajian malam.</p>
                </div>
            </div>
        </article>

        @if($pengumumans->hasPages())
            <div class="pt-3 border-top">{{ $pengumumans->links() }}</div>
        @endif
    </div>
</div>
@endsection
