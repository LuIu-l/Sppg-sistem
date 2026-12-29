@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Operasional')

@section('content')
@php $role = session('pengguna.role'); @endphp

<!-- KPI Stat Cards -->
<div class="row g-3 mb-4">
    @if(in_array($role, ['kepala_sppg', 'petugas']))
    <div class="col-md-6 col-xl-3">
        <div class="sppg-stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="sppg-stat-label mb-1">Penerima Manfaat</div>
                    <div class="sppg-stat-value">{{ $totalPenerima ?? 0 }}</div>
                </div>
                <div class="sppg-stat-icon emerald">
                    <i data-lucide="users" class="icon-md"></i>
                </div>
            </div>
            <a href="{{ route('penerima.index') }}" class="sppg-stat-link" style="color:var(--sppg-primary);">
                Lihat detail <i data-lucide="arrow-right" class="icon-sm"></i>
            </a>
        </div>
    </div>
    @endif

    @if(in_array($role, ['kepala_sppg', 'ahli_gizi']))
    <div class="col-md-6 col-xl-3">
        <div class="sppg-stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="sppg-stat-label mb-1">Menu Disetujui</div>
                    <div class="sppg-stat-value">{{ $menuDisetujui ?? 0 }}</div>
                </div>
                <div class="sppg-stat-icon emerald">
                    <i data-lucide="check-circle-2" class="icon-md"></i>
                </div>
            </div>
            <a href="{{ route('menu.index') }}" class="sppg-stat-link" style="color:var(--sppg-primary);">
                Kelola menu <i data-lucide="arrow-right" class="icon-sm"></i>
            </a>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="sppg-stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="sppg-stat-label mb-1">Total Menu Dibuat</div>
                    <div class="sppg-stat-value">{{ $totalMenu ?? 0 }}</div>
                </div>
                <div class="sppg-stat-icon indigo">
                    <i data-lucide="utensils-crossed" class="icon-md"></i>
                </div>
            </div>
            <a href="{{ route('menu.index') }}" class="sppg-stat-link" style="color:var(--sppg-accent-indigo);">
                Lihat semua <i data-lucide="arrow-right" class="icon-sm"></i>
            </a>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="sppg-stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="sppg-stat-label mb-1">Menu Menunggu</div>
                    <div class="sppg-stat-value">{{ $menuPending ?? 0 }}</div>
                </div>
                <div class="sppg-stat-icon amber">
                    <i data-lucide="clock" class="icon-md"></i>
                </div>
            </div>
            <a href="{{ route('menu.index') }}" class="sppg-stat-link" style="color:var(--sppg-accent-amber);">
                Tinjau menu <i data-lucide="arrow-right" class="icon-sm"></i>
            </a>
        </div>
    </div>
    @endif

    @if($role === 'kepala_sppg' || ($role === 'petugas' && session('pengguna.username') === 'petugasdistribusi'))
    <div class="col-md-6 col-xl-3">
        <div class="sppg-stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="sppg-stat-label mb-1">Distribusi Hari Ini</div>
                    <div class="sppg-stat-value">{{ $distribusiHariIni ?? 0 }}</div>
                </div>
                <div class="sppg-stat-icon sky">
                    <i data-lucide="truck" class="icon-md"></i>
                </div>
            </div>
            <a href="{{ route('distribusi.index') }}" class="sppg-stat-link" style="color:var(--sppg-accent-sky);">
                Lihat distribusi <i data-lucide="arrow-right" class="icon-sm"></i>
            </a>
        </div>
    </div>
    @endif

    @if($role === 'kepala_sppg' || ($role === 'petugas' && session('pengguna.username') === 'petugasgudang'))
    <div class="col-md-6 col-xl-3">
        <div class="sppg-stat-card">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="sppg-stat-label mb-1">Stok Kritis</div>
                    <div class="sppg-stat-value">{{ $stokKritis ?? 0 }}</div>
                </div>
                <div class="sppg-stat-icon rose">
                    <i data-lucide="alert-triangle" class="icon-md"></i>
                </div>
            </div>
            <a href="{{ route('logistik.index') }}" class="sppg-stat-link" style="color:var(--sppg-accent-rose);">
                Cek gudang <i data-lucide="arrow-right" class="icon-sm"></i>
            </a>
        </div>
    </div>
    @endif
</div>

