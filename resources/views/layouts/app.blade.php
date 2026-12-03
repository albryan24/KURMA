<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'KURMA - Pengajian Malam SMK Wikrama Bogor' }}</title>

    {{-- CDN Bootstrap 5.3 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />

    {{-- CDN Font Awesome 6 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    {{-- CDN jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- CDN DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Lucide Icons & SheetJS CDN --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <style>
        :root {
            --kurma-sidebar-bg: #0c2f1f;
            --kurma-sidebar-hover: rgba(255, 255, 255, 0.08);
            --kurma-sidebar-active: rgba(255, 255, 255, 0.13);
            --kurma-primary: #0f442c;
            --kurma-primary-hover: #0a311f;
            --kurma-primary-tint: #eef4f0;
            --kurma-accent-gold: #c8962e;
            --kurma-light-bg: #f6f8f7;
            --kurma-surface: #ffffff;
            --kurma-card-border: #e5e9e7;
            --kurma-text: #111827;
            --kurma-text-muted: #6b7280;

            /* Override Bootstrap semantic greens to institutional emerald */
            --bs-primary: #0f442c;
            --bs-primary-rgb: 15, 68, 44;
            --bs-success: #14532d;
            --bs-success-rgb: 20, 83, 45;
            --bs-success-bg-subtle: #edf5f0;
            --bs-success-text-emphasis: #14532d;
            --bs-success-border-subtle: #cce0d4;
            --bs-link-color: #0f442c;
            --bs-link-hover-color: #0a311f;
            --bs-body-bg: #f6f8f7;
            --bs-body-color: #111827;
            --bs-border-color: #e5e9e7;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            background-color: var(--kurma-light-bg);
            color: var(--kurma-text);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }

        /* ================= SIDEBAR INSTITUSIONAL ================= */
        .sidebar-kurma {
            background: linear-gradient(180deg, #0d3322 0%, #092518 100%) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.06) !important;
            outline: 0;
            width: 248px;
            flex: 0 0 248px;
            margin-left: 0 !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1020;
            transition: margin-left 200ms ease, transform 200ms ease;
        }

        .sidebar-kurma::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-kurma::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.14);
            border-radius: 4px;
        }

        @media (min-width: 992px) {
            body.sidebar-collapsed .sidebar-kurma {
                margin-left: -248px !important;
            }
        }

        .sidebar-mobile-backdrop {
            display: none;
        }

        @media (max-width: 991.98px) {
            .sidebar-kurma {
                display: flex !important;
                position: fixed;
                inset: 0 auto 0 0;
                width: min(276px, 84vw);
                min-height: 100dvh;
                height: 100dvh;
                overflow-y: auto;
                transform: translateX(-105%);
                box-shadow: 12px 0 32px rgba(9, 25, 18, 0.22);
            }

            body.sidebar-open .sidebar-kurma {
                transform: translateX(0);
            }

            .sidebar-mobile-backdrop {
                position: fixed;
                inset: 0;
                z-index: 1015;
                background: rgba(15, 23, 42, 0.45);
                backdrop-filter: blur(2px);
            }

            body.sidebar-open .sidebar-mobile-backdrop {
                display: block;
            }

            body.sidebar-open {
                overflow: hidden;
            }
        }

        .sidebar-brand-box {
            padding: 1.25rem 1rem 1rem;
            margin: 0 0.5rem 0.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .sidebar-brand-box .brand-logo-dome {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-brand-box .brand-title {
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: 0.4px;
            line-height: 1.1;
        }

        .sidebar-brand-box .brand-subtitle {
            color: rgba(255, 255, 255, 0.62);
            font-size: 0.7rem;
            font-weight: 500;
            margin-top: 2px;
        }

        .topbar-profile-shortcut {
            width: auto;
            min-width: 0;
            max-width: 260px;
            padding: 5px 10px 5px 6px;
            border-radius: 10px;
            border: 1px solid transparent;
            flex: 0 0 auto;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .topbar-profile-shortcut:hover {
            background: #f3f6f4;
            border-color: #e5e9e7;
        }

        @media (max-width: 575.98px) {
            .topbar-profile-shortcut { padding: 4px; }
        }

        .sidebar-nav {
            padding: 0.65rem 0.65rem;
            list-style: none;
            margin: 0;
            flex-grow: 1;
        }

        .sidebar-section-label {
            color: rgba(255, 255, 255, 0.44);
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.55rem 0.75rem 0.35rem;
        }

        .sidebar-nav-item {
            margin-bottom: 2px;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.52rem 0.8rem;
            color: rgba(255, 255, 255, 0.76) !important;
            text-decoration: none !important;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 500;
            position: relative;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-nav-link i,
        .sidebar-nav-link svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            color: rgba(255, 255, 255, 0.58);
            transition: color 0.15s ease;
        }

        .sidebar-nav-link:hover {
            background-color: var(--kurma-sidebar-hover);
            color: #ffffff !important;
        }

        .sidebar-nav-link:hover i,
        .sidebar-nav-link:hover svg {
            color: rgba(255, 255, 255, 0.9);
        }

        .sidebar-nav-link.active {
            background-color: var(--kurma-sidebar-active) !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .sidebar-nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 22%;
            bottom: 22%;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background-color: var(--kurma-accent-gold);
        }

        .sidebar-nav-link.active i,
        .sidebar-nav-link.active svg {
            color: #ffffff;
        }

        .sidebar-footer {
            padding: 0.85rem 1rem 1.25rem;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            z-index: 2;
        }

        .sidebar-quote-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 0.75rem 0.85rem;
            margin-bottom: 0.85rem;
        }

        .sidebar-quote-box p {
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.72rem;
            line-height: 1.45;
            margin-bottom: 0;
            font-style: italic;
        }

        .sidebar-logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.45rem 0.65rem;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.74);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 500;
            transition: background-color 0.15s, color 0.15s;
        }

        .sidebar-logout-btn:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .sidebar-mosque-watermark {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 130px;
            opacity: 0.04;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 200'%3E%3Cpath fill='%23ffffff' d='M150 20 C120 70 80 80 80 150 L80 200 L220 200 L220 150 C220 80 180 70 150 20 Z'/%3E%3Cpath fill='%23ffffff' d='M50 100 C35 130 20 140 20 180 L20 200 L80 200 L80 180 C80 140 65 130 50 100 Z'/%3E%3Cpath fill='%23ffffff' d='M250 100 C235 130 220 140 220 180 L220 200 L280 200 L280 180 C280 140 265 130 250 100 Z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: bottom center;
            background-size: contain;
        }

        /* ================= TOPBAR ================= */
        .topbar-kurma {
            background-color: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--kurma-card-border);
            padding: 0.65rem 1.75rem;
            height: 64px;
            z-index: 1010;
        }

        @media (max-width: 767.98px) {
            .topbar-kurma {
                padding: 0.65rem 1rem;
            }
        }

        .sidebar-toggle-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #e5e9e7;
            background: #ffffff;
            color: #4b5563;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .sidebar-toggle-btn:hover {
            background: #f3f6f4;
            color: #111827;
            border-color: #d1d5db;
        }

        /* ================= KOMPONEN GLOBAL KONSISTEN ================= */
        .card {
            border: 1px solid var(--kurma-card-border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
            background-color: var(--kurma-surface);
        }

        .card.rounded-4 {
            border-radius: 12px !important;
        }

        .form-label.required::after {
            content: " *";
            color: #dc2626;
        }

        .form-control, .form-select {
            border-color: #d1d5db;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #111827;
            padding: 0.5rem 0.78rem;
        }

        .form-control-sm, .form-select-sm {
            border-radius: 7px;
            font-size: 0.8125rem;
            padding: 0.35rem 0.65rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0f442c;
            box-shadow: 0 0 0 3px rgba(15, 68, 44, 0.11);
        }

        .table {
            --bs-table-hover-bg: #f9fafb;
            --bs-table-border-color: #eef1ef;
        }

        .table thead th {
            background-color: #f8faf9;
            color: #4b5563;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e5e9e7;
            padding-top: 0.72rem;
            padding-bottom: 0.72rem;
        }

        .table tbody td {
            font-size: 0.855rem;
            color: #1f2937;
            vertical-align: middle;
        }

        .btn-kurma,
        .btn-kurma-primary {
            background-color: var(--kurma-primary);
            border: 1px solid var(--kurma-primary);
            border-radius: 8px;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.5rem 1.05rem;
            transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-kurma:hover,
        .btn-kurma:focus-visible,
        .btn-kurma-primary:hover,
        .btn-kurma-primary:focus-visible {
            background-color: var(--kurma-primary-hover);
            border-color: var(--kurma-primary-hover);
            color: #ffffff !important;
        }

        .btn-kurma.btn-sm,
        .btn-kurma-primary.btn-sm {
            padding: 0.35rem 0.8rem;
            font-size: 0.8rem;
            border-radius: 7px;
        }

        .btn-inst-outline {
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            color: #374151;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 0.5rem 0.95rem;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-inst-outline:hover,
        .btn-inst-outline:focus-visible {
            background-color: #f9fafb;
            border-color: #9ca3af;
            color: #111827;
        }

        .page-header-block {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.85rem;
            margin-bottom: 1.5rem;
        }

        .page-header-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.025em;
            margin: 0 0 0.2rem;
            line-height: 1.25;
        }

        .page-header-subtitle {
            color: #6b7280;
            font-size: 0.85rem;
            margin: 0;
        }

        /* Clean DataTables integration */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0.35rem 0.7rem;
            font-size: 0.82rem;
            margin-left: 0.45rem;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #0f442c;
            outline: none;
            box-shadow: 0 0 0 3px rgba(15, 68, 44, 0.1);
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 0.28rem 1.75rem 0.28rem 0.6rem;
            font-size: 0.82rem;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            font-size: 0.8rem;
            color: #6b7280;
        }
        .pagination {
            --bs-pagination-active-bg: #0f442c;
            --bs-pagination-active-border-color: #0f442c;
            --bs-pagination-color: #374151;
            --bs-pagination-hover-color: #0f442c;
            --bs-pagination-border-color: #e5e7eb;
            gap: 3px;
        }
        .page-link {
            border-radius: 7px !important;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Split Auth Styles */
        .auth-split-wrapper {
            min-height: 100vh;
            display: flex;
            background-color: #ffffff;
        }

        .auth-form-side {
            width: 100%;
            max-width: 540px;
            padding: 3rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #ffffff;
        }

        @media (max-width: 575.98px) {
            .auth-form-side {
                padding: 2rem 1.5rem;
            }
        }

        .auth-image-side {
            flex: 1;
            position: relative;
            background-image: url('{{ asset("wikrama-building.jpg") }}');
            background-size: cover;
            background-position: center;
            display: none;
        }

        @media (min-width: 992px) {
            .auth-image-side {
                display: block;
            }
        }

        .auth-image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(10, 38, 25, 0.38) 0%, rgba(9, 32, 21, 0.88) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.75rem;
        }

        .auth-image-badge {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            padding: 1.05rem 1.4rem;
            border-radius: 12px;
            max-width: 400px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.14);
        }

        .auth-input-figma {
            background-color: #f9fafb !important;
            border: 1px solid #d1d5db !important;
            border-radius: 8px !important;
            padding: 0.68rem 0.95rem !important;
            font-size: 0.9rem;
            color: #111827;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .auth-input-figma:focus {
            background-color: #ffffff !important;
            border-color: #0f442c !important;
            box-shadow: 0 0 0 3px rgba(15, 68, 44, 0.1) !important;
        }
    </style>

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

            <!-- Siluet Kubah Masjid Latar Belakang Bawah -->
            <div class="sidebar-mosque-watermark"></div>

            <!-- Footer Sidebar: Quotes & Login/Logout -->
            <div class="sidebar-footer">
                <div class="sidebar-quote-box">
                    <p>"Mari bersama-sama menjadi generasi yang berakhlak mulia dan berilmu."</p>
                </div>
                @if(Auth::check())
                    <a href="#modalLogout" data-bs-toggle="modal" class="sidebar-logout-btn">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Keluar</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="sidebar-logout-btn text-white" style="background: rgba(255, 255, 255, 0.1);">
                        <i class="fa-solid fa-arrow-right-to-bracket" style="color: #e4b44a;"></i>
                        <span>Masuk / Login</span>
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
                    @php($notifikasiTerbaru = \App\Models\Pengumuman::orderByDesc('tanggal')->orderByDesc('id')->limit(5)->get())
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
                            <a href="{{ route('login') }}" class="btn btn-sm btn-kurma-primary text-white d-inline-flex align-items-center gap-2">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i>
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
            <main class="p-3 p-md-4 flex-grow-1" style="background-color: var(--kurma-light-bg);">
                <div class="container-fluid px-0" style="max-width: 1380px;">
                    {{-- Alert Notifikasi Notif Session --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm border mb-4" style="border-radius: 10px; border-color: #cce0d4 !important;" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm border mb-4" style="border-radius: 10px;" role="alert">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <style>
        .notification-overlay { position:fixed; inset:0; z-index:2060; display:none; align-items:center; justify-content:center; padding:16px; background:rgba(15,23,42,.48); backdrop-filter: blur(2px); }
        .notification-overlay.is-open { display:flex; }
        .notification-panel { width:min(640px, 100%); height:min(450px, calc(100dvh - 32px)); max-height:calc(100dvh - 32px); display:flex; flex-direction:column; overflow:hidden; border-radius:12px; background:#fff; border: 1px solid #e5e9e7; box-shadow:0 20px 50px rgba(0,0,0,.18); }
        .notification-panel-header { min-height:54px; padding:12px 18px; display:flex; align-items:center; gap:12px; border-bottom:1px solid #eef1ef; }
        .notification-panel-header h2 { flex:1; margin:0; color:#111827; font-size:0.98rem; font-weight:700; }
        .notification-panel-header button { border:0; background:transparent; color:#6b7280; padding: 4px 6px; border-radius: 6px; }
        .notification-panel-header button:hover { background:#f3f4f6; color:#111827; }
        .notification-panel-body { flex:1; min-height:0; padding:4px 20px 14px; overflow:auto; }
        .notification-panel-footer { padding:10px 18px; border-top:1px solid #eef1ef; text-align:right; background:#fafafa; }
        .notification-item { display:block; padding:13px 6px; border-bottom:1px solid #f1f5f3; color:inherit; text-decoration:none; border-radius: 6px; }
        .notification-item:last-child { border-bottom:0; }
        .notification-item:hover { background:#f8faf9; color:inherit; }
        .notification-item-title { margin:0 0 4px; color:#111827; font-size:.9rem; font-weight:600; }
        .notification-item-copy { margin:0; color:#6b7280; font-size:.81rem; line-height:1.5; }
        #notificationTataDetail .card { box-shadow:none !important; }
        @media (max-width:575.98px) { .notification-overlay { padding:10px; } .notification-panel { max-height:calc(100dvh - 20px); } .notification-panel-body { padding-inline:14px; } }
    </style>

    <div id="notificationModal" class="notification-overlay" aria-hidden="true">
        <section class="notification-panel" role="dialog" aria-modal="true" aria-labelledby="notificationModalTitle">
            <header class="notification-panel-header">
                <button id="notificationBack" type="button" aria-label="Kembali ke daftar notifikasi" hidden><i class="fa-solid fa-arrow-left"></i></button>
                <h2 id="notificationModalTitle">Notifikasi</h2>
                <button id="notificationClose" type="button" aria-label="Tutup notifikasi"><i class="fa-solid fa-xmark"></i></button>
            </header>
            <div class="notification-panel-body">
                <div id="notificationList">
                    @foreach($notifikasiTerbaru as $notifikasi)
                        @continue(\Illuminate\Support\Str::lower($notifikasi->judul) === 'tata tertib pengajian malam wikrama')
                        <a class="notification-item" href="{{ route('pengumuman.index') }}">
                            <p class="notification-item-title">{{ $notifikasi->judul }}</p>
                            <p class="notification-item-copy">{{ \Illuminate\Support\Str::limit($notifikasi->isi, 130) }}</p>
                        </a>
                    @endforeach
                    <a class="notification-item" href="{{ route('tata-tertib.index') }}" data-open-tata-tertib>
                        <p class="notification-item-title">Tata Tertib Pengajian Malam Wikrama</p>
                        <p class="notification-item-copy">Buka ketentuan peserta dan susunan acara pengajian malam.</p>
                    </a>
                </div>
                <div id="notificationTataDetail" hidden>
                    @include('tata-tertib._content')
                </div>
            </div>
            <footer id="notificationFooter" class="notification-panel-footer">
                <a href="{{ route('pengumuman.index') }}" class="small fw-semibold text-success text-decoration-none">Lihat semua pengumuman <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </footer>
        </section>
    </div>
    @endif

    @if(Auth::check())
    {{-- ================= MODAL KONFIRMASI KELUAR ================= --}}
    <div class="modal fade" id="modalLogout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 380px;">
            <div class="modal-content rounded-3 border shadow text-center p-4">
                <div class="modal-body p-2">
                    <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                        <i class="fa-solid fa-arrow-right-from-bracket fs-4"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Yakin ingin keluar?</h5>
                    <p class="text-muted small mb-4" style="line-height: 1.55;">
                        Sesi Anda akan diakhiri. Pastikan semua kegiatan dan data pengajian telah tersimpan dengan baik.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-inst-outline px-4" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-kurma px-4">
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
