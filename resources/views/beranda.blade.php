
@extends('layouts.app')

@section('title', 'Beranda - Trayaksa')

@section('content')

<!-- HERO SECTION -->
<!-- HERO SECTION BERANDA -->
<section class="home-hero-section">
    <div class="home-hero-pattern"></div>
    <div class="home-hero-circle home-circle-one"></div>
    <div class="home-hero-circle home-circle-two"></div>

    <div class="container home-hero-content">
        {{-- BAGIAN TEKS --}}
        <div class="home-hero-text">
            <div class="home-hero-badge">
                <i class="bi bi-mortarboard-fill"></i>
                Pusat Informasi PKL & Magang
            </div>

            <h1>
                Selamat Datang di
                <span>Trayaksa</span>
            </h1>

            <p>
                Temukan informasi dan kesempatan untuk mengembangkan
                pengalaman serta keterampilan melalui kegiatan PKL
                dan Magang di lingkungan Trans Banyumas.
            </p>
        </div>

        {{-- BAGIAN VISUAL DEKORATIF --}}
        <div class="home-hero-visual">
            <div class="home-visual-circle"></div>

            {{-- Ilustrasi jalur transportasi --}}
            <div class="home-route-map">
                <div class="route-line route-line-one"></div>
                <div class="route-line route-line-two"></div>
                <div class="route-line route-line-three"></div>

                <div class="route-point route-point-one">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <div class="route-point route-point-two">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <div class="route-point route-point-three">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <div class="route-center-icon">
                    <i class="bi bi-signpost-split-fill"></i>
                </div>
            </div>

            {{-- Kartu informasi --}}
            <div class="home-floating-card home-card-top">
                <div class="home-card-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <strong>PKL & Magang</strong>
                    <span>Kesempatan belajar</span>
                </div>
            </div>

            <div class="home-floating-card home-card-bottom">
                <div class="home-card-icon">
                    <i class="bi bi-buildings-fill"></i>
                </div>
                <div>
                    <strong>Trans Banyumas</strong>
                    <span>Lingkungan profesional</span>
                </div>
            </div>

            <span class="home-decoration-dot home-dot-one"></span>
            <span class="home-decoration-dot home-dot-two"></span>
            <span class="home-decoration-dot home-dot-three"></span>
        </div>
    </div>

    <div class="home-hero-bottom-shape"></div>
</section>


<!-- PROFIL TRANS BANYUMAS -->
<section class="section-padding profile-section" id="profil">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 reveal">
                <div class="profile-content">

                    <span class="profile-eyebrow">
                        <i class="bi bi-buildings-fill"></i>
                        MENGENAL TRANSPORTASI BANYUMAS
                    </span>

                    <h2 class="section-title">
                        Tentang Trans Banyumas
                    </h2>

                    <p class="section-description">
                        Trans Banyumas adalah layanan Bus Rapid Transit (BRT) yang dikelola oleh
                        PT Banyumas Raya Transportasi, bertujuan menyediakan transportasi umum modern, aman, dan nyaman di kawasan Barlingmascakeb.
                        Visi utamanya adalah menciptakan sistem transportasi terpadu untuk mendukung mobilitas warga dan mengurangi kemacetan, serta beroperasi dengan tarif terjangkau non-tunai.
                    </p>

                    <div class="profile-feature-list">
                        <div class="profile-feature">
                            <i class="bi bi-bus-front-fill"></i>
                            <span>Layanan BRT</span>
                        </div>

                        <div class="profile-feature">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Wilayah Barlingmascakeb</span>
                        </div>

                        <div class="profile-feature">
                            <i class="bi bi-credit-card-fill"></i>
                            <span>Tarif Non-Tunai</span>
                        </div>
                    </div>

                    <a href="https://transbanyumas.com/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary-custom">
                        Selengkapnya
                        <i class="bi bi-arrow-up-right ms-2"></i>
                    </a>

                </div>
            </div>

            <div class="col-lg-6 reveal">
                <div class="profile-visual flip-card"
     onclick="this.classList.toggle('flipped')">

    <div class="flip-card-inner">

        {{-- BAGIAN DEPAN --}}
        <div class="flip-card-front">

            <div class="profile-logo-wrapper">
                <img
                    src="{{ asset('images/logo tb.png') }}"
                    alt="Logo Trans Banyumas"
                    class="profile-logo"
                >
            </div>

            <h3>TRANS BANYUMAS</h3>
            <p>Layanan Transportasi Umum Banyumas</p>

            <div class="profile-decoration decoration-one"></div>
            <div class="profile-decoration decoration-two"></div>

        </div>

        {{-- BAGIAN BELAKANG --}}
        <div class="flip-card-back">
            <img
                src="{{ asset('images/foto tb.jpg') }}"
                alt="Foto Trans Banyumas"
            >
        </div>

    </div>
</div>
            </div>

        </div>
    </div>
