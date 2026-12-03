@php
    $selectedPendamping = old('pendamping', $selectedPendamping ?? []);
    if (is_string($selectedPendamping)) {
        $selectedPendamping = json_decode($selectedPendamping, true) ?: [];
    }
@endphp

<div data-pendamping-picker data-store-url="{{ route('admin.gurus.store') }}" data-csrf="{{ csrf_token() }}">
    <label class="form-label text-dark fw-medium mb-1" for="pendamping-search">Pendamping Utama</label>
    
    <!-- Box Container Multiselect Chips (Sesuai Desain Screenshot 2) -->
    <div class="form-control d-flex flex-wrap align-items-center gap-2 p-2 position-relative" style="min-height: 48px; border-color: #cbd5e1; border-radius: 8px; background-color: #ffffff;">
        <div class="d-flex flex-wrap align-items-center gap-2" data-chips>
            @foreach($selectedPendamping as $nama)
                <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-3" style="background-color: #e2e8f0; color: #1e293b; font-size: 0.86rem; font-weight: 500;" data-chip="{{ $nama }}">
                    <span>{{ $nama }}</span>
                    <button type="button" class="btn-close ms-1" aria-label="Hapus {{ $nama }}" data-remove="{{ $nama }}" style="font-size: 0.65rem;"></button>
                    <input type="hidden" name="pendamping[]" value="{{ $nama }}">
                </span>
            @endforeach
        </div>
        
        <!-- Input Text Cari / Tambah Nama -->
        <div class="flex-grow-1 position-relative" style="min-width: 180px;">
            <input type="text" id="pendamping-search" class="border-0 shadow-none p-1 w-100" autocomplete="off" placeholder="Ketik nama guru pendamping..." data-search style="outline: none; font-size: 0.88rem;">
            
            <!-- Dropdown Hasil Pencarian -->
            <div class="dropdown-menu shadow border rounded-3 p-1 w-100 position-absolute mt-1 d-none" data-options style="max-height: 220px; overflow-y: auto; z-index: 1050;">
                @foreach($gurus as $guru)
                    <button type="button" class="dropdown-item rounded-2 py-2 px-3 d-flex align-items-center gap-2" data-guru="{{ $guru->nama }}" style="font-size: 0.86rem;">
                        <i class="fa-solid fa-user-tie text-muted small"></i>
                        <span>{{ $guru->nama }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Tombol Opsi 2: + Tambah "Nama Guru Baru" Langsung di Bawah Dropdown -->
    <div class="mt-2 d-none" data-add-container>
        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 d-inline-flex align-items-center gap-2 shadow-sm" data-add style="font-size: 0.82rem; font-weight: 600;">
            <i class="fa-solid fa-plus-circle"></i>
            <span data-add-text>+ Tambah Guru Baru</span>
        </button>
        <small class="text-muted ms-2" style="font-size: 0.76rem;">(Nama otomatis tersimpan ke database & langsung terpilih)</small>
    </div>

    <div class="small text-danger mt-1 d-none" data-error></div>
    @error('pendamping') 
        <small class="text-danger mt-1 d-block">{{ $message }}</small> 
    @enderror
</div>

<script>
(() => {
    const root = document.querySelector('[data-pendamping-picker]');
    if (!root) return;
    
    const search = root.querySelector('[data-search]');
    const options = root.querySelector('[data-options]');
    const addContainer = root.querySelector('[data-add-container]');
    const addBtn = root.querySelector('[data-add]');
    const addText = root.querySelector('[data-add-text]');
    const chips = root.querySelector('[data-chips]');
    const error = root.querySelector('[data-error]');

    const addChip = (name) => {
        const trimmed = name.trim();
        if (!trimmed) return;

        const chip = document.createElement('span');
        chip.className = 'd-inline-flex align-items-center gap-2 px-3 py-1 rounded-3';
        chip.style.backgroundColor = '#e2e8f0';
        chip.style.color = '#1e293b';
        chip.style.fontSize = '0.86rem';
        chip.style.fontWeight = '500';
        chip.dataset.chip = trimmed;

        const label = document.createElement('span');
        label.textContent = trimmed;

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn-close ms-1';
        removeBtn.style.fontSize = '0.65rem';
        removeBtn.setAttribute('aria-label', 'Hapus ' + trimmed);

        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'pendamping[]';
        hiddenInput.value = trimmed;

        chip.append(label, removeBtn, hiddenInput);
        chips.append(chip);

        search.value = '';
        refresh();
        // Kembalikan fokus ke kolom pencarian agar admin bisa langsung mengetik guru berikutnya.
        search.focus({ preventScroll: true });
    };

    const refresh = () => {
        const query = search.value.trim().toLowerCase();
        let exactMatch = false;
        let matchCount = 0;

        options.querySelectorAll('[data-guru]').forEach(btn => {
            const guruName = btn.dataset.guru.trim().toLowerCase();
            const matchesQuery = query && guruName.includes(query);

            btn.classList.toggle('d-none', !matchesQuery);
            if (matchesQuery) matchCount++;
            if (guruName === query) exactMatch = true;
        });

        // Bootstrap menyembunyikan .dropdown-menu sampai kelas .show dipasang.
        const showOptions = Boolean(query && matchCount > 0);
        options.classList.toggle('d-none', !showOptions);
        options.classList.toggle('show', showOptions);

        // Tampilkan tombol + Tambah "[Nama Guru Baru]" jika nama belum terdaftar persis
        if (query && !exactMatch) {
            addContainer.classList.remove('d-none');
            addText.textContent = '+ Tambah "' + search.value.trim() + '"';
        } else {
            addContainer.classList.add('d-none');
        }
    };

    search.addEventListener('input', refresh);
    search.addEventListener('focus', refresh);

    // Klik di luar dropdown untuk menutup
    document.addEventListener('click', (e) => {
        if (!root.contains(e.target)) {
            options.classList.add('d-none');
            options.classList.remove('show');
        }
    });

    // Pilih guru dari dropdown
    options.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-guru]');
        if (btn) {
            addChip(btn.dataset.guru);
            options.classList.add('d-none');
            options.classList.remove('show');
        }
    });

    // Hapus chip
    chips.addEventListener('click', (e) => {
        if (e.target.matches('.btn-close')) {
            e.target.closest('[data-chip]').remove();
            refresh();
        }
    });

    // Simpan guru baru langsung ke database (Opsi 2)
    addBtn.addEventListener('click', async () => {
        const newGuruName = search.value.trim();
        if (!newGuruName) return;

        addBtn.disabled = true;
        error.classList.add('d-none');
        addText.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

        try {
            const res = await fetch(root.dataset.storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': root.dataset.csrf
                },
                body: JSON.stringify({ nama: newGuruName })
            });

            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || Object.values(data.errors || {}).flat()[0] || 'Gagal menambahkan guru.');
            }

            // Tambahkan opsi baru ke dropdown
            const newBtn = document.createElement('button');
            newBtn.type = 'button';
            newBtn.className = 'dropdown-item rounded-2 py-2 px-3 d-flex align-items-center gap-2';
            newBtn.style.fontSize = '0.86rem';
            newBtn.dataset.guru = data.nama;
            newBtn.innerHTML = '<i class="fa-solid fa-user-tie text-muted small"></i><span>' + data.nama + '</span>';
            options.append(newBtn);

            // Tambahkan langsung sebagai chip terpilih
            addChip(data.nama);

        } catch (err) {
            error.textContent = err.message;
            error.classList.remove('d-none');
        } finally {
            addBtn.disabled = false;
            refresh();
        }
    });
})();
</script>
