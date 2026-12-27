
@extends('layouts.app')

@section('title', 'Formulir Pengajuan Magang')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengajuan-magang.css') }}">
@endpush

@section('content')

<main class="magang-form-page">
    <div class="container py-5">

        <div class="magang-form-header">
            <span class="form-label-top">PENDAFTARAN MAGANG</span>
            <h1>Formulir Pengajuan Magang</h1>
            <p>
                Lengkapi informasi universitas, data peserta, dan dokumen
                persyaratan untuk mengajukan kegiatan magang di Trans Banyumas.
            </p>
        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                role="alert"
                id="notifikasi-success">

                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Pengajuan Magang Berhasil Dikirim!</strong>

                <p class="mb-0 mt-2">
                    {{ session('success') }}
                </p>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        @endif

        {{-- NOTIFIKASI VALIDASI GAGAL --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show"
                role="alert"
                id="notifikasi-error">

                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Pengajuan Magang Gagal Dikirim!</strong>
                </div>

                <p>Silakan periksa kembali data berikut:</p>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        @endif

        <form action="{{ route('magang.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="formPengajuanMagang">

            @csrf

            {{-- JENIS PENGAJUAN --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <span class="section-number">01</span>
                    <div>
                        <h3>Jenis Pengajuan</h3>
                        <p>Pilih jenis pengajuan kegiatan magang.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="magang-type-option">
                            <input type="radio"
                                   name="jenis_pengajuan"
                                   value="mandiri"
                                   checked
                                   required>

                            <span class="magang-type-content">
                                <i class="bi bi-person"></i>
                                <strong>Mandiri</strong>
                                <small>Pengajuan magang untuk satu mahasiswa.</small>
                            </span>
                        </label>
                    </div>

                    <div class="col-md-6">
                        <label class="magang-type-option">
                            <input type="radio"
                                   name="jenis_pengajuan"
                                   value="kelompok"
                                   required>

                            <span class="magang-type-content">
                                <i class="bi bi-people"></i>
                                <strong>Kelompok</strong>
                                <small>Pengajuan magang bersama beberapa mahasiswa.</small>
                            </span>
                        </label>
                    </div>
                </div>
            </section>

            {{-- INFORMASI UNIVERSITAS --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <span class="section-number">02</span>
                    <div>
                        <h3>Informasi Universitas</h3>
                        <p>Masukkan identitas perguruan tinggi yang mengajukan magang.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Universitas <span>*</span></label>
                        <input type="text"
                               name="nama_universitas"
                               class="form-control"
                               value="{{ old('nama_universitas') }}"
                               placeholder="Masukkan nama universitas"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Alamat Universitas <span>*</span></label>
                        <textarea name="alamat_universitas"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan alamat universitas"
                                  required>{{ old('alamat_universitas') }}</textarea>
                    </div>
                </div>
            </section>

            {{-- RENCANA MAGANG --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <span class="section-number">03</span>
                    <div>
                        <h3>Rencana Pelaksanaan Magang</h3>
                        <p>Masukkan perkiraan periode magang yang diajukan.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Mulai <span>*</span></label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control"
                               value="{{ old('tanggal_mulai') }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Selesai <span>*</span></label>
                        <input type="date"
                               name="tanggal_selesai"
                               class="form-control"
                               value="{{ old('tanggal_selesai') }}"
                               required>
                    </div>
                </div>

                <div class="magang-form-note">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Tanggal tersebut merupakan rencana pengajuan.
                        Jadwal resmi akan ditentukan setelah pengajuan diperiksa.
                    </span>
                </div>
            </section>

            {{-- DATA PESERTA --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <span class="section-number">04</span>
                    <div>
                        <h3>Data Peserta Magang</h3>
                        <p>Lengkapi identitas setiap mahasiswa yang akan mengikuti magang.</p>
                    </div>
                </div>

                <div id="daftarPesertaMagang">

                    <div class="magang-participant-card" data-index="0">

                        <div class="participant-card-header">
                            <div>
                                <span class="participant-number">PESERTA 1</span>
                                <h4>Data Mahasiswa</h4>
                            </div>

                            <span class="participant-leader-badge">
                                <i class="bi bi-star-fill"></i>
                                Ketua Kelompok
                            </span>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span>*</span></label>
                                <input type="text"
                                       name="peserta[0][nama_lengkap]"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">NIM <span>*</span></label>
                                <input type="text"
                                       name="peserta[0][nim]"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Fakultas <span>*</span></label>
                                <input type="text"
                                       name="peserta[0][fakultas]"
                                       class="form-control"
                                       placeholder="Masukkan fakultas"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Program Studi <span>*</span></label>
                                <input type="text"
                                       name="peserta[0][program_studi]"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text"
                                       name="peserta[0][tempat_lahir]"
                                       class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date"
                                       name="peserta[0][tanggal_lahir]"
                                       class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="peserta[0][jenis_kelamin]"
                                        class="form-select">
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nomor WhatsApp <span>*</span></label>
                                <input type="text"
                                       name="peserta[0][nomor_whatsapp]"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email <span>*</span></label>
                                <input type="email"
                                       name="peserta[0][email]"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Alamat Domisili <span>*</span></label>
                                <textarea name="peserta[0][alamat]"
                                          class="form-control"
                                          rows="3"
                                          required></textarea>
                            </div>

                            {{-- DOKUMEN PERSYARATAN PESERTA --}}
                            @foreach ($persyaratanPeserta as $item)
                                <div class="col-md-6">
                                    <label class="form-label">
                                        {{ $item->nama_persyaratan }} <span>*</span>
                                    </label>

                                    @if ($item->keterangan)
                                        <p class="form-text mb-2">
                                            {{ $item->keterangan }}
                                        </p>
                                    @endif

                                    <input type="file"
                                        name="peserta[0][dokumen][{{ $item->id }}]"
                                        class="form-control"
                                        accept=".pdf,.jpg,.jpeg,.png"
                                        required>

                                    <small class="form-text">
                                        Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                                    </small>
                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>

                <button type="button"
                        class="btn-add-participant d-none"
                        id="tambahPeserta">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Peserta
                </button>

                <div class="magang-form-note">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Untuk pengajuan kelompok, seluruh peserta wajib berasal
                        dari universitas yang sama. Pilih satu orang sebagai ketua
                        pengajuan.
                    </span>
                </div>
            </section>

            {{-- DOKUMEN PENGAJUAN --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <span class="section-number">05</span>
                    <div>
                        <h3>Dokumen Pengajuan</h3>
                        <p>Unggah dokumen administrasi yang diperlukan.</p>
                    </div>
                </div>

                @foreach ($persyaratanPengajuan as $item)
                    <div class="document-upload-item">
                        <label class="form-label">
                            {{ $item->nama_persyaratan }} <span>*</span>
                        </label>

                        @if ($item->keterangan)
                            <p>{{ $item->keterangan }}</p>
                        @endif

                        <input type="file"
                            name="dokumen_pengajuan[{{ $item->id }}]"
                            class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required>
                        <small class="form-text">
                            Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                        </small>
                    </div>
                @endforeach
            </section>

            {{-- PERNYATAAN --}}
            <section class="magang-form-card">
                <div class="form-check magang-agreement">
                    <input type="checkbox"
                           class="form-check-input"
                           id="persetujuan"
                           required>

                    <label class="form-check-label" for="persetujuan">
                        Saya menyatakan bahwa informasi dan dokumen yang
                        diberikan dalam formulir ini adalah benar dan dapat
                        dipertanggungjawabkan.
                    </label>
                </div>
            </section>

            <div class="magang-form-actions">
                <a href="{{ route('magang') }}" class="btn-cancel-form">
                    Kembali
                </a>

                <button type="submit" class="btn-submit-form">
                    Kirim Pengajuan
                    <i class="bi bi-arrow-right"></i>
                </button>
            </div>

        </form>
    </div>
</main>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formPengajuanMagang');
    const daftarPeserta = document.getElementById('daftarPesertaMagang');
    const tombolTambah = document.getElementById('tambahPeserta');
    const jenisPengajuan = document.querySelectorAll(
        'input[name="jenis_pengajuan"]'
    );

    if (!form || !daftarPeserta || !tombolTambah) return;

    function modeKelompok() {
        const pilihan = document.querySelector(
            'input[name="jenis_pengajuan"]:checked'
        );

        return pilihan && pilihan.value === 'kelompok';
    }

    function perbaruiPeserta() {
        const cards = daftarPeserta.querySelectorAll(
            '.magang-participant-card'
        );

        const kelompok = modeKelompok();

        cards.forEach((card, index) => {
            card.dataset.index = index;

            // Perbarui nomor peserta
            const nomor = card.querySelector('.participant-number');

            if (nomor) {
                nomor.textContent = `PESERTA ${index + 1}`;
            }

            // Perbarui nama input berdasarkan indeks peserta
            card.querySelectorAll('input, select, textarea').forEach(input => {
                if (input.name.startsWith('peserta[')) {
                    input.name = input.name.replace(
                        /peserta\[\d+\]/,
                        `peserta[${index}]`
                    );
                }
            });

            // Peserta pertama otomatis menjadi ketua kelompok
            const badge = card.querySelector('.participant-leader-badge');

            if (badge) {
                badge.classList.toggle(
                    'd-none',
                    !kelompok || index !== 0
                );
            }

            // Tombol hapus hanya untuk anggota selain peserta pertama
            let tombolHapus = card.querySelector('.btn-hapus-peserta');

            if (kelompok && index > 0) {
                if (!tombolHapus) {
                    tombolHapus = document.createElement('button');
                    tombolHapus.type = 'button';
                    tombolHapus.className = 'btn-hapus-peserta';
                    tombolHapus.innerHTML =
                        '<i class="bi bi-trash"></i> Hapus Peserta';

                    card.querySelector('.participant-card-header')
                        .appendChild(tombolHapus);

                    tombolHapus.addEventListener('click', function () {
                        card.remove();
                        perbaruiPeserta();
                    });
                }
            } else if (tombolHapus) {
                tombolHapus.remove();
            }
        });

        // Tombol tambah hanya muncul untuk pengajuan kelompok
        tombolTambah.classList.toggle('d-none', !kelompok);
    }

    function tambahPeserta() {
    const cards = daftarPeserta.querySelectorAll(
        '.magang-participant-card'
    );

    const indexBaru = cards.length;

    const pesertaBaru = cards[0].cloneNode(true);

    pesertaBaru.dataset.index = indexBaru;

    // Kosongkan semua input
    pesertaBaru.querySelectorAll('input, select, textarea').forEach(input => {
        if (input.type === 'file') {
            input.value = '';
        } else if (input.type === 'checkbox' || input.type === 'radio') {
            input.checked = false;
        } else {
            input.value = '';
        }

        // Perbarui indeks peserta pada nama input
        if (input.name.startsWith('peserta[')) {
            input.name = input.name.replace(
                /peserta\[\d+\]/,
                `peserta[${indexBaru}]`
            );
        }
    });

    // Sembunyikan badge ketua pada anggota tambahan
    const badge = pesertaBaru.querySelector(
        '.participant-leader-badge'
    );

    if (badge) {
        badge.classList.add('d-none');
    }

    daftarPeserta.appendChild(pesertaBaru);

    perbaruiPeserta();
}

    tombolTambah.addEventListener('click', tambahPeserta);

    // Perubahan jenis pengajuan
    jenisPengajuan.forEach(radio => {
        radio.addEventListener('change', function () {
            if (!modeKelompok()) {
                // Mandiri hanya memiliki satu peserta
                const cards = daftarPeserta.querySelectorAll(
                    '.magang-participant-card'
                );

                cards.forEach((card, index) => {
                    if (index > 0) {
                        card.remove();
                    }
                });
            }

            perbaruiPeserta();
        });
    });

    // Inisialisasi awal
    perbaruiPeserta();

    // Arahkan halaman ke notifikasi setelah pengiriman atau validasi gagal
    const notifikasiSuccess = document.getElementById('notifikasi-success');
    const notifikasiError = document.getElementById('notifikasi-error');

    if (notifikasiSuccess) {
        notifikasiSuccess.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    if (notifikasiError) {
        notifikasiError.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

});
</script>


@endsection
