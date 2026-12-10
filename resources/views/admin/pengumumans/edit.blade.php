@extends('layouts.app')

@section('page-title', 'Edit Pengumuman')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <!-- Header Form -->
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Edit Pengumuman</h6>
                    <small class="text-muted">Perubahan akan langsung tampil di halaman pengguna.</small>
                </div>
                <a href="{{ route('admin.pengumumans.index') }}" class="btn btn-inst-outline btn-sm">Kembali</a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.pengumumans.update', $pengumuman->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Field Input Pengumuman -->
                    @include('admin.pengumumans._form', ['pengumuman' => $pengumuman])
                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('admin.pengumumans.index') }}" class="btn btn-inst-outline">Batal</a>
                        <button type="submit" class="btn btn-kurma-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
