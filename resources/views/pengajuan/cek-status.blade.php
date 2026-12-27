@extends('layouts.app')

@section('title', 'Cek Status Pengajuan - Trayaksa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengajuan-tracking.css') }}">
@endpush

@section('content')
<main class="tracking-page">
    <div class="container">
        <div class="tracking-card">

            <span class="tracking-eyebrow">PELACAKAN PENGAJUAN</span>

            <h1>Cek Status Pengajuan</h1>

            <p class="tracking-description">
                Masukkan nomor pengajuan dan kode akses yang kamu
                dapatkan setelah mengirim formulir PKL atau Magang.
            </p>

            @if(session('error'))
                <div class="tracking-alert">
                    <i class="bi bi-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="tracking-alert">
                    <i class="bi bi-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('pengajuan.cek.proses') }}"
                method="POST">
                @csrf

                <div class="tracking-form-group">
                    <label for="nomor_pengajuan">
                        Nomor Pengajuan
                    </label>

                    <input
                        type="text"
                        id="nomor_pengajuan"
                        name="nomor_pengajuan"
                        value="{{ old('nomor_pengajuan') }}"
                        placeholder="Contoh: PKL-20261225-ABCDE"
                        required
                    >
                </div>

                <div class="tracking-form-group">
                    <label for="kode_akses">
                        Kode Akses
                    </label>

                    <input
                        type="text"
                        id="kode_akses"
                        name="kode_akses"
                        placeholder="Masukkan 8 karakter kode akses"
                        maxlength="50"
                        autocomplete="off"
                        required
                    >
                </div>

                <button type="submit" class="tracking-primary-button">
                    <i class="bi bi-search"></i>
                    Periksa Status Pengajuan
                </button>
            </form>

            <div class="tracking-help">
                <i class="bi bi-info-circle"></i>
                <p>
                    Pastikan nomor pengajuan dan kode akses yang
                    dimasukkan sudah benar. Jika mengalami kesulitan,
                    silakan hubungi kontak person Trans Banyumas.
                </p>
            </div>

        </div>
    </div>
</main>
@endsection
