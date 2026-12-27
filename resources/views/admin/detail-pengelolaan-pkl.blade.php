
@extends('layouts.admin')

@section('title', 'Detail Pengelolaan PKL - Trayaksa')
@section('page-title', 'Detail Pengelolaan PKL')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-detail-pengelolaan-pkl.css') }}">
@endpush

@section('content')

<main class="detail-pengelolaan-page">

    {{-- Navigasi kembali --}}
    <a href="{{ route('admin.pengelolaan.pkl') }}" class="btn-kembali">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Pengelolaan PKL
    </a>

    {{-- Header --}}
    <div class="detail-pengelolaan-header">
        <div>
            <span class="detail-eyebrow">PENGELOLAAN PKL</span>
            <h2>{{ $pengajuan->nama_sekolah ?: 'Siswa Mandiri' }}</h2>
            <p>
                Nomor Pengajuan:
                <strong>{{ $pengajuan->nomor_pengajuan }}</strong>
            </p>
        </div>

        <span class="detail-status">
            {{ str_replace('_', ' ', ucfirst($pengajuan->status_pelaksanaan)) }}
        </span>
    </div>

    {{-- Informasi Pengajuan --}}
    <section class="detail-card">
        <div class="detail-card-heading">
            <div class="detail-heading-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div>
                <h3>Informasi Pengajuan</h3>
                <p>Informasi dasar pengajuan Praktik Kerja Lapangan.</p>
            </div>
        </div>

        <div class="detail-info-grid">
            <div class="detail-info-item">
                <span>Asal Sekolah</span>
                <strong>{{ $pengajuan->nama_sekolah ?: 'Siswa Mandiri' }}</strong>
            </div>

            <div class="detail-info-item">
                <span>Jurusan</span>
                <strong>{{ $pengajuan->jurusan ?: '-' }}</strong>
            </div>

            <div class="detail-info-item">
                <span>Jenis Pengajuan</span>
                <strong>{{ $pengajuan->jenis_pengaju === 'sekolah' ? 'Pihak Sekolah' : 'Siswa Mandiri' }}</strong>
            </div>

            <div class="detail-info-item">
                <span>Jumlah Peserta</span>
                <strong>{{ $pengajuan->peserta->count() }} Orang</strong>
            </div>

            <div class="detail-info-item">
                <span>Nama Pengaju</span>
                <strong>{{ $pengajuan->nama_pengaju ?: '-' }}</strong>
            </div>

            <div class="detail-info-item">
                <span>WhatsApp Pengaju</span>
                <strong>{{ $pengajuan->whatsapp_pengaju ?: $pengajuan->whatsapp_siswa ?: '-' }}</strong>
            </div>
        </div>
    </section>


    {{-- Jadwal PKL --}}
    <section class="detail-card" id="jadwal-pkl">

        <div class="detail-card-heading">
            <div class="detail-heading-icon">
                <i class="bi bi-calendar-week"></i>
            </div>

            <div>
                <h3>Jadwal Pelaksanaan PKL</h3>
                <p>Bandingkan jadwal usulan dan tentukan jadwal resmi pelaksanaan.</p>
            </div>
        </div>


        <div class="jadwal-grid">

            {{-- Jadwal Usulan --}}
            <div class="jadwal-box jadwal-usulan">
                <span class="jadwal-label">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Jadwal Usulan Pendaftar
                </span>

                <div class="jadwal-tanggal">
                    <div>
                        <small>Tanggal Mulai</small>
                        <strong>
                            {{ $pengajuan->tanggal_mulai?->format('d M Y') ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Tanggal Selesai</small>
                        <strong>
                            {{ $pengajuan->tanggal_selesai?->format('d M Y') ?? '-' }}
                        </strong>
                    </div>
                </div>
            </div>

            {{-- Jadwal Resmi --}}
            <div class="jadwal-box jadwal-resmi">
                <span class="jadwal-label">
                    <i class="bi bi-calendar-check me-2"></i>
                    Jadwal Resmi Trans Banyumas
                </span>

                <form action="{{ route('admin.pengelolaan.pkl.jadwal.update', $pengajuan->id) }}"
                    method="POST"
                    class="form-jadwal-resmi">

                    @csrf
                    @method('PUT')

                    <div class="form-jadwal-group">
                        <label for="tanggal_mulai_resmi">
                            Tanggal Mulai Resmi
                        </label>

                        <input
                            type="date"
                            id="tanggal_mulai_resmi"
                            name="tanggal_mulai_resmi"
                            value="{{ old('tanggal_mulai_resmi', $pengajuan->tanggal_mulai_resmi?->format('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="form-jadwal-group">
                        <label for="tanggal_selesai_resmi">
                            Tanggal Selesai Resmi
                        </label>

                        <input
                            type="date"
                            id="tanggal_selesai_resmi"
                            name="tanggal_selesai_resmi"
                            value="{{ old('tanggal_selesai_resmi', $pengajuan->tanggal_selesai_resmi?->format('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-simpan-jadwal">
                        <i class="bi bi-save"></i>
                        Simpan Jadwal Resmi
                    </button>

                </form>
            </div>

        </div>

        <div class="durasi-jadwal">
            <div class="durasi-jadwal-icon">
                <i class="bi bi-calendar-range"></i>
            </div>

            <div>
                <small>Durasi Pelaksanaan</small>
                <strong id="durasi-hari">- hari kalender</strong>
            </div>
        </div>

    </section>


    {{-- Daftar Peserta --}}
    <section class="detail-card">
        <div class="detail-card-heading peserta-heading">
            <div class="detail-heading-icon">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <h3>Daftar Peserta PKL</h3>
                <p>Informasi peserta dan lokasi penempatan saat ini.</p>
            </div>

            <span class="peserta-total">
                {{ $pengajuan->peserta->count() }} Peserta
            </span>
        </div>

        <div class="peserta-list">
            @forelse ($pengajuan->peserta as $index => $peserta)
                @php
                    $penempatanAktif = $peserta->penempatanAktif->first();
                @endphp

                <article class="peserta-item">
                    <div class="peserta-item-header">
                        <div class="peserta-identitas">
                            <div class="peserta-nomor">
                                {{ $index + 1 }}
                            </div>

                            <div>
                                <h4>{{ $peserta->nama_lengkap }}</h4>
                                <span>
                                    {{ $peserta->nisn ?: ($peserta->nis ?: 'Nomor identitas belum tersedia') }}
                                </span>
                            </div>
                        </div>

                        <span class="peserta-status">
                            {{ ucfirst($peserta->status ?: 'Terdaftar') }}
                        </span>
                    </div>

                    <div class="peserta-info-grid">
                        <div>
                            <small>NIS</small>
                            <strong>{{ $peserta->nis ?: '-' }}</strong>
                        </div>

                        <div>
                            <small>NISN</small>
                            <strong>{{ $peserta->nisn ?: '-' }}</strong>
                        </div>

                        <div>
                            <small>Kelas</small>
                            <strong>{{ $peserta->kelas ?: '-' }}</strong>
                        </div>

                        <div>
                            <small>Jurusan</small>
                            <strong>{{ $peserta->jurusan ?: '-' }}</strong>
                        </div>

                        <div>
                            <small>Nomor WhatsApp</small>
                            <strong>{{ $peserta->nomor_whatsapp ?: '-' }}</strong>
                        </div>
                    </div>

                    <div class="peserta-penempatan">
                        <div>
                            <i class="bi bi-geo-alt"></i>
                            <span>Lokasi Penempatan</span>
                        </div>

                        <strong>
                            {{ $penempatanAktif?->lokasi?->nama_lokasi ?? 'Belum ditempatkan' }}
                        </strong>
                    </div>

                    <div class="penempatan-form">
                        <form
                            action="{{ route('admin.pengelolaan.pkl.penempatan.update', $peserta->id) }}"
                            method="POST"
                        >
                            @csrf

                            <label for="lokasi-{{ $peserta->id }}">
                                {{ $penempatanAktif ? 'Pindahkan ke Lokasi Lain' : 'Pilih Lokasi Penempatan' }}
                            </label>

                            <div class="penempatan-form-control">
                                <select
                                    name="lokasi_penempatan_id"
                                    id="lokasi-{{ $peserta->id }}"
                                    required
                                >
                                    <option value="">Pilih lokasi penempatan</option>

                                    @foreach ($lokasi as $itemLokasi)
                                        <option
                                            value="{{ $itemLokasi->id }}"
                                            {{ $penempatanAktif?->lokasi_penempatan_id == $itemLokasi->id ? 'selected' : '' }}
                                        >
                                            {{ $itemLokasi->nama_lokasi }}
                                            (Kapasitas {{ $itemLokasi->kapasitas }})
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit" class="btn-penempatan">
                                    <i class="bi bi-{{ $penempatanAktif ? 'arrow-left-right' : 'geo-alt' }}"></i>
                                    {{ $penempatanAktif ? 'Pindahkan' : 'Tempatkan' }}
                                </button>
                            </div>
                        </form>
                    </div>


                    @if ($peserta->penempatan->where('status', 'dipindahkan')->isNotEmpty())
                        <div class="riwayat-penempatan">
                            <small>Riwayat perpindahan lokasi:</small>

                            @foreach ($peserta->penempatan->where('status', 'dipindahkan')->sortByDesc('created_at') as $riwayat)
                                <div class="riwayat-item">
                                    <i class="bi bi-arrow-left-right"></i>
                                    {{ $riwayat->lokasi?->nama_lokasi ?? 'Lokasi tidak tersedia' }}
                                    <span>
                                        {{ $riwayat->created_at?->format('d M Y') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            @empty
                <div class="peserta-empty">
                    Belum ada peserta dalam pengajuan ini.
                </div>
            @endforelse
        </div>
    </section>

</main>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tanggalMulai = document.getElementById('tanggal_mulai_resmi');
    const tanggalSelesai = document.getElementById('tanggal_selesai_resmi');
    const durasiHari = document.getElementById('durasi-hari');

    function hitungDurasi() {
        const mulai = tanggalMulai.value;
        const selesai = tanggalSelesai.value;

        if (!mulai || !selesai) {
            durasiHari.textContent = '- hari kalender';
            return;
        }

        const [tahunMulai, bulanMulai, hariMulai] = mulai.split('-').map(Number);
        const [tahunSelesai, bulanSelesai, hariSelesai] = selesai.split('-').map(Number);

        const tanggalAwal = Date.UTC(tahunMulai, bulanMulai - 1, hariMulai);
        const tanggalAkhir = Date.UTC(tahunSelesai, bulanSelesai - 1, hariSelesai);

        const selisih = Math.round(
            (tanggalAkhir - tanggalAwal) / (1000 * 60 * 60 * 24)
        ) + 1;

        if (selisih <= 0) {
            durasiHari.textContent = 'Tanggal tidak valid';
            return;
        }

        durasiHari.textContent = `${selisih} hari kalender`;
    }

    tanggalMulai.addEventListener('change', hitungDurasi);
    tanggalSelesai.addEventListener('change', hitungDurasi);

    // Hitung juga ketika halaman pertama kali dibuka
    hitungDurasi();

        // Simpan posisi scroll sebelum form dikirim
        const semuaForm = document.querySelectorAll(
            '.form-jadwal-resmi, .penempatan-form form'
        );

        semuaForm.forEach(function (form) {
            form.addEventListener('submit', function () {
                sessionStorage.setItem(
                    'scrollDetailPengelolaanPKL',
                    window.scrollY
                );
            });
        });

        // Pulihkan posisi scroll setelah redirect
        const posisiScroll = sessionStorage.getItem(
            'scrollDetailPengelolaanPKL'
        );

        if (posisiScroll !== null) {
            sessionStorage.removeItem('scrollDetailPengelolaanPKL');

            requestAnimationFrame(() => {
                window.scrollTo({
                    top: Number(posisiScroll),
                    behavior: 'instant'
                });
            });
        }

        // Hilangkan popup secara otomatis
        const toast = document.getElementById('adminToast');

        if (toast) {
            setTimeout(() => {
                toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(25px)';

                setTimeout(() => toast.remove(), 300);
            }, 4500);
        }

});
</script>
@endpush


    {{-- Popup Notifikasi --}}
    @if (session('success') || $errors->any())
        <div class="admin-toast
            {{ session('success') ? 'admin-toast-success' : 'admin-toast-error' }}"
            id="adminToast"
            role="alert">

            <div class="admin-toast-icon">
                <i class="bi {{ session('success') ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }}"></i>
            </div>

            <div class="admin-toast-content">
                <strong>
                    {{ session('success') ? 'Berhasil' : 'Terjadi Kesalahan' }}
                </strong>

                @if (session('success'))
                    <p>{{ session('success') }}</p>
                @else
                    <p>
                        {{ $errors->first() }}
                    </p>
                @endif
            </div>

            <button type="button"
                    class="admin-toast-close"
                    onclick="document.getElementById('adminToast').remove()"
                    aria-label="Tutup notifikasi">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif


@endsection
