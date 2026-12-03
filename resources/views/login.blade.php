@extends('layouts.app')

@section('content')
<div class="auth-split-wrapper">
    {{-- KOLOM KIRI: FORM LOGIN --}}
    <div class="auth-form-side">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="{{ asset('wikrama-logo.png') }}" alt="Logo SMK Wikrama Bogor" style="height: 44px; width: auto;" />
            <div style="width: 1px; height: 28px; background-color: #e5e7eb;"></div>
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-kurma.png') }}" alt="Logo KURMA" style="height: 36px; width: auto; object-fit: contain; filter: brightness(0.25) sepia(1) hue-rotate(110deg) saturate(2.5);" />
                <div>
                    <div class="fw-bold text-dark" style="font-size: 0.95rem; line-height: 1.1; letter-spacing: 0.3px;">KURMA</div>
                    <div class="text-muted" style="font-size: 0.7rem;">SMK Wikrama Bogor</div>
                </div>
            </div>
        </div>

        <h1 class="fw-bold text-dark mb-1" style="font-size: 1.75rem; letter-spacing: -0.025em;">Masuk ke Portal</h1>
        <p class="text-muted small mb-4">Gunakan email sekolah atau NIS yang terdaftar untuk melanjutkan.</p>

        {{-- Notifikasi Sukses / Gagal --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 small" style="border-radius: 8px;" role="alert">
                <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2 small" style="border-radius: 8px;" role="alert">
                <i class="fa-solid fa-circle-exclamation me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('login.auth') }}">
            @csrf

            <!-- Input Email / NIS -->
            <div class="mb-3">
                <label class="form-label text-dark fw-semibold small mb-1" for="email">Email atau NIS</label>
                <input type="text" id="email" name="email" class="form-control auth-input-figma @error('email') is-invalid @enderror" placeholder="nama@smkwikrama.sch.id atau NIS" value="{{ old('email') }}" required autofocus />
                @error('email')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <!-- Input Password -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label text-dark fw-semibold small mb-0" for="password">Kata Sandi</label>
                    <a href="#" class="text-decoration-none small fw-medium" style="color: var(--kurma-primary); font-size: 0.78rem;" onclick="alert('Silakan hubungi administrator DKM Wikrama untuk reset kata sandi.'); return false;">
                        Lupa kata sandi?
                    </a>
                </div>
                <input type="password" id="password" name="password" class="form-control auth-input-figma @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required />
                @error('password')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <!-- Remember -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label text-muted small" for="remember">
                        Ingat saya di perangkat ini
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-kurma w-100 py-2 mb-3" style="font-size: 0.95rem;">
                Masuk
            </button>
        </form>

        <div class="text-center text-muted small mt-4 pt-3 border-top">
            Belum memiliki akun santri?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none ms-1" style="color: var(--kurma-primary);">Daftar Sekarang</a>
        </div>
    </div>

    {{-- KOLOM KANAN: FOTO GEDUNG WIKRAMA --}}
    <div class="auth-image-side">
        <div class="auth-image-overlay">
            <div class="auth-image-badge">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 26px; height: 26px; background: #eef4f0; color: #0f442c;">
                        <i class="fa-solid fa-mosque" style="font-size: 0.78rem;"></i>
                    </span>
                    <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.02em;">Keluarga Remaja Masjid (KURMA)</h6>
                </div>
                <div class="text-muted small">Sistem Informasi Pengajian Malam · SMK Wikrama Bogor</div>
            </div>

            <div class="p-3 p-md-4 rounded-3 text-white" style="background: rgba(9, 32, 21, 0.78); backdrop-filter: blur(8px); max-width: 460px; border: 1px solid rgba(255, 255, 255, 0.14);">
                <p class="mb-2 fst-italic small" style="line-height: 1.6; color: rgba(255, 255, 255, 0.92);">
                    "Barangsiapa menempuh jalan untuk menuntut ilmu, maka Allah mudahkan baginya jalan menuju surga."
                </p>
                <div class="small fw-semibold" style="color: #e4b44a;">HR. Muslim No. 2699</div>
            </div>
        </div>
    </div>
</div>
@endsection
