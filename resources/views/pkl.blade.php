
@extends('layouts.app')

@section('title', 'Informasi PKL')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pkl.css') }}">
@endpush

@section('content')

<main class="info-page">
    <div class="container info-container">

        <a href="{{ route('pendaftaran') }}" class="btn-kembali-pkl">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <!-- HEADER HALAMAN -->
        <div class="info-header">
            <h1>Praktik Kerja Lapangan</h1>
            <p>
                Informasi bagi siswa SMK yang ingin melaksanakan
                Praktik Kerja Lapangan di lingkungan Trans Banyumas.
            </p>
        </div>


{{-- CARD INFORMASI PENERIMAAN --}}
<div class="admission-card">

    {{-- HEADER CARD --}}
    <div class="admission-header">

        <div class="admission-main-icon">
            <i class="bi bi-megaphone"></i>
        </div>

        <div class="admission-header-content">
            <span>PENERIMAAN PESERTA</span>
            <h3>Informasi Penerimaan PKL</h3>
            {{-- <p>
                Informasi kesempatan bagi siswa sekolah yang ingin
                melaksanakan Praktik Kerja Lapangan (PKL) di
                lingkungan Trans Banyumas.
            </p> --}}
        </div>

    </div>

    {{-- INFORMASI PESERTA --}}
    <div class="admission-information">

        <div class="admission-info-item">
            <i class="bi bi-mortarboard"></i>
            <h4>Sasaran Peserta</h4>
            <p>SMK Jurusan: TKR, TBSM, AKL, RPL, TKJ, dan lainnya.</p>
        </div>

        <div class="admission-info-item">
            <i class="bi bi-calendar3"></i>
            <h4>Periode Penerimaan</h4>
            <p>Januari – Juni 2027</p>
        </div>

        <div class="admission-info-item">
            <i class="bi bi-people"></i>
            <h4>Kuota Peserta</h4>
            <p>Maksimal 10 peserta per periode.</p>
        </div>

    </div>

    {{-- CATATAN --}}
    <div class="admission-information-note">
        <i class="bi bi-info-circle"></i>
        <p>
            Informasi penerimaan dapat berubah sesuai kebijakan
            dan ketersediaan tempat.
        </p>
    </div>

</div>



{{-- INFORMASI PERSYARATAN DAN KETENTUAN PKL --}}
<div class="pkl-detail-wrapper">

    {{-- PERSYARATAN PKL --}}
    <div class="pkl-detail-item">

        <div class="pkl-detail-icon icon-document">
            <i class="bi bi-file-earmark-text"></i>
        </div>

        <span class="pkl-detail-label">DOKUMEN PESERTA</span>

        <h3>Persyaratan PKL</h3>

        <p>
            Ketahui dokumen dan persyaratan yang perlu
            dipersiapkan sebelum mengajukan PKL.
        </p>

        <button class="pkl-detail-button"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#detailPersyaratan"
                aria-expanded="false"
                aria-controls="detailPersyaratan">
            Lihat Persyaratan
            <i class="bi bi-arrow-right"></i>
        </button>

        <div class="collapse" id="detailPersyaratan">
            <div class="pkl-expanded-content">


<h4>Dokumen yang harus disiapkan</h4>

@if ($persyaratan->where('target', 'pengajuan')->isNotEmpty())
    <ul>
        @foreach ($persyaratan->where('target', 'pengajuan') as $item)
            <li>
                <strong>{{ $item->nama_persyaratan }}</strong>

                @if ($item->deskripsi)
                    <br>
                    {{ $item->deskripsi }}
                @endif

                @if ($item->format_file)
                    <br>
                    <small>
                        Format:
                        {{ strtoupper(implode(', ', $item->format_file)) }}
                    </small>
                @endif

                @if ($item->wajib)
                    <span>(Wajib)</span>
                @else
                    <span>(Opsional)</span>
                @endif
            </li>
        @endforeach
    </ul>
@else
    <p>Belum ada persyaratan dokumen pengajuan.</p>
@endif

<h4>Dokumen setiap peserta</h4>

@if ($persyaratan->where('target', 'peserta')->isNotEmpty())
    <ul>
        @foreach ($persyaratan->where('target', 'peserta') as $item)
            <li>
                <strong>{{ $item->nama_persyaratan }}</strong>

                @if ($item->deskripsi)
                    <br>
                    {{ $item->deskripsi }}
                @endif

                @if ($item->format_file)
                    <br>
                    <small>
                        Format:
                        {{ strtoupper(implode(', ', $item->format_file)) }}
                    </small>
                @endif

                @if ($item->wajib)
                    <span>(Wajib)</span>
                @else
                    <span>(Opsional)</span>
                @endif
            </li>
        @endforeach
    </ul>
@else
    <p>Belum ada persyaratan dokumen peserta.</p>
@endif


                <h4>Persyaratan calon peserta</h4>

                <ul>
                    <li>Berstatus sebagai siswa aktif.</li>
                    <li>Berasal dari sekolah yang mengajukan kegiatan PKL.</li>
                    <li>Memenuhi ketentuan administrasi yang ditetapkan.</li>
                </ul>

                {{-- <div class="pkl-detail-note">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Contoh isi, perlu disesuaikan dengan persyaratan resmi Trans Banyumas.
                    </span>
                </div> --}}

            </div>
        </div>

    </div>


    <div class="pkl-detail-divider"></div>


    {{-- KETENTUAN PKL --}}
    <div class="pkl-detail-item">

        <div class="pkl-detail-icon icon-rules">
            <i class="bi bi-clipboard-check"></i>
        </div>

        <span class="pkl-detail-label">ATURAN PELAKSANAAN</span>

        <h3>Ketentuan PKL</h3>

        <p>
            Pelajari tata tertib dan ketentuan yang berlaku
            selama mengikuti kegiatan PKL.
        </p>

        <button class="pkl-detail-button"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#detailKetentuan"
                aria-expanded="false"
                aria-controls="detailKetentuan">
            Lihat Ketentuan
            <i class="bi bi-arrow-right"></i>
        </button>

        <div class="collapse" id="detailKetentuan">
            <div class="pkl-expanded-content">

                <h4>Tata tertib peserta</h4>

                <ul>
                    <li>Mematuhi peraturan yang berlaku di lingkungan instansi.</li>
                    <li>Menjaga kedisiplinan dan ketepatan waktu.</li>
                    <li>Menggunakan pakaian sesuai ketentuan.</li>
                    <li>Menjaga sikap dan sopan santun selama kegiatan.</li>
                </ul>

                <h4>Pelaksanaan kegiatan</h4>

                <ul>
                    <li>Mengikuti arahan pembimbing atau petugas terkait.</li>
                    <li>Melaksanakan tugas sesuai bidang penempatan.</li>
                    <li>Menjaga fasilitas dan lingkungan kerja.</li>
                    <li>Bertanggung jawab terhadap tugas yang diberikan.</li>
                </ul>

                {{-- <div class="pkl-detail-note">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Contoh isi, perlu dikonfirmasi dengan aturan resmi instansi.
                    </span>
                </div> --}}

            </div>
        </div>

    </div>

    <div class="pkl-registration-cta">
        <h3>Siap Mengajukan PKL?</h3>
        <p>
            Pastikan seluruh persyaratan telah dipersiapkan.
            Silakan lanjutkan ke formulir pengajuan PKL.
        </p>

        <a href="{{ route('pkl.create') }}" class="btn-daftar-pkl">
            Daftar PKL
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

</div>

    </div>
</main>

@endsection
