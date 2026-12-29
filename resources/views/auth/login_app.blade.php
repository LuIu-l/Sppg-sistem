<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SPPG Terpadu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sppg-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sppg-theme.css') }}">
</head>
<body>

<div class="sppg-auth-page">
    <!-- Left Branding Panel -->
    <div class="sppg-auth-brand-panel">
        <div class="position-relative" style="z-index:1;">
            <a href="{{ route('landing') }}" class="d-inline-flex align-items-center gap-3 text-decoration-none text-white">
                <img src="{{ asset('images/sppg-logo.png') }}" alt="Logo SPPG" style="width:46px;height:46px;object-fit:contain;background:#fff;border-radius:12px;padding:4px;">
                <div>
                    <div class="fw-bold fs-5 lh-1">SPPG Terpadu</div>
                    <small class="opacity-75">Pelayanan Gizi Masyarakat</small>
                </div>
            </a>
        </div>

        <div class="position-relative my-auto py-5" style="z-index:1;">
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 mb-3 d-inline-flex align-items-center gap-1">
                <i data-lucide="shield-check" class="icon-sm"></i> Sistem Terverifikasi
            </span>
            <h1 class="display-6 fw-bold mb-3" style="letter-spacing:-0.025em;line-height:1.15;">
                Kelola Gizi &amp; Distribusi Lebih Cepat dan Transparan.
            </h1>
            <p class="opacity-75 mb-4" style="max-width:440px;">
                Pantau penerima manfaat, validasi menu gizi harian, stok logistik gudang, hingga scan QR distribusi dalam satu dashboard modern.
            </p>
            <div class="d-flex flex-wrap gap-3 small opacity-90">
                <div class="d-flex align-items-center gap-2"><i data-lucide="check-circle-2" class="icon-sm"></i> QR Code Digital</div>
                <div class="d-flex align-items-center gap-2"><i data-lucide="check-circle-2" class="icon-sm"></i> Real-time Logistik</div>
                <div class="d-flex align-items-center gap-2"><i data-lucide="check-circle-2" class="icon-sm"></i> Standar Ahli Gizi</div>
            </div>
        </div>

        <div class="position-relative small opacity-75" style="z-index:1;">
            &copy; 2026 SPPG Terpadu. All rights reserved.
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="sppg-auth-form-panel">
        <div class="sppg-auth-card">
            <div class="text-center mb-4">
                <img src="{{ asset('images/sppg-logo.png') }}" alt="Logo SPPG" class="d-lg-none mb-3" style="width:52px;height:52px;object-fit:contain;">
                <h2 class="fw-bold text-dark mb-1" style="font-size:1.5rem;letter-spacing:-0.02em;">Selamat Datang</h2>
                <p class="text-muted small mb-0">Masuk untuk memulai sesi SPPG Terpadu Anda</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger py-2 px-3 small mb-3">
                    <i data-lucide="alert-circle" class="icon-sm"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info py-2 px-3 small mb-3">
                    <i data-lucide="info" class="icon-sm"></i>
                    <div>{{ session('info') }}</div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success py-2 px-3 small mb-3">
                    <i data-lucide="check-circle-2" class="icon-sm"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="post">
                @csrf

                <div class="mb-3">
                    <label for="identitas" class="form-label">Identitas Pengguna</label>
                    <div class="input-group">
                        <span class="input-group-text"><i data-lucide="user" class="icon-sm"></i></span>
                        <input type="text" name="identitas" id="identitas"
                               class="form-control @error('identitas') is-invalid @enderror"
                               placeholder="Username / Email / NIK / NISN"
                               value="{{ old('identitas') }}" required autofocus>
                    </div>
                    @error('identitas')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password / PIN</label>
                    <div class="input-group">
                        <span class="input-group-text"><i data-lucide="lock" class="icon-sm"></i></span>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password atau PIN" required>
                        <button class="btn btn-light border" type="button" id="togglePassword" title="Tampilkan password">
                            <i data-lucide="eye" class="icon-sm" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                    <i data-lucide="log-in" class="icon-sm"></i> Masuk ke Sistem
                </button>
            </form>

            <div class="text-center mt-3 pt-3 border-top">
                <a href="{{ route('landing') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1">
                    <i data-lucide="arrow-left" class="icon-sm"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    if (window.lucide) lucide.createIcons();
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword?.addEventListener('click', function () {
        const isPwd = password.getAttribute('type') === 'password';
        password.setAttribute('type', isPwd ? 'text' : 'password');
        togglePassword.innerHTML = isPwd
            ? '<i data-lucide="eye-off" class="icon-sm"></i>'
            : '<i data-lucide="eye" class="icon-sm"></i>';
        if (window.lucide) lucide.createIcons();
    });
</script>
</body>
</html>
