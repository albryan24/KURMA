@extends('layouts.app')

@section('content')
<!-- Bagian Form Daftar Akun -->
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

        <h1 class="kurma-title mb-1">Daftar Akun Santri</h1>
        <p class="kurma-subtitle mb-4">Lengkapi data diri menggunakan email resmi SMK Wikrama Bogor.</p>

        <!-- Form Pendaftaran Santri -->
        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Muhammad Budi" value="{{ old('name') }}" required />
                @error('name')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <div class="d-flex gap-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkLaki" value="Laki-laki" {{ old('jenis_kelamin', 'Laki-laki') == 'Laki-laki' ? 'checked' : '' }} required>
                        <label class="form-check-label small" for="jkLaki">Laki-laki</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkPerempuan" value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }} required>
                        <label class="form-check-label small" for="jkPerempuan">Perempuan</label>
                    </div>
                </div>
                @error('jenis_kelamin')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Alamat Email Sekolah</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="contoh: 12309801@smkwikrama.sch.id" value="{{ old('email') }}" required />
                <div class="kurma-subtitle mt-1">Wajib menggunakan akun resmi @smkwikrama.sch.id.</div>
                @error('email')
                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required />
                    @error('password')
                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password_confirmation">Ulangi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ketik ulang kata sandi" required />
                </div>
            </div>

            <button type="submit" class="btn btn-kurma-primary w-100 py-2 mb-3">
                Buat Akun Santri
            </button>
        </form>

        <div class="text-center text-muted small mt-3 pt-3 border-top">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none ms-1">Masuk di sini</a>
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
