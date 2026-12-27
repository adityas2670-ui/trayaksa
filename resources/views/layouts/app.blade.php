
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Trayaksa - Trans Banyumas')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">

    @stack('styles')


</head>

<body>

    <!-- NAVBAR -->
    @unless(request()->routeIs('admin.*'))
    <nav class="navbar navbar-expand-lg navbar-light fixed-top main-navbar">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-ruang-karya.jpeg') }}"
                     alt="Logo Trayaksa"
                     class="navbar-logo">

                <span>TRAYAKSA</span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu"
                    aria-expanded="false"
                    aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

<ul class="navbar-nav ms-auto align-items-lg-center">

    <!-- BERANDA -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('beranda') }}">
            Beranda
        </a>
    </li>

    <!-- PROFIL -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('beranda') }}#profil">
            Profil Trans Banyumas
        </a>
    </li>

    <!-- DROPDOWN PKL DAN MAGANG -->
    {{-- <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle
        {{ request()->routeIs('pkl', 'magang') ? 'active' : '' }}"
       href="#"
       id="dropdownInformasi"
       role="button"
       data-bs-toggle="dropdown"
       aria-expanded="false">

        @if(request()->routeIs('pkl'))
            Informasi PKL
        @elseif(request()->routeIs('magang'))
            Informasi Magang
        @else
            Informasi PKL dan Magang
        @endif

    </a>

    <ul class="dropdown-menu" aria-labelledby="dropdownInformasi">

        <li>
            <a class="dropdown-item {{ request()->routeIs('pkl') ? 'active' : '' }}"
               href="{{ route('pkl') }}">
                Informasi PKL
            </a>
        </li>

        <li>
            <a class="dropdown-item {{ request()->routeIs('magang') ? 'active' : '' }}"
               href="{{ route('magang') }}">
                Informasi Magang
            </a>
        </li>

    </ul>
</li> --}}

    <!-- LINGKUNGAN KERJA -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('beranda') }}#lingkungan">
            Lingkungan Kerja
        </a>
    </li>

    <!-- PENDAFTARAN -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pendaftaran') }}">
            Informasi dan Pendaftaran
        </a>
    </li>

    <!-- KONTAK -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('beranda') }}#kontak">
            Kontak Person
        </a>
    </li>

    <!-- FAQ -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('beranda') }}#faq">
            FAQ
        </a>
    </li>

    <!-- CEK STATUS PENGAJUAN -->
    <li class="nav-item ms-lg-2">
        <a class="nav-link nav-link-cek-status
            {{ request()->routeIs('pengajuan.cek', 'pengajuan.cek.proses') ? 'active' : '' }}"
        href="{{ route('pengajuan.cek') }}">

            <i class="bi bi-search me-1"></i>
            Cek Status
        </a>
    </li>



</ul>

            </div>
        </div>
    </nav>
    @endunless

    <!-- KONTEN HALAMAN -->
    <main>
        @yield('content')
    </main>

    @unless(request()->routeIs('admin.*'))
    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="container">
            <div class="row align-items-center gy-3">

                <div class="col-md-6">
                    <h5>Trayaksa</h5>
                    <p>
                        Pusat Informasi Praktik Kerja Lapangan dan Magang
                        di lingkungan Trans Banyumas.
                    </p>
                </div>

                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} Trayaksa - Trans Banyumas.
                        Seluruh hak cipta dilindungi.
                    </p>
                </div>

            </div>
        </div>
    </footer>

    @endunless

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
