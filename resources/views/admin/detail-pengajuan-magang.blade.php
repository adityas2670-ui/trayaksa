
@extends('layouts.admin')

@section('title', 'Detail Pengajuan Magang - Trayaksa')
@section('page-title', 'Detail Pengajuan Magang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-detail-pengajuan.css') }}">
@endpush

@section('content')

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
                <p>{{ $errors->first() }}</p>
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

<main class="detail-pengajuan-page">

    {{-- Header --}}
    <div class="detail-header">
        <div class="detail-header-content">
            <div class="detail-header-icon">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>

            <div>
                <h2>Detail Pengajuan Magang</h2>
                <p>
                    Informasi lengkap pengajuan
                    {{ $pengajuan->nomor_pengajuan }}.
                </p>
            </div>
        </div>

        <a href="{{ route('admin.pengajuan.magang') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Pengajuan Magang
        </a>
    </div>

    {{-- Informasi Pengajuan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Informasi Pengajuan</h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted">Nomor Pengajuan</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->nomor_pengajuan }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Pengajuan</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->created_at->format('d-m-Y H:i') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Jenis Pengajuan</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->jenis_pengajuan === 'kelompok'
                            ? 'Kelompok'
                            : 'Mandiri' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Jumlah Peserta</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->peserta->count() }} orang
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Status</small>
                    <div>
                        @if ($pengajuan->status === 'menunggu')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @elseif ($pengajuan->status === 'diterima')
                            <span class="badge bg-success">Diterima</span>
                        @elseif ($pengajuan->status === 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ ucfirst($pengajuan->status) }}
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Periode Pelaksanaan Magang --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-calendar-event me-2"></i>
                Periode Pelaksanaan Magang
            </h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted">Rencana Tanggal Mulai</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->tanggal_mulai
                            ? $pengajuan->tanggal_mulai->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Rencana Tanggal Selesai</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->tanggal_selesai
                            ? $pengajuan->tanggal_selesai->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                @if ($pengajuan->tanggal_mulai && $pengajuan->tanggal_selesai)
                    <div class="col-12">
                        <small class="text-muted">Durasi Magang</small>
                        <div class="fw-semibold">
                            {{ $pengajuan->tanggal_mulai->diffInDays(
                                $pengajuan->tanggal_selesai
                            ) + 1 }} hari kalender
                        </div>
                    </div>
                @endif

                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Periode ini merupakan rencana yang diajukan
                        oleh pendaftar dan belum menjadi jadwal resmi
                        pelaksanaan Magang.
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Informasi Universitas --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Informasi Universitas</h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted">Nama Universitas</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->nama_universitas ?? '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <small class="text-muted">Alamat Universitas</small>
                    <div>
                        {{ $pengajuan->alamat_universitas ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Data Peserta --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                Data Peserta ({{ $pengajuan->peserta->count() }})
            </h5>

            @forelse ($pengajuan->peserta as $index => $peserta)

                <div class="border rounded-3 p-3 mb-3">

                    <h6 class="fw-bold mb-3">
                        Peserta {{ $index + 1 }} — {{ $peserta->nama_lengkap }}

                        @if ($pengajuan->jenis_pengajuan === 'kelompok' && $peserta->is_ketua)
                            <span class="badge bg-primary ms-2">
                                Ketua Kelompok
                            </span>
                        @endif
                    </h6>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <small class="text-muted">NIM</small>
                            <div>{{ $peserta->nim ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Fakultas</small>
                            <div>{{ $peserta->fakultas ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Program Studi</small>
                            <div>{{ $peserta->program_studi ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Tempat, Tanggal Lahir</small>
                            <div>
                                {{ $peserta->tempat_lahir ?? '-' }},
                                {{ $peserta->tanggal_lahir
                                    ? $peserta->tanggal_lahir->format('d-m-Y')
                                    : '-' }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Jenis Kelamin</small>
                            <div>{{ $peserta->jenis_kelamin ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Nomor WhatsApp</small>
                            <div>{{ $peserta->nomor_whatsapp ?? '-' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Email</small>
                            <div>{{ $peserta->email ?? '-' }}</div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Alamat</small>
                            <div>{{ $peserta->alamat ?? '-' }}</div>
                        </div>

                        {{-- CV Peserta --}}
                        @php
                            $cvPeserta = $pengajuan->dokumen
                                ->firstWhere('peserta_magang_id', $peserta->id);
                        @endphp

                        <div class="col-12 mt-3">
                            <div class="border rounded-3 p-3 bg-light">

                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-file-earmark-person"></i>
                                    Curriculum Vitae (CV)
                                </h6>

                                @if ($cvPeserta)

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                        <div>
                                            <span class="text-muted small">
                                                Nama File
                                            </span>

                                            <div class="fw-semibold">
                                                {{ $cvPeserta->nama_file }}
                                            </div>
                                        </div>

                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($cvPeserta->path_file) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-primary">

                                            <i class="bi bi-eye"></i>
                                            Periksa CV

                                        </a>

                                    </div>

                                @else

                                    <p class="text-danger mb-0">
                                        CV peserta belum ditemukan.
                                    </p>

                                @endif

                            </div>
                        </div>

                    </div>

                    {{-- Keputusan Penerimaan Peserta --}}
                    <div class="border-top mt-4 pt-3">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-clipboard-check me-1"></i>
                            Keputusan Penerimaan Peserta
                        </h6>

                        <form
                            action="{{ route('admin.pengajuan.magang.peserta.status.update', $peserta->id) }}"
                            method="POST"
                            class="form-status-peserta"
                        >
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Penerimaan</label>

                                <select name="status_penerimaan" class="form-select" required>
                                    <option value="menunggu"
                                        {{ old('status_penerimaan', $peserta->status_penerimaan) === 'menunggu' ? 'selected' : '' }}>
                                        Menunggu
                                    </option>

                                    <option value="diterima"
                                        {{ old('status_penerimaan', $peserta->status_penerimaan) === 'diterima' ? 'selected' : '' }}>
                                        Diterima
                                    </option>

                                    <option value="ditolak"
                                        {{ old('status_penerimaan', $peserta->status_penerimaan) === 'ditolak' ? 'selected' : '' }}>
                                        Ditolak
                                    </option>
                                </select>

                                @error('status_penerimaan')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Catatan untuk Peserta</label>

                                <textarea
                                    name="catatan_admin"
                                    class="form-control"
                                    rows="2"
                                    maxlength="1000"
                                    placeholder="Tuliskan catatan atau alasan keputusan jika diperlukan..."
                                >{{ old('catatan_admin', $peserta->catatan_admin) }}</textarea>

                                @error('catatan_admin')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                Simpan Keputusan Peserta
                            </button>
                        </form>
                    </div>

                    {{-- WhatsApp untuk Peserta yang Diterima --}}
                    @php
                        $ketuaKelompok = $pengajuan->peserta->firstWhere('is_ketua', true);

                        $pengajuanKelompok = $pengajuan->jenis_pengajuan === 'kelompok';

                        $ketuaDiterima = $ketuaKelompok
                            && $ketuaKelompok->status_penerimaan === 'diterima';

                        $bolehDihubungi = false;

                        if ($peserta->status_penerimaan === 'diterima') {
                            if (!$pengajuanKelompok) {
                                $bolehDihubungi = true;
                            } elseif ($ketuaDiterima) {
                                $bolehDihubungi = (bool) $peserta->is_ketua;
                            } else {
                                $bolehDihubungi = true;
                            }
                        }

                        $nomorWa = preg_replace('/\D+/', '', $peserta->nomor_whatsapp ?? '');

                        if (str_starts_with($nomorWa, '0')) {
                            $nomorWa = '62' . substr($nomorWa, 1);
                        } elseif (str_starts_with($nomorWa, '8')) {
                            $nomorWa = '62' . $nomorWa;
                        }

                        $pesanWa = "Halo {$peserta->nama_lengkap},\n\n"
                        . "Kami informasikan bahwa berdasarkan hasil verifikasi, pengajuan Magang Anda di Trans Banyumas dinyatakan DITERIMA.\n\n"
                        . "Selamat atas diterimanya pengajuan tersebut. Selanjutnya, silakan menunggu informasi dari admin terkait jadwal pelaksanaan, penempatan, serta koordinasi lebih lanjut sebelum kegiatan Magang dimulai.\n\n"
                        . "Apabila ada hal yang ingin ditanyakan, silakan membalas pesan ini untuk berkoordinasi dengan admin.\n\n"
                        . "Terima kasih atas perhatian dan kerja samanya.\n\n"
                        . "Admin Magang Trans Banyumas";
                    @endphp

                    @if ($pengajuan->status === 'diterima' && $bolehDihubungi && $nomorWa)
                        <div class="border-top mt-3 pt-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <strong>Hubungi Peserta</strong>
                                <p class="text-muted small mb-0">
                                    Peserta telah diterima. Admin dapat menyampaikan informasi melalui WhatsApp.
                                </p>
                            </div>

                            <a
                                href="https://wa.me/{{ $nomorWa }}?text={{ urlencode($pesanWa) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-success"
                            >
                                <i class="bi bi-whatsapp me-1"></i>
                                Hubungi via WhatsApp
                            </a>
                        </div>
                    @endif

                </div>

            @empty

                <p class="text-muted mb-0">
                    Belum ada data peserta.
                </p>

            @endforelse

        </div>
    </div>

    {{-- Dokumen Pengajuan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Dokumen Pengajuan</h5>

            @forelse ($pengajuan->dokumen->whereNull('peserta_magang_id') as $dokumen)

                <div class="d-flex justify-content-between align-items-center
                            border rounded-3 p-3 mb-2 flex-wrap gap-2">

                    <div>
                        <div class="fw-semibold">
                            {{ $dokumen->persyaratan->nama_persyaratan
                                ?? $dokumen->nama_file }}
                        </div>

                        <small class="text-muted">
                            {{ $dokumen->nama_file }}
                        </small>
                    </div>

                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($dokumen->path_file) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-sm btn-outline-primary">

                        <i class="bi bi-file-earmark-text"></i>
                        Lihat Dokumen

                    </a>

                </div>

            @empty

                <p class="text-muted mb-0">
                    Belum ada dokumen pengajuan yang diunggah.
                </p>

            @endforelse

        </div>
    </div>

    {{-- Verifikasi Pengajuan --}}
    <div class="card border-0 shadow-sm mb-4 card-verifikasi">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-clipboard-check"></i>
                Verifikasi Pengajuan
            </h5>

            <form action="{{ route('admin.pengajuan.magang.update', $pengajuan->id) }}"
                method="POST"
                class="form-verifikasi-magang">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">
                        Status Pengajuan
                    </label>

                    <select name="status"
                            id="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                        <option value="menunggu"
                            {{ old('status', $pengajuan->status) === 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option value="diterima"
                            {{ old('status', $pengajuan->status) === 'diterima' ? 'selected' : '' }}>
                            Diterima
                        </option>

                        <option value="ditolak"
                            {{ old('status', $pengajuan->status) === 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>

                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="catatan_admin" class="form-label fw-semibold">
                        Catatan Admin
                    </label>

                    <textarea name="catatan_admin"
                              id="catatan_admin"
                              rows="4"
                              maxlength="1000"
                              class="form-control @error('catatan_admin') is-invalid @enderror"
                              placeholder="Tuliskan catatan atau alasan hasil pemeriksaan...">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>

                    @error('catatan_admin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Simpan Hasil Verifikasi
                </button>

            </form>

        </div>
    </div>

</main>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const storageKey = 'scrollDetailPengajuanMagang';

    // Simpan posisi scroll saat salah satu form dikirim.
    const semuaForm = document.querySelectorAll(
        '.form-verifikasi-magang, .form-status-peserta'
    );

    semuaForm.forEach(function (form) {
        form.addEventListener('submit', function () {
            sessionStorage.setItem(storageKey, window.scrollY);
        });
    });

    // Kembalikan posisi scroll setelah halaman dimuat ulang.
    const posisiScroll = sessionStorage.getItem(storageKey);

    if (posisiScroll !== null) {
        sessionStorage.removeItem(storageKey);

        window.scrollTo({
            top: Number(posisiScroll),
            left: 0,
            behavior: 'instant'
        });
    }

    // Popup notifikasi.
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

@endsection