</section>

    <!-- LINGKUNGAN KERJA -->
    <section class="section-padding environment-section" id="lingkungan">

        <div class="environment-decoration environment-decoration-one"></div>
        <div class="environment-decoration environment-decoration-two"></div>

        <div class="container">

            <div class="section-heading text-center reveal">

                <span class="environment-eyebrow">
                    <i class="bi bi-compass-fill"></i>
                    JELAJAHI AREA KERJA
                </span>

                <h2 class="section-title">Lingkungan Kerja</h2>

                <p class="section-description">
                    Kenali berbagai lingkungan operasional dan bidang
                    kegiatan di Trans Banyumas sebagai gambaran
                    tempat pelaksanaan PKL dan Magang.
                </p>

                <div class="environment-route-decoration">
                    <span></span>
                    <i class="bi bi-geo-alt-fill"></i>
                    <span></span>
                </div>

            </div>

            <div class="row g-4 mt-3">

                <div class="col-md-4 reveal">
                    <div class="environment-card">

                        <div class="environment-card-top">
                            <span class="environment-number">01</span>
                            <i class="bi bi-arrow-up-right environment-card-arrow"></i>
                        </div>

                        <div class="environment-icon office-icon">
                            <i class="bi bi-building"></i>
                        </div>

                        <h4>Lingkungan Perkantoran</h4>

                        <p>
                            Gambaran kegiatan administrasi dan
                            pekerjaan di lingkungan kantor.
                        </p>

                        <div class="environment-card-line"></div>
                    </div>
                </div>

                <div class="col-md-4 reveal">
                    <div class="environment-card">

                        <div class="environment-card-top">
                            <span class="environment-number">02</span>
                            <i class="bi bi-arrow-up-right environment-card-arrow"></i>
                        </div>

                        <div class="environment-icon operational-icon">
                            <i class="bi bi-bus-front"></i>
                        </div>

                        <h4>Operasional Transportasi</h4>

                        <p>
                            Gambaran kegiatan operasional layanan
                            transportasi Trans Banyumas.
                        </p>

                        <div class="environment-card-line"></div>
                    </div>
                </div>

                <div class="col-md-4 reveal">
                    <div class="environment-card">

                        <div class="environment-card-top">
                            <span class="environment-number">03</span>
                            <i class="bi bi-arrow-up-right environment-card-arrow"></i>
                        </div>

                        <div class="environment-icon location-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <h4>Lokasi Penempatan</h4>

                        <p>
                            Informasi mengenai area dan lokasi
                            penempatan peserta PKL dan Magang.
                        </p>

                        <div class="environment-card-line"></div>
                    </div>
                </div>

            </div>

            <div class="text-center mt-5">
                <a href="{{ route('lingkungan') }}" class="program-link">
                    Lihat Selengkapnya
                </a>
            </div>

        </div>
    </section>


<!-- KONTAK PERSON -->
<section class="contact-section" id="kontak">
    <div class="container reveal">
        <div class="contact-box">

            <div>
                <h2>Masih Ada yang Ingin Ditanyakan?</h2>
                <p>
                    Hubungi pihak terkait untuk memperoleh
                    informasi lebih lanjut mengenai PKL dan Magang.
                </p>
            </div>

            <a href="https://api.whatsapp.com/"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-primary-custom">
                    Hubungi Kami
                    <i class="bi bi-arrow-up-right ms-2"></i>
            </a>

        </div>
    </div>
</section>


<!-- FAQ -->
<section class="section-padding faq-section" id="faq">
    <div class="container">

        <div class="section-heading text-center reveal">
            <span class="section-label">INFORMASI UMUM</span>
            <h2 class="section-title">Pertanyaan Umum</h2>
            <p class="section-description">
                Beberapa pertanyaan yang sering diajukan
                seputar PKL dan Magang.
            </p>
        </div>

        <div class="accordion faq-accordion mt-4 reveal" id="faqAccordion">

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqOne">
                        Siapa saja yang dapat mengajukan PKL dan Magang?
                    </button>
                </h2>

                <div id="faqOne" class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Informasi penerimaan ditujukan bagi siswa SMK
                        yang ingin melaksanakan PKL dan mahasiswa
                        yang ingin mengikuti program magang,
                        sesuai kebijakan penerimaan yang berlaku.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqTwo">
                        Bagaimana cara mengajukan PKL atau Magang?
                    </button>
                </h2>

                <div id="faqTwo" class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Calon peserta dapat menghubungi pihak terkait,
                        menyiapkan surat permohonan, dan mengikuti
                        prosedur pengajuan yang telah ditentukan.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqThree">
                        Di mana peserta dapat memperoleh informasi penempatan?
                    </button>
                </h2>

                <div id="faqThree" class="accordion-collapse collapse"
                     data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Informasi lingkungan dan lokasi penempatan
                        dapat dilihat melalui halaman Lingkungan Kerja
                        atau dikonfirmasi kepada pihak terkait.
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-4">
            <a href="{{ url('/faq') }}" class="program-link">
                Lihat Pertanyaan Lainnya
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    // Animasi ketika elemen masuk ke layar
    document.addEventListener('DOMContentLoaded', function () {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        document.querySelectorAll('.reveal').forEach(element => {
            observer.observe(element);
        });
    });
</script>
@endpush
