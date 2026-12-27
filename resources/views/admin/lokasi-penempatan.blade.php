
@extends('layouts.admin')

@section('title', 'Lokasi Penempatan - Trayaksa')
@section('page-title', 'Lokasi Penempatan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-lokasi-penempatan.css') }}">
@endpush

@section('content')

<main class="lokasi-page">

    <div class="lokasi-header">
        <div>
            <h2>Data Lokasi Penempatan</h2>
            <p>Kelola lokasi dan kapasitas untuk penempatan peserta PKL.</p>
        </div>

        <button type="button" class="btn-tambah-lokasi"
            data-bs-toggle="modal" data-bs-target="#modalTambahLokasi">
            <i class="bi bi-plus-lg"></i>
            Tambah Lokasi
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum berhasil disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="lokasi-summary">
        <div class="lokasi-summary-card">
            <span>Total Lokasi</span>
            <strong>{{ $lokasi->count() }}</strong>
        </div>

        <div class="lokasi-summary-card">
            <span>Lokasi Aktif</span>
            <strong>{{ $lokasi->where('status', 'aktif')->count() }}</strong>
        </div>

        <div class="lokasi-summary-card">
            <span>Peserta PKL Berlangsung Hari Ini</span>
            <strong>{{ $lokasi->sum('jumlah_peserta') }}</strong>
        </div>
    </div>

    <div class="lokasi-table-card">
        <div class="lokasi-table-heading">
            <div>
                <h3>Daftar Lokasi</h3>
                <p>Informasi lokasi, kapasitas, dan jumlah peserta yang sedang menjalani PKL hari ini.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table lokasi-table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Lokasi</th>
                        <th>Keterangan</th>
                        <th>Kapasitas</th>
                        <th>Terisi Hari Ini</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lokasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $item->nama_lokasi }}</strong>
                            </td>

                            <td>
                                {{ $item->keterangan ?: '-' }}
                            </td>

                            <td>{{ $item->kapasitas }} peserta</td>

                            <td>
                                <div class="kapasitas-info">
                                    <strong>
                                        {{ $item->jumlah_peserta }} / {{ $item->kapasitas }}
                                    </strong>
                                    <small>peserta hari ini</small>

                                    <div class="kapasitas-progress">
                                        <div style="width: {{ min(100, ($item->jumlah_peserta / $item->kapasitas) * 100) }}%"></div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="status-lokasi {{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td>
                                <button type="button"
                                    class="btn-edit-lokasi"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditLokasi"
                                    data-id="{{ $item->id }}"
                                    data-nama="{{ $item->nama_lokasi }}"
                                    data-keterangan="{{ $item->keterangan }}"
                                    data-kapasitas="{{ $item->kapasitas }}"
                                    data-status="{{ $item->status }}"
                                    data-url="{{ route('admin.lokasi-penempatan.update', $item->id) }}">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="lokasi-empty">
                                <i class="bi bi-geo-alt"></i>
                                <strong>Belum ada lokasi penempatan</strong>
                                <span>Tambahkan lokasi untuk mulai mengatur penempatan peserta PKL.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</main>

{{-- Modal Tambah Lokasi --}}
<div class="modal fade" id="modalTambahLokasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content lokasi-modal">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Tambah Lokasi</h5>
                    <p>Masukkan informasi lokasi penempatan baru.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.lokasi-penempatan.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lokasi <span>*</span></label>
                        <input type="text" name="nama_lokasi" class="form-control"
                            placeholder="Contoh: Terminal Bulupitu" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"
                            placeholder="Alamat atau informasi tambahan lokasi"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kapasitas Peserta <span>*</span></label>
                        <input type="number" name="kapasitas" class="form-control"
                            min="1" placeholder="Masukkan kapasitas" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-batal" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn-simpan">
                        Simpan Lokasi
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Modal Edit Lokasi --}}
<div class="modal fade" id="modalEditLokasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content lokasi-modal">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Edit Lokasi</h5>
                    <p>Perbarui informasi lokasi penempatan.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formEditLokasi" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lokasi <span>*</span></label>
                        <input type="text" name="nama_lokasi" id="editNamaLokasi"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="editKeteranganLokasi"
                            class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kapasitas Peserta <span>*</span></label>
                        <input type="number" name="kapasitas" id="editKapasitasLokasi"
                            class="form-control" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Lokasi <span>*</span></label>
                        <select name="status" id="editStatusLokasi" class="form-select" required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-batal" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn-simpan">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEdit = document.getElementById('modalEditLokasi');

        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            document.getElementById('formEditLokasi').action =
                button.dataset.url;

            document.getElementById('editNamaLokasi').value =
                button.dataset.nama;

            document.getElementById('editKeteranganLokasi').value =
                button.dataset.keterangan || '';

            document.getElementById('editKapasitasLokasi').value =
                button.dataset.kapasitas;

            document.getElementById('editStatusLokasi').value =
                button.dataset.status;
        });
    });
</script>

@endsection
