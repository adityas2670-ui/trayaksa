@extends('layouts.app')

@section('title', 'Hasil Pelacakan Pengajuan - Trayaksa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengajuan-tracking.css') }}">
@endpush

@section('content')
<main class="tracking-page">
    <div class="container">
        <div class="tracking-card result-card">

            <span class="tracking-eyebrow">HASIL PELACAKAN</span>

            <h1>Informasi Pengajuan</h1>

            <p class="tracking-description">
                Berikut informasi terbaru mengenai pengajuan
                {{ $jenisPengajuan }} kamu.
            </p>

            @php
                $statusLabel = [
                    'menunggu' => 'Menunggu Pemeriksaan',
                    'diproses' => 'Sedang Diproses',
                    'diterima' => 'Diterima',
                    'ditolak' => 'Ditolak',
                ];

                $statusClass = [
                    'menunggu' => 'status-waiting',
                    'diproses' => 'status-processing',
                    'diterima' => 'status-accepted',
                    'ditolak' => 'status-rejected',
                ];

                $statusPenerimaanLabel = [
                    'menunggu' => 'Menunggu Keputusan',
                    'diterima' => 'Diterima',
                    'ditolak' => 'Ditolak',
                ];

                $statusPenerimaanClass = [
                    'menunggu' => 'status-waiting',
                    'diterima' => 'status-accepted',
                    'ditolak' => 'status-rejected',
                ];
            @endphp

            {{-- Status Pengajuan --}}
            <div class="result-status">
                <span>Status Pengajuan</span>

                <strong class="status-badge {{ $statusClass[$pengajuan->status] ?? 'status-waiting' }}">
                    {{ $statusLabel[$pengajuan->status] ?? ucfirst($pengajuan->status) }}
                </strong>
            </div>

            {{-- Informasi Dasar Pengajuan --}}
            <div class="result-details">

                <div class="result-item">
                    <span>Nomor Pengajuan</span>
                    <strong>{{ $pengajuan->nomor_pengajuan }}</strong>
                </div>

                <div class="result-item">
                    <span>Jenis Pengajuan</span>
                    <strong>{{ $jenisPengajuan }}</strong>
                </div>

                <div class="result-item">
                    <span>Nama Instansi</span>
                    <strong>
                        {{ $jenisPengajuan === 'PKL'
                            ? $pengajuan->nama_sekolah
                            : $pengajuan->nama_universitas }}
                    </strong>
                </div>

                <div class="result-item">
                    <span>Tanggal Pengajuan</span>
                    <strong>{{ $pengajuan->created_at?->format('d F Y') ?? '-' }}</strong>
                </div>

                <div class="result-item">
                    <span>Periode yang Diajukan</span>
                    <strong>
                        {{ $pengajuan->tanggal_mulai?->format('d F Y') ?? '-' }}
                        -
                        {{ $pengajuan->tanggal_selesai?->format('d F Y') ?? '-' }}
                    </strong>
                </div>

                @if($pengajuan->tanggal_mulai_resmi || $pengajuan->tanggal_selesai_resmi)
                    <div class="result-item">
                        <span>Jadwal Resmi</span>
                        <strong>
                            {{ $pengajuan->tanggal_mulai_resmi?->format('d F Y') ?? '-' }}
                            -
                            {{ $pengajuan->tanggal_selesai_resmi?->format('d F Y') ?? '-' }}
                        </strong>
                    </div>
                @endif

            </div>

            {{-- Catatan Admin Pengajuan --}}
            @if($pengajuan->catatan_admin)
                <div class="admin-note">
                    <div class="admin-note-heading">
                        <i class="bi bi-chat-left-text"></i>
                        Catatan dari Admin
                    </div>

                    <p>{{ $pengajuan->catatan_admin }}</p>
                </div>
            @endif

            {{-- Informasi Khusus Magang --}}
            @if($jenisPengajuan === 'Magang' && $pengajuan->status === 'diterima')

                <div class="tracking-peserta-section">

                    <div class="tracking-section-heading">
                        <h3>Keputusan Penerimaan Peserta</h3>
                        <p>
                            Berikut hasil keputusan penerimaan masing-masing
                            peserta Magang.
                        </p>
                    </div>

                    @foreach($pengajuan->peserta as $index => $peserta)

                        @php
                            $statusPeserta = $peserta->status_penerimaan ?? 'menunggu';

                            $labelPeserta = $statusPenerimaanLabel[$statusPeserta]
                                ?? ucfirst($statusPeserta);

                            $classPeserta = $statusPenerimaanClass[$statusPeserta]
                                ?? 'status-waiting';

                            $penempatanAktif = $peserta->penempatanAktif->first();
                        @endphp

                        <div class="tracking-peserta-item">

                            <div class="tracking-peserta-header">

                                <div>
                                    <span class="tracking-peserta-number">
                                        Peserta {{ $index + 1 }}
                                    </span>

                                    <h4>{{ $peserta->nama_lengkap }}</h4>

                                    @if($pengajuan->jenis_pengajuan === 'kelompok' && $peserta->is_ketua)
                                        <span class="tracking-ketua">
                                            Ketua Kelompok
                                        </span>
                                    @endif
                                </div>

                                <strong class="status-badge {{ $classPeserta }}">
                                    {{ $labelPeserta }}
                                </strong>

                            </div>

                            <div class="tracking-peserta-details">

                                <div>
                                    <span>NIM</span>
                                    <strong>{{ $peserta->nim ?: '-' }}</strong>
                                </div>

                                <div>
                                    <span>Fakultas</span>
                                    <strong>{{ $peserta->fakultas ?: '-' }}</strong>
                                </div>

                                <div>
                                    <span>Program Studi</span>
                                    <strong>{{ $peserta->program_studi ?: '-' }}</strong>
                                </div>

                            </div>

                            {{-- Catatan keputusan peserta --}}
                            @if($peserta->catatan_admin)
                                <div class="tracking-catatan-peserta">
                                    <strong>
                                        <i class="bi bi-chat-left-text"></i>
                                        Catatan Admin
                                    </strong>

                                    <p>{{ $peserta->catatan_admin }}</p>
                                </div>
                            @endif

                        </div>

                    @endforeach

                </div>

            @elseif($jenisPengajuan === 'Magang' && $pengajuan->status === 'menunggu')

                <div class="tracking-help">
                    <i class="bi bi-info-circle"></i>
                    <p>
                        Keputusan penerimaan peserta akan ditampilkan setelah
                        pengajuan Magang selesai diperiksa dan disetujui.
                    </p>
                </div>

            @endif

            {{-- Informasi Bantuan --}}
            <div class="tracking-help">
                <i class="bi bi-info-circle"></i>
                <p>
                    Informasi ini menampilkan status terbaru yang tercatat
                    pada sistem. Silakan periksa kembali secara berkala
                    untuk mengetahui perkembangan pengajuan.
                </p>
            </div>

            <a href="{{ route('pengajuan.cek') }}" class="tracking-primary-button">
                <i class="bi bi-search"></i>
                Cek Pengajuan Lain
            </a>

        </div>
    </div>
</main>
@endsection
