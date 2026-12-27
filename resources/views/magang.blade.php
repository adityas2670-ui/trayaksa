
@extends('layouts.app')

@section('title', 'Informasi Magang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/magang.css') }}">
@endpush

@section('content')

<main class="info-page">
    <div class="container info-container">

        <a href="{{ route('pendaftaran') }}" class="btn-kembali-magang">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <!-- HEADER HALAMAN -->
        <div class="info-header">
            <h1>Program Magang</h1>
            <p>
                Informasi bagi mahasiswa yang ingin memperoleh
                pengalaman kerja dan melaksanakan program magang
                di lingkungan Trans Banyumas.
            </p>
        </div>


{{-- CARD INFORMASI PENERIMAAN MAGANG --}}
<div class="admission-card">

    {{-- HEADER CARD --}}
    <div class="admission-header">

        <div class="admission-main-icon">
            <i class="bi bi-megaphone"></i>
        </div>

        <div class="admission-header-content">
            <span>PENERIMAAN PESERTA</span>
            <h3>Informasi Penerimaan Magang</h3>
            {{-- <p>
                Informasi kesempatan bagi mahasiswa perguruan tinggi
                yang ingin melaksanakan kegiatan magang untuk
                memperoleh pengalaman dan wawasan kerja di
                lingkungan Trans Banyumas.
            </p> --}}
        </div>

    </div>

    {{-- INFORMASI PESERTA --}}
    <div class="admission-information">

        <div class="admission-info-item">
            <i class="bi bi-mortarboard"></i>
            <h4>Sasaran Peserta</h4>
            <p>
                Mahasiswa aktif dari perguruan tinggi
                yang ingin melaksanakan kegiatan magang.
            </p>
        </div>

        <div class="admission-info-item">
            <i class="bi bi-calendar3"></i>
            <h4>Periode Penerimaan</h4>
            <p>
                Menyesuaikan jadwal pengajuan dan
                kesepakatan dengan pihak instansi.
            </p>
        </div>

        <div class="admission-info-item">
            <i class="bi bi-people"></i>
            <h4>Kuota Peserta</h4>
            <p>
                Menyesuaikan kebutuhan dan
                ketersediaan tempat magang.
            </p>
        </div>

    </div>

    {{-- CATATAN --}}
    <div class="admission-information-note">
        <i class="bi bi-info-circle"></i>
        <p>
            Informasi penerimaan dapat berubah sesuai kebijakan
            dan ketersediaan tempat di Trans Banyumas.
        </p>
    </div>

</div>


        <!-- PERSYARATAN DAN KETENTUAN -->

