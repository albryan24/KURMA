@extends('layouts.app')

@section('page-title', 'Edit Jadwal Pengajian')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Edit Jadwal Pengajian</h6>
                    <small class="text-muted">Perbarui data tema, ustadz, waktu, atau status jadwal</small>
                </div>

                <a href="{{ route('admin.jadwals.index') }}" class="btn btn-inst-outline btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.jadwals.update', $jadwal->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Tema Kajian -->
                    <div class="mb-3">
                        <label class="form-label required fw-semibold small" for="tema">Tema / Judul Kajian</label>
                        <input type="text" id="tema" name="tema" class="form-control @error('tema') is-invalid @enderror" value="{{ old('tema', $jadwal->tema) }}" required />
                        @error('tema')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Ustadz Pemateri -->
                    <div class="mb-3">
                        <label class="form-label required fw-semibold small" for="ustadz_id">Ustadz Pemateri</label>
                        <select id="ustadz_id" name="ustadz_id" class="form-select @error('ustadz_id') is-invalid @enderror" required>
                            <option value="">Pilih Ustadz Pemateri...</option>
                            @foreach($ustadzs as $ustadz)
                                <option value="{{ $ustadz->id }}" {{ old('ustadz_id', $jadwal->ustadz_id) == $ustadz->id ? 'selected' : '' }}>
                                    {{ $ustadz->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('ustadz_id')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    @include('admin.jadwals._pendamping', ['selectedPendamping' => $jadwal->pendamping])

                    <div class="row">
                        <!-- Tanggal -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-semibold small" for="tanggal">Tanggal Pengajian</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $jadwal->tanggal) }}" required />
                            @error('tanggal')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Waktu Mulai -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-semibold small" for="waktu_mulai">Waktu Mulai</label>
                            <input type="time" id="waktu_mulai" name="waktu_mulai" class="form-control @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai', date('H:i', strtotime($jadwal->waktu_mulai))) }}" required />
                            @error('waktu_mulai')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Waktu Selesai -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-semibold small" for="waktu_selesai">Waktu Selesai</label>
                            <input type="time" id="waktu_selesai" name="waktu_selesai" class="form-control @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai', date('H:i', strtotime($jadwal->waktu_selesai))) }}" required />
                            @error('waktu_selesai')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Tempat -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label required fw-semibold small" for="tempat">Tempat / Lokasi</label>
                            <input type="text" id="tempat" name="tempat" class="form-control @error('tempat') is-invalid @enderror" value="{{ old('tempat', $jadwal->tempat) }}" required />
                            @error('tempat')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label required fw-semibold small" for="status">Status Pengajian</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="akan_datang" {{ old('status', $jadwal->status) == 'akan_datang' ? 'selected' : '' }}>Akan Datang</option>
                                <option value="selesai" {{ old('status', $jadwal->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('admin.jadwals.index') }}" class="btn btn-inst-outline">Batal</a>
                        <button type="submit" class="btn btn-kurma-primary">
                            <i class="fa-solid fa-save me-1"></i> Perbarui Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

