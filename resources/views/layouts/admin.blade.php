<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - Trayaksa')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        rel="stylesheet">

    {{-- CSS Layout Admin --}}
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">

    @stack('styles')
</head>

<body class="admin-body">

    <div class="admin-wrapper">

        {{-- Sidebar --}}
        <aside class="admin-sidebar" id="adminSidebar">

            {{-- Identitas --}}
            <div class="sidebar-brand">

                <div class="sidebar-brand-icon">
                    <i class="bi bi-bus-front-fill"></i>
                </div>

                <div>
                    <h4>Trayaksa</h4>
                    <span>Admin Trans Banyumas</span>
                </div>

            </div>

            {{-- Menu Sidebar --}}
            {{-- Menu Sidebar --}}
<div class="sidebar-menu">

    <div class="sidebar-label">
        MENU UTAMA
    </div>

    {{-- Dashboard --}}
    <a href="{{ route('admin.dashboard') }}"
        class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>

    </a>

    {{-- Kelompok PKL --}}
    <details class="sidebar-group"
    {{ request()->routeIs(
        'admin.pengajuan.pkl',
        'admin.pengajuan.show',
        'admin.pengajuan.update',
        'admin.pengelolaan.pkl*'
    ) ? 'open' : '' }}>

    <summary class="sidebar-link sidebar-group-toggle">
        <i class="bi bi-mortarboard-fill"></i>
        <span>PKL</span>
        <i class="bi bi-chevron-down sidebar-chevron"></i>
    </summary>

        <div class="sidebar-submenu">

            <a href="{{ route('admin.pengajuan.pkl') }}"
                class="sidebar-sublink {{ request()->routeIs('admin.pengajuan.pkl', 'admin.pengajuan.show', 'admin.pengajuan.update') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i>
                <span>Pengajuan PKL</span>
            </a>

            <a href="{{ route('admin.pengelolaan.pkl') }}"
                class="sidebar-sublink {{ request()->routeIs('admin.pengelolaan.pkl*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i>
                <span>Pengelolaan PKL</span>
            </a>

            {{-- <div class="sidebar-sublink disabled">
                <i class="bi bi-clipboard-check"></i>
                <span>Persyaratan PKL</span>
                <small>Segera</small>
            </div> --}}

        </div>

    </details>


    {{-- Kelompok Magang --}}
    <details class="sidebar-group"
        {{ request()->routeIs(
            'admin.pengajuan.magang*',
            'admin.pengelolaan.magang*'
        ) ? 'open' : '' }}>

        <summary class="sidebar-link sidebar-group-toggle
            {{ request()->routeIs(
                'admin.pengajuan.magang*',
                'admin.pengelolaan.magang*'
            ) ? 'active' : '' }}">

            <i class="bi bi-briefcase-fill"></i>
            <span>Magang</span>
            <i class="bi bi-chevron-down sidebar-chevron"></i>

        </summary>

        <div class="sidebar-submenu">

            {{-- Pengajuan Magang --}}
            <a href="{{ route('admin.pengajuan.magang') }}"
                class="sidebar-sublink {{ request()->routeIs('admin.pengajuan.magang*') ? 'active' : '' }}">

                <i class="bi bi-file-earmark-text"></i>
                <span>Pengajuan Magang</span>

            </a>

            {{-- Pengelolaan Magang --}}
            <a href="{{ route('admin.pengelolaan.magang') }}"
                class="sidebar-sublink {{ request()->routeIs('admin.pengelolaan.magang*') ? 'active' : '' }}">

                <i class="bi bi-calendar-check"></i>
                <span>Pengelolaan Magang</span>

            </a>

            {{-- Persyaratan Magang --}}
            {{-- <div class="sidebar-sublink disabled">
                <i class="bi bi-clipboard-check"></i>
                <span>Persyaratan Magang</span>
                <small>Segera</small>
            </div> --}}

        </div>

    </details>


    {{-- Menu Kalender --}}
    <a href="{{ route('admin.kalender') }}"
        class="sidebar-link {{ request()->routeIs('admin.kalender') ? 'active' : '' }}">
        <i class="bi bi-calendar3"></i>
        <span>Kalender</span>
    </a>

    {{-- Kelompok Data Master --}}
    <details class="sidebar-group"
        {{ request()->routeIs('admin.lokasi-penempatan') ? 'open' : '' }}>

        <summary class="sidebar-link sidebar-group-toggle
            {{ request()->routeIs('admin.lokasi-penempatan') ? 'active' : '' }}">

            <i class="bi bi-database-fill"></i>
            <span>Data Master</span>
            <i class="bi bi-chevron-down sidebar-chevron"></i>

        </summary>

        <div class="sidebar-submenu">

            <a href="{{ route('admin.lokasi-penempatan') }}"
                class="sidebar-sublink {{ request()->routeIs('admin.lokasi-penempatan') ? 'active' : '' }}">

                <i class="bi bi-geo-alt"></i>
                <span>Lokasi Penempatan</span>

            </a>

        </div>

    </details>


</div>

            {{-- Bagian Bawah Sidebar --}}
            <div class="sidebar-bottom">

                <div class="sidebar-admin">

                    <div class="admin-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>Administrator</small>
                    </div>

                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="sidebar-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>

                </form>

            </div>

        </aside>

        {{-- Overlay Mobile --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        {{-- Area Konten --}}
        <div class="admin-content">

            {{-- Topbar --}}
            <header class="admin-topbar">

                <div class="topbar-left">

                    <button type="button"
                        class="sidebar-toggle"
                        id="sidebarToggle"
                        aria-label="Buka menu admin"
                        aria-expanded="false">

                        <i class="bi bi-list"></i>

                    </button>

                    <div>
                        <h5>@yield('page-title', 'Dashboard Admin')</h5>
                        <small>Trayaksa – Trans Banyumas</small>
                    </div>

                </div>


        <div class="topbar-user">

            {{-- Notifikasi Pengingat --}}
            <a href="{{ route('admin.dashboard') }}#pengingat-admin"
                class="topbar-notification"
                title="Lihat pengingat admin"
                aria-label="Notifikasi pengingat admin">

                <i class="bi bi-bell"></i>

                @if ($jumlahNotifikasiAdmin > 0)
                    <span class="notification-badge">
                        {{ $jumlahNotifikasiAdmin > 99 ? '99+' : $jumlahNotifikasiAdmin }}
                    </span>
                @endif

            </a>

            {{-- Identitas Admin --}}
            <i class="bi bi-person-circle"></i>
            <span>Admin</span>

        </div>


            </header>

            {{-- Konten Halaman --}}
            <div class="admin-page-content">

                @yield('content')

            </div>

        </div>

    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', function () {
            const isOpen = sidebar.classList.toggle('show');

            overlay.classList.toggle('show', isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        overlay.addEventListener('click', closeSidebar);

        document.querySelectorAll('.sidebar-link, .sidebar-sublink').forEach(link => {
        link.addEventListener('click', function () {
        if (window.innerWidth <= 768 && link.tagName === 'A') {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }
        });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
