
@extends('layouts.app')

@section('title', 'Terminal dan Halte')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/halterm.css') }}">
@endpush

@section('content')

<section class="work-detail-page">

    <div class="work-detail-container">

        <a href="{{ route('lingkungan') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Lingkungan Kerja
        </a>

        <div class="work-detail-header">
            <span class="detail-label">BIDANG KEGIATAN 02</span>
            <h1>Terminal dan Halte</h1>
            <p>
                Mengenal lingkungan terminal dan halte sebagai
                bagian dari fasilitas layanan Trans Banyumas,
                termasuk aktivitas keberangkatan, kedatangan,
                serta pelayanan transportasi kepada masyarakat.
            </p>
        </div>

        <!-- Foto utama -->
        <div class="work-detail-hero">
            <img src="{{ asset('images/halterm.jpg') }}"
                 alt="Lingkungan terminal dan halte Trans Banyumas">
        </div>

        <div class="work-detail-content">

            <!-- Gambaran umum -->
            <div class="detail-section">
                <span class="detail-label">GAMBARAN UMUM</span>
                <h2>Mengenal Terminal dan Halte</h2>
                <p>
                    Terminal dan halte merupakan bagian dari
                    lingkungan layanan transportasi yang digunakan
                    sebagai tempat pemberhentian, kedatangan,
                    dan keberangkatan bus. Area ini juga menjadi
                    tempat berlangsungnya berbagai aktivitas
                    operasional dan pelayanan kepada pengguna.
                </p>
            </div>

            <!-- Aktivitas -->
            <div class="detail-section">
                <span class="detail-label">AKTIVITAS KEGIATAN</span>
                <h2>Aktivitas di Area Terminal dan Halte</h2>

                <div class="activity-grid">

                    <div class="activity-item">
                        <i class="bi bi-bus-front"></i>
                        <h3>Area Keberangkatan</h3>
                        <p>
                            Mengenal area keberangkatan bus dan
                            aktivitas kendaraan sebelum memulai
                            perjalanan.
                        </p>
                    </div>

                    <div class="activity-item">
                        <i class="bi bi-geo-alt"></i>
                        <h3>Area Pemberhentian</h3>
                        <p>
                            Mengamati aktivitas bus ketika tiba
                            dan berhenti di terminal maupun halte.
                        </p>
                    </div>

                    <div class="activity-item">
                        <i class="bi bi-people"></i>
                        <h3>Pelayanan Pengguna</h3>
                        <p>
                            Mengenal interaksi antara petugas
                            dan masyarakat dalam menggunakan
                            layanan transportasi.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Dokumentasi -->
            <div class="detail-section">
                <span class="detail-label">DOKUMENTASI</span>
                <h2>Galeri Terminal dan Halte</h2>
                <p>
                    Dokumentasi lingkungan terminal dan halte
                    yang menjadi bagian dari layanan Trans Banyumas.
                </p>

                <div class="work-photo-grid">
                    <img src="{{ asset('images/halterm1.jpg') }}" alt="Area terminal">
                    <img src="{{ asset('images/halterm2.jpg') }}" alt="Area halte">
                    <img src="{{ asset('images/halterm3.jpg') }}" alt="Aktivitas di terminal dan halte">
                </div>
            </div>

        </div>

    </div>

</section>

@endsection
