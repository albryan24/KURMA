@extends('layouts.app')

@section('page-title', 'Tulis Notulensi Kajian Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Formulir Notulensi Kajian Baru</h6>
                    <small class="text-muted">Masukkan rangkuman materi pengajian yang telah disampaikan ustadz</small>
                </div>

                <a href="{{ route('admin.notulensis.index') }}" class="btn btn-inst-outline btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.notulensis.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <!-- Judul Kajian -->
                        <div class="col-12">
                            <label class="form-label required small fw-semibold text-secondary">Judul Materi Kajian</label>
                            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" placeholder="Contoh: Meneladani Akhlak Rasulullah dalam Kehidupan Sehari-hari" value="{{ old('judul') }}" required>
                            @error('judul')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Ustadz Pemateri -->
                        <div class="col-md-6">
                            <label class="form-label required small fw-semibold text-secondary">Ustadz Pemateri</label>
                            <select name="ustadz_id" class="form-select @error('ustadz_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Ustadz Pemateri --</option>
                                @foreach($ustadzs as $ustadz)
                                    <option value="{{ $ustadz->id }}" {{ old('ustadz_id') == $ustadz->id ? 'selected' : '' }}>
                                        {{ $ustadz->nama }} ({{ $ustadz->spesialisasi ?? 'Penceramah' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('ustadz_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Kategori Kajian -->
                        <div class="col-md-3">
                            <label class="form-label required small fw-semibold text-secondary">Kategori</label>
                            <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoriList as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Tanggal Kajian -->
                        <div class="col-md-3">
                            <label class="form-label required small fw-semibold text-secondary">Tanggal Kajian</label>
                            <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Sesi Pengajian -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Sesi Pengajian (Opsional)</label>
                            <select name="jadwal_id" class="form-select @error('jadwal_id') is-invalid @enderror">
                                <option value="">-- Tidak dikaitkan ke sesi --</option>
                                @foreach($jadwals as $jadwal)
                                    <option value="{{ $jadwal->id }}" {{ old('jadwal_id') == $jadwal->id ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }} — {{ $jadwal->tema }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size: 0.72rem;">Pendamping yang bertugas pada sesi ini dapat melihat notulensinya.</small>
                            @error('jadwal_id')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Ringkasan Materi -->
                        <div class="col-12">
                            <label class="form-label required small fw-semibold text-secondary">Ringkasan Materi Kajian</label>
                            <textarea name="ringkasan" rows="5" class="form-control @error('ringkasan') is-invalid @enderror" placeholder="Tuliskan rangkuman dan intisari materi pengajian malam di sini..." required>{{ old('ringkasan') }}</textarea>
                            @error('ringkasan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Poin-Poin Penting -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Poin-Poin Penting & Dalil Terkait (Opsional)</label>
                            <textarea name="poin_penting" rows="4" class="form-control @error('poin_penting') is-invalid @enderror" placeholder="Tuliskan 1 poin per baris, contoh:&#10;1. Niat ikhlas karena Allah ta'ala&#10;2. Menjaga adab terhadap guru dan sesama santri&#10;3. Istiqomah mengamalkan ilmu yang didapat">{{ old('poin_penting') }}</textarea>
                            <small class="text-muted" style="font-size: 0.72rem;">Setiap baris baru akan otomatis ditampilkan sebagai list ceklis di halaman santri.</small>
                            @error('poin_penting')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Upload File PDF -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Lampiran Modul / Dokumen PDF (Opsional)</label>
                            <input type="file" name="file_pdf" class="form-control @error('file_pdf') is-invalid @enderror" accept=".pdf">
                            <small class="text-muted" style="font-size: 0.72rem;">File harus berformat PDF, maksimal 10 MB.</small>
                            @error('file_pdf')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('admin.notulensis.index') }}" class="btn btn-inst-outline">Batal</a>
                        <button type="submit" class="btn btn-kurma-primary">
                            <i class="fa-solid fa-save me-1"></i> Terbitkan Notulensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

