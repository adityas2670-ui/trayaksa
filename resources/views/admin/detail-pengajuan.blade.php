
@extends('layouts.admin')

@section('title', 'Detail Pengajuan PKL - Trayaksa')
@section('page-title', 'Detail Pengajuan PKL')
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
            <h2>Detail Pengajuan PKL</h2>

            <p>
                Informasi lengkap pengajuan
                {{ $pengajuan->nomor_pengajuan }}.
            </p>
        </div>

    </div>

    <a href="{{ route('admin.pengajuan.pkl') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Pengajuan PKL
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
                    <small class="text-muted">Jenis Pengaju</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->jenis_pengaju === 'sekolah'
                            ? 'Pihak Sekolah'
                            : 'Siswa Mandiri' }}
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

{{-- Periode Pelaksanaan PKL --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-calendar-event me-2"></i>
            Periode Pelaksanaan PKL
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
                    <small class="text-muted">Durasi PKL</small>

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
                    pelaksanaan PKL.
                </div>
            </div>

        </div>

    </div>
</div>

    {{-- Identitas Sekolah --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Informasi Sekolah</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Nama Sekolah</small>
                    <div>{{ $pengajuan->nama_sekolah ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Jurusan</small>
                    <div>{{ $pengajuan->jurusan ?? '-' }}</div>
                </div>

                <div class="col-12">
                    <small class="text-muted">Alamat Sekolah</small>
                    <div>{{ $pengajuan->alamat_sekolah ?? '-' }}</div>
                </div>
            </div>

        </div>
    </div>


    {{-- Informasi Pengaju --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            @if ($pengajuan->jenis_pengaju === 'sekolah')

                <h5 class="fw-bold mb-3">Penanggung Jawab Pengajuan</h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <small class="text-muted">Nama Pengaju</small>
                        <div>{{ $pengajuan->nama_pengaju ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Hubungan dengan Sekolah</small>
                        <div>{{ $pengajuan->hubungan_pengaju ?? '-' }}</div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">WhatsApp Pengaju</small>
                        <div>{{ $pengajuan->whatsapp_pengaju ?? '-' }}</div>
                    </div>
                </div>

                {{-- WhatsApp Penanggung Jawab Pengajuan Sekolah --}}
                <div class="whatsapp-slot">
                @if (
                    $pengajuan->status === 'diterima' &&
                    !empty(preg_replace('/\D+/', '', $pengajuan->whatsapp_pengaju ?? ''))
                )
                    @php
                        $nomorWa = preg_replace('/\D+/', '', $pengajuan->whatsapp_pengaju);

                        if (str_starts_with($nomorWa, '0')) {
                            $nomorWa = '62' . substr($nomorWa, 1);
                        } elseif (str_starts_with($nomorWa, '8')) {
                            $nomorWa = '62' . $nomorWa;
                        }

                        $namaPenerima = $pengajuan->nama_pengaju ?? 'Bapak/Ibu';

                        $pesanWa = "Yth. {$namaPenerima},\n\n"
                            . "Kami informasikan bahwa pengajuan PKL dari "
                            . "{$pengajuan->nama_sekolah} di Trans Banyumas "
                            . "telah dinyatakan DITERIMA.\n\n"
                            . "Mohon bantuannya untuk menyampaikan informasi "
                            . "penerimaan ini kepada seluruh peserta yang bersangkutan. "
                            . "Silakan menunggu informasi lebih lanjut dari admin "
                            . "terkait jadwal pelaksanaan dan koordinasi PKL.\n\n"
                            . "Terima kasih atas perhatian dan kerja samanya.\n\n"
                            . "Admin PKL Trans Banyumas";
                    @endphp

                    <div class="border-top mt-3 pt-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <span class="fw-semibold small">Hubungi Penanggung Jawab Pengajuan</span>
                            <p class="text-muted small mb-0">
                                Sampaikan informasi penerimaan PKL melalui WhatsApp penanggung jawab sekolah.
                            </p>
                        </div>

                        <a href="https://wa.me/{{ $nomorWa }}?text={{ urlencode($pesanWa) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-success">
                            <i class="bi bi-whatsapp me-1"></i>
                            Hubungi via WhatsApp
                        </a>
                    </div>
                @endif
            </div>

            @else

                <h5 class="fw-bold mb-3">Guru Pembimbing</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-muted">Nama Guru Pembimbing</small>
                        <div>{{ $pengajuan->nama_guru_pembimbing ?? '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">WhatsApp Guru Pembimbing</small>
                        <div>{{ $pengajuan->whatsapp_guru_pembimbing ?? '-' }}</div>
                    </div>
                </div>

                {{-- WhatsApp Guru Pembimbing sebagai Kontak Cadangan --}}
                @php
                    $semuaPesertaTanpaWhatsApp = $pengajuan->peserta->isNotEmpty()
                        && $pengajuan->peserta->every(function ($peserta) {
                            return empty(preg_replace(
                                '/\D+/',
                                '',
                                $peserta->nomor_whatsapp ?? ''
                            ));
                        });

                    $nomorGuru = preg_replace(
                        '/\D+/',
                        '',
                        $pengajuan->whatsapp_guru_pembimbing ?? ''
                    );
                @endphp

                @if (
                    $pengajuan->status === 'diterima' &&
                    $semuaPesertaTanpaWhatsApp &&
                    $nomorGuru
                )
                    @php
                        $nomorWa = $nomorGuru;

                        // Normalisasi nomor WhatsApp Indonesia.
                        if (str_starts_with($nomorWa, '0')) {
                            $nomorWa = '62' . substr($nomorWa, 1);
                        } elseif (str_starts_with($nomorWa, '8')) {
                            $nomorWa = '62' . $nomorWa;
                        }

                        $namaPenerima = $pengajuan->nama_guru_pembimbing
                            ?? 'Bapak/Ibu Guru Pembimbing';

                        $pesanWa = "Yth. {$namaPenerima},\n\n"
                            . "Kami informasikan bahwa pengajuan PKL dari siswa "
                            . "di Trans Banyumas telah dinyatakan DITERIMA.\n\n"
                            . "Karena peserta tidak mencantumkan nomor WhatsApp, "
                            . "kami menyampaikan informasi penerimaan ini melalui "
                            . "Bapak/Ibu selaku Guru Pembimbing.\n\n"
                            . "Mohon bantuannya untuk menyampaikan informasi ini "
                            . "kepada peserta yang bersangkutan. Silakan menunggu "
                            . "informasi lebih lanjut dari admin terkait jadwal "
                            . "pelaksanaan dan koordinasi PKL.\n\n"
                            . "Terima kasih atas perhatian dan kerja samanya.\n\n"
                            . "Admin PKL Trans Banyumas";
                    @endphp

                    <div class="border-top mt-3 pt-3 d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div>
                            <span class="fw-semibold small">Hubungi Guru Pembimbing</span>
                            <p class="text-muted small mb-0">
                                Nomor WhatsApp siswa tidak tersedia. Gunakan kontak Guru Pembimbing sebagai alternatif.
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

            @endif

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
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted">NIS</small>
                            <div>{{ $peserta->nis ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">NISN</small>
                            <div>{{ $peserta->nisn ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Nomor WhatsApp</small>
                            <div>{{ $peserta->nomor_whatsapp ?? '-' }}</div>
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
                            <small class="text-muted">Kelas</small>
                            <div>{{ $peserta->kelas ?? '-' }}</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Jurusan</small>
                            <div>{{ $peserta->jurusan ?? '-' }}</div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Alamat</small>
                            <div>{{ $peserta->alamat ?? '-' }}</div>
                        </div>

                        {{-- Kartu Pelajar Peserta --}}
                        @php
                            $kartuPelajar = $pengajuan->dokumen
                                ->firstWhere('peserta_pkl_id', $peserta->id);
                        @endphp

                        <div class="col-12 mt-3">
                            <div class="border rounded-3 p-3 bg-light">

                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-file-earmark-person"></i>
                                    Kartu Pelajar
                                </h6>

                                @if ($kartuPelajar)

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                        <div>
                                            <span class="text-muted small">Nama File</span>
                                            <div class="fw-semibold">
                                                {{ $kartuPelajar->nama_file }}
                                            </div>
                                        </div>

                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($kartuPelajar->path_file) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-sm btn-primary">

                                            <i class="bi bi-eye"></i>
                                            Periksa Kartu Pelajar

                                        </a>

                                    </div>

                                @else

                                    <p class="text-danger mb-0">
                                        Kartu pelajar belum ditemukan.
                                    </p>

                                @endif

                            </div>
                        </div>
                    </div>

                    {{-- WhatsApp untuk Peserta PKL Mandiri --}}
                    @if (
                        $pengajuan->jenis_pengaju === 'siswa' &&
                        $pengajuan->status === 'diterima'
                    )
                        @php
                            $nomorWa = preg_replace(
                                '/\D+/',
                                '',
                                $peserta->nomor_whatsapp ?? ''
                            );

                            // Normalisasi nomor WhatsApp Indonesia.
                            if (str_starts_with($nomorWa, '0')) {
                                $nomorWa = '62' . substr($nomorWa, 1);
                            } elseif (str_starts_with($nomorWa, '8')) {
                                $nomorWa = '62' . $nomorWa;
                            }

                            $pesanWa = "Halo {$peserta->nama_lengkap},\n\n"
                                . "Kami informasikan bahwa berdasarkan hasil verifikasi, "
                                . "pengajuan PKL Anda di Trans Banyumas dinyatakan DITERIMA.\n\n"
                                . "Selamat atas diterimanya pengajuan tersebut. "
                                . "Selanjutnya, silakan menunggu informasi dari admin "
                                . "terkait jadwal pelaksanaan, penempatan, serta "
                                . "koordinasi lebih lanjut sebelum kegiatan PKL dimulai.\n\n"
                                . "Apabila ada hal yang ingin ditanyakan, silakan "
                                . "membalas pesan ini untuk berkoordinasi dengan admin.\n\n"
                                . "Terima kasih atas perhatian dan kerja samanya.\n\n"
                                . "Admin PKL Trans Banyumas";
                        @endphp

                        @if ($nomorWa)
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
                    @endif

                </div>

            @empty

                <p class="text-muted mb-0">Belum ada data peserta.</p>

            @endforelse

        </div>
    </div>

    {{-- Dokumen --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Dokumen Pengajuan</h5>

            @forelse ($pengajuan->dokumen->whereNull('peserta_pkl_id') as $dokumen)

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
                    Belum ada dokumen yang diunggah.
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

        <form action="{{ route('admin.pengajuan.update', $pengajuan->id) }}"
            method="POST"
            class="form-verifikasi-pkl">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="status" class="form-label fw-semibold">
                    Status Pengajuan
                </label>

                <select name="status" id="status"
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
    const formVerifikasi = document.querySelector('.form-verifikasi-pkl');
    const storageKey = 'scrollDetailPengajuanPKL';

    if (formVerifikasi) {
        formVerifikasi.addEventListener('submit', function () {
            sessionStorage.setItem(storageKey, window.scrollY);
        });
    }

    const posisiScroll = sessionStorage.getItem(storageKey);

    if (posisiScroll !== null) {
        sessionStorage.removeItem(storageKey);

        window.scrollTo({
            top: Number(posisiScroll),
            left: 0,
            behavior: 'instant'
        });
    }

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
