
@extends('layouts.admin')

@section('title', 'Pengajuan Magang - Trayaksa')
@section('page-title', 'Pengajuan Magang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-pengajuan-magang.css') }}">
@endpush

@section('content')

<div class="pengajuan-page">

    {{-- Header Halaman --}}
    <div class="pengajuan-header">

        <div class="pengajuan-header-icon">
            <i class="bi bi-mortarboard"></i>
        </div>

        <div>
            <h2>Pengajuan Magang</h2>
            <p>Kelola dan periksa seluruh pengajuan Magang yang masuk.</p>
        </div>

    </div>

    {{-- Ringkasan Pengajuan --}}
    <div class="ringkasan-pengajuan">

        <div class="ringkasan-card total">
            <div class="ringkasan-icon">
                <i class="bi bi-files"></i>
            </div>
            <div class="ringkasan-info">
                <p>Total Pengajuan</p>
                <h3>{{ $ringkasan['total'] }}</h3>
            </div>
        </div>

        <div class="ringkasan-card menunggu">
            <div class="ringkasan-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="ringkasan-info">
                <p>Menunggu Verifikasi</p>
                <h3>{{ $ringkasan['menunggu'] }}</h3>
            </div>
        </div>

        <div class="ringkasan-card diterima">
            <div class="ringkasan-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="ringkasan-info">
                <p>Diterima</p>
                <h3>{{ $ringkasan['diterima'] }}</h3>
            </div>
        </div>

        <div class="ringkasan-card ditolak">
            <div class="ringkasan-icon">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="ringkasan-info">
                <p>Ditolak</p>
                <h3>{{ $ringkasan['ditolak'] }}</h3>
            </div>
        </div>

    </div>

    {{-- Filter dan Pencarian --}}
    <div class="filter-card">

        <form action="{{ route('admin.pengajuan.magang') }}" method="GET">

            <div class="filter-grid">

                <div class="filter-group search-group">

                    <label for="search">Pencarian</label>

                    <div class="search-input">
                        <i class="bi bi-search"></i>

                        <input type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama peserta, universitas, atau nomor...">
                    </div>

                </div>

                <div class="filter-group">

                    <label for="status">Status</label>

                    <select name="status" id="status">
                        <option value="">Semua Status</option>

                        <option value="menunggu"
                            {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option value="diterima"
                            {{ request('status') == 'diterima' ? 'selected' : '' }}>
                            Diterima
                        </option>

                        <option value="ditolak"
                            {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>

                </div>

                <div class="filter-group">

                    <label for="jenis_pengajuan">Jenis Pengajuan</label>

                    <select name="jenis_pengajuan" id="jenis_pengajuan">

                        <option value="">Semua Jenis</option>

                        <option value="mandiri"
                            {{ request('jenis_pengajuan') == 'mandiri' ? 'selected' : '' }}>
                            Mandiri
                        </option>

                        <option value="kelompok"
                            {{ request('jenis_pengajuan') == 'kelompok' ? 'selected' : '' }}>
                            Kelompok
                        </option>

                    </select>

                </div>

                <div class="filter-actions">

                    <button type="submit" class="btn-filter">
                        <i class="bi bi-funnel"></i>
                        Filter
                    </button>

                    <a href="{{ route('admin.pengajuan.magang') }}"
                        class="btn-reset"
                        title="Reset filter">

                        <i class="bi bi-arrow-counterclockwise"></i>

                    </a>

                </div>

            </div>

        </form>

    </div>

    {{-- Daftar Pengajuan --}}
    <div class="pengajuan-table-card">

        <div class="table-header">

            <div>
                <h4>Daftar Pengajuan</h4>
                <p>Daftar pengajuan Magang yang telah masuk ke sistem.</p>
            </div>

            <span class="total-data">
                {{ $pengajuan->total() }} Pengajuan
            </span>

        </div>

        <div class="table-responsive">

            <table class="table-pengajuan">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pengajuan</th>
                        <th>Ketua Kelompok / Peserta</th>
                        <th>Asal Universitas</th>
                        <th>Jenis Pengajuan</th>
                        <th>Jumlah Peserta</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pengajuan as $item)

                        @php
                            $ketuaKelompok = $item->peserta->firstWhere('is_ketua', true);
                            $pesertaUtama = $ketuaKelompok ?? $item->peserta->first();
                        @endphp

                        <tr>

                            <td>
                                {{ $pengajuan->firstItem() + $loop->index }}
                            </td>

                            <td class="nomor-pengajuan">
                                {{ $item->nomor_pengajuan }}
                            </td>

                            <td>
                                <strong>
                                    {{ $pesertaUtama?->nama_lengkap ?? '-' }}
                                </strong>

                                @if ($item->jenis_pengajuan === 'kelompok')
                                    <small class="table-subtext">
                                        Ketua Kelompok
                                    </small>
                                @endif
                            </td>

                            <td>
                                {{ $item->nama_universitas }}
                            </td>

                            <td>

                                @if ($item->jenis_pengajuan === 'kelompok')

                                    <span class="jenis-badge">
                                        Kelompok
                                    </span>

                                @else

                                    <span class="jenis-badge">
                                        Mandiri
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $item->peserta->count() }} orang
                            </td>

                            <td>
                                {{ $item->created_at->format('d M Y') }}
                            </td>

                            <td>

                                <span class="status-badge {{ $item->status }}">

                                    <span class="status-dot"></span>

                                    {{ ucfirst($item->status) }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('admin.pengajuan.magang.detail', $item->id) }}"
                                    class="btn-detail">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">

                                <div class="empty-pengajuan">

                                    <i class="bi bi-inbox"></i>

                                    <h5>Belum ada pengajuan</h5>

                                    <p>
                                        Tidak ada data pengajuan yang ditemukan.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($pengajuan->hasPages())

            <div class="pagination-area">

                {{ $pengajuan->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
