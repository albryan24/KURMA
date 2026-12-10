@extends('layouts.app')

@section('content')
<!-- Bagian Form Login -->
<div class="auth-split-wrapper">
    <div class="auth-form-side">
        <!-- Logo Sekolah & KURMA -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="{{ asset('wikrama-logo.png') }}" alt="Logo SMK Wikrama Bogor" height="40" />
            <div class="vr"></div>
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-kurma.png') }}" alt="Logo KURMA" height="34" />
                <div>
                    <div class="fw-bold text-dark">KURMA</div>
                    <div class="kurma-subtitle">SMK Wikrama Bogor</div>
                </div>
            </div>
        </div>

        <h1 class="kurma-title mb-1">Masuk ke Portal</h1>
        <p class="kurma-subtitle mb-4">Gunakan email sekolah atau NIS yang terdaftar.</p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Form Input Login -->
        <form method="POST" action="{{ route('login.auth') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="email">Email atau NIS</label>
                <input type="text" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@smkwikrama.sch.id atau NIS" value="{{ old('email') }}" required autofocus />
                @error('email')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0" for="password">Kata Sandi</label>
                    <a href="#" class="small text-decoration-none" onclick="alert('Silakan hubungi administrator DKM Wikrama untuk reset kata sandi.'); return false;">
                        Lupa kata sandi?
                    </a>
                </div>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required />
                @error('password')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label text-muted small" for="remember">
                        Ingat saya di perangkat ini
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-kurma-primary w-100 py-2 mb-3">
                Masuk
            </button>
        </form>

        <div class="text-center text-muted small mt-3 pt-3 border-top">
            Belum memiliki akun santri?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none ms-1">Daftar Sekarang</a>
        </div>
    </div>

    <!-- Bagian Gambar Gedung -->
    <div class="auth-image-side" style="background-image: url('{{ asset('wikrama-building.jpg') }}');">
        <div class="auth-image-overlay">
            <div class="kurma-card p-3" style="max-width: 440px;">
                <h6 class="fw-bold text-dark mb-1">Keluarga Remaja Masjid (KURMA)</h6>
                <p class="kurma-subtitle mb-0">Sistem Informasi Pengajian Malam SMK Wikrama Bogor</p>
            </div>
        </div>
    </div>
</div>
@endsection
