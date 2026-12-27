@extends('layouts.admin')

@section('title', 'Dashboard Admin - Trayaksa')

@section('page-title', 'Dashboard Admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
@endpush

@section('content')

<main class="container-fluid admin-dashboard">

    {{-- Header Dashboard --}}
    <div class="admin-header">

        <div class="admin-header-content">

            <div>
                <h2>Dashboard Admin</h2>

                <p>
                    Pusat pemantauan dan pengelolaan program
                    PKL dan Magang Trans Banyumas.
                </p>
            </div>

            <div class="dashboard-header-icon">
                <i class="bi bi-speedometer2"></i>
            </div>

        </div>

    </div>


    {{-- Ringkasan Statistik --}}
    <h4 class="admin-section-title">
        <i class="bi bi-grid me-2"></i>
        Ringkasan Aktivitas
    </h4>

    <div class="row g-3 mb-4">

        @php
            $cards = [
                [
                    'label' => 'Total Pengajuan',
                    'value' => $totalPengajuan,
                    'class' => 'total',
                    'icon' => 'bi-folder2-open'
                ],
                [
                    'label' => 'Peserta Aktif',
                    'value' => $pesertaAktif,
                    'class' => 'accepted',
                    'icon' => 'bi-people'
                ],
                [
                    'label' => 'Kegiatan Berlangsung',
                    'value' => $kegiatanBerlangsung,
                    'class' => 'waiting',
                    'icon' => 'bi-calendar-check'
                ],
            ];
        @endphp

        @foreach ($cards as $card)

            <div class="col-12 col-md-4">

                <div class="stat-card {{ $card['class'] }}">

                    <div class="stat-icon">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>

                    <p class="stat-label">
                        {{ $card['label'] }}
                    </p>

                    <h3 class="stat-value">
                        {{ $card['value'] }}
                    </h3>

                </div>

            </div>

        @endforeach

    </div>


    {{-- Grafik Perkembangan Pengajuan --}}
    <div class="admin-chart-card mb-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div class="chart-heading mb-0">

                <div class="table-header-icon">
                    <i class="bi bi-bar-chart-line"></i>
                </div>

                <div>
                    <h5>Perkembangan Pengajuan</h5>
                    <p>Jumlah pengajuan PKL dan Magang setiap bulan</p>
                </div>

            </div>

            <form action="{{ route('admin.dashboard') }}" method="GET">
                <select
                    name="tahun"
                    class="form-select form-select-sm"
                    onchange="this.form.submit()"
                    style="min-width: 120px;"
                >
                    @for ($i = now()->year; $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </form>

        </div>

        <div style="position: relative; height: 320px;">
            <canvas id="grafikPengajuan"></canvas>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const dataPengajuan = @json($grafikPengajuan);

        const namaBulan = [
            'Januari', 'Februari', 'Maret',
            'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];

        const canvas = document.getElementById('grafikPengajuan');

        new Chart(canvas, {
            type: 'bar',

            data: {
                labels: namaBulan,

                datasets: [
                    {
                        label: 'PKL',
                        data: dataPengajuan.map(item => item.pkl),
                        backgroundColor: '#1D4ED8',
                        borderRadius: 5,
                        barThickness: 18
                    },
                    {
                        label: 'Magang',
                        data: dataPengajuan.map(item => item.magang),
                        backgroundColor: '#F59E0B',
                        borderRadius: 5,
                        barThickness: 18
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end'
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#E5E7EB'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>



{{-- Pengingat Admin --}}
<div class="admin-chart-card mb-4" id="pengingat-admin">

    <div class="chart-heading mb-4">
        <div class="table-header-icon">
            <i class="bi bi-bell"></i>
        </div>

        <div>
            <h5>Pengingat Admin</h5>
            <p>Informasi yang membutuhkan tindak lanjut</p>
        </div>
    </div>

    @php
        $pengingat = [
            [
                'judul' => 'Pengajuan Belum Diverifikasi',
                'deskripsi' => 'Pengajuan yang masih menunggu pemeriksaan admin.',
                'icon' => 'bi-hourglass-split',
                'warna' => 'warning',
                'program' => [
                    [
                        'nama' => 'PKL',
                        'jumlah' => $pengingatMenungguPkl,
                        'route' => 'admin.pengajuan.pkl',
                        'filter' => ['status' => 'menunggu'],
                    ],
                    [
                        'nama' => 'Magang',
                        'jumlah' => $pengingatMenungguMagang,
                        'route' => 'admin.pengajuan.magang',
                        'filter' => ['status' => 'menunggu'],
                    ],
                ],
            ],
            [
                'judul' => 'Jadwal Belum Ditentukan',
                'deskripsi' => 'Pengajuan diterima yang belum memiliki jadwal resmi.',
                'icon' => 'bi-calendar-x',
                'warna' => 'secondary',
                'program' => [
                    [
                        'nama' => 'PKL',
                        'jumlah' => $pengingatBelumDijadwalkanPkl,
                        'route' => 'admin.pengelolaan.pkl',
                        'filter' => ['status' => 'belum_dijadwalkan'],
                    ],
                    [
                        'nama' => 'Magang',
                        'jumlah' => $pengingatBelumDijadwalkanMagang,
                        'route' => 'admin.pengelolaan.magang',
                        'filter' => ['status' => 'belum_dijadwalkan'],
                    ],
                ],
            ],
            [
                'judul' => 'Peserta Segera Memulai',
                'deskripsi' => 'Kegiatan yang akan dimulai dalam 7 hari ke depan.',
                'icon' => 'bi-calendar-event',
                'warna' => 'primary',
                'program' => [
                    [
                        'nama' => 'PKL',
                        'jumlah' => $pengingatSegeraMulaiPkl,
                        'route' => 'admin.pengelolaan.pkl',
                        'filter' => ['pengingat' => 'segera_mulai'],
                    ],
                    [
                        'nama' => 'Magang',
                        'jumlah' => $pengingatSegeraMulaiMagang,
                        'route' => 'admin.pengelolaan.magang',
                        'filter' => ['pengingat' => 'segera_mulai'],
                    ],
                ],
            ],
            [
                'judul' => 'Peserta Segera Selesai',
                'deskripsi' => 'Kegiatan yang akan berakhir dalam 7 hari ke depan.',
                'icon' => 'bi-calendar-check',
                'warna' => 'success',
                'program' => [
                    [
                        'nama' => 'PKL',
                        'jumlah' => $pengingatSegeraSelesaiPkl,
                        'route' => 'admin.pengelolaan.pkl',
                        'filter' => ['pengingat' => 'segera_selesai'],
                    ],
                    [
                        'nama' => 'Magang',
                        'jumlah' => $pengingatSegeraSelesaiMagang,
                        'route' => 'admin.pengelolaan.magang',
                        'filter' => ['pengingat' => 'segera_selesai'],
                    ],
                ],
            ],
        ];
    @endphp

    <div class="reminder-list">

        @php
            $adaPengingat = collect($pengingat)->contains(function ($item) {
                return collect($item['program'])->contains(function ($program) {
                    return $program['jumlah'] > 0;
                });
            });
        @endphp

        @forelse ($pengingat as $item)

            @php
                $programAktif = collect($item['program'])
                    ->filter(fn ($program) => $program['jumlah'] > 0);
            @endphp

            @if ($programAktif->isNotEmpty())

                <div class="reminder-item">

                    <div class="reminder-icon {{ $item['warna'] }}">
                        <i class="bi {{ $item['icon'] }}"></i>
                    </div>

                    <div class="reminder-content">
                        <strong>{{ $item['judul'] }}</strong>
                        <p>{{ $item['deskripsi'] }}</p>
                    </div>

                    <div class="reminder-action">

                        @foreach ($programAktif as $program)

                            <div class="reminder-program">

                                <span class="reminder-count">
                                    {{ $program['jumlah'] }}
                                </span>

                                <a href="{{ route($program['route'], $program['filter']) }}"
                                    class="reminder-link">
                                    {{ $program['nama'] }}
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        @endforeach

                    </div>

                </div>

            @endif

        @empty
        @endforelse

        @if (!$adaPengingat)
            <div class="reminder-empty">
                <i class="bi bi-check-circle"></i>
                <strong>Tidak Ada Pengingat</strong>
                <p>Seluruh pengajuan dan jadwal sudah dalam kondisi terpantau.</p>
            </div>
        @endif

    </div>

</div>



</main>

@endsection
