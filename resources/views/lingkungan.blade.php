
@extends('layouts.app')

@section('title', 'Lingkungan Kerja - Trans Banyumas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/lingkungan.css') }}">
@endpush

@section('content')

<section class="work-page">

    {{-- HERO --}}
    <section class="work-hero">
        <div class="work-container work-hero-content">
            <div class="hero-text">
                <h1>Mengenal Lingkungan Kerja Trans Banyumas</h1>

                <p>
                    Kenali area operasional dan lingkungan kerja yang
                    menjadi bagian dari kegiatan PKL dan Magang.
                </p>

                <a href="#area-penempatan" class="work-hero-button">
                    Jelajahi Lingkungan
                    <i class="bi bi-arrow-down"></i>
                </a>
            </div>

            <div class="hero-visual">
                <div class="hero-visual-circle"></div>

                <div class="hero-main-icon">
                    <i class="bi bi-bus-front-fill"></i>
                </div>

                <div class="hero-floating-card hero-card-top">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Area Operasional</span>
                </div>

                <div class="hero-floating-card hero-card-bottom">
                    <i class="bi bi-people-fill"></i>
                    <span>Lingkungan Kolaboratif</span>
                </div>

                <span class="hero-decoration-dot dot-one"></span>
                <span class="hero-decoration-dot dot-two"></span>
            </div>
        </div>
    </section>

    {{-- AREA PENEMPATAN --}}
    <section class="work-area-section" id="area-penempatan">
        <div class="work-container">

            <div class="section-heading">
                <h2>Jelajahi Lingkungan Kerja</h2>
                <p>
                    Kenali beberapa area kegiatan di lingkungan
                    Trans Banyumas.
                </p>
            </div>

            <div class="work-area-grid">

                <article class="work-area-card card-blue">
                    <div class="area-card-top">
                        <div class="area-card-icon">
                            <i class="bi bi-bus-front-fill"></i>
                        </div>
                        <span class="area-number">01</span>
                    </div>

                    <h3>Operasional Bus</h3>
                    <p>
                        Aktivitas operasional dan pemantauan
                        layanan bus.
                    </p>

                    <a href="{{ route('lingkungan.operasional') }}" class="area-card-link">
                        Lihat Selengkapnya
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </article>

                <article class="work-area-card card-orange">
                    <div class="area-card-top">
                        <div class="area-card-icon">
                            <i class="bi bi-signpost-2-fill"></i>
                        </div>
                        <span class="area-number">02</span>
                    </div>

                    <h3>Terminal dan Halte</h3>
                    <p>
                        Area pemberhentian bus dan pelayanan
                        transportasi.
                    </p>

                    <a href="{{ route('lingkungan.halterm') }}" class="area-card-link">
                        Lihat Selengkapnya
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </article>

                <article class="work-area-card card-green">
                    <div class="area-card-top">
                        <div class="area-card-icon">
                            <i class="bi bi-building-fill"></i>
                        </div>
                        <span class="area-number">03</span>
                    </div>

                    <h3>Lingkungan Perkantoran</h3>
                    <p>
                        Kegiatan administrasi, pengolahan data,
                        dan koordinasi.
                    </p>

                    <a href="{{ route('lingkungan.perkantoran') }}" class="area-card-link">
                        Lihat Selengkapnya
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </article>

                <article class="work-area-card card-purple">
                    <div class="area-card-top">
                        <div class="area-card-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <span class="area-number">04</span>
                    </div>

                    <h3>Pelayanan Pengguna</h3>
                    <p>
                        Aktivitas pelayanan dan penyampaian
                        informasi kepada masyarakat.
                    </p>

                    <a href="{{ route('lingkungan.pelayanan') }}" class="area-card-link">
                        Lihat Selengkapnya
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </article>

            </div>

        </div>
    </section>

    {{-- PENGALAMAN BELAJAR --}}
    <section class="work-container work-activities">

        <div class="section-heading">
            <span class="section-label">PENGALAMAN BELAJAR</span>
            <h2>Hal yang Bisa Dikembangkan</h2>
            <p>
                Pengalaman dan keterampilan yang dapat diperoleh
                selama kegiatan berlangsung.
            </p>
        </div>

        <div class="activity-list">

            <div class="activity-item">
                <div class="activity-icon">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <h3>Pengelolaan Data</h3>
            </div>

            <div class="activity-item">
                <div class="activity-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h3>Kerja Sama Tim</h3>
            </div>

            <div class="activity-item">
                <div class="activity-icon">
                    <i class="bi bi-journal-check"></i>
                </div>
                <h3>Tanggung Jawab Kerja</h3>
            </div>

            <div class="activity-item">
                <div class="activity-icon">
                    <i class="bi bi-lightbulb"></i>
                </div>
                <h3>Pengembangan Keterampilan</h3>
            </div>

        </div>

    </section>

</section>

@endsection
