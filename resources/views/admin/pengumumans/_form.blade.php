<!-- Judul Pengumuman -->
<div class="mb-3">
    <label class="form-label fw-semibold">Judul Pengumuman</label>
    <input type="text" name="judul" maxlength="255" required class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $pengumuman->judul ?? '') }}" placeholder="Contoh: Perubahan jadwal pengajian">
    @error('judul') <small class="text-danger">{{ $message }}</small> @enderror
</div>
<!-- Isi Pengumuman -->
<div class="mb-3">
    <label class="form-label fw-semibold">Isi Pengumuman</label>
    <textarea name="isi" rows="6" required class="form-control @error('isi') is-invalid @enderror" placeholder="Tuliskan informasi yang perlu diketahui pengguna.">{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
    @error('isi') <small class="text-danger">{{ $message }}</small> @enderror
</div>
<!-- Tanggal Pengumuman -->
<div class="mb-3">
    <label class="form-label fw-semibold">Tanggal</label>
    <input type="date" name="tanggal" required class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', isset($pengumuman) ? \Carbon\Carbon::parse($pengumuman->tanggal)->format('Y-m-d') : date('Y-m-d')) }}">
    @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
</div>
<div class="alert alert-light border mb-0 small text-muted">
    Tata Tertib Pengajian Malam memiliki tampilan khusus di halaman pengguna. Gunakan form ini untuk pengumuman kegiatan biasa.
</div>
