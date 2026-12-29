<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem SPPG') — SPPG Terpadu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sppg-logo.png') }}">

    <!-- Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Bootstrap Icons (Fallback for module sub-icons) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" crossorigin="anonymous">
    <!-- SPPG Fresh Emerald & Slate Design System -->
    <link rel="stylesheet" href="{{ asset('css/sppg-theme.css') }}">

    @yield('styles')
</head>
<body>
@php
    $role = session('pengguna.role');
    $username = session('pengguna.username');
    $nama = session('pengguna.nama', 'Staf');
    $rawRole = session('pengguna.raw_role', 'Tanpa Peran');
    $inisial = strtoupper(mb_substr($nama, 0, 1));
@endphp

<div class="sppg-shell">
    <!-- Mobile Backdrop -->
    <div class="sppg-backdrop" id="sppgBackdrop"></div>

    <!-- Light Sidebar -->
    <aside class="sppg-sidebar" id="sppgSidebar">
        <a href="{{ route('dashboard') }}" class="sppg-sidebar-brand">
            <img src="{{ asset('images/sppg-logo.png') }}" alt="Logo SPPG" class="sppg-brand-logo">
            <div class="sppg-brand-text">
                <span class="sppg-brand-title">SPPG Terpadu</span>
                <span class="sppg-brand-sub">Pelayanan Gizi</span>
            </div>
        </a>

        <nav class="sppg-sidebar-nav">
            <div class="sppg-nav-label">Menu Utama</div>

            @if(in_array($role, ['kepala_sppg', 'ahli_gizi', 'petugas']))
            <a href="{{ route('dashboard') }}" class="sppg-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>
            @endif

            @if($role === 'kepala_sppg' || ($role === 'petugas' && $username !== 'petugasgudang'))
            <a href="{{ route('penerima.index') }}" class="sppg-nav-link {{ request()->routeIs('penerima.*') ? 'active' : '' }}">
                <i data-lucide="users"></i>
                <span>Penerima Manfaat</span>
            </a>
            @endif

            @if(in_array($role, ['kepala_sppg', 'ahli_gizi']))
            <a href="{{ route('menu.index') }}" class="sppg-nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
                <i data-lucide="utensils-crossed"></i>
                <span>Menu Gizi</span>
            </a>
            @endif

            @if($role === 'kepala_sppg' || ($role === 'petugas' && $username === 'petugasdistribusi'))
            @php $distOpen = request()->routeIs('distribusi.*'); @endphp
            <button type="button"
                    class="sppg-nav-link sppg-nav-group-toggle {{ $distOpen ? 'active' : '' }}"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuDistribusi"
                    aria-expanded="{{ $distOpen ? 'true' : 'false' }}"
                    aria-controls="menuDistribusi">
                <i data-lucide="truck"></i>
                <span>Distribusi</span>
                <i data-lucide="chevron-right" class="sppg-chevron"></i>
            </button>
            <div class="collapse sppg-nav-sub {{ $distOpen ? 'show' : '' }}" id="menuDistribusi">
                <a href="{{ route('distribusi.index') }}" class="sppg-nav-link {{ request()->routeIs('distribusi.index') ? 'active' : '' }}">
                    <i data-lucide="clipboard-list" class="icon-sm"></i>
                    <span>Data Distribusi</span>
                </a>
                <a href="{{ route('distribusi.scan') }}" class="sppg-nav-link {{ request()->routeIs('distribusi.scan') ? 'active' : '' }}">
                    <i data-lucide="qr-code" class="icon-sm"></i>
                    <span>Scan QR Code</span>
                </a>
                <a href="{{ route('distribusi.riwayat') }}" class="sppg-nav-link {{ request()->routeIs('distribusi.riwayat') ? 'active' : '' }}">
                    <i data-lucide="history" class="icon-sm"></i>
                    <span>Riwayat</span>
                </a>
            </div>
            @endif

            @if($role === 'kepala_sppg' || ($role === 'petugas' && $username === 'petugasgudang'))
            <a href="{{ route('logistik.index') }}" class="sppg-nav-link {{ request()->routeIs('logistik.*') ? 'active' : '' }}">
                <i data-lucide="package"></i>
                <span>Logistik Gudang</span>
            </a>
            @endif

            @if($role === 'kepala_sppg')
            <div class="sppg-nav-label">Administrator</div>
            <a href="{{ route('akun.index') }}" class="sppg-nav-link {{ request()->routeIs('akun.*') ? 'active' : '' }}">
                <i data-lucide="shield-check"></i>
                <span>Manajemen Akun</span>
            </a>
            @endif

            <div class="sppg-nav-label">Akun</div>
            <a href="{{ route('profil.index') }}" class="sppg-nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                <i data-lucide="user-cog"></i>
                <span>Profil Saya</span>
            </a>
        </nav>

        <div class="sppg-sidebar-footer">
            <div class="sppg-user-card">
                @if(session('pengguna.foto_profil'))
                    <img src="{{ asset('uploads/profil/' . session('pengguna.foto_profil')) }}" alt="{{ $nama }}" class="sppg-user-avatar">
                @else
                    <div class="sppg-user-avatar">{{ $inisial }}</div>
                @endif
                <div class="sppg-user-meta">
                    <div class="sppg-user-name">{{ $nama }}</div>
                    <div class="sppg-user-role">{{ $rawRole }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-icon btn-light text-danger" title="Keluar">
                        <i data-lucide="log-out" class="icon-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="sppg-main">
        <!-- Sticky Glass Topbar -->
        <header class="sppg-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-icon btn-light d-lg-none" id="sppgSidebarToggle" aria-label="Buka navigasi">
                    <i data-lucide="menu"></i>
                </button>
                <div class="d-none d-sm-flex align-items-center gap-2 text-muted small">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold px-2 py-1 d-inline-flex align-items-center gap-1">
                        <span style="width:7px;height:7px;border-radius:50%;background:#059669;display:inline-block;"></span>
                        Sistem Aktif
                    </span>
                    <span class="text-muted">•</span>
                    <span>{{ \Carbon\Carbon::today()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center gap-2 py-1 ps-1 pe-3 rounded-pill" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if(session('pengguna.foto_profil'))
                            <img src="{{ asset('uploads/profil/' . session('pengguna.foto_profil')) }}" alt="{{ $nama }}" class="rounded-circle" style="width:32px;height:32px;object-fit:cover;">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:32px;height:32px;background:#ecfdf5;color:#065f46;font-size:0.82rem;">{{ $inisial }}</div>
                        @endif
                        <span class="d-none d-md-inline fw-semibold" style="font-size:0.86rem;">{{ $nama }}</span>
                        <i data-lucide="chevron-down" class="icon-sm text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end mt-2" style="min-width:220px;">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-bold text-dark" style="font-size:0.88rem;">{{ $nama }}</div>
                            <div class="text-muted" style="font-size:0.75rem;">{{ $rawRole }}</div>
                        </li>
                        <li>
                            <a href="{{ route('profil.index') }}" class="dropdown-item">
                                <i data-lucide="user" class="icon-sm"></i> Profil Pribadi
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i data-lucide="log-out" class="icon-sm"></i> Keluar Sistem
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="sppg-content">
            <div class="sppg-page-header">
                <div>
                    <h1 class="sppg-page-title">@yield('page-title', 'Dashboard')</h1>
                    <nav aria-label="breadcrumb" class="mt-1">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Dashboard')</li>
                        </ol>
                    </nav>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i data-lucide="check-circle-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i data-lucide="alert-circle"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="sppg-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><strong class="text-dark">SPPG Terpadu</strong> &copy; 2026 — Sistem Pengelolaan Pelayanan Gizi.</span>
            <span class="text-muted">Emerald Design System</span>
        </footer>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (window.lucide) {
            lucide.createIcons();
        }
        const toggleBtn = document.getElementById('sppgSidebarToggle');
        const sidebar = document.getElementById('sppgSidebar');
        const backdrop = document.getElementById('sppgBackdrop');

        function closeSidebar() {
            sidebar?.classList.remove('show');
            backdrop?.classList.remove('show');
        }

        toggleBtn?.addEventListener('click', function () {
            sidebar?.classList.toggle('show');
            backdrop?.classList.toggle('show');
        });
        backdrop?.addEventListener('click', closeSidebar);
    });
</script>
@yield('scripts')
</body>
</html>
