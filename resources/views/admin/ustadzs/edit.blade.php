@extends('layouts.app')

@section('page-title', 'Edit Data Ustadz')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Form Edit Ustadz</h6>
                    <small class="text-muted">{{ $ustadz->nama }}</small>
                </div>

                <a href="{{ route('admin.ustadzs.index') }}" class="btn btn-inst-outline btn-sm">
                    Kembali
                </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.ustadzs.update', $ustadz->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nama Ustadz -->
                    <div class="mb-3">
                        <label class="form-label required fw-semibold small" for="nama">Nama Ustadz</label>
                        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $ustadz->nama) }}" required />
                        @error('nama')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Bio Singkat -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small" for="bio">Bio Singkat</label>
                        <textarea id="bio" name="bio" rows="3" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $ustadz->bio) }}</textarea>
                        @error('bio')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Foto Profil Saat Ini & Ganti Foto -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Foto Saat Ini</label>
                        <div class="d-flex align-items-center gap-3">
                            @if($ustadz->foto)
                                <img src="{{ asset($ustadz->foto) }}" class="rounded-circle object-fit-cover" style="width: 64px; height: 64px;" alt="Foto {{ $ustadz->nama }}">
                            @else
                                <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center fw-bold" style="width: 64px; height: 64px; font-size: 1.4rem;">
                                    {{ strtoupper(substr($ustadz->nama, 0, 1)) }}
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <input type="file" id="foto" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/jpeg,image/png,image/webp" />
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                                @error('foto')
                                    <small class="text-danger mt-1 d-block">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('admin.ustadzs.index') }}" class="btn btn-inst-outline">Batal</a>
                        <button type="submit" class="btn btn-kurma-primary">
                            Perbarui Ustadz
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
