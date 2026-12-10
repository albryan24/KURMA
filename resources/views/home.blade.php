@extends('layouts.app')

@section('page-title', 'Beranda')

@section('content')
<div class="page-header-block">
    <div>
        <h2 class="kurma-title">
            Assalamu’alaikum, {{ $user ? $user->name : 'Sahabat Santri' }}@if($user && $user->rombel) <span class="fw-normal text-muted">({{ $user->rombel->nama }})</span>@endif
        </h2>
        <p class="kurma-subtitle">
            @if($user)
                Portal Pengajian Malam SMK Wikrama Bogor.
            @else
                Sistem Informasi Pengajian Malam SMK Wikrama Bogor.
            @endif
        </p>
    </div>
    @if (!Auth::check())
    <div>
        <a href="{{ route('login') }}" class="btn btn-kurma-primary">
            Masuk untuk Isi Makan
        </a>
    </div>
    @endif
</div>

<!-- ================= WAKTU SHOLAT BOGOR (PALING ATAS) ================= -->
<section class="kurma-card p-3 mb-4" aria-label="Jam dan waktu salat Bogor">
    <div class="row g-3 align-items-center">
        <div class="col-lg-3 border-end">
            <div class="kurma-subtitle text-uppercase fw-semibold">Waktu Sholat Wikrama</div>
            <div class="fs-4 fw-bold text-dark" id="liveClock">--:--:--</div>
            <div class="kurma-subtitle" id="liveDate">Memuat tanggal...</div>
        </div>
        <div class="col-lg-9">
            <div class="row row-cols-3 row-cols-md-5 g-2" id="prayerTimes">
                @foreach(['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'] as $namaSalat)
                    <div class="col">
                        <div class="prayer-time-item" data-prayer="{{ $namaSalat }}">
                            <div class="prayer-name">{{ $namaSalat }}</div>
                            <div class="prayer-time" data-time>--:--</div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="kurma-subtitle fw-semibold mt-2" id="currentPrayer">Memuat waktu salat...</div>
        </div>
    </div>
</section>

