@extends('layouts.app')

@section('page-title', 'Profil Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Profil Saya</li>
@endsection

@section('content')
<!-- ================= HEADER HALAMAN ================= -->
<div class="page-header-block">
    <div>
        <h4 class="page-header-title">Profil Saya</h4>
        <p class="page-header-subtitle">Kelola informasi akun, identitas santri, dan keamanan kata sandi Anda</p>
    </div>
</div>

<div class="row g-4">
    <!-- ================= KOLOM KIRI: KARTU IDENTITAS SANTRI / ADMIN ================= -->
    <div class="col-lg-4">
        <div class="card p-4 text-center mb-4">
            <div class="position-relative d-inline-block mx-auto mb-3">
                @if($user->avatar_url)
                    <img id="avatarPreview"
                         src="{{ $user->avatar_url }}"
                         alt="Foto Profil {{ $user->name }}"
                         class="rounded-circle object-fit-cover shadow-sm border border-2 border-white"
                         style="width: 104px; height: 104px;">
                    <div id="avatarPreviewBadge" class="d-none"></div>
                @else
                    <div id="avatarPreviewBadge"
                         class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm border border-2 border-white mx-auto"
                         style="width: 104px; height: 104px; font-size: 2rem; background-color: {{ $user->avatar_color }};">
                        {{ $user->initials }}
                    </div>
                    <img id="avatarPreview"
                         src=""
                         alt="Foto Profil {{ $user->name }}"
                         class="rounded-circle object-fit-cover shadow-sm border border-2 border-white d-none"
                         style="width: 104px; height: 104px;">
                @endif

                <label for="inputAvatar" class="position-absolute bottom-0 end-0 text-white rounded-circle shadow-sm d-flex align-items-center justify-content-center border border-2 border-white" style="width: 34px; height: 34px; cursor: pointer; background-color: #0f442c;" title="Klik untuk ganti foto profil">
                    <i data-lucide="camera" style="width: 15px; height: 15px;"></i>
                </label>
                <input type="file" id="inputAvatar" accept="image/jpeg,image/png,image/webp" class="d-none">
            </div>

            <div id="photoActionBox" class="d-none mb-3">
                <div class="d-flex align-items-center justify-content-center gap-2 mt-1">
                    <button type="button" class="btn btn-sm btn-kurma-primary" id="btnUploadPhotoNow">
                        <i data-lucide="check" style="width: 14px; height: 14px;" class="me-1"></i> Simpan Foto
                    </button>
                    <button type="button" class="btn btn-sm btn-inst-outline" id="btnCancelPhoto">
                        Batal
                    </button>
                </div>
                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Klik "Simpan Foto" untuk menerapkan perubahan avatar.</small>
            </div>

            <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
            <p class="text-muted small mb-2">{{ $user->email }}</p>

            <div class="mb-3">
                @if($user->role === 'admin')
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1 rounded-pill small fw-semibold">
                        Administrator DKM
                    </span>
                @else
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill small fw-semibold">
                        Santri Wikrama
                    </span>
                @endif
            </div>

            <hr class="my-3">

            <div class="text-start">
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-muted">NIS Santri</span>
                    <strong class="text-dark">{{ $user->nis ?? '-' }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-muted">Rombel</span>
                    <strong class="text-dark">{{ $user->rombel->nama ?? '-' }}</strong>
                </div>
                <div class="d-flex justify-content-between pt-2 small">
                    <span class="text-muted">Status Keanggotaan</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= KOLOM KANAN: FORM PERBARUI INFORMASI ================= -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0 text-dark">Informasi Akun &amp; Kata Sandi</h6>
            </div>

            <div class="card-body px-4 py-4">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="formUpdateProfile">
                    @csrf
                    @method('PUT')

                    <input type="file" id="formAvatarInput" name="foto" class="d-none">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark required">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">NIS Santri</label>
                            <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis', $user->nis) }}" maxlength="8" autocomplete="off" placeholder="Masukkan NIS">
                            @error('nis')<small class="text-danger">{{ $message }}</small>@enderror
                            <small class="text-muted" style="font-size: 0.7rem;">Maksimal 8 karakter.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark required">Alamat Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        @if($user->role !== 'admin')
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Jurusan</label>
                                <select name="jurusan" id="profileJurusan" class="form-select @error('jurusan') is-invalid @enderror" required>
                                    <option value="">Pilih jurusan</option>
                                    @foreach($jurusanRombel as $jurusan)
                                        <option value="{{ $jurusan }}" {{ $selectedJurusan === $jurusan ? 'selected' : '' }}>{{ $jurusan }}</option>
                                    @endforeach
                                </select>
                                @error('jurusan')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Kelas</label>
                                <select name="tingkat" id="profileTingkat" class="form-select @error('tingkat') is-invalid @enderror" required>
                                    <option value="">Pilih kelas</option>
                                    @foreach(['X', 'XI', 'XII'] as $tingkat)
                                        <option value="{{ $tingkat }}" {{ $selectedTingkat === $tingkat ? 'selected' : '' }}>{{ $tingkat }}</option>
                                    @endforeach
                                </select>
                                @error('tingkat')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                            <div class="col-12">
                                <small class="text-muted">Rombel tersimpan otomatis sebagai <strong id="profileRombelPreview">{{ $user->rombel->nama ?? 'Pilih jurusan dan kelas' }}</strong>.</small>
                            </div>
                        @endif

                        <div class="col-12 mt-4 pt-3 border-top">
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">Ganti Kata Sandi (Opsional)</h6>
                            <p class="text-muted small mb-2" style="font-size: 0.75rem;">Biarkan kosong jika tidak ingin mengubah kata sandi akun Anda.</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kata Sandi Baru</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 karakter">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Ulangi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password baru">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-kurma-primary d-inline-flex align-items-center gap-2">
                            <i data-lucide="save" style="width: 15px; height: 15px;"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const jurusan = document.getElementById('profileJurusan');
        const tingkat = document.getElementById('profileTingkat');
        const preview = document.getElementById('profileRombelPreview');
        if (!jurusan || !tingkat || !preview) return;

        const updateRombelPreview = () => {
            const selectedJurusan = jurusan.value.match(/^(.+?)\s+(\d+)$/);
            preview.textContent = selectedJurusan && tingkat.value
                ? `${selectedJurusan[1]} ${tingkat.value}-${selectedJurusan[2]}`
                : 'Pilih jurusan dan kelas';
        };
        jurusan.addEventListener('change', updateRombelPreview);
        tingkat.addEventListener('change', updateRombelPreview);
        updateRombelPreview();
    })();

    let originalAvatarSrc = $('#avatarPreview').attr('src');
    let selectedAvatarFile = null;

    // Saat user memilih file gambar dari file picker
    $('#inputAvatar').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validasi format file
            if (!file.type.match('image.*')) {
                alert('Pilih file gambar berformat JPG, PNG, atau WEBP.');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal adalah 5 MB.');
                return;
            }

            selectedAvatarFile = file;

            // Baca dan tampilkan pratinjau avatar seketika
            const reader = new FileReader();
            reader.onload = function(evt) {
                $('#avatarPreviewBadge').addClass('d-none');
                $('#avatarPreview').attr('src', evt.target.result).removeClass('d-none');
                $('#photoActionBox').removeClass('d-none');
            };
            reader.readAsDataURL(file);

            // Sinkronkan ke form profil kanan
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            document.getElementById('formAvatarInput').files = dataTransfer.files;
        }
    });

    // Batalkan pemilihan foto
    $('#btnCancelPhoto').on('click', function() {
        if (originalAvatarSrc && originalAvatarSrc.length > 0) {
            $('#avatarPreview').attr('src', originalAvatarSrc).removeClass('d-none');
            $('#avatarPreviewBadge').addClass('d-none');
        } else {
            $('#avatarPreview').addClass('d-none');
            $('#avatarPreviewBadge').removeClass('d-none');
        }
        $('#inputAvatar').val('');
        $('#formAvatarInput').val('');
        $('#photoActionBox').addClass('d-none');
        selectedAvatarFile = null;
    });

    // Simpan Foto Profil Langsung via AJAX
    $('#btnUploadPhotoNow').on('click', function() {
        if (!selectedAvatarFile) {
            alert('Pilih foto terlebih dahulu.');
            return;
        }

        const btn = $(this);
        const oriText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Mengunggah...');

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('foto', selectedAvatarFile);

        $.ajax({
            url: "{{ route('profile.photo') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                btn.prop('disabled', false).html(oriText);
                if (res.success) {
                    originalAvatarSrc = res.foto;
                    $('#avatarPreview').attr('src', res.foto);
                    $('#photoActionBox').addClass('d-none');
                    selectedAvatarFile = null;

                    // Update juga foto profil di topbar header jika ada
                    $('.topbar-kurma img').attr('src', res.foto);

                    alert(res.message);
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(oriText);
                let msg = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal mengunggah foto profil.';
                alert(msg);
            }
        });
    });
</script>
@endpush
