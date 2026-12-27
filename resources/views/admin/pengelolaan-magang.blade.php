
@extends('layouts.admin')

@section('title', 'Pengelolaan Magang - Trayaksa')
@section('page-title', 'Pengelolaan Magang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-pengelolaan-magang.css') }}">
@endpush

@section('content')

<main class="pengelolaan-page">

    {{-- Header --}}
    <div class="pengelolaan-header">
        <div class="pemantauan-header-icon">
            <i class="bi bi-calendar-check"></i>
        </div>

        <div>
            <h2>Pengelolaan Magang</h2>
            <p>
                Kelola jadwal dan perkembangan pelaksanaan Magang
                mahasiswa yang telah diterima.
            </p>
        </div>
    </div>

    {{-- Statistik --}}
    <section class="pengelolaan-statistik">

        <div class="statistik-card">
            <div class="statistik-info">
                <span>Total Pengajuan Diterima</span>
                <h3>{{ $ringkasan['total_diterima'] }}</h3>
            </div>
            <div class="statistik-icon">
                <i class="bi bi-people"></i>
            </div>
        </div>

        <div class="statistik-card">
            <div class="statistik-info">
                <span>Belum Dijadwalkan</span>
                <h3>{{ $ringkasan['belum_dijadwalkan'] }}</h3>
            </div>
            <div class="statistik-icon">
                <i class="bi bi-calendar-plus"></i>
            </div>
        </div>

        <div class="statistik-card">
            <div class="statistik-info">
                <span>Belum Mulai</span>
                <h3>{{ $ringkasan['belum_mulai'] }}</h3>
            </div>
            <div class="statistik-icon">
                <i class="bi bi-calendar-event"></i>
            </div>
        </div>

        <div class="statistik-card">
            <div class="statistik-info">
                <span>Sedang Berlangsung</span>
                <h3>{{ $ringkasan['berlangsung'] }}</h3>
            </div>
            <div class="statistik-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
        </div>

        <div class="statistik-card">
            <div class="statistik-info">
                <span>Selesai</span>
                <h3>{{ $ringkasan['selesai'] }}</h3>
            </div>
            <div class="statistik-icon">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>

    </section>

    {{-- Tabel Pengelolaan --}}
    <section class="pengelolaan-table-section">

        <div class="table-section-header">
            <div>
                <h3>Daftar Pelaksanaan Magang</h3>
                <p>
                    Daftar pengajuan Magang yang telah diterima
                    beserta jadwal resminya.
                </p>
            </div>

            <span class="jumlah-data">
                {{ $pengajuan->count() }} Pengajuan
            </span>
        </div>

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('admin.pengelolaan.magang') }}"
              method="GET"
              class="filter-pengelolaan">

            <div class="pencarian-pengelolaan">
                <i class="bi bi-search"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari universitas, peserta, atau nomor pengajuan..."
                >
            </div>

            <div class="pilihan-status-pengelolaan">
                <select name="status">
                    <option value="">Semua Status</option>

                    <option value="belum_dijadwalkan"
                        {{ ($filterStatus ?? '') === 'belum_dijadwalkan' ? 'selected' : '' }}>
                        Belum Dijadwalkan
                    </option>

                    <option value="belum_mulai"
                        {{ ($filterStatus ?? '') === 'belum_mulai' ? 'selected' : '' }}>
                        Belum Mulai
                    </option>

                    <option value="berlangsung"
                        {{ ($filterStatus ?? '') === 'berlangsung' ? 'selected' : '' }}>
                        Sedang Berlangsung
                    </option>

                    <option value="selesai"
                        {{ ($filterStatus ?? '') === 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
            </div>

            <button type="submit" class="btn-filter-pengelolaan">
                <i class="bi bi-funnel"></i>
                Terapkan
            </button>

            <a href="{{ route('admin.pengelolaan.magang') }}"
               class="btn-reset-pengelolaan"
               title="Reset filter"
               aria-label="Reset filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>

        </form>

        {{-- Tabel --}}
        <div class="pengelolaan-table-wrapper">
            <table class="table pengelolaan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Asal Universitas</th>
                        <th>Jumlah Peserta</th>
                        <th>Penempatan Peserta</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status Pelaksanaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengajuan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="nama-instansi">
                                    {{ $item->nama_universitas }}
                                </div>
                                <small>
                                    {{ $item->nomor_pengajuan }}
                                </small>
                            </td>

                            <td>
                                {{ $item->peserta_count }} orang
                            </td>

                            @php
                                $pesertaDitempatkan = $item->peserta->filter(function ($peserta) {
                                    return $peserta->penempatanAktif->isNotEmpty();
                                });

                                $jumlahDitempatkan = $pesertaDitempatkan->count();
                                $jumlahBelumDitempatkan = $item->peserta_count - $jumlahDitempatkan;

                                $lokasiDigunakan = $pesertaDitempatkan
                                    ->map(function ($peserta) {
                                        return $peserta->penempatanAktif->first()?->lokasi?->nama_lokasi;
                                    })
                                    ->filter()
                                    ->unique()
                                    ->values();
                            @endphp

                            <td>
                                <div class="info-penempatan">
                                    <div class="penempatan-jumlah">
                                        <span class="penempatan-terisi">
                                            {{ $jumlahDitempatkan }}
                                        </span>
                                        <span class="penempatan-pemisah">/</span>
                                        <span>{{ $item->peserta_count }} peserta</span>
                                    </div>

                                    @if ($jumlahBelumDitempatkan > 0)
                                        <small class="penempatan-belum">
                                            {{ $jumlahBelumDitempatkan }} belum ditempatkan
                                        </small>
                                    @else
                                        <small class="penempatan-lengkap">
                                            Semua sudah ditempatkan
                                        </small>
                                    @endif

                                    @if ($lokasiDigunakan->isNotEmpty())
                                        <div class="penempatan-lokasi">
                                            @foreach ($lokasiDigunakan as $namaLokasi)
                                                <span>{{ $namaLokasi }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <td>
                                {{ $item->tanggal_mulai_resmi
                                    ? $item->tanggal_mulai_resmi->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_selesai_resmi
                                    ? $item->tanggal_selesai_resmi->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                @php
                                    $status = $item->status_pelaksanaan;

                                    $labelStatus = [
                                        'belum_dijadwalkan' => 'Belum Dijadwalkan',
                                        'belum_mulai' => 'Belum Mulai',
                                        'berlangsung' => 'Sedang Berlangsung',
                                        'selesai' => 'Selesai',
                                    ];

                                    $classStatus = [
                                        'belum_dijadwalkan' => 'status-belum-dijadwalkan',
                                        'belum_mulai' => 'status-belum-mulai',
                                        'berlangsung' => 'status-berlangsung',
                                        'selesai' => 'status-selesai',
                                    ];
                                @endphp

                                <span class="status-pelaksanaan {{ $classStatus[$status] ?? '' }}">
                                    {{ $labelStatus[$status] ?? $status }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.pengelolaan.magang.detail', $item->id) }}"
                                    class="btn-detail-pengelolaan">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-calendar-x empty-icon"></i>
                                <p class="mb-1 mt-2">Belum ada pelaksanaan Magang.</p>
                                <small>
                                    Pengajuan Magang yang telah diterima
                                    akan tampil di halaman ini.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

</main>

@endsection
