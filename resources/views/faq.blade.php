@extends('layouts.app')

@section('title', 'FAQ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faq.css') }}">
@endpush

@section('content')

<section class="faq-page">

    <div class="container">

        {{-- Header --}}
        <div class="faq-header text-center">
            <span class="faq-label">Pusat Bantuan</span>

            <h1 class="faq-title">
                Frequently Asked Questions
            </h1>

            <p class="faq-description">
                Temukan jawaban dari pertanyaan yang sering diajukan
                seputar Praktik Kerja Lapangan (PKL) dan program magang
                di lingkungan Trans Banyumas.
            </p>
        </div>

        {{-- FAQ Content --}}
        <div class="faq-content">

            {{-- Informasi Umum --}}
            <div class="faq-category">
                <div class="faq-category-heading">
                    <div class="faq-category-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>

                    <div>
                        <h5>Informasi Umum</h5>
                        <p>Pertanyaan seputar PKL dan program magang.</p>
                    </div>
                </div>

                <div class="accordion faq-accordion" id="faqUmum">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#umum1"
                                aria-expanded="true">
                                Apa perbedaan PKL dan program magang?
                            </button>
                        </h2>

                        <div id="umum1" class="accordion-collapse collapse show"
                            data-bs-parent="#faqUmum">
                            <div class="accordion-body">
                                PKL merupakan kegiatan pembelajaran bagi siswa
                                sekolah untuk memperoleh pengalaman kerja secara
                                langsung. Sementara itu, program magang merupakan
                                kegiatan pembelajaran atau pengembangan pengalaman
                                kerja yang umumnya diikuti oleh mahasiswa maupun
                                peserta dari lembaga pendidikan lainnya.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#umum2">
                                Siapa saja yang dapat mengajukan PKL atau magang?
                            </button>
                        </h2>

                        <div id="umum2" class="accordion-collapse collapse"
                            data-bs-parent="#faqUmum">
                            <div class="accordion-body">
                                Pengajuan dapat dilakukan oleh siswa atau mahasiswa
                                yang ingin memperoleh pengalaman belajar dan bekerja
                                secara langsung di lingkungan Trans Banyumas.
                                Ketentuan penerimaan mengikuti kebijakan yang berlaku.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#umum3">
                                Apakah PKL dan magang dikenakan biaya?
                            </button>
                        </h2>

                        <div id="umum3" class="accordion-collapse collapse"
                            data-bs-parent="#faqUmum">
                            <div class="accordion-body">
                                Untuk informasi mengenai biaya atau ketentuan
                                administrasi lainnya, silakan menghubungi kontak
                                person yang tersedia agar memperoleh informasi
                                sesuai kebijakan yang berlaku.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Persyaratan --}}
            <div class="faq-category">
                <div class="faq-category-heading">
                    <div class="faq-category-icon orange">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <div>
                        <h5>Persyaratan dan Pengajuan</h5>
                        <p>Informasi dokumen dan proses pendaftaran.</p>
                    </div>
                </div>

                <div class="accordion faq-accordion" id="faqPengajuan">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#pengajuan1">
                                Apa saja dokumen yang perlu disiapkan?
                            </button>
                        </h2>

                        <div id="pengajuan1" class="accordion-collapse collapse"
                            data-bs-parent="#faqPengajuan">
                            <div class="accordion-body">
                                Dokumen persyaratan dapat berbeda sesuai jenis
                                pengajuan PKL atau magang. Silakan melihat halaman
                                <a href="{{ route('pkl') }}">Informasi PKL</a>
                                atau
                                <a href="{{ route('magang') }}">Informasi Magang</a>
                                untuk mengetahui persyaratan yang perlu disiapkan.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#pengajuan2">
                                Bagaimana cara mengajukan PKL atau magang?
                            </button>
                        </h2>

                        <div id="pengajuan2" class="accordion-collapse collapse"
                            data-bs-parent="#faqPengajuan">
                            <div class="accordion-body">
                                Calon peserta dapat mengikuti tahapan pengajuan
                                yang telah ditentukan dan bisa langsung melakukan pendaftaran.
                                Informasi lebih lanjut mengenai pengajuan dapat dilihat pada halaman
                                <a href="{{ route('pendaftaran') }}">Informasi dan Pendaftaran</a>.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#pengajuan3">
                                Apakah pengajuan dapat dilakukan secara individu?
                            </button>
                        </h2>

                        <div id="pengajuan3" class="accordion-collapse collapse"
                            data-bs-parent="#faqPengajuan">
                            <div class="accordion-body">
                                Ketentuan pengajuan secara individu maupun kelompok dapat dilakukan
                                dengan menyesuaikan kebijakan yang berlaku.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Pelaksanaan --}}
            <div class="faq-category">
                <div class="faq-category-heading">
                    <div class="faq-category-icon green">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div>
                        <h5>Pelaksanaan dan Penempatan</h5>
                        <p>Informasi kegiatan selama PKL dan magang.</p>
                    </div>
                </div>

                <div class="accordion faq-accordion" id="faqPelaksanaan">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#pelaksanaan1">
                                Di mana lokasi pelaksanaan PKL atau magang?
                            </button>
                        </h2>

                        <div id="pelaksanaan1" class="accordion-collapse collapse"
                            data-bs-parent="#faqPelaksanaan">
                            <div class="accordion-body">
                                Lokasi penempatan menyesuaikan kebutuhan kegiatan
                                dan kebijakan Trans Banyumas. Beberapa lingkungan
                                kerja dapat mencakup kegiatan operasional bus,
                                lingkungan perkantoran, serta pelayanan pengguna.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#pelaksanaan2">
                                Apakah peserta dapat memilih lokasi penempatan?
                            </button>
                        </h2>

                        <div id="pelaksanaan2" class="accordion-collapse collapse"
                            data-bs-parent="#faqPelaksanaan">
                            <div class="accordion-body">
                                Penempatan peserta disesuaikan dengan kebutuhan
                                dan pertimbangan pihak Trans Banyumas.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#pelaksanaan3">
                                Bagaimana cara mengetahui status pengajuan?
                            </button>
                        </h2>

                        <div id="pelaksanaan3" class="accordion-collapse collapse"
                            data-bs-parent="#faqPelaksanaan">
                            <div class="accordion-body">
                                Informasi status pengajuan dapat diperoleh melalui menu cek status
                                dengan memasukkan nomor pengajuan dan kode akses yang telah diberikan
                                satu kali setelah pengajuan.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- Contact CTA --}}
        <div class="faq-contact">
            <div class="faq-contact-icon">
                <i class="bi bi-chat-dots"></i>
            </div>

            <h3>Masih Memiliki Pertanyaan?</h3>

            <p>
                Jika informasi yang dicari belum tersedia, silakan
                hubungi kontak person untuk mendapatkan bantuan lebih lanjut.
            </p>

            <a href="https://api.whatsapp.com/"
                target="_blank"
                rel="noopener noreferrer"
                class="faq-contact-button">
                    Hubungi Kami
                <i class="bi bi-arrow-up-right ms-2"></i>
            </a>
        </div>

    </div>

</section>

@endsection
