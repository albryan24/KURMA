@extends('layouts.app')

@section('content')
<div class="auth-split-wrapper">
    {{-- KOLOM KIRI: FORM REGISTER --}}
    <div class="auth-form-side" style="max-width: 580px;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="{{ asset('wikrama-logo.png') }}" alt="Logo SMK Wikrama Bogor" style="height: 42px; width: auto;" />
            <div style="width: 1px; height: 26px; background-color: #e5e7eb;"></div>
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-kurma.png') }}" alt="Logo KURMA" style="height: 34px; width: auto; object-fit: contain; filter: brightness(0.25) sepia(1) hue-rotate(110deg) saturate(2.5);" />
                <div>
                    <div class="fw-bold text-dark" style="font-size: 0.92rem; line-height: 1.1; letter-spacing: 0.3px;">KURMA</div>
                    <div class="text-muted" style="font-size: 0.68rem;">SMK Wikrama Bogor</div>
                </div>
            </div>
        </div>

        <h1 class="fw-bold text-dark mb-1" style="font-size: 1.7rem; letter-spacing: -0.025em;">Daftar Akun Santri</h1>
        <p class="text-muted small mb-4">Lengkapi data diri menggunakan email resmi SMK Wikrama Bogor.</p>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <!-- Nama Lengkap -->
            <div class="mb-3">
                <label class="form-label text-dark fw-semibold small mb-1" for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control auth-input-figma @error('name') is-invalid @enderror" placeholder="Contoh: Muhammad Budi" value="{{ old('name') }}" required />
                @error('name')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <!-- Jenis Kelamin -->
            <div class="mb-3">
                <label class="form-label text-dark fw-semibold small mb-1">Jenis Kelamin</label>
                <div class="d-flex gap-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkLaki" value="Laki-laki" {{ old('jenis_kelamin', 'Laki-laki') == 'Laki-laki' ? 'checked' : '' }} required>
                        <label class="form-check-label text-secondary small fw-medium" for="jkLaki">
                            Laki-laki
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkPerempuan" value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }} required>
                        <label class="form-check-label text-secondary small fw-medium" for="jkPerempuan">
                            Perempuan
                        </label>
                    </div>
                </div>
                @error('jenis_kelamin')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <!-- Email Sekolah -->
            <div class="mb-3">
                <label class="form-label text-dark fw-semibold small mb-1" for="email">
                    Alamat Email Sekolah <span class="text-muted fw-normal" style="font-size: 0.75rem;">(@smkwikrama.sch.id)</span>
                </label>
                <input type="email" id="email" name="email" class="form-control auth-input-figma @error('email') is-invalid @enderror" placeholder="contoh: 12309801@smkwikrama.sch.id" value="{{ old('email') }}" required />
                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Wajib menggunakan akun resmi sekolah Wikrama.</small>
                @error('email')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="row g-3 mb-4">
                <!-- Password -->
                <div class="col-md-6">
                    <label class="form-label text-dark fw-semibold small mb-1" for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control auth-input-figma @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required />
                    @error('password')
                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="col-md-6">
                    <label class="form-label text-dark fw-semibold small mb-1" for="password_confirmation">Ulangi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control auth-input-figma" placeholder="Ketik ulang kata sandi" required />
                </div>
            </div>

            <button type="submit" class="btn btn-kurma w-100 py-2 mb-3" style="font-size: 0.95rem;">
                Buat Akun Santri
            </button>
        </form>

        <div class="text-center text-muted small mt-3 pt-3 border-top">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none ms-1" style="color: var(--kurma-primary);">Masuk di sini</a>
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
                    "Sebaik-baik manusia adalah yang paling bermanfaat bagi orang lain."
                </p>
                <div class="small fw-semibold" style="color: #e4b44a;">HR. Ahmad &amp; Thabrani</div>
            </div>
        </div>
    </div>
</div>
@endsection
