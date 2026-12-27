
@extends('layouts.admin')

@section('title', 'Kalender - Trayaksa')
@section('page-title', 'Kalender')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-kalender.css') }}">
@endpush

@section('content')

@php
    $daftarBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $namaBulan = $daftarBulan[$bulan];

    $namaHari = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];
@endphp

<main class="kalender-page">

    {{-- Header --}}
    <div class="kalender-header">
        <div class="kalender-header-icon">
            <i class="bi bi-calendar3"></i>
        </div>

        <div>
            <h2>Kalender Kegiatan</h2>
            <p>
                Pantau jadwal pelaksanaan PKL dan Magang secara terpadu.
            </p>
        </div>
    </div>

    {{-- Ringkasan Kalender --}}
    <section class="kalender-summary">

        <div class="kalender-summary-card">
            <div class="summary-icon summary-blue">
                <i class="bi bi-calendar-check"></i>
            </div>

            <div>
                <span>Total Jadwal</span>
                <h3>{{ $ringkasanKalender['total_jadwal'] }}</h3>
                <small>Seluruh jadwal bulan ini</small>
            </div>
        </div>

        <div class="kalender-summary-card">
            <div class="summary-icon summary-orange">
                <i class="bi bi-people"></i>
            </div>

            <div>
                <span>Total Peserta</span>
                <h3>{{ $ringkasanKalender['total_peserta'] }}</h3>
                <small>Peserta PKL dan Magang</small>
            </div>
        </div>

        <div class="kalender-summary-card">
            <div class="summary-icon summary-green">
                <i class="bi bi-play-circle"></i>
            </div>

            <div>
                <span>Sedang Berlangsung</span>
                <h3>{{ $ringkasanKalender['sedang_berlangsung'] }}</h3>
                <small>Jadwal yang aktif saat ini</small>
            </div>
        </div>

        <div class="kalender-summary-card">
            <div class="summary-icon summary-blue">
                <i class="bi bi-mortarboard"></i>
            </div>

            <div>
                <span>Jadwal PKL</span>
                <h3>{{ $ringkasanKalender['total_pkl'] }}</h3>
                <small>Pengajuan PKL</small>
            </div>
        </div>

        <div class="kalender-summary-card">
            <div class="summary-icon summary-orange">
                <i class="bi bi-briefcase"></i>
            </div>

            <div>
                <span>Jadwal Magang</span>
                <h3>{{ $ringkasanKalender['total_magang'] }}</h3>
                <small>Pengajuan Magang</small>
            </div>
        </div>

    </section>

    {{-- Kalender --}}
    <section class="kalender-card">

        {{-- Navigasi Bulan --}}
        <div class="kalender-toolbar">

            <div class="kalender-toolbar-title">
                <h3>{{ $namaBulan }} {{ $tahun }}</h3>
                <p>Jadwal kegiatan dan pelaksanaan</p>
            </div>

            <div class="kalender-navigation">

                <a href="{{ route('admin.kalender', [
                    'bulan' => $bulanSebelumnya->month,
                    'tahun' => $bulanSebelumnya->year
                ]) }}"
                    class="kalender-nav-btn"
                    title="Bulan sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </a>

                <a href="{{ route('admin.kalender') }}"
                    class="kalender-today-btn">
                    Hari Ini
                </a>

                <a href="{{ route('admin.kalender', [
                    'bulan' => $bulanBerikutnya->month,
                    'tahun' => $bulanBerikutnya->year
                ]) }}"
                    class="kalender-nav-btn"
                    title="Bulan berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </a>

            </div>
        </div>

        {{-- Keterangan Agenda --}}
        <div class="kalender-legend">

            <div class="legend-item">
                <span class="legend-dot legend-pkl"></span>
                <span>Pelaksanaan PKL</span>
            </div>

            <div class="legend-item">
                <span class="legend-dot legend-magang"></span>
                <span>Pelaksanaan Magang</span>
            </div>

        </div>

        {{-- Grid Kalender --}}
        <div class="kalender-grid">

            {{-- Nama Hari --}}
            @foreach ($namaHari as $hari)
                <div class="kalender-day-name">
                    {{ $hari }}
                </div>
            @endforeach

            {{-- Tanggal --}}
            @foreach ($hariKalender as $tanggal)

                @php
                    $tanggalString = $tanggal->toDateString();

                    $agendaHari = $jadwal->filter(function ($agenda) use ($tanggalString) {
                        $mulai = $agenda->tanggal_mulai_resmi->toDateString();
                        $selesai = $agenda->tanggal_selesai_resmi->toDateString();

                        return $tanggalString >= $mulai
                            && $tanggalString <= $selesai;
                    });
                @endphp

                <div class="kalender-date
                    {{ $tanggal->month != $bulan ? 'outside-month' : '' }}
                    {{ $tanggal->isToday() ? 'today' : '' }}">

                    <div class="kalender-date-number">
                        {{ $tanggal->day }}
                    </div>

                    <div class="kalender-agenda-list">

                        @foreach ($agendaHari as $agenda)

                            @php
                                $isMagang = $agenda->jenis_program === 'Magang';

                                $namaAgenda = $isMagang
                                    ? $agenda->nama_universitas
                                    : ($agenda->nama_sekolah ?: $agenda->nama_pengaju);

                                $urlDetail = $isMagang
                                    ? route('admin.pengajuan.magang.detail', $agenda->id)
                                    : route('admin.pengajuan.show', $agenda->id);
                            @endphp

                            <a href="{{ $urlDetail }}"
                                class="kalender-agenda-item {{ $isMagang ? 'agenda-magang' : 'agenda-pkl' }}"
                                title="{{ $namaAgenda }}">

                                <span class="agenda-indicator"></span>

                                <span class="agenda-text">
                                    {{ $namaAgenda }}
                                </span>

                                <span class="agenda-count">
                                    {{ $agenda->peserta_count }}
                                </span>

                            </a>

                        @endforeach

                    </div>

                </div>

            @endforeach

        </div>

    </section>

    {{-- Daftar Agenda Bulanan --}}
    <section class="kalender-agenda-section">

        <div class="agenda-section-header">
            <div>
                <h3>Daftar Agenda</h3>
                <p>
                    Jadwal pelaksanaan PKL dan Magang pada
                    {{ $namaBulan }} {{ $tahun }}.
                </p>
            </div>

            <span class="agenda-total">
                {{ $jadwal->count() }} Jadwal
            </span>
        </div>

        @forelse ($jadwal as $agenda)

            @php
                $isMagang = $agenda->jenis_program === 'Magang';

                $namaAgenda = $isMagang
                    ? $agenda->nama_universitas
                    : ($agenda->nama_sekolah ?: $agenda->nama_pengaju);

                $urlDetail = $isMagang
                    ? route('admin.pengajuan.magang.detail', $agenda->id)
                    : route('admin.pengajuan.show', $agenda->id);

                $statusPelaksanaan = $agenda->status_pelaksanaan;

                $labelStatus = [
                    'belum_mulai' => 'Belum Mulai',
                    'berlangsung' => 'Berlangsung',
                    'selesai' => 'Selesai',
                ][$statusPelaksanaan] ?? 'Tidak Diketahui';
            @endphp

            <a href="{{ $urlDetail }}"
                class="agenda-list-item {{ $isMagang ? 'agenda-list-magang' : 'agenda-list-pkl' }}">

                <div class="agenda-list-icon">
                    <i class="bi {{ $isMagang ? 'bi-briefcase' : 'bi-mortarboard' }}"></i>
                </div>

                <div class="agenda-list-info">
                    <h4>{{ $namaAgenda }}</h4>

                    <p>
                        {{ $agenda->peserta_count }} peserta
                        <span>•</span>
                        {{ $agenda->nomor_pengajuan }}
                    </p>

                    <span class="agenda-program-label {{ $isMagang ? 'label-magang' : 'label-pkl' }}">
                        {{ $agenda->jenis_program }}
                    </span>
                </div>

                <div class="agenda-list-date">
                    <span>Periode Pelaksanaan</span>
                    <strong>
                        {{ $agenda->tanggal_mulai_resmi->translatedFormat('d M Y') }}
                        –
                        {{ $agenda->tanggal_selesai_resmi->translatedFormat('d M Y') }}
                    </strong>
                </div>

                <span class="agenda-status status-{{ $statusPelaksanaan }}">
                    {{ $labelStatus }}
                </span>

                <i class="bi bi-chevron-right agenda-list-arrow"></i>

            </a>

        @empty

            <div class="agenda-empty">
                <i class="bi bi-calendar-x"></i>
                <h4>Belum Ada Agenda</h4>
                <p>
                    Tidak ada jadwal PKL maupun Magang pada
                    {{ $namaBulan }} {{ $tahun }}.
                </p>
            </div>

        @endforelse

    </section>

</main>

@endsection
