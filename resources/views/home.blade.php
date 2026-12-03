@extends('layouts.app')

@section('page-title', 'Beranda')

@section('content')
<style>
    .home-kpi-card {
        background: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 12px;
        padding: 1.05rem 1.15rem;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        display: flex;
        align-items: center;
        gap: 14px;
        height: 100%;
    }
    .home-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #eef4f0;
        color: #0f442c;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.05rem;
    }
    .home-kpi-icon.is-gold {
        background: #fdf6e7;
        color: #9a6708;
    }
    .home-kpi-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 2px;
    }
    .home-kpi-value {
        font-size: 1.45rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.15;
        font-variant-numeric: tabular-nums;
    }
    .home-kpi-sub {
        font-size: 0.72rem;
        color: #9ca3af;
        margin-top: 2px;
    }

    .prayer-widget {
        background: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 12px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .prayer-clock-panel {
        height: 100%;
        padding: 4px 16px 4px 2px;
        border-right: 1px solid #eef1ef;
    }
    .prayer-clock-label {
        color: #4b5563;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.05em;
    }
    .prayer-clock {
        color: #0f442c;
        font-size: 1.9rem;
        line-height: 1.1;
        font-weight: 700;
        letter-spacing: -0.03em;
        font-variant-numeric: tabular-nums;
    }
    .clock-live-dot {
        width: 7px;
        height: 7px;
        background: #16a34a;
        border-radius: 50%;
    }
    .prayer-time-item {
        min-height: 70px;
        background: #f8faf9;
        border: 1px solid #e5e9e7;
        border-radius: 9px;
        padding: 10px 8px;
        text-align: center;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .prayer-time-item.is-current {
        background: #0f442c;
        border-color: #0f442c;
    }
    .prayer-time-item .prayer-name {
        color: #6b7280;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 600;
        margin-bottom: 3px;
    }
    .prayer-time-item .prayer-time {
        color: #111827;
        font-size: 1.05rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
    .prayer-time-item.is-current .prayer-name,
    .prayer-time-item.is-current .prayer-time {
        color: #ffffff;
    }
    .prayer-time-item.is-current .prayer-name::before {
        content: '● ';
        color: #e4b44a;
    }

    .agenda-dashboard {
        position: relative;
        height: 100%;
        background: linear-gradient(135deg, #0d3a25 0%, #124d32 100%);
        color: #ffffff;
        border-radius: 12px;
        padding: 22px 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .agenda-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #f3e8c8;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .agenda-title {
        font-size: clamp(1.2rem, 1.7vw, 1.5rem);
        line-height: 1.3;
        font-weight: 700;
        color: #ffffff;
        margin: 10px 0 10px;
        letter-spacing: -0.02em;
    }
    .agenda-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 16px;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.8rem;
        margin-bottom: 16px;
    }
    .agenda-meta i {
        color: #e4b44a;
        margin-right: 6px;
    }
    .agenda-location-link {
        color: inherit;
        text-decoration: none;
    }
    .agenda-location-link:hover {
        color: #ffffff;
        text-decoration: underline;
    }
    .agenda-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }
    .agenda-info-cell {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 9px;
        padding: 10px 12px;
    }
    .agenda-info-cell small {
        display: block;
        color: rgba(255, 255, 255, 0.65);
        font-size: 0.68rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 3px;
    }
    .agenda-info-cell strong {
        display: block;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.35;
    }
    .agenda-detail-button {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 8px;
        color: #0f442c;
        background: #ffffff;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .agenda-detail-button:hover {
        color: #0a311f;
        background: #f3f6f4;
    }
    .agenda-detail-button.is-ghost {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .agenda-detail-button.is-ghost:hover {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }

    .announcement-row {
        display: flex;
        gap: 11px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f3;
    }
    .announcement-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }
    .announcement-icon {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: none;
        border-radius: 8px;
        background: #eef4f0;
        color: #0f442c;
        font-size: 0.75rem;
    }
    .halaqah-gallery {
        background: #ffffff;
        border: 1px solid #e5e9e7;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .halaqah-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 14px;
    }
    .halaqah-gallery-card {
        position: relative;
        display: block;
        min-height: 170px;
        overflow: hidden;
        border-radius: 10px;
        background: #eef2ef;
    }
    .halaqah-gallery-card img {
        display: block;
        width: 100%;
        height: 190px;
        object-fit: cover;
        transition: transform 0.25s ease;
    }
    .halaqah-gallery-card:hover img {
        transform: scale(1.03);
    }
    .halaqah-gallery-title {
        position: absolute;
        inset: auto 0 0;
        padding: 28px 13px 12px;
        color: #ffffff;
        font-size: 0.84rem;
        line-height: 1.35;
        font-weight: 600;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.78));
    }

    @media (max-width: 991.98px) {
        .prayer-clock-panel {
            border-right: 0;
            border-bottom: 1px solid #eef1ef;
            padding: 0 0 12px;
        }
    }
    @media (max-width: 767.98px) {
        .agenda-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- ================= HEADER SAPAAN ================= -->
<div class="page-header-block">
    <div>
        <h2 class="page-header-title" style="font-size: 1.45rem;">
            Assalamu’alaikum, {{ $user ? $user->name : 'Sahabat Santri' }}@if($user && $user->rombel) <span class="fs-6 fw-normal text-muted">({{ $user->rombel->nama }})</span>@endif
        </h2>
        <p class="page-header-subtitle">
            @if($user)
                Pantau agenda pengajian malam, jadwal halaqah, dan pemesanan konsumsi kajian secara berkala.
            @else
                Sistem Informasi Pengajian Malam (KURMA) SMK Wikrama Bogor.
            @endif
        </p>
    </div>
    @guest
    <div>
        <a href="{{ route('login') }}" class="btn btn-kurma-primary d-inline-flex align-items-center gap-2">
            <i class="fa-solid fa-arrow-right-to-bracket"></i>
            <span>Masuk untuk Isi Makan</span>
        </a>
    </div>
    @endguest
</div>

<!-- ================= 4 KARTU RINGKASAN ================= -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="home-kpi-card">
            <div class="home-kpi-icon"><i class="fa-solid fa-users"></i></div>
            <div>
                <div class="home-kpi-label">Total Anggota</div>
                <div class="home-kpi-value">{{ number_format($totalAnggota, 0, ',', '.') }}</div>
                <div class="home-kpi-sub">Anggota terdaftar</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="home-kpi-card">
            <div class="home-kpi-icon"><i class="fa-regular fa-calendar-check"></i></div>
            <div>
                <div class="home-kpi-label">Kajian Bulan Ini</div>
                <div class="home-kpi-value">{{ number_format($kajianBulanIni, 0, ',', '.') }}</div>
                <div class="home-kpi-sub">Agenda pengajian</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="home-kpi-card">
            <div class="home-kpi-icon"><i class="fa-solid fa-clipboard-check"></i></div>
            <div>
                <div class="home-kpi-label">Kehadiran Saya</div>
                <div class="home-kpi-value">{{ $kehadiranPersen === null ? '—' : $kehadiranPersen . '%' }}</div>
                <div class="home-kpi-sub">{{ $kehadiranPersen === null ? 'Belum ada catatan hadir' : 'Dari sesi yang tercatat' }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="home-kpi-card">
            <div class="home-kpi-icon is-gold"><i class="fa-solid fa-utensils"></i></div>
            <div>
                <div class="home-kpi-label">{{ $user ? 'Pesanan Rombel' : 'Porsi Dipesan' }}</div>
                <div class="home-kpi-value">{{ number_format($pesananMakanan, 0, ',', '.') }}</div>
                <div class="home-kpi-sub">{{ $user ? 'Porsi pada pesanan terbaru' : 'Total porsi tersimpan' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- ================= JADWAL SHOLAT ================= -->
<section class="prayer-widget p-3 mb-4" aria-label="Jam dan waktu salat Bogor">
    <div class="row g-3 align-items-center">
        <div class="col-lg-3">
            <div class="prayer-clock-panel">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="clock-live-dot"></span>
                    <div class="prayer-clock-label text-uppercase">Waktu Sholat Wikrama</div>
                </div>
                <div class="prayer-clock" id="liveClock">--:--:--</div>
                <div class="small text-muted mt-1" id="liveDate">Memuat tanggal…</div>
                <div class="text-muted mt-1" style="font-size: 0.72rem;">Masjid Al-Ikram · Kemenag RI</div>
            </div>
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
            <div class="small fw-semibold mt-2" style="color:#4b5563;" id="currentPrayer">Memuat waktu salat…</div>
        </div>
    </div>
</section>

<!-- ================= AGENDA TERDEKAT & PENGUMUMAN ================= -->
<div class="row g-3 mb-4 align-items-stretch">
    <div class="col-lg-8">
        <section class="agenda-dashboard">
            @if($kajianTerdekat)
                @php
                    $pendampingRingkas = $kajianTerdekat->pendamping ?? [];
                @endphp
                <div>
                    <span class="agenda-badge">
                        <i class="fa-solid fa-star" style="color: #e4b44a;"></i> Jadwal Pengajian Terdekat
                    </span>
                    <h2 class="agenda-title">{{ $kajianTerdekat->tema }}</h2>
                    <div class="agenda-meta">
                        <span><i class="fa-regular fa-calendar"></i>{{ \Carbon\Carbon::parse($kajianTerdekat->tanggal)->translatedFormat('l, d M Y') }}</span>
                        <span><i class="fa-regular fa-clock"></i>{{ date('H:i', strtotime($kajianTerdekat->waktu_mulai)) }}–{{ date('H:i', strtotime($kajianTerdekat->waktu_selesai)) }} WIB</span>
                        <a class="agenda-location-link" href="https://www.google.com/maps/place/SMK+Wikrama+Bogor/@-6.645077,106.8438772,60m/data=!3m1!1e3!4m14!1m7!3m6!1s0x2e69c537565a192d:0x35b997124fa8f97!2sMasjid+Al+Ikrom!8m2!3d-6.5732724!4d106.7920677!16s%2Fg%2F11gmwyjmfc!3m5!1s0x2e69c89505b4c37d:0x307fc4a38e65fa2b!8m2!3d-6.645192!4d106.843879!16s%2Fg%2F11btr27kyl?hl=id&entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-location-dot"></i>{{ $kajianTerdekat->tempat }}</a>
                    </div>
                </div>

                <div>
                    <div class="agenda-info-grid">
                        <div class="agenda-info-cell">
                            <small>Peserta</small>
                            <strong>{{ $kajianTerdekat->peserta ?: 'Peserta Kajian' }}</strong>
                        </div>
                        <div class="agenda-info-cell">
                            <small>Pemateri</small>
                            <strong>{{ $kajianTerdekat->ustadz->nama ?? '-' }}</strong>
                        </div>
                        <div class="agenda-info-cell">
                            <small>Pendamping</small>
                            <strong>{{ count($pendampingRingkas) ? implode(', ', $pendampingRingkas) : ($kajianTerdekat->penanggung_jawab ?: 'Belum ditentukan') }}</strong>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('jadwal.index') }}" class="agenda-detail-button">Lihat Detail &amp; Ruangan <i class="fa-solid fa-arrow-right"></i></a>
                        <a href="https://www.google.com/maps/place/SMK+Wikrama+Bogor/@-6.645077,106.8438772,60m/data=!3m1!1e3!4m14!1m7!3m6!1s0x2e69c537565a192d:0x35b997124fa8f97!2sMasjid+Al+Ikrom!8m2!3d-6.5732724!4d106.7920677!16s%2Fg%2F11gmwyjmfc!3m5!1s0x2e69c89505b4c37d:0x307fc4a38e65fa2b!8m2!3d-6.645192!4d106.843879!16s%2Fg%2F11btr27kyl?hl=id&entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="agenda-detail-button is-ghost"><i class="fa-solid fa-location-dot"></i> Lihat Lokasi</a>
                    </div>
                </div>
            @else
                <div class="text-center py-4 my-auto">
                    <span class="agenda-badge mb-2">Agenda Pengajian Wikrama</span>
                    <h2 class="h4 fw-bold text-white mb-3">Belum ada jadwal pengajian terdekat.</h2>
                    <a href="{{ route('jadwal.index') }}" class="agenda-detail-button">Lihat Jadwal Pengajian</a>
                </div>
            @endif
        </section>
    </div>

    <div class="col-lg-4">
        <section class="card h-100">
            <div class="d-flex justify-content-between align-items-center px-3 pt-3 pb-2 border-bottom">
                <h3 class="h6 fw-bold mb-0 text-dark">Pengumuman Terbaru</h3>
                <a href="{{ route('pengumuman.index') }}" class="small text-decoration-none fw-semibold" style="color: var(--kurma-primary);">Semua <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            <div class="px-3 py-2 flex-grow-1">
                @forelse($pengumumans as $pengumuman)
                    <article class="announcement-row">
                        <span class="announcement-icon"><i class="fa-regular fa-bell"></i></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <span class="fw-semibold text-dark" style="font-size:.78rem;">{{ $pengumuman->judul }}</span>
                                <time class="text-muted flex-shrink-0" style="font-size:.68rem;">{{ \Carbon\Carbon::parse($pengumuman->tanggal)->translatedFormat('d M') }}</time>
                            </div>
                            <p class="text-muted mb-0 mt-1" style="font-size:.73rem;line-height:1.45;">{{ \Illuminate\Support\Str::limit($pengumuman->isi, 75) }}</p>
                        </div>
                    </article>
                @empty
                    <div class="small text-muted py-4 text-center">Belum ada pengumuman terbaru.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>

<!-- ================= TABEL JADWAL PENGAJIAN ================= -->
<section class="card mb-4">
    <div class="d-flex justify-content-between align-items-center px-3 px-lg-4 py-3 border-bottom">
        <h2 class="h6 fw-bold mb-0 text-dark">Jadwal Pengajian</h2>
        <a href="{{ route('jadwal.index') }}" class="small text-decoration-none fw-semibold" style="color: var(--kurma-primary);">Lihat Semua <i class="fa-solid fa-arrow-right ms-1"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3 ps-lg-4">Tanggal</th>
                    <th>Waktu</th>
                    <th>Tema Kajian</th>
                    <th>Ustadz</th>
                    <th>Tempat</th>
                    <th class="pe-3 pe-lg-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                    @php
                        $waktuJadwalSelesai = \Carbon\Carbon::parse($jadwal->tanggal . ' ' . $jadwal->waktu_selesai);
                        $jadwalSudahSelesai = $jadwal->status === 'selesai' || $waktuJadwalSelesai->lt(now());
                    @endphp
                    <tr>
                        <td class="ps-3 ps-lg-4 text-nowrap">{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}</td>
                        <td class="text-muted text-nowrap" style="font-variant-numeric: tabular-nums;">{{ date('H:i', strtotime($jadwal->waktu_mulai)) }}–{{ date('H:i', strtotime($jadwal->waktu_selesai)) }}</td>
                        <td class="fw-semibold text-dark">{{ $jadwal->tema }}</td>
                        <td class="text-secondary">{{ $jadwal->ustadz->nama ?? '-' }}</td>
                        <td class="text-secondary">{{ $jadwal->tempat }}</td>
                        <td class="pe-3 pe-lg-4">
                            @if($jadwalSudahSelesai)
                                <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 fw-medium">Selesai</span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 fw-semibold">Akan Datang</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="small text-muted text-center py-4">Belum ada jadwal pengajian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="halaqah-gallery mb-4" aria-labelledby="halaqah-gallery-heading">
    <h2 id="halaqah-gallery-heading" class="h6 fw-bold text-dark mb-3">Dokumentasi &amp; Potret Halaqah Wikrama</h2>
    @if($dokumentasiHalaqah->isNotEmpty())
        <div class="halaqah-gallery-grid">
            @foreach($dokumentasiHalaqah as $dokumentasi)
                <article class="halaqah-gallery-card">
                    <img src="{{ url('/storage/' . $dokumentasi->foto_path) }}" alt="{{ $dokumentasi->judul }}" loading="lazy">
                    <div class="halaqah-gallery-title">{{ $dokumentasi->judul }}</div>
                </article>
            @endforeach
        </div>
    @else
        <p class="text-muted small mb-0">Dokumentasi Halaqah akan tampil di sini setelah ditambahkan oleh admin.</p>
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
        statusLabel.textContent = 'Memuat jadwal salat…';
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
})();
</script>
@endpush
