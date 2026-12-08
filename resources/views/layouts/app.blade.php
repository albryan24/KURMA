<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'KURMA - Pengajian Malam SMK Wikrama Bogor' }}</title>

    {{-- CDN Bootstrap 5.3 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />

    {{-- CDN jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- CDN DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />

    {{-- Google Fonts: IBM Plex Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Lucide Icons & SheetJS CDN --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    {{-- KURMA Centralized Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/kurma.css') }}" />


    @stack('styles')
</head>

<body>
    @if(request()->routeIs('login', 'register'))
        {{-- ================= TAMPILAN KHUSUS LOGIN & REGISTER (SPLIT SCREEN FIGMA) ================= --}}
        @yield('content')
    @else
    {{-- ================= TAMPILAN DASHBOARD KURMA LENGKAP (SAMA UNTUK ADMIN, SANTRI, MAUPUN TAMU AWAL) ================= --}}
    <div class="d-flex w-100">
        {{-- ================= SIDEBAR FIGMA ================= --}}
        <aside id="kurmaSidebar" class="sidebar-kurma d-none d-lg-flex">
            <!-- Brand KURMA SMK Wikrama -->
            <div class="sidebar-brand-box">
                <div class="brand-logo-dome">
                    <img src="{{ asset('images/logo-kurma.png') }}" alt="KURMA SMK Wikrama Bogor" style="height: 38px; width: auto; object-fit: contain;">
                </div>
                <div>
                    <div class="brand-title">KURMA</div>
                    <div class="brand-subtitle">SMK Wikrama Bogor</div>
                </div>
            </div>

            <!-- Menu Sidebar -->
            <ul class="sidebar-nav">
                @if(Auth::check() && Auth::user()->role === 'admin')
                    {{-- MENU ADMINISTRATOR SESUAI STANDAR INSTITUSIONAL --}}
                    <div class="sidebar-section-label">Menu Utama</div>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i data-lucide="layout-dashboard"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.jadwals.*') ? 'active' : '' }}" href="{{ route('admin.jadwals.index') }}">
                            <i data-lucide="calendar"></i>
                            <span>Jadwal Pengajian</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.ustadzs.*') ? 'active' : '' }}" href="{{ route('admin.ustadzs.index') }}">
                            <i data-lucide="user-check"></i>
                            <span>Data Ustadz</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.pesanan-makans.*') ? 'active' : '' }}" href="{{ route('admin.pesanan-makans.index') }}">
                            <i data-lucide="utensils"></i>
                            <span>Pemesanan Makan</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.notulensis.*') ? 'active' : '' }}" href="{{ route('admin.notulensis.index') }}">
                            <i data-lucide="book-open"></i>
                            <span>Materi Pengajian</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.dokumentasi-halaqah.*') ? 'active' : '' }}" href="{{ route('admin.dokumentasi-halaqah.index') }}">
                            <i data-lucide="images"></i>
                            <span>Dokumentasi Halaqah</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.pengumumans.*') ? 'active' : '' }}" href="{{ route('admin.pengumumans.index') }}">
                            <i data-lucide="bell"></i>
                            <span>Pengumuman</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.pertanyaans.*') ? 'active' : '' }}" href="{{ route('admin.pertanyaans.index') }}">
                            <i data-lucide="message-circle"></i>
                            <span>Tanya Ustadz</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.absensis.*') ? 'active' : '' }}" href="{{ route('admin.absensis.index') }}">
                            <i data-lucide="camera"></i>
                            <span>Absensi</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i data-lucide="users"></i>
                            <span>Manajemen Data Siswa</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
                            <i data-lucide="file-text"></i>
                            <span>Laporan</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                            <i data-lucide="settings"></i>
                            <span>Pengaturan</span>
                        </a>
                    </li>
                @else
                    {{-- MENU SANTRI & PENGUNJUNG SESUAI FIGMA EXACT --}}
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i data-lucide="home"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">
                            <i data-lucide="calendar"></i>
                            <span>Jadwal Pengajian</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('pesanan-makan.*') ? 'active' : '' }}" href="{{ route('pesanan-makan.index') }}">
                            <i data-lucide="utensils"></i>
                            <span>Pemesanan Makanan</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('notulensi.*') ? 'active' : '' }}" href="{{ route('notulensi.index') }}">
                            <i data-lucide="book-open"></i>
                            <span>Notulensi Kajian</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('tanya-ustadz.*') ? 'active' : '' }}" href="{{ route('tanya-ustadz.index') }}">
                            <i data-lucide="message-circle"></i>
                            <span>Tanya Ustadz</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a class="sidebar-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                            <i data-lucide="user"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                @endif
            </ul>

            <!-- Footer Sidebar -->
            <div class="sidebar-footer">
                @if(Auth::check())
                    <a href="#modalLogout" data-bs-toggle="modal" class="sidebar-logout-btn">
                        <i data-lucide="log-out"></i>
                        <span>Keluar</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="sidebar-logout-btn">
                        <i data-lucide="log-in"></i>
                        <span>Masuk</span>
                    </a>
                @endif
            </div>
        </aside>
        <button class="sidebar-mobile-backdrop border-0 p-0" type="button" aria-label="Tutup menu"></button>

        {{-- ================= AREA KANAN: TOPBAR & KONTEN ================= --}}
        <div class="flex-grow-1 d-flex flex-column min-w-0" style="min-height: 100vh;">
            <!-- Topbar Putih Bersih Modern Institutional Dashboard -->
            <header class="topbar-kurma d-flex align-items-center justify-content-between sticky-top">
                <div class="d-flex align-items-center gap-3">
                    <button class="sidebar-toggle-btn" type="button" id="sidebarToggle" aria-controls="kurmaSidebar" aria-expanded="false" aria-label="Buka menu">
                        <i data-lucide="panel-left" style="width: 17px; height: 17px;"></i>
                    </button>
                    <div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-0" style="font-size: 0.72rem;">
                                <li class="breadcrumb-item"><a href="{{ (Auth::check() && Auth::user()->role === 'admin') ? route('admin.dashboard') : route('home') }}" class="text-muted text-decoration-none">Dashboard</a></li>
                                @yield('breadcrumb')
                            </ol>
                        </nav>
                        <h6 class="fw-bold mb-0 text-dark d-none d-sm-block" style="font-size: 0.92rem; letter-spacing: -0.02em;">@yield('page-title', 'KURMA')</h6>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <!-- Notifications: latest announcements -->
                    @php
                        $notifikasiTerbaru = \App\Models\Pengumuman::orderBy('tanggal', 'desc')->orderBy('id', 'desc')->limit(5)->get();
                    @endphp
                    <div>
                        <a id="notificationOpen" class="sidebar-toggle-btn position-relative text-decoration-none" href="{{ route('pengumuman.index') }}" aria-label="Buka notifikasi" aria-haspopup="dialog" aria-controls="notificationModal">
                            <i data-lucide="bell" style="width:17px;height:17px;"></i>
                            @if($notifikasiTerbaru->isNotEmpty())
                                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"><span class="visually-hidden">Ada notifikasi</span></span>
                            @endif
                        </a>
                    </div>

                    @if(Auth::check())
                        <!-- Profil langsung terbuka saat avatar/nama diklik -->
                        <a href="{{ route('profile.index') }}" aria-label="Buka Profil Saya" class="topbar-profile-shortcut d-flex align-items-center gap-2 text-decoration-none text-dark">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white overflow-hidden" style="width: 34px; height: 34px; background-color: {{ Auth::user()->avatar_color }}; flex-shrink: 0;">
                                    @if(Auth::user()->avatar_url)
                                        <img src="{{ Auth::user()->avatar_url }}" class="w-100 h-100 object-fit-cover" alt="{{ Auth::user()->name }}">
                                    @else
                                        <span style="font-size: 0.78rem;">{{ Auth::user()->initials }}</span>
                                    @endif
                                </div>
                                <div class="d-none d-sm-block text-start">
                                    <div class="fw-semibold text-dark" style="font-size: 0.82rem; line-height: 1.15;">{{ Auth::user()->name }}</div>
                                    <small class="text-muted d-block" style="font-size: 0.71rem;">
                                        {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Santri ' . (Auth::user()->rombel->nama ?? '') }}
                                    </small>
                                </div>
                        </a>
                    @else
                        <!-- Tombol Masuk / Login untuk Tamu Awal -->
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('login') }}" class="btn btn-sm btn-kurma-primary">
                                <span>Masuk</span>
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-sm btn-inst-outline d-none d-sm-inline-flex">
                                <span>Daftar</span>
                            </a>
                        </div>
                    @endif
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="kurma-main">
                <div class="kurma-container">
                    {{-- Alert Notifikasi Session --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <div id="notificationModal" class="notification-overlay" aria-hidden="true">
        <section class="notification-panel" role="dialog" aria-modal="true" aria-labelledby="notificationModalTitle">
            <header class="notification-panel-header">
                <button id="notificationBack" type="button" aria-label="Kembali ke daftar notifikasi" hidden><i data-lucide="arrow-left" style="width:16px;height:16px;"></i></button>
                <h2 id="notificationModalTitle">Notifikasi</h2>
                <button id="notificationClose" type="button" aria-label="Tutup notifikasi"><i data-lucide="x" style="width:16px;height:16px;"></i></button>
            </header>
            <div class="notification-panel-body">
                <div id="notificationList">
                    @foreach($notifikasiTerbaru as $notifikasi)
                        @if(strtolower($notifikasi->judul) === 'tata tertib pengajian malam wikrama')
                            @continue
                        @endif
                        <a class="notification-item" href="{{ route('pengumuman.index') }}">
                            <p class="fw-semibold text-dark mb-1">{{ $notifikasi->judul }}</p>
                            <p class="kurma-subtitle mb-0">{{ \Illuminate\Support\Str::limit($notifikasi->isi, 130) }}</p>
                        </a>
                    @endforeach
                    <a class="notification-item" href="{{ route('tata-tertib.index') }}" data-open-tata-tertib>
                        <p class="fw-semibold text-dark mb-1">Tata Tertib Pengajian Malam Wikrama</p>
                        <p class="kurma-subtitle mb-0">Buka ketentuan peserta dan susunan acara pengajian malam.</p>
                    </a>
                </div>
                <div id="notificationTataDetail" hidden>
                    @include('tata-tertib._content')
                </div>
            </div>
            <footer id="notificationFooter" class="notification-panel-footer">
                <a href="{{ route('pengumuman.index') }}" class="small fw-semibold text-decoration-none">Lihat semua pengumuman</a>
            </footer>
        </section>
    </div>
    @endif

    @if(Auth::check())
    {{-- ================= MODAL KONFIRMASI KELUAR ================= --}}
    <div class="modal fade" id="modalLogout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content p-3">
                <div class="modal-body text-center">
                    <h5 class="fw-bold text-dark mb-2">Yakin ingin keluar?</h5>
                    <p class="text-muted small mb-4">
                        Sesi Anda akan diakhiri. Pastikan semua kegiatan dan data pengajian telah tersimpan.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-inst-outline" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-kurma-primary">
                                Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- CDN Bootstrap 5.3 Bundle JS (Modal, Tooltips, Dropdown) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- CDN DataTables JS --}}
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (window.lucide) {
                lucide.createIcons();
            }

            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarBackdrop = document.querySelector('.sidebar-mobile-backdrop');
            const closeSidebar = () => {
                document.body.classList.remove('sidebar-open');
                sidebarToggle?.setAttribute('aria-expanded', 'false');
                sidebarToggle?.setAttribute('aria-label', 'Buka menu');
            };

            sidebarToggle?.addEventListener('click', function () {
                if (window.innerWidth >= 992) {
                    const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                    sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
                    sidebarToggle.setAttribute('aria-label', isCollapsed ? 'Tampilkan menu' : 'Sembunyikan menu');
                } else {
                    const isOpen = document.body.classList.toggle('sidebar-open');
                    sidebarToggle.setAttribute('aria-expanded', String(isOpen));
                    sidebarToggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
                }
            });
            sidebarBackdrop?.addEventListener('click', closeSidebar);
            document.querySelectorAll('.sidebar-kurma .sidebar-nav-link').forEach((link) => {
                link.addEventListener('click', closeSidebar);
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeSidebar();
            });

            const notificationOpen = document.getElementById('notificationOpen');
            const notificationModal = document.getElementById('notificationModal');
            const notificationClose = document.getElementById('notificationClose');
            const notificationBack = document.getElementById('notificationBack');
            const notificationList = document.getElementById('notificationList');
            const notificationTataDetail = document.getElementById('notificationTataDetail');
            const notificationTitle = document.getElementById('notificationModalTitle');
            const notificationFooter = document.getElementById('notificationFooter');

            if (notificationOpen && notificationModal) {
                const showNotifications = (showTataDetail = false) => {
                    notificationList.hidden = showTataDetail;
                    notificationTataDetail.hidden = !showTataDetail;
                    notificationBack.hidden = !showTataDetail;
                    notificationFooter.hidden = showTataDetail;
                    notificationTitle.textContent = showTataDetail ? 'Tata Tertib & Susunan Acara' : 'Notifikasi';
                    notificationModal.classList.add('is-open');
                    notificationModal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                    (showTataDetail ? notificationBack : notificationClose).focus();
                };

                const closeNotifications = () => {
                    notificationModal.classList.remove('is-open');
                    notificationModal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                    notificationOpen.focus();
                };

                notificationOpen.addEventListener('click', function (event) {
                    event.preventDefault();
                    showNotifications(false);
                });
                notificationClose.addEventListener('click', closeNotifications);
                notificationBack.addEventListener('click', () => showNotifications(false));
                notificationModal.addEventListener('click', function (event) {
                    if (event.target === notificationModal) closeNotifications();
                });
                document.addEventListener('click', function (event) {
                    const tataLink = event.target.closest('[data-open-tata-tertib]');
                    if (!tataLink) return;
                    event.preventDefault();
                    showNotifications(true);
                });
                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && notificationModal.classList.contains('is-open')) closeNotifications();
                });
            }

        });
        $(document).ajaxComplete(function() {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
