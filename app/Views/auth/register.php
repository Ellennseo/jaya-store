<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Jaya Store</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --jaya-green: #15803D;
            --jaya-green-dark: #166534;
            --jaya-green-deep: #14532D;
            --jaya-green-soft: #F0FDF4;
            --jaya-amber: #F59E0B;
            --jaya-amber-text: #D97706;
            --jaya-ink: #1F2937;

            --bs-font-sans-serif: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            --bs-body-color: var(--jaya-ink);
            --bs-body-bg: #fff;
            --bs-border-radius: .6rem;
            --bs-link-color: var(--jaya-green);
            --bs-link-color-rgb: 21, 128, 61;
            --bs-link-hover-color: var(--jaya-green-dark);
            --bs-link-hover-color-rgb: 22, 101, 52;
        }

        h1, h2 { font-weight: 700; letter-spacing: -.01em; }
        .btn { font-weight: 600; }
        .btn-success {
            --bs-btn-bg: var(--jaya-green);
            --bs-btn-border-color: var(--jaya-green);
            --bs-btn-hover-bg: var(--jaya-green-dark);
            --bs-btn-hover-border-color: var(--jaya-green-dark);
            --bs-btn-active-bg: var(--jaya-green-deep);
            --bs-btn-active-border-color: var(--jaya-green-deep);
            --bs-btn-focus-shadow-rgb: 21, 128, 61;
        }
        .form-control:focus {
            border-color: var(--jaya-green);
            box-shadow: 0 0 0 .25rem rgba(21, 128, 61, .2);
        }
        .form-label { font-weight: 600; }

        /* Logo (sama dengan navbar utama) */
        .jaya-logo { display: inline-flex; align-items: center; gap: .6rem; text-decoration: none; }
        .jaya-logo-mark {
            width: 38px; height: 38px; border-radius: 10px;
            display: grid; place-items: center;
            background: var(--jaya-green); color: #fff; font-size: 1.2rem;
        }
        .jaya-logo-text { font-size: 1.4rem; font-weight: 800; letter-spacing: -.03em; line-height: 1; }
        .jaya-logo-text .jaya  { color: var(--jaya-green); }
        .jaya-logo-text .store { color: var(--jaya-amber-text); }

        /* Panel kiri */
        .auth-aside {
            position: relative;
            overflow: hidden;
            background: var(--jaya-green);
            color: #fff;
        }
        .auth-aside::after {
            content: "\F5E8"; /* bi-basket2-fill */
            font-family: 'bootstrap-icons';
            position: absolute;
            right: -60px; bottom: -70px;
            font-size: 22rem; line-height: 1;
            color: rgba(255, 255, 255, .08);
            pointer-events: none;
        }
        .auth-aside .jaya-logo-mark { background: #fff; color: var(--jaya-green); }
        .auth-aside .jaya-logo-text,
        .auth-aside .jaya-logo-text .jaya,
        .auth-aside .jaya-logo-text .store { color: #fff; }
        .auth-points { list-style: none; padding: 0; margin: 0; }
        .auth-points li { display: flex; gap: .75rem; align-items: flex-start; margin-bottom: 1rem; }
        .auth-points i { color: var(--jaya-amber); font-size: 1.25rem; line-height: 1.4; }

        .auth-form-wrap { width: 100%; max-width: 420px; }
        .btn-eye { border-color: var(--bs-border-color); color: #6B7280; }
        .btn-eye:hover { background: var(--jaya-green-soft); color: var(--jaya-green); border-color: var(--bs-border-color); }
    </style>
        <link href="<?= base_url('css/jaya.css') ?>" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">

        <!-- Kiri: pesan brand (hanya desktop) -->
        <aside class="col-lg-5 auth-aside d-none d-lg-flex flex-column justify-content-between p-5">
            <a class="jaya-logo" href="<?= site_url('/') ?>" aria-label="Jaya Store, ke halaman katalog">
                <span class="jaya-logo-mark"><i class="bi bi-basket2-fill"></i></span>
                <span class="jaya-logo-text"><span class="jaya">Jaya</span> <span class="store">Store</span></span>
            </a>

            <div class="position-relative" style="z-index:1">
                <h2 class="display-6 fw-bold mb-4">Daftar sekali, belanja kapan saja.</h2>
                <ul class="auth-points">
                    <li><i class="bi bi-check-circle-fill"></i><span>Lihat harga dan stok langsung, tanpa perlu bertanya.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Kumpulkan belanjaan di keranjang, pesan sekali jalan.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Pantau status pesanan Anda kapan saja.</span></li>
                </ul>
            </div>

            <div class="small" style="opacity:.8">&copy; <?= date('Y') ?> Jaya Store</div>
        </aside>

        <!-- Kanan: form -->
        <main class="col-lg-7 d-flex flex-column align-items-center justify-content-center p-4 p-md-5">
            <div class="auth-form-wrap">
                <a class="jaya-logo d-lg-none mb-4" href="<?= site_url('/') ?>" aria-label="Jaya Store, ke halaman katalog">
                    <span class="jaya-logo-mark"><i class="bi bi-basket2-fill"></i></span>
                    <span class="jaya-logo-text"><span class="jaya">Jaya</span> <span class="store">Store</span></span>
                </a>

                <h1 class="h3 mb-1">Buat akun baru</h1>
                <p class="text-muted mb-4">Sudah punya akun? <a class="fw-semibold" href="<?= site_url('login') ?>">Masuk</a></p>

                <?php if (session()->getFlashdata('error')): // dari filter CSRF ?>
                    <div class="alert alert-danger py-2" role="alert">Formulir sudah kedaluwarsa. Silakan coba daftar sekali lagi.</div>
                <?php endif; ?>
                
                <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                    <div class="alert alert-danger py-2" role="alert"><?= esc($err) ?></div>
                <?php endforeach; ?>

                <form method="post" action="<?= site_url('register') ?>" id="formDaftar">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>"
                               class="form-control form-control-lg" placeholder="Nama lengkap Anda"
                               autocomplete="name" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>"
                               class="form-control form-control-lg" placeholder="nama@email.com"
                               autocomplete="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group input-group-lg">
                            <input type="password" id="password" name="password"
                                   class="form-control" placeholder="Minimal 8 karakter"
                                   minlength="8" autocomplete="new-password" aria-describedby="bantuanPassword" required>
                            <button class="btn btn-eye" type="button" data-toggle-password="password"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div id="bantuanPassword" class="form-text">Gunakan minimal 8 karakter.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="konfirmasi">Ulangi password</label>
                        <div class="input-group input-group-lg">
                            <input type="password" id="konfirmasi" name="konfirmasi"
                                   class="form-control" placeholder="Ketik password yang sama"
                                   autocomplete="new-password" required>
                            <button class="btn btn-eye" type="button" data-toggle-password="konfirmasi"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button class="btn btn-success btn-lg w-100" type="submit">Daftar</button>
                </form>

                <p class="text-center mt-4 mb-0">
                    <a class="text-decoration-none text-muted" href="<?= site_url('/') ?>">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke katalog
                    </a>
                </p>
            </div>
        </main>

    </div>
</div>

<script>
    // Tampilkan / sembunyikan password
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        var input = document.getElementById(btn.dataset.togglePassword);
        var icon  = btn.querySelector('i');
        btn.addEventListener('click', function () {
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            icon.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
            btn.setAttribute('aria-pressed', tampil ? 'true' : 'false');
            btn.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // Pastikan konfirmasi sama dengan password sebelum form dikirim
    (function () {
        var pw = document.getElementById('password');
        var kf = document.getElementById('konfirmasi');
        function cek() {
            kf.setCustomValidity(kf.value !== '' && kf.value !== pw.value ? 'Konfirmasi password tidak sama.' : '');
        }
        pw.addEventListener('input', cek);
        kf.addEventListener('input', cek);
    })();
</script>
</body>
</html>