<!-- Distribusi Harian & Alert Stok Kritis -->
<div class="row g-4 mb-4">
    @if($role === 'kepala_sppg' || ($role === 'petugas' && session('pengguna.username') === 'petugasdistribusi'))
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i data-lucide="bar-chart-3" style="color:var(--sppg-primary);"></i>
                    <span>Rekapitulasi Distribusi Harian</span>
                </h6>
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                    {{ \Carbon\Carbon::today()->locale('id')->isoFormat('dddd, D MMM Y') }}
                </span>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
                @php
                    $porsiTersalurkan = $totalPorsiHariIni ?? 0;
                    $totalAktif = ($totalPenerima ?? 0);
                    $belumMenerima = $totalPenerimaBelum ?? 0;
                    $persentase = $totalAktif > 0 ? min(100, round(($porsiTersalurkan / $totalAktif) * 100)) : 0;
                @endphp

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-semibold text-muted">Progres Penyaluran</span>
                        <span class="small fw-bold font-mono" style="color:var(--sppg-primary);">{{ $persentase }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: {{ $persentase }}%" aria-valuenow="{{ $persentase }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="rounded-3 p-3" style="background:var(--sppg-primary-soft);border:1px solid var(--sppg-primary-border);">
                            <div class="fw-bold font-mono fs-3" style="color:var(--sppg-primary-dark);">{{ $porsiTersalurkan }}</div>
                            <small class="text-muted fw-semibold">Tersalurkan</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 p-3" style="background:var(--sppg-accent-amber-soft);border:1px solid #fde68a;">
                            <div class="fw-bold font-mono fs-3" style="color:var(--sppg-accent-amber);">{{ $belumMenerima }}</div>
                            <small class="text-muted fw-semibold">Belum Terima</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 p-3" style="background:var(--sppg-accent-sky-soft);border:1px solid #bae6fd;">
                            <div class="fw-bold font-mono fs-3" style="color:var(--sppg-accent-sky);">{{ $totalAktif }}</div>
                            <small class="text-muted fw-semibold">Total Penerima</small>
                        </div>
                    </div>
                </div>

                <p class="small text-muted mt-3 mb-0 d-flex align-items-center gap-1">
                    <i data-lucide="info" class="icon-sm"></i>
                    Data diperbarui secara real-time dari transaksi distribusi hari ini.
                </p>
            </div>
        </div>
    </div>
    @endif

    @if($role === 'kepala_sppg' || ($role === 'petugas' && session('pengguna.username') === 'petugasgudang'))
    <div class="col-lg-6">
        <div class="card h-100 overflow-hidden">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i data-lucide="alert-triangle" style="color:var(--sppg-accent-rose);"></i>
                    <span>Alert Stok Bahan Kritis</span>
                </h6>
                <a href="{{ route('logistik.index') }}" class="btn btn-sm btn-light border text-danger">Kelola Gudang</a>
            </div>
            <div class="card-body p-0">
                @if(isset($stokKritisList) && $stokKritisList->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabel-stok-kritis">
                        <thead>
                            <tr>
                                <th class="ps-4">Bahan Makanan</th>
                                <th class="text-center">Stok Aktual</th>
                                <th class="text-center">Minimum</th>
                                <th class="text-center pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stokKritisList as $stok)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $stok->bahanMakanan->nama_bahan ?? '-' }}</div>
                                    <small class="text-muted">{{ $stok->bahanMakanan->satuan ?? '' }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold font-mono text-danger">{{ number_format($stok->stok_aktual, 1) }}</span>
                                </td>
                                <td class="text-center font-mono text-muted">{{ number_format($stok->bahanMakanan->stok_minimum, 1) }}</td>
                                <td class="text-center pe-4">
                                    @if($stok->stok_aktual <= 0)
                                        <span class="badge bg-danger bg-opacity-10 text-danger">HABIS</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning">KRITIS</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <div class="sppg-stat-icon emerald mx-auto mb-3" style="width:52px;height:52px;">
                        <i data-lucide="check-circle-2" class="icon-lg"></i>
                    </div>
                    <p class="mb-1 fw-bold" style="color:var(--sppg-primary-dark);">Semua Stok Aman</p>
                    <p class="mb-0 small">Tidak ada bahan makanan di bawah ambang batas minimum.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Statistik Gizi & Menu Terbaru -->
@if(in_array($role, ['kepala_sppg', 'ahli_gizi']))
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i data-lucide="pie-chart" style="color:var(--sppg-primary);"></i>
                    <span>Statistik Komposisi Gizi</span>
                </h6>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                @if(isset($statistikGizi) && ($statistikGizi['protein'] + $statistikGizi['karbohidrat'] + $statistikGizi['lemak']) > 0)
                <div style="position: relative; width: 100%; max-width: 260px;">
                    <canvas id="chartGizi"></canvas>
                </div>
                <div class="row w-100 mt-4 text-center g-2">
                    <div class="col-4">
                        <div class="rounded-3 p-2" style="background:var(--sppg-primary-soft);">
                            <div class="fw-bold font-mono" style="color:var(--sppg-primary-dark);">{{ $statistikGizi['protein'] }}g</div>
                            <small class="text-muted">Protein</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 p-2" style="background:var(--sppg-accent-amber-soft);">
                            <div class="fw-bold font-mono" style="color:var(--sppg-accent-amber);">{{ $statistikGizi['karbohidrat'] }}g</div>
                            <small class="text-muted">Karbo</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 p-2" style="background:var(--sppg-accent-rose-soft);">
                            <div class="fw-bold font-mono" style="color:var(--sppg-accent-rose);">{{ $statistikGizi['lemak'] }}g</div>
                            <small class="text-muted">Lemak</small>
                        </div>
                    </div>
                </div>
                <p class="text-muted small mt-3 mb-0 text-center">
                    Rata-rata dari <strong>{{ $menuDisetujui ?? 0 }}</strong> menu disetujui • <strong class="font-mono">{{ $statistikGizi['kalori'] }} kCal</strong>
                </p>
                @else
                <div class="text-center py-4 text-muted">
                    <i data-lucide="bar-chart-2" class="icon-xl mb-2 opacity-50"></i>
                    <p class="mb-0 small">Belum ada data gizi dari menu yang disetujui.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100 overflow-hidden">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i data-lucide="utensils" style="color:var(--sppg-primary);"></i>
                    <span>Menu Gizi Terbaru</span>
                </h6>
                <a href="{{ route('menu.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if(isset($menuTerbaru) && $menuTerbaru->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" id="tabel-menu-terbaru">
                        <thead>
                            <tr>
                                <th class="ps-4">Nama Menu</th>
                                <th>Kalori</th>
                                <th>Tanggal</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menuTerbaru as $m)
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">{{ $m->nama_menu }}</td>
                                <td><span class="badge bg-light text-dark border font-mono">{{ $m->total_kalori }} kCal</span></td>
                                <td class="text-muted small">{{ \Carbon\Carbon::parse($m->tanggal_berlaku)->format('d M Y') }}</td>
                                <td class="pe-4">
                                    @if($m->status === 'disetujui')
                                        <span class="badge bg-success bg-opacity-10 text-success">Disetujui</span>
                                    @elseif($m->status === 'ditolak')
                                        <span class="badge bg-danger bg-opacity-10 text-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i data-lucide="clipboard-x" class="icon-xl mb-2 opacity-50"></i>
                    <p class="mb-0 small">Belum ada menu gizi yang dibuat.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Log Aktivitas Terbaru -->
@if($role === 'kepala_sppg' || ($role === 'petugas' && session('pengguna.username') !== 'petugasgudang'))
<div class="card overflow-hidden">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
            <i data-lucide="activity" style="color:var(--sppg-primary);"></i>
            <span>Log Aktivitas Terbaru</span>
        </h6>
        <a href="{{ route('distribusi.riwayat') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @if(isset($logAktivitas) && $logAktivitas->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle" id="tabel-log-aktivitas">
                <thead>
                    <tr>
                        <th class="ps-4">Penerima</th>
                        <th>Menu / Paket</th>
                        <th>Petugas</th>
                        <th>Waktu</th>
                        <th class="text-center pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logAktivitas as $log)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">{{ $log->penerima->nama ?? '-' }}</div>
                            <small class="text-muted font-mono">{{ $log->penerima->kode_penerima ?? '' }}</small>
                        </td>
                        <td>{{ $log->jadwal->menuGizi->nama_menu ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-dark border d-inline-flex align-items-center gap-1">
                                <i data-lucide="user" class="icon-sm"></i> {{ $log->petugas->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="text-muted small">
                            {{ $log->waktu_distribusi->locale('id')->isoFormat('D MMM Y, HH:mm') }}
                        </td>
                        <td class="text-center pe-4">
                            @if($log->status === 'terdistribusi')
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">Tersalurkan</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">Dibatalkan</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5 text-muted">
            <i data-lucide="inbox" class="icon-xl mb-2 opacity-50"></i>
            <p class="mb-0 small">Belum ada data aktivitas distribusi.</p>
        </div>
        @endif
    </div>
</div>
@endif
@endsection

@section('scripts')
@if(in_array($role, ['kepala_sppg', 'ahli_gizi']) && isset($statistikGizi))
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartGizi');
        if (!ctx) return;

        const dataGizi = {
            protein: {{ $statistikGizi['protein'] ?? 0 }},
            karbohidrat: {{ $statistikGizi['karbohidrat'] ?? 0 }},
            lemak: {{ $statistikGizi['lemak'] ?? 0 }}
        };

        if (dataGizi.protein + dataGizi.karbohidrat + dataGizi.lemak <= 0) return;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Protein (g)', 'Karbohidrat (g)', 'Lemak (g)'],
                datasets: [{
                    data: [dataGizi.protein, dataGizi.karbohidrat, dataGizi.lemak],
                    backgroundColor: ['#059669', '#d97706', '#e11d48'],
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 16,
                            usePointStyle: true,
                            pointStyleWidth: 10,
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '600' }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const persen = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                return ` ${ctx.label}: ${ctx.parsed}g (${persen}%)`;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endif
@endsection
