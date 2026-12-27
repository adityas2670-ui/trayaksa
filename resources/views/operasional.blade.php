
@extends('layouts.app')

@section('title', 'Operasional Bus')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/operasional.css') }}">
@endpush

@section('content')

<section class="work-detail-page">

    <div class="work-detail-container">

        <a href="{{ route('lingkungan') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Lingkungan Kerja
        </a>

        <div class="work-detail-header">
            <span class="detail-label">BIDANG KEGIATAN 01</span>

            <h1>Operasional Bus</h1>

            <p>
                Mengenal lebih dekat aktivitas operasional bus
                Trans Banyumas, mulai dari pemantauan perjalanan
                hingga pencatatan data kendaraan untuk mendukung
                kelancaran layanan transportasi.
            </p>
        </div>

        <div class="work-detail-hero">
            <img
                src="{{ asset('images/operasional.jpg') }}"
                alt="Aktivitas operasional bus Trans Banyumas"
            >
        </div>

        <div class="work-detail-content">

            <div class="detail-section">
                <span class="detail-label">GAMBARAN UMUM</span>
                <h2>Mengenal Kegiatan Operasional Bus</h2>

                <p>
                    Kegiatan operasional bus berkaitan dengan
                    pemantauan aktivitas kendaraan selama
                    memberikan layanan transportasi kepada
                    masyarakat. Aktivitas ini mencakup pengamatan
                    perjalanan, pencatatan data kendaraan, serta
                    pengelolaan informasi operasional.
                </p>
            </div>

            <div class="detail-section">
                <span class="detail-label">AKTIVITAS KEGIATAN</span>
                <h2>Apa Saja yang Dilakukan?</h2>

                <div class="activity-grid">

                    <div class="activity-item">
                        <i class="bi bi-camera"></i>
                        <h3>Dokumentasi Kendaraan</h3>
                        <p>
                            Mengambil dokumentasi kendaraan,
                            termasuk informasi kilometer bus.
                        </p>
                    </div>

                    <div class="activity-item">
                        <i class="bi bi-clock-history"></i>
                        <h3>Pencatatan Perjalanan</h3>
                        <p>
                            Mencatat waktu kedatangan dan
                            keberangkatan bus.
                        </p>
                    </div>

                    <div class="activity-item">
                        <i class="bi bi-laptop"></i>
                        <h3>Penginputan Data</h3>
                        <p>
                            Memasukkan hasil pencatatan
                            operasional ke dalam aplikasi.
                        </p>
                    </div>

                </div>
            </div>

            <div class="detail-section">
                <span class="detail-label">DOKUMENTASI</span>
                <h2>Galeri Kegiatan Operasional</h2>

                <p>
                    Beberapa dokumentasi yang menggambarkan
                    aktivitas operasional bus Trans Banyumas.
                </p>

                <div class="work-photo-grid">
                    <img src="{{ asset('images/dokbus.jpg') }}"
                         alt="Dokumentasi kegiatan operasional bus">

                    <img src="{{ asset('images/dokbus1.jpg') }}"
                         alt="Pencatatan aktivitas bus">

                    <img src="{{ asset('images/dokbus2.jpg') }}"
                         alt="Dokumentasi kendaraan Trans Banyumas">
                </div>
            </div>

        </div>

    </div>

</section>

@endsection