<!-- ================= JADWAL PENGAJIAN TERDEKAT ================= -->
<section class="kurma-agenda-hero mb-4">
    @if($kajianTerdekat)
        @php
            $pendampingRingkas = is_array($kajianTerdekat->pendamping)
                ? $kajianTerdekat->pendamping
                : (json_decode($kajianTerdekat->pendamping ?? '', true) ?? (filled($kajianTerdekat->pendamping) ? explode(',', $kajianTerdekat->pendamping) : []));
        @endphp
        <div class="small text-uppercase fw-semibold mb-2" style="color: rgba(255,255,255,0.75);">Jadwal Pengajian Terdekat</div>
        <h3 class="fw-bold text-white mb-2">{{ $kajianTerdekat->tema }}</h3>
        <div class="hero-meta mb-3">
            <span>{{ \Carbon\Carbon::parse($kajianTerdekat->tanggal)->translatedFormat('l, d M Y') }}</span>
            <span class="mx-2">|</span>
            <span>{{ date('H:i', strtotime($kajianTerdekat->waktu_mulai)) }}–{{ date('H:i', strtotime($kajianTerdekat->waktu_selesai)) }} WIB</span>
            <span class="mx-2">|</span>
            <a class="text-white text-decoration-underline" href="https://www.google.com/maps/place/SMK+Wikrama+Bogor/@-6.645077,106.8438772,60m/data=!3m1!1e3!4m14!1m7!3m6!1s0x2e69c537565a192d:0x35b997124fa8f97!2sMasjid+Al+Ikrom!8m2!3d-6.5732724!4d106.7920677!16s%2Fg%2F11gmwyjmfc!3m5!1s0x2e69c89505b4c37d:0x307fc4a38e65fa2b!8m2!3d-6.645192!4d106.843879!16s%2Fg%2F11btr27kyl?hl=id&entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer">{{ $kajianTerdekat->tempat }}</a>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-md-4">
                <div class="kurma-agenda-cell h-100">
                    <div class="small" style="color: rgba(255,255,255,0.7);">Peserta</div>
                    <div class="fw-semibold text-white">{{ $kajianTerdekat->peserta ?: 'Peserta Kajian' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kurma-agenda-cell h-100">
                    <div class="small" style="color: rgba(255,255,255,0.7);">Pemateri</div>
                    <div class="fw-semibold text-white">{{ $kajianTerdekat->ustadz->nama ?? '-' }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kurma-agenda-cell h-100">
                    <div class="small" style="color: rgba(255,255,255,0.7);">Pendamping</div>
                    <div class="fw-semibold text-white">{{ count($pendampingRingkas) ? implode(', ', $pendampingRingkas) : ($kajianTerdekat->penanggung_jawab ?: 'Belum ditentukan') }}</div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('jadwal.index') }}" class="btn btn-light btn-sm fw-semibold">Lihat Detail dan Ruangan</a>
            <a href="https://www.google.com/maps/place/SMK+Wikrama+Bogor/@-6.645077,106.8438772,60m/data=!3m1!1e3!4m14!1m7!3m6!1s0x2e69c537565a192d:0x35b997124fa8f97!2sMasjid+Al+Ikrom!8m2!3d-6.5732724!4d106.7920677!16s%2Fg%2F11gmwyjmfc!3m5!1s0x2e69c89505b4c37d:0x307fc4a38e65fa2b!8m2!3d-6.645192!4d106.843879!16s%2Fg%2F11btr27kyl?hl=id&entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm">Lihat Lokasi</a>
        </div>
    @else
        <div class="py-2">
            <div class="small text-uppercase mb-1" style="color: rgba(255,255,255,0.75);">Agenda Pengajian Wikrama</div>
            <h3 class="fw-bold text-white mb-3">Belum ada jadwal pengajian terdekat.</h3>
            <a href="{{ route('jadwal.index') }}" class="btn btn-light btn-sm fw-semibold">Lihat Jadwal Pengajian</a>
        </div>
    @endif
</section>

<!-- ================= RINGKASAN DATA ================= -->
<div class="kurma-summary-strip mb-4">
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Total Anggota</div>
        <div class="fs-5 fw-bold text-dark">{{ number_format($totalAnggota, 0, ',', '.') }}</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Kajian Bulan Ini</div>
        <div class="fs-5 fw-bold text-dark">{{ number_format($kajianBulanIni, 0, ',', '.') }}</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">Kehadiran Saya</div>
        <div class="fs-5 fw-bold text-dark">{{ $kehadiranPersen === null ? '—' : $kehadiranPersen . '%' }}</div>
    </div>
    <div class="kurma-summary-item">
        <div class="kurma-subtitle">{{ $user ? 'Pesanan Rombel' : 'Porsi Dipesan' }}</div>
        <div class="fs-5 fw-bold text-dark">{{ number_format($pesananMakanan, 0, ',', '.') }}</div>
    </div>
</div>

<!-- ================= TABEL JADWAL PENGAJIAN ================= -->
<section class="kurma-card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="kurma-section-title">Jadwal Pengajian</h2>
        <a href="{{ route('jadwal.index') }}" class="small fw-semibold text-decoration-none">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="table-home-jadwal">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Tema Kajian</th>
                    <th>Ustadz</th>
                    <th>Tempat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                    @php
                        $waktuJadwalSelesai = \Carbon\Carbon::parse($jadwal->tanggal . ' ' . $jadwal->waktu_selesai);
                        $jadwalSudahSelesai = $jadwal->status === 'selesai' || $waktuJadwalSelesai->lt(now());
                    @endphp
                    <tr>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}</td>
                        <td class="text-muted text-nowrap">{{ date('H:i', strtotime($jadwal->waktu_mulai)) }}–{{ date('H:i', strtotime($jadwal->waktu_selesai)) }}</td>
                        <td class="fw-semibold text-dark">{{ $jadwal->tema }}</td>
                        <td class="text-muted">{{ $jadwal->ustadz->nama ?? '-' }}</td>
                        <td class="text-muted">{{ $jadwal->tempat }}</td>
                        <td>
                            @if($jadwalSudahSelesai)
                                <span class="kurma-badge">Selesai</span>
                            @else
                                <span class="kurma-badge kurma-badge-success">Akan Datang</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<!-- ================= DOKUMENTASI HALAQAH ================= -->
<section class="kurma-card p-3 mb-4" aria-labelledby="halaqah-gallery-heading">
    <h2 id="halaqah-gallery-heading" class="kurma-section-title mb-3">Dokumentasi Halaqah Wikrama</h2>
    @if($dokumentasiHalaqah->isNotEmpty())
        <div class="row g-3">
            @foreach($dokumentasiHalaqah as $dokumentasi)
                <div class="col-12 col-sm-6 col-lg-3">
                    <article class="border rounded-1 overflow-hidden bg-white h-100">
                        <img src="{{ url('/storage/' . $dokumentasi->foto_path) }}" alt="{{ $dokumentasi->judul }}" class="w-100 object-fit-cover" style="height: 160px;" loading="lazy">
                        <div class="p-2 small fw-semibold text-dark">{{ $dokumentasi->judul }}</div>
                    </article>
                </div>
            @endforeach
        </div>
    @else
        <p class="kurma-subtitle mb-0">Dokumentasi Halaqah akan tampil di sini setelah ditambahkan oleh admin.</p>
    @endif
</section>
@endsection

