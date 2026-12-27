@extends('layouts.app')

@section('title', 'Pengajuan Berhasil - Trayaksa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengajuan-tracking.css') }}">
@endpush

@section('content')
<main class="tracking-page">
    <div class="container">
        <div class="tracking-card confirmation-card">

            <div class="confirmation-icon">
                <i class="bi bi-check-lg"></i>
            </div>

            <span class="tracking-eyebrow">PENGAJUAN BERHASIL</span>

            <h1>Pengajuan Berhasil Dikirim!</h1>

            <p class="tracking-description">
                Pengajuan {{ session('jenis_pengajuan') }} kamu telah berhasil
                dikirim dan akan diperiksa oleh admin Trans Banyumas.
            </p>

            <div class="credential-group">
                <label>Nomor Pengajuan</label>

                <div class="credential-value">
                    <strong>{{ session('nomor_pengajuan') }}</strong>

                    <button type="button"
                        class="copy-button"
                        onclick="salinTeks('{{ session('nomor_pengajuan') }}', this)">
                        <i class="bi bi-copy"></i>
                        Salin
                    </button>
                </div>
            </div>

            <div class="credential-group">
                <label>Kode Akses</label>

                <div class="credential-value">
                    <strong>{{ session('kode_akses') }}</strong>

                    <button type="button"
                        class="copy-button"
                        onclick="salinTeks('{{ session('kode_akses') }}', this)">
                        <i class="bi bi-copy"></i>
                        Salin
                    </button>
                </div>
            </div>

            <div class="tracking-warning">
                <i class="bi bi-exclamation-triangle"></i>
                <div>
                    <strong>Simpan informasi ini dengan baik.</strong>
                    <p>
                        Nomor pengajuan dan kode akses diperlukan untuk
                        memeriksa perkembangan pengajuan. Kode akses tidak
                        dapat ditampilkan kembali setelah meninggalkan halaman ini.
                    </p>
                </div>
            </div>

            <a href="{{ route('pengajuan.cek') }}" class="tracking-primary-button">
                Cek Status Pengajuan
                <i class="bi bi-arrow-right"></i>
            </a>

            <a href="{{ route('beranda') }}" class="tracking-back-link">
                Kembali ke Beranda
            </a>

        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    function salinTeks(teks, tombol) {
        navigator.clipboard.writeText(teks).then(() => {
            const teksAwal = tombol.innerHTML;

            tombol.innerHTML = '<i class="bi bi-check2"></i> Tersalin';

            setTimeout(() => {
                tombol.innerHTML = teksAwal;
            }, 1500);
        }).catch(() => {
            alert('Gagal menyalin. Silakan salin secara manual.');
        });
    }
</script>
@endpush
