@extends('layouts.app')

@section('page-title', 'Tambah Dokumentasi Halaqah')

@section('content')
<div class="page-header-block">
    <div>
        <a href="{{ route('admin.dokumentasi-halaqah.index') }}" class="text-decoration-none text-muted small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke dokumentasi</a>
        <h4 class="page-header-title mt-2">Tambah Dokumentasi</h4>
        <p class="page-header-subtitle">Pilih foto kegiatan dan tulis judul yang akan terlihat di Beranda.</p>
    </div>
</div>
<div class="card" style="max-width:760px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.dokumentasi-halaqah.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="judul" class="form-label fw-semibold">Judul dokumentasi</label>
                <input id="judul" name="judul" value="{{ old('judul') }}" maxlength="150" required class="form-control @error('judul') is-invalid @enderror" placeholder="Contoh: Kajian Rutin Malam Rabu • Masjid Al-Ikram">
                @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="foto" class="form-label fw-semibold">Foto kegiatan</label>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required class="form-control @error('foto') is-invalid @enderror">
                <div class="form-text">Format JPG, PNG, atau WEBP. Ukuran maksimal 5 MB.</div>
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.dokumentasi-halaqah.index') }}" class="btn btn-inst-outline">Batal</a>
                <button type="submit" class="btn btn-kurma-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Dokumentasi</button>
            </div>
        </form>
    </div>
</div>
@endsection
