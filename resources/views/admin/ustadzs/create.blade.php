@extends('layouts.app')

@section('page-title', 'Tambah Data Ustadz')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Form Tambah Ustadz</h6>
                    <small class="text-muted">Masukkan data ustadz pemateri kajian</small>
                </div>

                <a href="{{ route('admin.ustadzs.index') }}" class="btn btn-inst-outline btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.ustadzs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label required fw-semibold small" for="nama">Nama Ustadz</label>
                        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Ustadz Hilman Fauzi, M.Pd" value="{{ old('nama') }}" required />
                        @error('nama')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small" for="bio">Bio Singkat</label>
                        <textarea id="bio" name="bio" rows="3" class="form-control @error('bio') is-invalid @enderror" placeholder="Contoh: Dai muda nasional, pengisi kajian remaja islami.">{{ old('bio') }}</textarea>
                        @error('bio')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small" for="foto">Foto Profil</label>
                        <input type="file" id="foto" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/jpeg,image/png,image/webp" />
                        <small class="text-muted">Opsional. Format JPG, PNG, atau WEBP maksimal 2 MB.</small>
                        @error('foto')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('admin.ustadzs.index') }}" class="btn btn-inst-outline">Batal</a>
                        <button type="submit" class="btn btn-kurma-primary">
                            <i class="fa-solid fa-save me-1"></i> Simpan Ustadz
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
