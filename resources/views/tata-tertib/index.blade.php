@extends('layouts.app')

@section('page-title', 'Tata Tertib & Susunan Acara')

@section('breadcrumb')
    <li class="breadcrumb-item active">Tata Tertib & Susunan Acara</li>
@endsection

@section('content')
<!-- Header Tata Tertib -->
<div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
    <div>
        <div class="text-muted small mb-1">SMK Wikrama Bogor</div>
        <h1 class="h3 fw-bold mb-1">Tata Tertib Pengajian Malam</h1>
        <p class="text-muted mb-0">Ketentuan peserta dan susunan kegiatan selama pengajian malam.</p>
    </div>
    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="fa-regular fa-calendar me-1"></i> Lihat Jadwal
    </a>
</div>
<!-- Isi Konten Tata Tertib -->
@include('tata-tertib._content')
@endsection
