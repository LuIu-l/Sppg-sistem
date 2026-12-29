<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPPG Terpadu — Layanan Gizi Masyarakat</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sppg-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sppg-theme.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
        .landing-nav {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--sppg-border);
        }
        .landing-hero {
            background:
                radial-gradient(circle at 8% 15%, rgba(5, 150, 105, 0.10) 0%, transparent 42%),
                radial-gradient(circle at 92% 85%, rgba(13, 148, 136, 0.09) 0%, transparent 42%),
                #f8fafc;
            border-bottom: 1px solid var(--sppg-border);
        }
        .ecard-header {
            background: linear-gradient(135deg, #065f46 0%, #059669 60%, #10b981 100%);
        }
        .qr-frame {
            background: #ffffff;
            border: 2px dashed var(--sppg-primary-border);
            border-radius: 16px;
            padding: 14px;
            display: inline-block;
            box-shadow: var(--sppg-shadow-sm);
        }
        .hero-mini-stat {
            background: #ffffff;
            border: 1px solid var(--sppg-border);
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: var(--sppg-shadow-xs);
        }
        .step-badge {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            background: var(--sppg-primary);
            color: #fff;
            font-family: var(--sppg-mono);
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .section-tight {
            padding-top: 2.25rem;
            padding-bottom: 2.25rem;
        }
        .nav-anchor {
            color: var(--sppg-text-secondary);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: color 0.15s ease;
        }
        .nav-anchor:hover {
            color: var(--sppg-primary);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg landing-nav sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="/">
                <img src="{{ asset('images/sppg-logo.png') }}" alt="Logo SPPG" class="sppg-brand-logo" style="width:36px;height:36px;">
                <div class="d-flex flex-column lh-1">
                    <span class="text-dark" style="font-weight:800;font-size:1rem;">SPPG Terpadu</span>
                    <span style="font-size:0.7rem;color:var(--sppg-primary);font-weight:600;">Layanan Gizi Masyarakat</span>
                </div>
            </a>

            <div class="d-none d-md-flex align-items-center gap-4">
                <a href="#alur" class="nav-anchor">Alur Layanan</a>
                <a href="#mitra" class="nav-anchor">Sekolah Mitra</a>
                <a href="#tim" class="nav-anchor">Tim Petugas</a>
            </div>

            <div class="d-flex align-items-center gap-2">
                @if(session()->has('penerima'))
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light text-danger border">
                            <i data-lucide="log-out" class="icon-sm"></i> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-3 py-2">
                        <i data-lucide="log-in" class="icon-sm"></i> Portal Login
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero + Jadwal + Ringkasan Cepat -->
    <section class="landing-hero">
        <div class="container py-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i data-lucide="check-circle-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @isset($penerima)
            <!-- Digital QR Card for Logged-in Recipient -->
            <div class="mb-4 pb-4 border-bottom">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 mb-1 d-inline-flex align-items-center gap-1">
                            <i data-lucide="badge-check" class="icon-sm"></i> Kartu Digital Penerima
                        </span>
                        <h2 class="h4 fw-bold text-dark mb-0">Selamat Datang, {{ $penerima->nama }}!</h2>
                    </div>
                    @if($sudahMenerimaHariIni ?? false)
                        <div class="alert alert-success py-2 px-3 m-0 small">
                            <i data-lucide="check-circle-2" class="icon-sm"></i>
                            <div><strong>Sudah</strong> menerima porsi gizi hari ini</div>
                        </div>
                    @else
                        <div class="alert alert-warning py-2 px-3 m-0 small">
                            <i data-lucide="clock" class="icon-sm"></i>
                            <div><strong>Belum</strong> menerima porsi gizi hari ini</div>
                        </div>
                    @endif
                </div>

                <div class="row g-3">
                    <div class="col-lg-5">
                        <div class="card border-0 overflow-hidden h-100" style="box-shadow:var(--sppg-shadow-sm)!important;">
                            <div class="ecard-header text-white px-4 py-3 d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-uppercase" style="letter-spacing:0.06em;">E-Card Penerima</span>
                                <i data-lucide="shield-check" class="icon-sm"></i>
                            </div>
                            <div class="card-body p-3 text-center">
                                <div class="fw-bold text-dark fs-5 mb-0">{{ $penerima->nama }}</div>
                                <div class="text-muted small mb-3">{{ $penerima->institusi->nama_institusi ?? 'Institusi tidak ditemukan' }}</div>
                                <div class="qr-frame mb-2">
                                    <div id="qr-canvas" class="d-flex justify-content-center"></div>
                                </div>
                                <div class="mb-2">
                                    <span class="badge bg-dark bg-opacity-10 text-dark px-3 py-1 font-mono">{{ $penerima->kode_penerima }}</span>
                                </div>
                                <div class="row g-2 pt-2 border-top small">
                                    <div class="col-6 border-end">
                                        <span class="d-block text-muted">NIK</span>
                                        <span class="fw-bold font-mono text-dark">{{ $penerima->nik ?? '-' }}</span>
                                    </div>
                                    <div class="col-6">
                                        <span class="d-block text-muted">NISN</span>
                                        <span class="fw-bold font-mono text-dark">{{ $penerima->nisn ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card h-100 overflow-hidden">
                            <div class="card-header fw-bold text-dark d-flex align-items-center gap-2 py-3">
                                <i data-lucide="history" class="text-primary icon-sm"></i>
                                <span>Riwayat 5 Distribusi Terakhir</span>
                            </div>
                            @if(isset($riwayatDistribusi) && $riwayatDistribusi->count() > 0)
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    @foreach($riwayatDistribusi as $r)
                                    <li class="list-group-item px-3 py-2 border-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-semibold text-dark small">{{ $r->jadwal->menuGizi->nama_menu ?? 'Menu' }}</div>
                                                <small class="text-muted">{{ $r->waktu_distribusi->locale('id')->isoFormat('dddd, D MMM Y, HH:mm') }}</small>
                                            </div>
                                            <span class="sppg-stat-icon emerald" style="width:28px;height:28px;border-radius:8px;">
                                                <i data-lucide="check" class="icon-sm"></i>
                                            </span>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @else
                            <div class="card-body d-flex flex-column align-items-center justify-content-center text-muted p-4">
                                <i data-lucide="inbox" class="icon-lg mb-2 opacity-50"></i>
                                <p class="mb-0 small">Belum ada riwayat distribusi.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <script>
                new QRCode(document.getElementById("qr-canvas"), {
                    text: "{{ $penerima->kode_penerima }}",
                    width: 156,
                    height: 156,
                    colorDark: "#064e3b",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.H
                });
            </script>
            @endisset

            <!-- Compact High-Info Hero Grid -->
            @php
                $totalMitra = isset($institusiList) ? $institusiList->count() : 0;
                $totalPenerimaAktif = isset($institusiList) ? $institusiList->sum('penerima_manfaat_count') : 0;
                $totalPetugas = isset($petugas) ? $petugas->count() : 0;
            @endphp
            <div class="row align-items-stretch g-4">
                <div class="col-lg-7 d-flex flex-column justify-content-center">
                    <div class="mb-2">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 d-inline-flex align-items-center gap-1">
                            <i data-lucide="sparkles" class="icon-sm"></i> Platform Pelayanan Gizi Digital
                        </span>
                    </div>
                    <h1 class="fw-bold text-dark mb-2" style="font-size:2.35rem;letter-spacing:-0.03em;line-height:1.12;">
                        Layanan Gizi Masyarakat <span style="color:var(--sppg-primary);">Terpadu &amp; Transparan</span>
                    </h1>
                    <p class="text-muted mb-3" style="font-size:0.98rem;max-width:580px;">
                        Pantau jadwal menu sehat, ketersediaan logistik gudang, dan verifikasi distribusi porsi gizi berbasis QR Code untuk memastikan setiap penerima manfaat mendapatkan layanan tepat sasaran.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ route('login') }}" class="btn btn-primary px-4 py-2">
                            <i data-lucide="log-in" class="icon-sm"></i> Masuk ke Portal
                        </a>
                        <a href="#alur" class="btn btn-light border px-3 py-2">
                            <i data-lucide="info" class="icon-sm"></i> Cara Kerja
                        </a>
                        <a href="#mitra" class="btn btn-light border px-3 py-2">
                            <i data-lucide="school" class="icon-sm"></i> Sekolah Mitra
                        </a>
                    </div>

                    <!-- Mini Info KPI Row -->
                    <div class="row g-2">
                        <div class="col-4">
                            <div class="hero-mini-stat">
                                <div class="fw-bold font-mono fs-5" style="color:var(--sppg-primary);">{{ $totalMitra }}</div>
                                <div class="small text-muted fw-medium">Sekolah Mitra</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="hero-mini-stat">
                                <div class="fw-bold font-mono fs-5 text-dark">{{ $totalPenerimaAktif }}</div>
                                <div class="small text-muted fw-medium">Penerima Aktif</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="hero-mini-stat">
                                <div class="fw-bold font-mono fs-5" style="color:var(--sppg-accent-sky);">{{ $totalPetugas }}</div>
                                <div class="small text-muted fw-medium">Tim Petugas</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Jadwal Menu + Info Cepat -->
                <div class="col-lg-5 d-flex flex-column gap-3">
                    <div class="card flex-grow-1" style="box-shadow:var(--sppg-shadow-sm)!important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="sppg-stat-icon emerald" style="width:36px;height:36px;border-radius:10px;">
                                        <i data-lucide="calendar-heart" class="icon-sm"></i>
                                    </span>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark">Jadwal Menu Berikutnya</h6>
                                        <small class="text-muted">Update rencana distribusi</small>
                                    </div>
                                </div>
                                <span class="badge bg-success bg-opacity-10 text-success">Terjadwal</span>
                            </div>

                            @isset($jadwalBerikutnya)
                            <div class="mb-3">
                                <h5 class="fw-bold mb-1" style="color:var(--sppg-primary-dark);">{{ $jadwalBerikutnya->menuGizi->nama_menu ?? '-' }}</h5>
                                <p class="mb-0 text-muted small">{{ $jadwalBerikutnya->menuGizi->catatan ?? 'Menu sehat dengan gizi seimbang yang telah disetujui ahli gizi.' }}</p>
                            </div>
                            <div class="rounded-3 p-3 d-flex flex-column gap-2" style="background:var(--sppg-bg);border:1px solid var(--sppg-border);">
                                <div class="d-flex align-items-center gap-2 small fw-semibold text-dark">
                                    <i data-lucide="calendar" class="icon-sm text-primary"></i>
                                    {{ \Carbon\Carbon::parse($jadwalBerikutnya->tanggal_distribusi)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                </div>
                                @if($jadwalBerikutnya->waktu_mulai)
                                <div class="d-flex align-items-center gap-2 small text-muted">
                                    <i data-lucide="clock" class="icon-sm text-primary"></i>
                                    Pukul {{ $jadwalBerikutnya->waktu_mulai }} WIB — {{ $jadwalBerikutnya->lokasi ?? 'Pusat Distribusi' }}
                                </div>
                                @endif
                            </div>
                            @else
                            <div class="rounded-3 p-3 text-center text-muted" style="background:var(--sppg-bg);border:1px dashed var(--sppg-border);">
                                <i data-lucide="calendar-off" class="icon-lg mb-2 opacity-50"></i>
                                <p class="mb-0 small fw-medium">Belum ada jadwal distribusi yang direncanakan.</p>
                            </div>
                            @endisset
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body py-3 px-4">
                            <div class="row g-2 text-center small">
                                <div class="col-4">
                                    <i data-lucide="shield-check" class="icon-sm text-primary d-block mx-auto mb-1"></i>
                                    <span class="fw-semibold text-dark">Standar Gizi</span>
                                </div>
                                <div class="col-4 border-start border-end">
                                    <i data-lucide="qr-code" class="icon-sm text-primary d-block mx-auto mb-1"></i>
                                    <span class="fw-semibold text-dark">Scan QR Cepat</span>
                                </div>
                                <div class="col-4">
                                    <i data-lucide="activity" class="icon-sm text-primary d-block mx-auto mb-1"></i>
                                    <span class="fw-semibold text-dark">Real-time Log</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Alur Layanan -->
    <section id="alur" class="container section-tight">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
            <div>
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 mb-1">Alur Layanan</span>
                <h2 class="h4 fw-bold text-dark mb-0">Bagaimana Sistem SPPG Bekerja</h2>
            </div>
            <p class="text-muted small mb-0">Terintegrasi dari dapur gizi hingga penerima manfaat.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="sppg-stat-card p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="step-badge">01</span>
                        <div class="sppg-stat-icon emerald" style="width:36px;height:36px;border-radius:10px;">
                            <i data-lucide="utensils-crossed" class="icon-sm"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Perencanaan Menu Gizi</h6>
                    <p class="text-muted small mb-0">Ahli gizi menyusun menu harian lengkap dengan kalkulasi kalori, protein, karbohidrat, dan lemak.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="sppg-stat-card p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="step-badge">02</span>
                        <div class="sppg-stat-icon amber" style="width:36px;height:36px;border-radius:10px;">
                            <i data-lucide="package-check" class="icon-sm"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Kontrol Logistik &amp; Stok</h6>
                    <p class="text-muted small mb-0">Petugas gudang memantau ketersediaan bahan makanan secara real-time dengan peringatan stok kritis.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="sppg-stat-card p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="step-badge">03</span>
                        <div class="sppg-stat-icon sky" style="width:36px;height:36px;border-radius:10px;">
                            <i data-lucide="scan-line" class="icon-sm"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Distribusi Berbasis QR</h6>
                    <p class="text-muted small mb-0">Penerima manfaat menunjukkan kartu QR digital agar penyaluran tercatat cepat dan bebas duplikasi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sekolah Mitra -->
    <section id="mitra" class="border-top bg-white">
        <div class="container section-tight">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                <div>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 mb-1">Jaringan Program</span>
                    <h2 class="h4 fw-bold text-dark mb-0">Sekolah Mitra SPPG</h2>
                </div>
                <p class="text-muted small mb-0">Institusi pendidikan yang aktif dalam program pemenuhan gizi.</p>
            </div>

            @if(isset($institusiList) && $institusiList->count() > 0)
            <div class="row g-3">
                @foreach($institusiList as $inst)
                <div class="col-md-4">
                    <div class="sppg-stat-card p-3 flex-row align-items-center gap-3">
                        <div class="sppg-stat-icon emerald" style="width:48px;height:48px;border-radius:14px;">
                            <i data-lucide="school" class="icon-md"></i>
                        </div>
                        <div class="min-w-0 flex-grow-1">
                            <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $inst->nama_institusi }}</h6>
                            <small class="text-muted d-block text-truncate">{{ $inst->alamat ?? 'Margahayu, Bandung' }}</small>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="badge bg-light text-dark border font-mono">{{ $inst->penerima_manfaat_count }} Penerima</span>
                                <span class="badge bg-success bg-opacity-10 text-success">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="card">
                <div class="card-body py-4 text-center text-muted">
                    <i data-lucide="building-2" class="icon-lg mb-2 opacity-50"></i>
                    <p class="mb-0 small">Belum ada institusi mitra yang terdaftar.</p>
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Tim Petugas -->
    <section id="tim" class="border-top">
        <div class="container section-tight">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                <div>
                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-1 mb-1">Tim Operasional</span>
                    <h2 class="h4 fw-bold text-dark mb-0">Tim Petugas SPPG</h2>
                </div>
                <p class="text-muted small mb-0">Petugas yang memastikan layanan gizi berjalan lancar setiap hari.</p>
            </div>

            @if(isset($petugas) && $petugas->count() > 0)
            <div class="row g-3">
                @foreach($petugas as $p)
                @php
                    $lucideIcons = ['award', 'stethoscope', 'user-check', 'boxes', 'scan-line'];
                    $iconThemes = ['rose', 'sky', 'emerald', 'amber', 'indigo'];
                    $descriptions = [
                        'kepala sppg'        => 'Memimpin dan mengawasi seluruh operasional pelayanan pemenuhan gizi.',
                        'ahligizi'           => 'Menyusun menu sehat dan memastikan standar gizi setiap porsi makanan.',
                        'petugasdaftar'      => 'Mengelola pendaftaran & verifikasi data penerima manfaat.',
                        'petugasgudang'      => 'Mengelola stok & logistik bahan makanan di gudang distribusi.',
                        'petugasdistribusi'  => 'Melaksanakan distribusi porsi gizi langsung ke penerima manfaat.',
                    ];
                    $desc = $descriptions[$p->username] ?? 'Mendukung kelancaran operasional program gizi SPPG.';
                    $i = $loop->index % 5;
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="sppg-stat-card p-3">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="sppg-stat-icon {{ $iconThemes[$i] }}" style="width:42px;height:42px;border-radius:12px;">
                                <i data-lucide="{{ $lucideIcons[$i] }}" class="icon-md"></i>
                            </div>
                            <div class="min-w-0">
                                <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $p->nama }}</h6>
                                <span class="badge bg-light text-dark border mt-1">{{ $p->peran->nama_peran ?? 'Petugas' }}</span>
                            </div>
                        </div>
                        <p class="text-muted small mb-0">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="card">
                <div class="card-body py-4 text-center text-muted">
                    <i data-lucide="users" class="icon-lg mb-2 opacity-50"></i>
                    <p class="mb-0 small">Data tim petugas belum tersedia.</p>
                </div>
            </div>
            @endif
        </div>
    </section>

    <footer class="sppg-footer mt-2">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><strong class="text-dark">SPPG Terpadu</strong> &copy; 2026 — Sistem Pengelolaan Pelayanan Gizi Masyarakat.</span>
            <div class="d-flex gap-3">
                <a href="#alur" class="nav-anchor small">Alur Layanan</a>
                <a href="#mitra" class="nav-anchor small">Sekolah Mitra</a>
                <a href="{{ route('login') }}" class="nav-anchor small text-primary">Portal Login</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>if (window.lucide) lucide.createIcons();</script>
</body>
</html>
