@extends('layouts.app')

@section('page-title', 'Tanya Ustadz & Aspirasi')

@push('styles')
<style>
    .tab-toggle-btn {
        padding: 0.45rem 0.95rem;
        border-radius: 8px;
        font-size: 0.84rem;
        font-weight: 600;
        border: 1px solid #e5e9e7;
        background: #ffffff;
        color: #4b5563;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
    }
    .tab-toggle-btn:hover {
        background: #f3f6f4;
        color: #111827;
        border-color: #cbd5d0;
    }
    .tab-toggle-btn.active {
        background: #0f442c;
        border-color: #0f442c;
        color: #ffffff;
    }
    .tab-badge-active {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }
    .tab-badge-inactive {
        background: #f3f4f6;
        color: #4b5563;
    }
    .pertanyaan-card {
        border: 1px solid #e5e9e7;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        transition: border-color 0.15s ease;
    }
    .pertanyaan-card:hover {
        border-color: #cbd5d0;
    }
    .badge-kategori {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
        font-weight: 500;
        font-size: 0.72rem;
    }
    .badge-status-dijawab {
        background: #edf5f0 !important;
        color: #14532d !important;
        border: 1px solid #cce0d4 !important;
        font-weight: 600;
        font-size: 0.72rem;
    }
    .badge-status-menunggu {
        background: #fef8e7 !important;
        color: #92400e !important;
        border: 1px solid #fde68a !important;
        font-weight: 600;
        font-size: 0.72rem;
    }
    .jawaban-box {
        background: #f8faf9;
        border: 1px solid #e5e9e7;
        border-left: 3px solid #0f442c;
        border-radius: 8px;
        padding: 0.9rem 1rem;
        margin-top: 0.85rem;
    }
    .jawaban-box .ustadz-avatar {
        width: 28px;
        height: 28px;
        font-size: 0.72rem;
        background: #0f442c;
        color: #ffffff;
        flex-shrink: 0;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .jawaban-box .ustadz-name {
        font-weight: 600;
        color: #111827;
        font-size: 0.84rem;
    }
    .jawaban-box .jawaban-text {
        color: #374151;
        font-size: 0.85rem;
        line-height: 1.65;
    }
    .char-counter { font-size: 0.72rem; color: #9ca3af; }
</style>
@endpush

@section('content')
<!-- ================= HEADER ================= -->
<div class="page-header-block">
    <div>
        <h3 class="page-header-title">Tanya Ustadz &amp; Aspirasi</h3>
        <p class="page-header-subtitle">Ajukan pertanyaan seputar agama kepada ustadz pengajian malam</p>
    </div>
</div>

<div class="row g-4">
    <!-- ================ KOLOM KIRI: FORM TANYA ================ -->
    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0 text-dark">Kirim Pertanyaan Baru</h6>
                <small class="text-muted d-block mt-1" style="font-size:0.74rem;">
                    Sampaikan pertanyaan dengan jelas, sopan, dan spesifik.
                </small>
            </div>
            <div class="card-body px-4 py-4">
                <form action="{{ route('tanya-ustadz.store') }}" method="POST" id="formTanya">
                    @csrf

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark required">Kategori Pertanyaan</label>
                        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach(['Ibadah','Akhlak','Fiqih','Akidah','Muamalah','Lainnya'] as $kat)
                                <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                        @error('kategori') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Isi Pertanyaan -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark required">Isi Pertanyaan</label>
                        <textarea name="isi" rows="5" id="isiPertanyaan" maxlength="1000"
                            class="form-control @error('isi') is-invalid @enderror"
                            placeholder="Contoh: Ustadz, bagaimana adab menuntut ilmu agar ilmu lebih mudah dipahami?"
                            required>{{ old('isi') }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            <span>@error('isi') <small class="text-danger">{{ $message }}</small> @enderror</span>
                            <span class="char-counter"><span id="charCount">0</span>/1000 karakter</span>
                        </div>
                    </div>

                    <!-- Toggle Anonim -->
                    <div class="mb-4 p-3 rounded-3" style="background:#f8faf9;border:1px solid #e5e9e7;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_anonim" id="switchAnonim" value="1" {{ old('is_anonim') ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-dark" for="switchAnonim">
                                Kirim Sebagai Anonim
                            </label>
                            <div class="text-muted mt-1" style="font-size:0.72rem;">
                                Jika diaktifkan, nama Anda tidak ditampilkan kepada publik.
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-kurma-primary w-100 py-2">
                        <i class="fa-solid fa-paper-plane me-1"></i> Kirim Pertanyaan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ================ KOLOM KANAN: LIST PERTANYAAN ================ -->
    <div class="col-lg-7">
        <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
            <a href="{{ route('tanya-ustadz.index', array_merge(request()->query(), ['tab' => 'saya'])) }}"
               class="tab-toggle-btn {{ $tab === 'saya' ? 'active' : '' }}">
                Pertanyaan Saya
                <span class="badge {{ $tab === 'saya' ? 'tab-badge-active' : 'tab-badge-inactive' }} ms-1 rounded-pill">{{ $pertanyaanSaya->count() }}</span>
            </a>
            <a href="{{ route('tanya-ustadz.index', array_merge(request()->query(), ['tab' => 'dijawab'])) }}"
               class="tab-toggle-btn {{ $tab === 'dijawab' ? 'active' : '' }}">
                Pertanyaan Terjawab
                <span class="badge {{ $tab === 'dijawab' ? 'tab-badge-active' : 'tab-badge-inactive' }} ms-1 rounded-pill">{{ $pertanyaanDijawab->total() }}</span>
            </a>

            <div class="ms-auto">
                <select class="form-select form-select-sm" id="filterKategori"
                    onchange="window.location='{{ route('tanya-ustadz.index') }}?tab={{ $tab }}&kategori=' + this.value">
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ $selectedKategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- ======= TAB: PERTANYAAN SAYA ======= -->
        @if($tab === 'saya')
            @forelse($pertanyaanSaya as $p)
                <div class="pertanyaan-card p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-kategori px-2 py-1" style="border-radius: 6px;">
                                {{ $p->kategori }}
                            </span>
                            @if($p->is_anonim)
                                <span class="badge bg-light text-muted border px-2 py-1 small" style="border-radius: 6px;">
                                    Anonim
                                </span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if($p->status === 'dijawab')
                                <span class="badge badge-status-dijawab px-2 py-1 rounded-pill">
                                    <i class="fa-solid fa-check me-1"></i>Dijawab
                                </span>
                            @else
                                <span class="badge badge-status-menunggu px-2 py-1 rounded-pill">
                                    <i class="fa-solid fa-clock me-1"></i>Menunggu
                                </span>
                                <button type="button" class="btn btn-inst-outline btn-sm btn-edit-pertanyaan"
                                    style="font-size:0.72rem; padding: 3px 8px;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditPertanyaan"
                                    data-id="{{ $p->id }}"
                                    data-kategori="{{ $p->kategori }}"
                                    data-isi="{{ $p->isi }}"
                                    data-anonim="{{ $p->is_anonim ? '1' : '0' }}"
                                    data-url="{{ route('tanya-ustadz.update', $p->id) }}"
                                    title="Edit pertanyaan">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('tanya-ustadz.destroy', $p->id) }}" method="POST" style="display:inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        style="font-size:0.72rem; padding: 3px 8px; border-radius: 6px;" onclick="return confirm('Hapus pertanyaan ini?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <p class="text-dark small mb-2" style="line-height:1.6;">{{ $p->isi }}</p>
                    <small class="text-muted" style="font-size:0.72rem;">
                        Pukul {{ \Carbon\Carbon::parse($p->created_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB &bull; {{ \Carbon\Carbon::parse($p->created_at)->diffForHumans() }}
                    </small>

                    @if($p->status === 'dijawab' && $p->jawabans->count())
                        @foreach($p->jawabans as $jawab)
                            <div class="jawaban-box">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="ustadz-avatar">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <div>
                                        <div class="ustadz-name">{{ $jawab->ustadz->nama ?? 'Ustadz' }}</div>
                                        <div class="text-muted" style="font-size:0.68rem;">{{ \Carbon\Carbon::parse($jawab->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</div>
                                    </div>
                                </div>
                                <div class="jawaban-text">{!! nl2br(e($jawab->isi)) !!}</div>
                            </div>
                        @endforeach
                    @endif
                </div>
            @empty
                <div class="card p-5 text-center">
                    <i class="fa-regular fa-comments text-muted fa-2x mb-3"></i>
                    <h6 class="fw-bold text-dark">Belum Ada Pertanyaan</h6>
                    <p class="text-muted small mb-0">Anda belum mengajukan pertanyaan. Gunakan form di sebelah kiri untuk bertanya kepada ustadz.</p>
                </div>
            @endforelse
        @endif

        <!-- ======= TAB: PERTANYAAN TERJAWAB (PUBLIK) ======= -->
        @if($tab === 'dijawab')
            @forelse($pertanyaanDijawab as $p)
                <div class="pertanyaan-card p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                        <span class="badge badge-kategori px-2 py-1" style="border-radius: 6px;">
                            {{ $p->kategori }}
                        </span>
                        <small class="text-muted" style="font-size:0.72rem;">
                            {{ \Carbon\Carbon::parse($p->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        </small>
                    </div>

                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="rounded-circle bg-light text-secondary border d-flex align-items-center justify-content-center"
                             style="width:24px;height:24px;font-size:0.68rem;">
                            <i class="fa-solid fa-{{ $p->is_anonim ? 'user-secret' : 'user' }}"></i>
                        </div>
                        <span class="text-muted small" style="font-size:0.78rem;">
                            {{ $p->is_anonim ? 'Santri Anonim' : ($p->user->name ?? 'Santri') }}
                        </span>
                    </div>

                    <p class="text-dark small mb-2 fw-medium" style="line-height:1.6;">{{ $p->isi }}</p>

                    @foreach($p->jawabans as $jawab)
                        <div class="jawaban-box">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="ustadz-avatar">
                                    <i class="fa-solid fa-user-tie"></i>
                                </div>
                                <div>
                                    <div class="ustadz-name">{{ $jawab->ustadz->nama ?? 'Ustadz' }}</div>
                                    <div class="text-muted" style="font-size:0.68rem;">{{ \Carbon\Carbon::parse($jawab->created_at)->translatedFormat('d M Y') }}</div>
                                </div>
                            </div>
                            <div class="jawaban-text">{!! nl2br(e($jawab->isi)) !!}</div>
                        </div>
                    @endforeach
                </div>
            @empty
                <div class="card p-5 text-center">
                    <i class="fa-solid fa-check-circle text-muted fa-2x mb-3"></i>
                    <h6 class="fw-bold text-dark">Belum Ada Pertanyaan Terjawab</h6>
                    <p class="text-muted small mb-0">Belum ada pertanyaan yang telah dijawab ustadz untuk kategori ini.</p>
                </div>
            @endforelse

            <div class="mt-3">{{ $pertanyaanDijawab->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>

<!-- ================= MODAL EDIT PERTANYAAN ================= -->
<div class="modal fade" id="modalEditPertanyaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border shadow">
            <div class="modal-header border-bottom py-3 px-4">
                <h6 class="modal-title fw-bold text-dark mb-0">Edit Pertanyaan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPertanyaan" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark required" for="editKategori">Kategori Pertanyaan</label>
                        <select name="kategori" id="editKategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach(['Ibadah','Akhlak','Fiqih','Akidah','Muamalah','Lainnya'] as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark required" for="editIsi">Isi Pertanyaan</label>
                        <textarea name="isi" id="editIsi" rows="5" maxlength="1000" class="form-control" required placeholder="Tuliskan pertanyaan Anda..."></textarea>
                        <div class="d-flex justify-content-end mt-1">
                            <span class="char-counter small text-muted"><span id="editCharCount">0</span>/1000 karakter</span>
                        </div>
                    </div>

                    <div class="mb-2 p-3 rounded-3" style="background:#f8faf9;border:1px solid #e5e9e7;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_anonim" id="editSwitchAnonim" value="1">
                            <label class="form-check-label small fw-semibold text-dark" for="editSwitchAnonim">
                                Kirim Sebagai Anonim
                            </label>
                            <div class="text-muted mt-1" style="font-size:0.72rem;">
                                Jika diaktifkan, nama Anda tidak ditampilkan kepada publik.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4">
                    <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-kurma-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Counter karakter textarea kirim baru
    const isi = document.getElementById('isiPertanyaan');
    const counter = document.getElementById('charCount');
    if (isi && counter) {
        counter.textContent = isi.value.length;
        isi.addEventListener('input', () => {
            counter.textContent = isi.value.length;
        });
    }

    // Modal Edit Pertanyaan
    $(document).on('click', '.btn-edit-pertanyaan', function() {
        const id = $(this).data('id');
        const kategori = $(this).data('kategori');
        const isiText = $(this).data('isi');
        const anonim = $(this).data('anonim');
        const url = $(this).data('url');

        $('#formEditPertanyaan').attr('action', url);
        $('#editKategori').val(kategori);
        $('#editIsi').val(isiText);
        $('#editCharCount').text(isiText ? String(isiText).length : 0);
        $('#editSwitchAnonim').prop('checked', anonim == '1' || anonim == 1);
    });

    $('#editIsi').on('input', function() {
        $('#editCharCount').text($(this).val().length);
    });
</script>
@endpush