{{-- INFORMASI PERSYARATAN DAN KETENTUAN MAGANG --}}
<div class="pkl-detail-wrapper">

    {{-- PERSYARATAN MAGANG --}}
    <div class="pkl-detail-item">

        <div class="pkl-detail-icon icon-document">
            <i class="bi bi-file-earmark-text"></i>
        </div>

        <span class="pkl-detail-label">DOKUMEN MAHASISWA</span>

        <h3>Persyaratan Magang</h3>

        <p>
            Ketahui dokumen dan persyaratan yang perlu
            dipersiapkan sebelum mengajukan kegiatan magang.
        </p>

        <button class="pkl-detail-button"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#detailPersyaratanMagang"
                aria-expanded="false"
                aria-controls="detailPersyaratanMagang">
            Lihat Persyaratan
            <i class="bi bi-arrow-right"></i>
        </button>

        <div class="collapse" id="detailPersyaratanMagang">
            <div class="pkl-expanded-content">


            <h4>Dokumen yang harus disiapkan</h4>

            <ul>
                @forelse ($persyaratanPengajuan as $item)
                    <li>
                        <strong>{{ $item->nama_persyaratan }}</strong>
                        @if ($item->keterangan)
                            — {{ $item->keterangan }}
                        @endif
                        <br>
                        <small>
                            Diunggah satu kali untuk setiap pengajuan oleh ketua
                            kelompok atau peserta mandiri.
                        </small>
                    </li>
                @empty
                    <li>Belum ada persyaratan dokumen pengajuan.</li>
                @endforelse

                @forelse ($persyaratanPeserta as $item)
                    <li>
                        <strong>{{ $item->nama_persyaratan }}</strong>
                        @if ($item->keterangan)
                            — {{ $item->keterangan }}
                        @endif
                        <br>
                        <small>
                            Wajib diunggah oleh setiap peserta magang.
                        </small>
                    </li>
                @empty
                    <li>Belum ada persyaratan dokumen peserta.</li>
                @endforelse
            </ul>


                <h4>Persyaratan calon peserta</h4>

                <ul>
                    <li>Berstatus sebagai mahasiswa aktif.</li>
                    <li>Berasal dari perguruan tinggi yang mengajukan kegiatan magang.</li>
                    <li>Memiliki tujuan dan rencana kegiatan magang yang jelas.</li>
                    <li>Memenuhi ketentuan administrasi yang ditetapkan.</li>
                </ul>

                {{-- <div class="pkl-detail-note">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Contoh persyaratan, perlu disesuaikan dengan
                        ketentuan resmi Trans Banyumas.
                    </span>
                </div> --}}

            </div>
        </div>

    </div>


    <div class="pkl-detail-divider"></div>


    {{-- KETENTUAN MAGANG --}}
    <div class="pkl-detail-item">

        <div class="pkl-detail-icon icon-rules">
            <i class="bi bi-clipboard-check"></i>
        </div>

        <span class="pkl-detail-label">ATURAN PELAKSANAAN</span>

        <h3>Ketentuan Magang</h3>

        <p>
            Pahami tata tertib dan tanggung jawab selama
            melaksanakan kegiatan magang di lingkungan instansi.
        </p>

        <button class="pkl-detail-button"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#detailKetentuanMagang"
                aria-expanded="false"
                aria-controls="detailKetentuanMagang">
            Lihat Ketentuan
            <i class="bi bi-arrow-right"></i>
        </button>

        <div class="collapse" id="detailKetentuanMagang">
            <div class="pkl-expanded-content">

                <h4>Tata tertib peserta</h4>

                <ul>
                    <li>Mematuhi peraturan dan kebijakan yang berlaku di lingkungan instansi.</li>
                    <li>Menjaga kedisiplinan dan ketepatan waktu.</li>
                    <li>Menggunakan pakaian yang sopan dan sesuai ketentuan.</li>
                    <li>Menjaga etika, sikap, dan komunikasi selama kegiatan.</li>
                    <li>Menjaga kerahasiaan informasi internal instansi.</li>
                </ul>

                <h4>Pelaksanaan kegiatan</h4>

                <ul>
                    <li>Melaksanakan kegiatan sesuai rencana dan bidang penempatan.</li>
                    <li>Mengikuti arahan pembimbing atau petugas yang bertanggung jawab.</li>
                    <li>Berpartisipasi dalam kegiatan sesuai tugas yang diberikan.</li>
                    <li>Menyelesaikan tugas dan tanggung jawab dengan baik.</li>
                    <li>Menyusun laporan kegiatan magang sesuai ketentuan perguruan tinggi.</li>
                </ul>

                {{-- <div class="pkl-detail-note">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Contoh ketentuan, perlu dikonfirmasi dengan
                        aturan resmi dan kebijakan Trans Banyumas.
                    </span>
                </div> --}}

            </div>
        </div>

    </div>

</div>


{{-- TOMBOL PENGAJUAN MAGANG --}}
<div class="magang-registration-cta">
    <div>
        <h3>Siap Mengajukan Magang?</h3>
        <p>
            Lengkapi formulir pengajuan dan persiapkan dokumen
            persyaratan untuk memulai proses pendaftaran.
        </p>
    </div>

    <a href="{{ route('magang.create') }}">
        Ajukan Magang
        <i class="bi bi-arrow-right"></i>
    </a>
</div>


    </div>
</main>


@endsection
