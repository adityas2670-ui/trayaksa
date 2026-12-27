
@extends('layouts.app')

@section('title', 'Prosedur Pengajuan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/prosedur.css') }}">
@endpush

@section('content')

<section class="procedure-page">

    {{-- HEADER --}}
    <div class="procedure-hero">
        <div class="procedure-container">
            <div class="procedure-hero-content">
                <span class="procedure-label">
                    <i class="bi bi-signpost-2"></i>
                    PANDUAN PENGAJUAN
                </span>

                <h1>Langkah Mudah Memulai<br>
                    Pengalaman <span>PKL dan Magang</span>
                </h1>

                <p>
                    Pelajari tahapan pengajuan PKL dan magang di lingkungan
                    Trans Banyumas agar proses persiapan hingga pengajuan
                    dapat dilakukan dengan lebih terarah.
                </p>

                <a href="#alur-pengajuan" class="procedure-hero-button">
                    Lihat Tahapan Pengajuan
                    <i class="bi bi-arrow-down"></i>
                </a>
            </div>

            <div class="procedure-hero-visual">
                <div class="procedure-visual-icon">
                    <i class="bi bi-clipboard2-check"></i>
                </div>
                <div class="procedure-visual-card">
                    <span>Persiapkan Langkahmu</span>
                    <h4>Mulai Pengajuan</h4>
                    <div class="procedure-progress">
                        <span></span>
                    </div>
                    <small>Persiapan menuju pengalaman kerja</small>
                </div>
                <div class="procedure-floating-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
        </div>
    </div>


    {{-- ALUR PENGAJUAN --}}
    <section class="procedure-section" id="alur-pengajuan">
        <div class="procedure-container">

            <div class="procedure-section-heading">
                <span class="procedure-label">TAHAPAN PENGAJUAN</span>
                <h2>Bagaimana Proses Pengajuannya?</h2>
                <p>
                    Ikuti tahapan berikut untuk memahami proses pengajuan
                    PKL maupun magang di Trans Banyumas.
                </p>
            </div>

            <div class="procedure-timeline">

                <div class="timeline-item">
                    <div class="timeline-number">01</div>
                    <div class="timeline-content">
                        <span class="timeline-tag">TAHAP PERSIAPAN</span>
                        <h3>Cari Informasi dan Pahami Ketentuan</h3>
                        <p>
                            Pelajari informasi penerimaan PKL dan magang,
                            termasuk ketentuan peserta, periode pelaksanaan,
                            serta bidang kegiatan yang tersedia.
                        </p>
                    </div>
                    <div class="timeline-icon">
                        <i class="bi bi-search"></i>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-number">02</div>
                    <div class="timeline-content">
                        <span class="timeline-tag">TAHAP PERSIAPAN</span>
                        <h3>Siapkan Dokumen Pengajuan</h3>
                        <p>
                            Persiapkan surat pengantar dari sekolah atau
                            perguruan tinggi serta dokumen pendukung lain
                            sesuai ketentuan yang berlaku.
                        </p>
                    </div>
                    <div class="timeline-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-number">03</div>
                    <div class="timeline-content">
                        <span class="timeline-tag">TAHAP PENGAJUAN</span>
                        <h3>Hubungi Kontak yang Bersangkutan</h3>
                        <p>
                            Lakukan komunikasi dengan pihak atau kontak
                            person yang menangani pengajuan untuk memperoleh
                            informasi mengenai mekanisme penyampaian berkas.
                        </p>
                    </div>
                    <div class="timeline-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-number">04</div>
                    <div class="timeline-content">
                        <span class="timeline-tag">TAHAP PENGAJUAN</span>
                        <h3>Serahkan Surat Permohonan</h3>
                        <p>
                            Sampaikan surat permohonan beserta dokumen
                            pendukung melalui mekanisme yang telah
                            diinformasikan oleh pihak terkait.
                        </p>
                    </div>
                    <div class="timeline-icon">
                        <i class="bi bi-send-check"></i>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-number">05</div>
                    <div class="timeline-content">
                        <span class="timeline-tag">TAHAP KONFIRMASI</span>
                        <h3>Tunggu Proses Pemeriksaan dan Konfirmasi</h3>
                        <p>
                            Pihak terkait akan melakukan pemeriksaan
                            pengajuan. Pantau informasi dan ikuti arahan
                            selanjutnya apabila terdapat dokumen atau
                            informasi yang perlu dilengkapi.
                        </p>
                    </div>
                    <div class="timeline-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-number">06</div>
                    <div class="timeline-content">
                        <span class="timeline-tag">TAHAP AKHIR</span>
                        <h3>Terima Informasi Hasil Pengajuan</h3>
                        <p>
                            Setelah memperoleh informasi hasil pengajuan,
                            ikuti arahan mengenai jadwal, penempatan,
                            dan persiapan pelaksanaan PKL atau magang.
                        </p>
                    </div>
                    <div class="timeline-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- DOKUMEN --}}
    <section class="procedure-documents">
        <div class="procedure-container">
            <div class="procedure-section-heading">
                <span class="procedure-label">PERSIAPAN BERKAS</span>
                <h2>Dokumen yang Perlu Dipersiapkan</h2>
                <p>
                    Berikut beberapa dokumen yang umumnya diperlukan
                    dalam proses pengajuan.
                </p>
            </div>

            <div class="document-grid">

                <div class="document-card document-primary">
                    <div class="document-icon">
                        <i class="bi bi-envelope-paper"></i>
                    </div>
                    <h3>Surat Pengantar</h3>
                    <p>
                        Surat resmi dari sekolah atau perguruan tinggi
                        yang berisi permohonan pelaksanaan PKL atau magang.
                    </p>
                    <span>Dokumen utama</span>
                </div>

                <div class="document-card">
                    <div class="document-icon">
                        <i class="bi bi-person-vcard"></i>
                    </div>
                    <h3>Identitas Peserta</h3>
                    <p>
                        Informasi identitas peserta seperti nama,
                        asal institusi pendidikan, dan data pendukung
                        sesuai permintaan.
                    </p>
                    <span>Data peserta</span>
                </div>

                <div class="document-card">
                    <div class="document-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <h3>Informasi Periode</h3>
                    <p>
                        Rencana waktu pelaksanaan serta durasi kegiatan
                        PKL atau magang yang diajukan.
                    </p>
                    <span>Jadwal kegiatan</span>
                </div>

                <div class="document-card">
                    <div class="document-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <h3>Dokumen Pendukung</h3>
                    <p>
                        Berkas tambahan lainnya apabila diminta oleh
                        pihak yang menangani proses pengajuan.
                    </p>
                    <span>Sesuai ketentuan</span>
                </div>

            </div>

            <div class="document-note">
                <i class="bi bi-info-circle-fill"></i>
                <p>
                    <strong>Perhatian:</strong> Daftar di atas merupakan
                    gambaran umum. Persyaratan dan dokumen yang harus
                    diserahkan dapat berbeda sesuai kebijakan penerimaan
                    Trans Banyumas. Pastikan melakukan konfirmasi terlebih dahulu.
                </p>
            </div>
        </div>
    </section>


    {{-- JENIS PENGAJUAN --}}
    <section class="procedure-section">
        <div class="procedure-container">

            <div class="procedure-section-heading">
                <span class="procedure-label">JENIS PROGRAM</span>
                <h2>Kenali Jalur Pengajuanmu</h2>
                <p>
                    Proses pengajuan disesuaikan dengan status peserta
                    dan asal institusi pendidikan.
                </p>
            </div>

            <div class="program-guide-grid">

                <div class="program-guide-card">
                    <div class="program-guide-top">
                        <div class="program-guide-icon">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <span>UNTUK SISWA</span>
                    </div>

                    <h3>Pengajuan PKL</h3>

                    <p>
                        Ditujukan bagi siswa SMK yang ingin memperoleh
                        pengalaman praktik kerja secara langsung
                        di lingkungan operasional Trans Banyumas.
                    </p>

                    <ul>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Koordinasi dengan pihak sekolah.
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Mempersiapkan surat pengantar PKL.
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Mengikuti ketentuan penerimaan peserta.
                        </li>
                    </ul>

                    <a href="{{ route('pkl') }}">
                        Lihat Informasi PKL
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="program-guide-card program-guide-magang">
                    <div class="program-guide-top">
                        <div class="program-guide-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <span>UNTUK MAHASISWA</span>
                    </div>

                    <h3>Pengajuan Magang</h3>

                    <p>
                        Ditujukan bagi mahasiswa perguruan tinggi
                        yang ingin mengembangkan pengetahuan dan
                        keterampilan melalui pengalaman kerja.
                    </p>

                    <ul>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Koordinasi dengan pihak perguruan tinggi.
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Mempersiapkan surat permohonan magang.
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Mengikuti ketentuan penerimaan peserta.
                        </li>
                    </ul>

                    <a href="{{ route('magang') }}">
                        Lihat Informasi Magang
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>


    {{-- TIPS --}}
    <section class="procedure-tips">
        <div class="procedure-container">
            <div class="tips-content">
                <div class="tips-icon">
                    <i class="bi bi-lightbulb"></i>
                </div>

                <div>
                    <span class="procedure-label">TIPS PENGAJUAN</span>
                    <h2>Persiapkan Pengajuan dengan Baik</h2>
                    <p>
                        Pastikan informasi yang disampaikan sudah benar,
                        dokumen telah dipersiapkan, dan komunikasi dengan
                        pihak terkait dilakukan secara jelas dan sopan.
                        Jangan ragu untuk bertanya apabila terdapat
                        tahapan yang belum dipahami.
                    </p>
                </div>
            </div>
        </div>
    </section>


    {{-- KONTAK --}}
    <section class="procedure-contact">
        <div class="procedure-container">
            <div class="procedure-contact-inner">
                <div>
                    <span>MASIH ADA YANG INGIN DITANYAKAN?</span>
                    <h2>Butuh Informasi Lebih Lanjut?</h2>
                    <p>
                        Hubungi kontak person untuk memperoleh informasi
                        lebih lanjut mengenai pengajuan PKL dan magang.
                    </p>
                </div>

                <a href="{{ route('beranda') }}#kontak">
                    Hubungi Kontak Person
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

</section>

@endsection
