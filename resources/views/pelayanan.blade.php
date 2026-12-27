
@extends('layouts.app')

@section('title', 'Pelayanan Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pelayanan.css') }}">
@endpush

@section('content')

<section class="work-detail-page">

    <div class="work-detail-container">

        <a href="{{ route('lingkungan') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Lingkungan Kerja
        </a>

        <div class="work-detail-header">
            <span class="detail-label">BIDANG KEGIATAN 04</span>
            <h1>Pelayanan Pengguna</h1>
            <p>
                Mengenal aktivitas pelayanan kepada masyarakat
                dalam menggunakan layanan Trans Banyumas,
                mulai dari penyampaian informasi perjalanan
                hingga membantu pengguna memperoleh informasi
                yang dibutuhkan.
            </p>
        </div>

        <!-- Foto utama -->
        <div class="work-detail-hero">
            <img src="{{ asset('images/layanan.jpg') }}"
                 alt="Pelayanan pengguna Trans Banyumas">
        </div>


        <p class="work-image-caption">
            Aktivitas pelayanan dan pemberian informasi kepada
            masyarakat sebagai pengguna layanan Trans Banyumas.
        </p>

        <div class="work-detail-content">

            <!-- Gambaran umum -->
            <div class="detail-section">
                <span class="detail-label">GAMBARAN UMUM</span>
                <h2>Mengenal Pelayanan Pengguna</h2>
                <p>
                    Pelayanan pengguna merupakan kegiatan yang
                    berkaitan dengan pemberian informasi dan
                    bantuan kepada masyarakat selama menggunakan
                    layanan transportasi Trans Banyumas.
                    Pelayanan yang baik membantu pengguna
                    memperoleh informasi perjalanan serta
                    memahami fasilitas dan ketentuan layanan
                    yang tersedia.
                </p>
            </div>

            <!-- Aktivitas -->
            <div class="detail-section">
                <span class="detail-label">AKTIVITAS KEGIATAN</span>
                <h2>Aktivitas Pelayanan kepada Masyarakat</h2>

                <div class="activity-grid">

                    <div class="activity-item">
                        <i class="bi bi-info-circle"></i>
                        <h3>Penyampaian Informasi</h3>
                        <p>
                            Memberikan informasi mengenai rute,
                            jadwal, dan fasilitas layanan
                            transportasi kepada pengguna.
                        </p>
                    </div>

                    <div class="activity-item">
                        <i class="bi bi-chat-dots"></i>
                        <h3>Komunikasi Pengguna</h3>
                        <p>
                            Mengenal interaksi dan komunikasi
                            antara petugas dengan masyarakat
                            dalam memperoleh informasi layanan.
                        </p>
                    </div>

                    <div class="activity-item">
                        <i class="bi bi-person-check"></i>
                        <h3>Bantuan Pengguna</h3>
                        <p>
                            Membantu pengguna memahami layanan
                            dan fasilitas yang tersedia selama
                            menggunakan transportasi.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Dokumentasi -->
            <div class="detail-section">
                <span class="detail-label">DOKUMENTASI</span>
                <h2>Galeri Pelayanan Pengguna</h2>
                <p>
                    Dokumentasi kegiatan pelayanan dan interaksi
                    dengan masyarakat di lingkungan Trans Banyumas.
                </p>

                <div class="work-photo-grid">

                    <figure class="work-photo-item">
                        <img src="{{ asset('images/layanan1.jpg') }}"
                             alt="Penyampaian informasi layanan">
                        <figcaption>
                            Penyampaian informasi terkait layanan transportasi kepada masyarakat.
                        </figcaption>
                    </figure>

                    <figure class="work-photo-item">
                        <img src="{{ asset('images/layanan2.jpg') }}"
                             alt="Interaksi dengan pengguna">
                        <figcaption>
                            Interaksi petugas dengan masyarakat sebagai pengguna layanan.
                        </figcaption>
                    </figure>

                    <figure class="work-photo-item">
                        <img src="{{ asset('images/layanan3.jpg') }}"
                             alt="Aktivitas pelayanan pengguna">
                        <figcaption>
                            Aktivitas pelayanan untuk membantu kebutuhan informasi pengguna.
                        </figcaption>
                    </figure>

                </div>
            </div>

        </div>

    </div>

</section>

@endsection
