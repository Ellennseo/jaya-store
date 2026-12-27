<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Jaya Store</title>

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
        .form-check-input:checked { background-color: var(--jaya-green); border-color: var(--jaya-green); }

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
        .login-aside {
            position: relative;
            overflow: hidden;
            background: var(--jaya-green);
            color: #fff;
        }
        .login-aside::after {
            content: "\F5E8"; /* bi-basket2-fill */
            font-family: 'bootstrap-icons';
            position: absolute;
            right: -60px; bottom: -70px;
            font-size: 22rem; line-height: 1;
            color: rgba(255, 255, 255, .08);
            pointer-events: none;
        }
        .login-aside .jaya-logo-mark { background: #fff; color: var(--jaya-green); }
        .login-aside .jaya-logo-text,
        .login-aside .jaya-logo-text .jaya,
        .login-aside .jaya-logo-text .store { color: #fff; }
        .login-points { list-style: none; padding: 0; margin: 0; }
        .login-points li { display: flex; gap: .75rem; align-items: flex-start; margin-bottom: 1rem; }
        .login-points i { color: var(--jaya-amber); font-size: 1.25rem; line-height: 1.4; }

        .login-form-wrap { width: 100%; max-width: 420px; }
        .btn-eye { border-color: var(--bs-border-color); color: #6B7280; }
        .btn-eye:hover { background: var(--jaya-green-soft); color: var(--jaya-green); border-color: var(--bs-border-color); }
    </style>
        <link href="<?= base_url('css/jaya.css') ?>" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">

        <!-- Kiri: pesan brand (hanya desktop) -->
        <aside class="col-lg-5 login-aside d-none d-lg-flex flex-column justify-content-between p-5">
            <a class="jaya-logo" href="<?= site_url('/') ?>" aria-label="Jaya Store, ke halaman katalog">
                <span class="jaya-logo-mark"><i class="bi bi-basket2-fill"></i></span>
                <span class="jaya-logo-text"><span class="jaya">Jaya</span> <span class="store">Store</span></span>
            </a>

            <div class="position-relative" style="z-index:1">
                <h2 class="display-6 fw-bold mb-4">Belanja kebutuhan harian, lebih mudah.</h2>
                <ul class="login-points">
                    <li><i class="bi bi-check-circle-fill"></i><span>Lihat harga dan stok langsung, tanpa perlu bertanya.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Kumpulkan belanjaan di keranjang, pesan sekali jalan.</span></li>
                    <li><i class="bi bi-check-circle-fill"></i><span>Pantau status pesanan Anda kapan saja.</span></li>
                </ul>
            </div>

            <div class="small" style="opacity:.8">&copy; <?= date('Y') ?> Jaya Store</div>
        </aside>

        <!-- Kanan: form -->
        <main class="col-lg-7 d-flex flex-column align-items-center justify-content-center p-4 p-md-5">
            <div class="login-form-wrap">
                <a class="jaya-logo d-lg-none mb-4" href="<?= site_url('/') ?>" aria-label="Jaya Store, ke halaman katalog">
                    <span class="jaya-logo-mark"><i class="bi bi-basket2-fill"></i></span>
                    <span class="jaya-logo-text"><span class="jaya">Jaya</span> <span class="store">Store</span></span>
                </a>

                <h1 class="h3 mb-1">Masuk ke akun Anda</h1>
                <p class="text-muted mb-4">Belum punya akun? <a class="fw-semibold" href="<?= site_url('register') ?>">Daftar gratis</a></p>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success" role="alert"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): // dari filter CSRF ?>
                    <div class="alert alert-danger py-2" role="alert">Formulir sudah kedaluwarsa. Silakan coba masuk sekali lagi.</div>
                <?php endif; ?>
                <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                    <div class="alert alert-danger py-2" role="alert"><?= esc($err) ?></div>
                <?php endforeach; ?>

                <form method="post" action="<?= site_url('login') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>"
                               class="form-control form-control-lg" placeholder="nama@email.com"
                               autocomplete="email" autofocus required>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <label class="form-label" for="password">Password</label>
                            <a class="small fw-semibold" href="<?= site_url('lupa-password') ?>">Lupa password?</a>
                        </div>
                        <div class="input-group input-group-lg">
                            <input type="password" id="password" name="password"
                                   class="form-control" placeholder="Masukkan password"
                                   autocomplete="current-password" required>
                            <button class="btn btn-eye" type="button" id="togglePassword"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="ingat" name="ingat" value="1" <?= old('ingat') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="ingat">Ingat saya selama 30 hari</label>
                    </div>
                    <button class="btn btn-success btn-lg w-100" type="submit">Masuk</button>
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
    (function () {
        var input = document.getElementById('password');
        var btn   = document.getElementById('togglePassword');
        var icon  = document.getElementById('togglePasswordIcon');
        btn.addEventListener('click', function () {
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            icon.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
            btn.setAttribute('aria-pressed', tampil ? 'true' : 'false');
            btn.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        });
    })();
</script>
</body>
</html>