@push('scripts')
<script>
(() => {
    const zone = 'Asia/Jakarta';
    const clock = document.getElementById('liveClock');
    const dateLabel = document.getElementById('liveDate');
    const statusLabel = document.getElementById('currentPrayer');
    const prayerNames = [
        {key: 'Fajr', name: 'Subuh'},
        {key: 'Dhuhr', name: 'Dzuhur'},
        {key: 'Asr', name: 'Ashar'},
        {key: 'Maghrib', name: 'Maghrib'},
        {key: 'Isha', name: 'Isya'},
    ];
    let prayerData = null;
    let loadedDate = '';

    const dateParts = (date) => Object.fromEntries(
        new Intl.DateTimeFormat('en-GB', {timeZone: zone, day: '2-digit', month: '2-digit', year: 'numeric'})
            .formatToParts(date).filter(part => part.type !== 'literal').map(part => [part.type, part.value])
    );
    const minutes = (value) => {
        const match = String(value || '').match(/(\d{1,2}):(\d{2})/);
        return match ? Number(match[1]) * 60 + Number(match[2]) : null;
    };

    async function loadPrayerTimes(parts, dateKey) {
        loadedDate = dateKey;
        statusLabel.textContent = 'Memuat jadwal salat...';
        const dateForApi = `${parts.day}-${parts.month}-${parts.year}`;
        const url = `https://api.aladhan.com/v1/timingsByCity/${dateForApi}?city=Bogor&country=Indonesia&method=20&school=0`;
        try {
            const response = await fetch(url, {headers: {'Accept': 'application/json'}});
            if (!response.ok) throw new Error('Jadwal tidak tersedia');
            const payload = await response.json();
            if (payload.code !== 200 || !payload.data?.timings) throw new Error('Jadwal tidak tersedia');
            prayerData = payload.data.timings;
            prayerNames.forEach(prayer => {
                const tile = document.querySelector(`[data-prayer="${prayer.name}"] [data-time]`);
                if (tile) tile.textContent = String(prayerData[prayer.key] || '--:--').match(/\d{1,2}:\d{2}/)?.[0] || '--:--';
            });
            try { localStorage.setItem(`kurma-prayer-bogor-${dateKey}`, JSON.stringify(prayerData)); } catch (_) {}
        } catch (_) {
            try {
                const cached = JSON.parse(localStorage.getItem(`kurma-prayer-bogor-${dateKey}`) || 'null');
                prayerData = cached;
                prayerNames.forEach(prayer => {
                    const tile = document.querySelector(`[data-prayer="${prayer.name}"] [data-time]`);
                    if (tile && cached?.[prayer.key]) tile.textContent = String(cached[prayer.key]).match(/\d{1,2}:\d{2}/)?.[0] || '--:--';
                });
            } catch (_) { prayerData = null; }
            if (!prayerData) statusLabel.textContent = 'Jadwal salat belum dapat dimuat.';
        }
    }

    function updatePrayerStatus(now) {
        if (!prayerData) return;
        const currentParts = new Intl.DateTimeFormat('en-GB', {timeZone: zone, hour: '2-digit', minute: '2-digit', hourCycle: 'h23'}).formatToParts(now);
        const hour = Number(currentParts.find(part => part.type === 'hour')?.value || 0);
        const minute = Number(currentParts.find(part => part.type === 'minute')?.value || 0);
        const nowMinutes = hour * 60 + minute;
        const getTime = key => minutes(prayerData[key]);
        const fajr = getTime('Fajr'), sunrise = getTime('Sunrise'), dhuhr = getTime('Dhuhr');
        const asr = getTime('Asr'), maghrib = getTime('Maghrib'), isha = getTime('Isha');
        let current = null;
        let next = 'Subuh';

        if (fajr !== null && sunrise !== null && nowMinutes >= fajr && nowMinutes < sunrise) current = 'Subuh';
        else if (sunrise !== null && dhuhr !== null && nowMinutes >= sunrise && nowMinutes < dhuhr) next = 'Dzuhur';
        else if (dhuhr !== null && asr !== null && nowMinutes >= dhuhr && nowMinutes < asr) current = 'Dzuhur';
        else if (asr !== null && maghrib !== null && nowMinutes >= asr && nowMinutes < maghrib) current = 'Ashar';
        else if (maghrib !== null && isha !== null && nowMinutes >= maghrib && nowMinutes < isha) current = 'Maghrib';
        else if (isha !== null && nowMinutes >= isha) current = 'Isya';
        else if (fajr !== null && nowMinutes < fajr) next = 'Subuh';

        document.querySelectorAll('[data-prayer]').forEach(tile => {
            tile.classList.toggle('is-current', tile.dataset.prayer === (current || next));
        });
        statusLabel.textContent = current ? `Waktu ${current} sedang berlangsung` : `Berikutnya: ${next}`;
    }

    function tick() {
        const now = new Date();
        clock.textContent = new Intl.DateTimeFormat('id-ID', {timeZone: zone, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'}).format(now);
        dateLabel.textContent = new Intl.DateTimeFormat('id-ID', {timeZone: zone, weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'}).format(now);
        const parts = dateParts(now);
        const dateKey = `${parts.year}-${parts.month}-${parts.day}`;
        if (loadedDate !== dateKey) loadPrayerTimes(parts, dateKey);
        updatePrayerStatus(now);
    }

    tick();
    setInterval(tick, 1000);

    if ($.fn.DataTable) {
        $('#table-home-jadwal').DataTable({
            paging: false,
            info: false,
            language: {
                search: 'Cari jadwal:',
                zeroRecords: 'Jadwal tidak ditemukan.',
                emptyTable: 'Belum ada data jadwal pengajian.'
            }
        });
    }
})();
</script>
@endpush
