
@extends('layouts.app')

@section('title', 'Formulir Pengajuan PKL')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pkl-form.css') }}">
@endpush

@section('content')

<main class="magang-form-page pkl-form-page">
    <div class="container">

        {{-- HEADER --}}
        <div class="magang-form-header">
            <span class="form-label-top">PENDAFTARAN PRAKTIK KERJA LAPANGAN</span>
            <h1>Formulir Pengajuan PKL</h1>
            <p>
                Lengkapi formulir berikut dengan data yang benar untuk mengajukan
                kegiatan Praktik Kerja Lapangan di lingkungan Trans Banyumas.
            </p>
        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show pkl-alert" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- NOTIFIKASI VALIDASI --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show pkl-alert"
                 role="alert" id="notifikasi-error">

                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Pengajuan PKL gagal dikirim!</strong>
                </div>

                <p>Silakan periksa kembali data berikut:</p>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- KEMBALI --}}
        <a href="{{ route('pkl') }}" class="btn-kembali-form">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Informasi PKL
        </a>

        <form action="{{ route('pkl.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="formPengajuanPkl">

            @csrf

            {{-- 01. JENIS PENGAJUAN --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <div class="section-number">01</div>
                    <div>
                        <h3>Jenis Pengajuan</h3>
                        <p>Tentukan pihak yang mengajukan kegiatan PKL.</p>
                    </div>
                </div>

                <div class="pkl-form-group">
                    <label for="jenis_pengaju" class="form-label">
                        Pengajuan dilakukan oleh <span>*</span>
                    </label>

                    <select name="jenis_pengaju" id="jenis_pengaju"
                            class="form-select" required>
                        <option value="sekolah"
                            {{ old('jenis_pengaju', 'sekolah') == 'sekolah' ? 'selected' : '' }}>
                            Pihak Sekolah
                        </option>
                        <option value="siswa"
                            {{ old('jenis_pengaju') == 'siswa' ? 'selected' : '' }}>
                            Siswa secara langsung (mandiri)
                        </option>
                    </select>
                </div>

                <div class="magang-form-note">
                    <i class="bi bi-info-circle-fill"></i>
                    <p>
                        Pilih pihak sekolah apabila pengajuan dilakukan oleh guru
                        atau perwakilan sekolah. Pilih siswa mandiri apabila
                        pengajuan dilakukan langsung oleh siswa.
                    </p>
                </div>
            </section>

            {{-- 02. IDENTITAS SEKOLAH DAN PERIODE PKL --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <div class="section-number">02</div>
                    <div>
                        <h3>Identitas Sekolah</h3>
                        <p>Informasi sekolah asal dan rencana periode pelaksanaan PKL.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="pkl-form-group">
                            <label for="nama_sekolah" class="form-label">
                                Nama Sekolah <span>*</span>
                            </label>
                            <input type="text" name="nama_sekolah" id="nama_sekolah"
                                   class="form-control"
                                   value="{{ old('nama_sekolah') }}"
                                   placeholder="Masukkan nama sekolah" required>
                            @error('nama_sekolah')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pkl-form-group">
                            <label for="jurusan" class="form-label">
                                Jurusan / Program Keahlian <span>*</span>
                            </label>
                            <input type="text" name="jurusan" id="jurusan"
                                   class="form-control"
                                   value="{{ old('jurusan') }}"
                                   placeholder="Contoh: Rekayasa Perangkat Lunak" required>
                            @error('jurusan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="pkl-form-group">
                            <label for="alamat_sekolah" class="form-label">
                                Alamat Sekolah <span>*</span>
                            </label>
                            <textarea name="alamat_sekolah" id="alamat_sekolah"
                                      class="form-control" rows="3"
                                      placeholder="Masukkan alamat lengkap sekolah"
                                      required>{{ old('alamat_sekolah') }}</textarea>
                            @error('alamat_sekolah')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="pkl-subsection-heading">
                    <i class="bi bi-calendar-range"></i>
                    <div>
                        <h4>Rencana Periode PKL</h4>
                        <p>Tentukan perkiraan waktu pelaksanaan PKL.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="pkl-form-group">
                            <label for="tanggal_mulai" class="form-label">
                                Rencana Tanggal Mulai <span>*</span>
                            </label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                                   class="form-control"
                                   value="{{ old('tanggal_mulai') }}" required>
                            @error('tanggal_mulai')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pkl-form-group">
                            <label for="tanggal_selesai" class="form-label">
                                Rencana Tanggal Selesai <span>*</span>
                            </label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                                   class="form-control"
                                   value="{{ old('tanggal_selesai') }}" required>
                            @error('tanggal_selesai')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="magang-form-note note-gold">
                    <i class="bi bi-info-circle-fill"></i>
                    <p>
                        Tanggal yang diajukan merupakan rencana pelaksanaan PKL
                        dan dapat disesuaikan berdasarkan kesepakatan dengan
                        pihak Trans Banyumas.
                    </p>
                </div>
            </section>

            {{-- 03. IDENTITAS PIHAK PENGAJU --}}
            <fieldset id="form-sekolah" class="pkl-dynamic-form">
                <section class="magang-form-card">
                    <div class="magang-section-heading">
                        <div class="section-number" id="nomor-sekolah">03</div>
                        <div>
                            <h3>Identitas Pihak Pengaju</h3>
                            <p>Data guru atau perwakilan sekolah yang mengajukan PKL.</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="pkl-form-group">
                                <label for="nama_pengaju" class="form-label">
                                    Nama Pihak Pengaju <span>*</span>
                                </label>
                                <input type="text" name="nama_pengaju" id="nama_pengaju"
                                       class="form-control"
                                       value="{{ old('nama_pengaju') }}"
                                       placeholder="Nama guru / perwakilan sekolah" required>
                                @error('nama_pengaju')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="pkl-form-group">
                                <label for="hubungan_pengaju" class="form-label">
                                    Jabatan / Hubungan <span>*</span>
                                </label>
                                <select name="hubungan_pengaju" id="hubungan_pengaju"
                                        class="form-select" required>
                                    <option value="">Pilih hubungan</option>
                                    @foreach (['Guru Pembimbing', 'Wali Kelas', 'Perwakilan Sekolah', 'Lainnya'] as $hubungan)
                                        <option value="{{ $hubungan }}"
                                            {{ old('hubungan_pengaju') == $hubungan ? 'selected' : '' }}>
                                            {{ $hubungan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('hubungan_pengaju')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="pkl-form-group">
                                <label for="whatsapp_pengaju" class="form-label">
                                    Nomor WhatsApp Pihak Pengaju <span>*</span>
                                </label>
                                <input type="tel" name="whatsapp_pengaju" id="whatsapp_pengaju"
                                       class="form-control"
                                       value="{{ old('whatsapp_pengaju') }}"
                                       placeholder="Contoh: 081234567890" required>
                                @error('whatsapp_pengaju')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>
            </fieldset>

            {{-- 04. DATA PESERTA --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <div class="section-number" id="nomor-peserta">04</div>
                    <div>
                        <h3>Data Peserta PKL</h3>
                        <p>
                            Masukkan identitas siswa yang akan mengikuti kegiatan PKL.
                            Setiap peserta wajib melampirkan kartu pelajar.
                        </p>
                    </div>
                </div>

                <div id="daftar-peserta">
                    <div class="pkl-participant-card peserta-item">
                        <div class="participant-card-header peserta-item-header">
                            <div class="participant-heading">
                                <span class="participant-number">01</span>
                                <div>
                                    <h4>Peserta 1</h4>
                                    <p>Lengkapi identitas calon peserta PKL.</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="pkl-form-group">
                                    <label class="form-label">Nama Lengkap <span>*</span></label>
                                    <input type="text" name="peserta[0][nama_lengkap]"
                                           class="form-control"
                                           value="{{ old('peserta.0.nama_lengkap') }}"
                                           placeholder="Nama lengkap siswa" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="pkl-form-group">
                                    <label class="form-label">Nomor WhatsApp</label>
                                    <input type="tel" name="peserta[0][nomor_whatsapp]"
                                           class="form-control"
                                           value="{{ old('peserta.0.nomor_whatsapp') }}"
                                           placeholder="Nomor WhatsApp siswa">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="pkl-form-group">
                                    <label class="form-label">NIS</label>
                                    <input type="text" name="peserta[0][nis]"
                                           class="form-control"
                                           value="{{ old('peserta.0.nis') }}"
                                           placeholder="Nomor Induk Siswa">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="pkl-form-group">
                                    <label class="form-label">NISN</label>
                                    <input type="text" name="peserta[0][nisn]"
                                           class="form-control"
                                           value="{{ old('peserta.0.nisn') }}"
                                           placeholder="Nomor Induk Siswa Nasional">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="pkl-form-group">
                                    <label class="form-label">Tempat Lahir</label>
                                    <input type="text" name="peserta[0][tempat_lahir]"
                                           class="form-control"
                                           value="{{ old('peserta.0.tempat_lahir') }}"
                                           placeholder="Tempat lahir">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="pkl-form-group">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="peserta[0][tanggal_lahir]"
                                           class="form-control"
                                           value="{{ old('peserta.0.tanggal_lahir') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="pkl-form-group">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select name="peserta[0][jenis_kelamin]" class="form-select">
                                        <option value="">Pilih jenis kelamin</option>
                                        <option value="Laki-laki"
                                            {{ old('peserta.0.jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>
                                        <option value="Perempuan"
                                            {{ old('peserta.0.jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="pkl-form-group">
                                    <label class="form-label">Kelas</label>
                                    <input type="text" name="peserta[0][kelas]"
                                           class="form-control"
                                           value="{{ old('peserta.0.kelas') }}"
                                           placeholder="Contoh: XII RPL 1">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="pkl-form-group">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="peserta[0][alamat]" class="form-control"
                                              rows="2"
                                              placeholder="Alamat tempat tinggal siswa">{{ old('peserta.0.alamat') }}</textarea>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="pkl-form-group">
                                    <label class="form-label">
                                        Kartu Pelajar <span>*</span>
                                    </label>

                                    <div class="pkl-upload-box">
                                        <div class="upload-icon">
                                            <i class="bi bi-person-vcard"></i>
                                        </div>
                                        <div class="upload-description">
                                            <strong>Unggah Kartu Pelajar</strong>
                                            <p>Masukkan kartu pelajar milik peserta ini.</p>
                                        </div>
                                        <input type="file"
                                               name="peserta[0][kartu_pelajar]"
                                               accept=".pdf,.jpg,.jpeg,.png"
                                               required>
                                        <small>PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" id="tambah-peserta" class="btn-add-participant">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Peserta
                </button>
            </section>

            {{-- 05. GURU PEMBIMBING SISWA MANDIRI --}}
            <fieldset id="form-siswa" class="pkl-dynamic-form" hidden disabled>
                <section class="magang-form-card">
                    <div class="magang-section-heading">
                        <div class="section-number" id="nomor-guru">04</div>
                        <div>
                            <h3>Guru Pembimbing</h3>
                            <p>Informasi guru pembimbing dari sekolah asal siswa.</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="pkl-form-group">
                                <label for="nama_guru_pembimbing" class="form-label">
                                    Nama Guru Pembimbing <span>*</span>
                                </label>
                                <input type="text" name="nama_guru_pembimbing"
                                       id="nama_guru_pembimbing"
                                       class="form-control"
                                       value="{{ old('nama_guru_pembimbing') }}"
                                       placeholder="Nama guru pembimbing" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="pkl-form-group">
                                <label for="whatsapp_guru_pembimbing" class="form-label">
                                    Nomor WhatsApp Guru <span>*</span>
                                </label>
                                <input type="tel" name="whatsapp_guru_pembimbing"
                                       id="whatsapp_guru_pembimbing"
                                       class="form-control"
                                       value="{{ old('whatsapp_guru_pembimbing') }}"
                                       placeholder="Contoh: 081234567890" required>
                            </div>
                        </div>
                    </div>
                </section>
            </fieldset>

            {{-- 05 / 06. DOKUMEN PENGAJUAN --}}
            <section class="magang-form-card">
                <div class="magang-section-heading">
                    <div class="section-number" id="nomor-dokumen">05</div>
                    <div>
                        <h3>Dokumen Pengajuan</h3>
                        <p>Unggah surat resmi permohonan PKL dari sekolah.</p>
                    </div>
                </div>

                <div class="pkl-form-group">
                    <label class="form-label">
                        Surat Pengantar / Permohonan PKL <span>*</span>
                    </label>

                    <div class="pkl-upload-box">
                        <div class="upload-icon">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </div>
                        <div class="upload-description">
                            <strong>Unggah Surat Permohonan PKL</strong>
                            <p>Masukkan surat resmi dari sekolah asal.</p>
                        </div>
                        <input type="file" name="surat_permohonan"
                               accept=".pdf" required>
                        <small>Format PDF. Maksimal 5 MB.</small>
                    </div>
                    @error('surat_permohonan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </section>

            {{-- PERNYATAAN --}}
            <div class="magang-agreement">
                <label>
                    <input type="checkbox" name="persetujuan" value="1" required
                        {{ old('persetujuan') ? 'checked' : '' }}>
                    <span>
                        Saya menyatakan bahwa seluruh informasi dan dokumen yang
                        diberikan dalam formulir pengajuan PKL ini benar dan
                        dapat dipertanggungjawabkan.
                    </span>
                </label>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="magang-form-actions">
                <a href="{{ route('pkl') }}" class="btn-cancel-form">
                    Kembali
                </a>

                <button type="submit" class="btn-submit-form">
                    Kirim Pengajuan PKL
                    <i class="bi bi-arrow-right"></i>
                </button>
            </div>

            <p class="pkl-submit-note">
                <i class="bi bi-shield-check"></i>
                Pastikan seluruh informasi telah diisi dengan benar sebelum dikirim.
            </p>

        </form>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisPengaju = document.getElementById('jenis_pengaju');
    const formSekolah = document.getElementById('form-sekolah');
    const formSiswa = document.getElementById('form-siswa');

    const daftarPeserta = document.getElementById('daftar-peserta');
    const tombolTambah = document.getElementById('tambah-peserta');

    const nomorBagianSekolah = document.getElementById('nomor-sekolah');
    const nomorBagianPeserta = document.getElementById('nomor-peserta');
    const nomorBagianGuru = document.getElementById('nomor-guru');
    const nomorBagianDokumen = document.getElementById('nomor-dokumen');

    let nomorUrutPeserta = 1;

    function perbaruiNomorPeserta() {
        const semuaPeserta = daftarPeserta.querySelectorAll('.peserta-item');

        semuaPeserta.forEach(function (peserta, index) {
            peserta.querySelector('h4').textContent = 'Peserta ' + (index + 1);

            const nomor = peserta.querySelector('.participant-number');
            if (nomor) {
                nomor.textContent = String(index + 1).padStart(2, '0');
            }

            peserta.querySelectorAll('input, select, textarea').forEach(function (input) {
                input.name = input.name.replace(
                    /peserta\[\d+\]/,
                    'peserta[' + index + ']'
                );
            });
        });

        nomorUrutPeserta = semuaPeserta.length;
    }

    function ubahForm() {
        const pilihan = jenisPengaju.value;

        if (pilihan === 'siswa') {
            formSekolah.hidden = true;
            formSekolah.disabled = true;

            formSiswa.hidden = false;
            formSiswa.disabled = false;

            tombolTambah.hidden = true;

            nomorBagianPeserta.textContent = '03';
            nomorBagianGuru.textContent = '04';
            nomorBagianDokumen.textContent = '05';

            while (daftarPeserta.children.length > 1) {
                daftarPeserta.lastElementChild.remove();
            }

            perbaruiNomorPeserta();
        } else {
            formSiswa.hidden = true;
            formSiswa.disabled = true;

            formSekolah.hidden = false;
            formSekolah.disabled = false;

            tombolTambah.hidden = false;

            nomorBagianSekolah.textContent = '03';
            nomorBagianPeserta.textContent = '04';
            nomorBagianDokumen.textContent = '05';

            perbaruiNomorPeserta();
        }
    }

    tombolTambah.addEventListener('click', function () {
        const pesertaPertama = daftarPeserta.querySelector('.peserta-item');
        const pesertaBaru = pesertaPertama.cloneNode(true);

        nomorUrutPeserta++;

        pesertaBaru.querySelector('h4').textContent =
            'Peserta ' + nomorUrutPeserta;

        const nomor = pesertaBaru.querySelector('.participant-number');
        if (nomor) {
            nomor.textContent = String(nomorUrutPeserta).padStart(2, '0');
        }

        pesertaBaru.querySelectorAll('input, select, textarea').forEach(function (input) {
            input.name = input.name.replace(
                /peserta\[\d+\]/,
                'peserta[' + (nomorUrutPeserta - 1) + ']'
            );

            if (input.type === 'checkbox' || input.type === 'radio') {
                input.checked = false;
            } else {
                input.value = '';
            }
        });

        const tombolHapus = document.createElement('button');
        tombolHapus.type = 'button';
        tombolHapus.className = 'btn-hapus-peserta';
        tombolHapus.innerHTML =
            '<i class="bi bi-trash"></i> Hapus Peserta';

        tombolHapus.addEventListener('click', function () {
            pesertaBaru.remove();
            perbaruiNomorPeserta();
        });

        pesertaBaru.querySelector('.peserta-item-header')
            .appendChild(tombolHapus);

        daftarPeserta.appendChild(pesertaBaru);
    });

    jenisPengaju.addEventListener('change', ubahForm);
    ubahForm();

    // Validasi tanggal selesai tidak boleh sebelum tanggal mulai.
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');

    function aturTanggalSelesai() {
        tanggalSelesai.min = tanggalMulai.value;

        if (
            tanggalMulai.value &&
            tanggalSelesai.value &&
            tanggalSelesai.value < tanggalMulai.value
        ) {
            tanggalSelesai.value = '';
        }
    }

    tanggalMulai.addEventListener('change', aturTanggalSelesai);
    aturTanggalSelesai();

    // Arahkan halaman ke notifikasi jika validasi gagal.
    const notifikasiError = document.getElementById('notifikasi-error');

    if (notifikasiError) {
        notifikasiError.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
});
</script>

@endsection
