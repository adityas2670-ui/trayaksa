
@extends('layouts.app')

@section('title', 'Lingkungan Perkantoran')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/perkantoran.css') }}">
@endpush

@section('content')

<section class="work-detail-page">

    <div class="work-detail-container">

        <a href="{{ route('lingkungan') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Lingkungan Kerja
        </a>

        <div class="work-detail-header">
            <span class="detail-label">BIDANG KEGIATAN 03</span>
            <h1>Lingkungan Perkantoran</h1>
            <p>
                Mengenal aktivitas administrasi dan pengelolaan
                informasi di lingkungan perkantoran Trans Banyumas,
                mulai dari pengolahan dokumen, pencatatan data,
                hingga koordinasi kegiatan administrasi.
            </p>
        </div>

        <!-- Foto utama -->
        <div class="work-detail-hero">
            <img src="{{ asset('images/kantortb.jpg') }}"
                 alt="Lingkungan perkantoran Trans Banyumas">
        </div>

        <p class="work-image-caption">
            Lingkungan perkantoran sebagai tempat berlangsungnya
            kegiatan administrasi dan koordinasi pekerjaan.
        </p>

        <div class="work-detail-content">

            <!-- Gambaran umum -->
            <div class="detail-section">
                <span class="detail-label">GAMBARAN UMUM</span>
                <h2>Mengenal Lingkungan Perkantoran</h2>
                <p>
                    Lingkungan perkantoran merupakan tempat
                    berlangsungnya berbagai kegiatan administrasi
                    yang mendukung pengelolaan dan kelancaran
                    operasional Trans Banyumas. Kegiatan di dalamnya
                    berkaitan dengan pengelolaan dokumen, pengolahan
                    informasi, pencatatan data, serta koordinasi
                    antarbagian.
                </p>
            </div>

            <!-- Aktivitas -->
            <div class="detail-section">
                <span class="detail-label">AKTIVITAS KEGIATAN</span>
                <h2>Kegiatan di Lingkungan Perkantoran</h2>

                <div class="activity-grid">

                    <div class="activity-item">
                        <i class="bi bi-folder2-open"></i>
                        <h3>Pengelolaan Dokumen</h3>
                        <p>
                            Mengenal proses penyusunan, penyimpanan,
                            dan pengelolaan dokumen administrasi.
                        </p>
                    </div>

                    <div class="activity-item">
                        <i class="bi bi-table"></i>
                        <h3>Pengolahan Data</h3>
                        <p>
                            Mempelajari pencatatan dan pengolahan
                            data untuk mendukung kebutuhan pekerjaan.
                        </p>
                    </div>

                    <div class="activity-item">
                        <i class="bi bi-people"></i>
                        <h3>Koordinasi Pekerjaan</h3>
                        <p>
                            Mengenal komunikasi dan koordinasi
                            antarbagian dalam menjalankan kegiatan
                            administrasi.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Dokumentasi -->
            <div class="detail-section">
                <span class="detail-label">DOKUMENTASI</span>
                <h2>Galeri Lingkungan Perkantoran</h2>
                <p>
                    Dokumentasi suasana dan aktivitas di lingkungan
                    perkantoran Trans Banyumas.
                </p>

                <div class="work-photo-grid">

                    <figure class="work-photo-item">
                        <img src="{{ asset('images/kantoran.jpeg') }}"
                             alt="Ruang kerja perkantoran">
                        <figcaption>
                            Area kerja yang digunakan untuk kegiatan administrasi.
                        </figcaption>
                    </figure>

                    <figure class="work-photo-item">
                        <img src="{{ asset('images/gudang.jpeg') }}"
                             alt="Aktivitas administrasi">
                        <figcaption>
                            Aktivitas pengelolaan dokumen dan informasi pekerjaan.
                        </figcaption>
                    </figure>

                    <figure class="work-photo-item">
                        <img src="{{ asset('images/olahdata.jpeg') }}"
                             alt="Pengolahan data perkantoran">
                        <figcaption>
                            Kegiatan pencatatan dan pengolahan data administrasi.
                        </figcaption>
                    </figure>

                </div>
            </div>

        </div>

    </div>

</section>

@endsection
