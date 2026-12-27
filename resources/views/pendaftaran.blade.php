
@extends('layouts.app')

@section('title', 'Informasi dan Pendaftaran - Trayaksa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pendaftaran.css') }}">
@endpush

@section('content')

<!-- HERO PENDAFTARAN -->
<section class="registration-hero">
    <div class="container">
        <div class="registration-hero-content">

            <span class="registration-label">
                <i class="bi bi-mortarboard-fill me-2"></i>
                INFORMASI DAN PENDAFTARAN
            </span>

            <h1>
                Mulai Langkahmu Bersama
                <span>Trans Banyumas</span>
            </h1>

            <p>
                Temukan kesempatan untuk belajar, mengembangkan keterampilan,
                dan mendapatkan pengalaman kerja melalui program PKL maupun
                Magang di lingkungan Trans Banyumas.
            </p>

            <a href="#pilihan-program" class="registration-hero-button">
                Jelajahi Program
                <i class="bi bi-arrow-down-right ms-2"></i>
            </a>

        </div>
    </div>

    <div class="registration-decoration registration-decoration-one"></div>
    <div class="registration-decoration registration-decoration-two"></div>
</section>


<!-- PILIHAN PROGRAM -->
<section class="registration-program-section" id="pilihan-program">
    <div class="container">

        <div class="registration-section-heading text-center">
            <span class="section-eyebrow">PILIH KESEMPATANMU</span>

            <h2>Program yang Tersedia</h2>

            <p>
                Pilih program yang sesuai dengan kebutuhan dan jenjang
                pendidikanmu untuk melihat informasi serta proses pendaftarannya.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- PROGRAM PKL -->
            <div class="col-lg-5 col-md-6">
                <div class="program-card">

                    <div class="program-card-top">
                        <div class="program-icon">
                            <i class="bi bi-backpack3-fill"></i>
                        </div>

                        <span class="program-number">01</span>
                    </div>

                    <span class="program-category">UNTUK SISWA SMK</span>

                    <h3>Praktik Kerja Lapangan</h3>

                    <p>
                        Kesempatan bagi siswa SMK untuk mengenal dunia kerja,
                        menerapkan ilmu yang dipelajari, serta memperoleh
                        pengalaman langsung di lingkungan Trans Banyumas.
                    </p>

                    <div class="program-divider"></div>

                    <div class="program-benefit">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Mengenal lingkungan kerja secara langsung</span>
                    </div>

                    <div class="program-benefit">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Mengembangkan keterampilan dan pengalaman</span>
                    </div>

                    <a href="{{ route('pkl') }}" class="program-button">
                        Pilih Program PKL
                    </a>

                </div>
            </div>


            <!-- PROGRAM MAGANG -->
            <div class="col-lg-5 col-md-6">
                <div class="program-card program-card-magang">

                    <div class="program-card-top">
                        <div class="program-icon">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>

                        <span class="program-number">02</span>
                    </div>

                    <span class="program-category">UNTUK MAHASISWA</span>

                    <h3>Program Magang</h3>

                    <p>
                        Kesempatan bagi mahasiswa untuk mengembangkan
                        kompetensi, menerapkan pengetahuan akademis, dan
                        memperoleh pengalaman profesional di dunia kerja.
                    </p>

                    <div class="program-divider"></div>

                    <div class="program-benefit">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Menerapkan ilmu sesuai bidang studi</span>
                    </div>

                    <div class="program-benefit">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Mengenal aktivitas dan budaya kerja</span>
                    </div>

                    <a href="{{ route('magang') }}" class="program-button">
                        Pilih Program Magang
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
