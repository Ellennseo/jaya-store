<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFFFFF">
    <title>Daftar - Jaya Store</title>

    <!-- Pasang mode terang/gelap sebelum halaman tampil -->
    <script src="<?= base_url('js/tema.js') ?>"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/jaya.css') ?>" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 auth-wrap">

        <!-- Kiri: pesan brand (hanya laptop) -->
        <aside class="col-lg-5 auth-aside d-none d-lg-flex flex-column justify-content-between p-5">
            <a class="jaya-logo" href="<?= site_url('/') ?>" aria-label="Jaya Store, ke halaman katalog">
                <span class="jaya-logo-mark"><i class="bi bi-bag"></i></span>
                <span class="jaya-logo-text">Jaya Store</span>
            </a>
            <div>
                <h2 class="display-6 mb-4">Daftar sekali, belanja kapan saja.</h2>
                <ul class="auth-poin fs-5">
                    <li><i class="bi bi-check-lg"></i><span>Lihat harga dan stok langsung, tanpa perlu bertanya.</span></li>
                    <li><i class="bi bi-check-lg"></i><span>Kumpulkan belanjaan di keranjang, pesan sekali jalan.</span></li>
                    <li><i class="bi bi-check-lg"></i><span>Pantau status pesanan Anda kapan saja.</span></li>
                </ul>
            </div>
            <div class="small fw-semibold">&copy; <?= date('Y') ?> Jaya Store</div>
        </aside>

        <!-- Kanan: form -->
        <main class="col-lg-7 d-flex flex-column align-items-center justify-content-lg-center p-3 p-md-5 position-relative">
            <div class="auth-atas d-none d-lg-block">
                <button type="button" class="btn btn-ikon btn-tema" data-tema-ganti aria-label="Ganti mode warna">
                    <i class="bi bi-moon ikon-gelap"></i><i class="bi bi-sun ikon-terang"></i>
                </button>
            </div>

            <div class="auth-form">
                <div class="d-flex d-lg-none justify-content-between align-items-center mb-3">
                    <a class="jaya-logo" href="<?= site_url('/') ?>" aria-label="Jaya Store, ke halaman katalog">
                        <span class="jaya-logo-mark"><i class="bi bi-bag"></i></span>
                        <span class="jaya-logo-text">Jaya Store</span>
                    </a>
                    <button type="button" class="btn btn-ikon btn-tema" data-tema-ganti aria-label="Ganti mode warna">
                        <i class="bi bi-moon ikon-gelap"></i><i class="bi bi-sun ikon-terang"></i>
                    </button>
                </div>
                <div class="auth-ringkas d-lg-none mb-4">
                    <h2>Daftar sekali, belanja kapan saja.</h2>
                    <ul class="auth-poin">
                        <li><i class="bi bi-check-lg"></i><span>Lihat harga dan stok langsung</span></li>
                        <li class="mb-0"><i class="bi bi-check-lg"></i><span>Pesan sekali jalan, bayar di tempat</span></li>
                    </ul>
                </div>

                <h1 class="judul-hal">Buat akun baru</h1>
                <p class="sub-hal mb-4">Daftar sekali, belanja kapan saja.</p>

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
                               class="form-control" placeholder="Nama lengkap Anda"
                               autocomplete="name" autofocus required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>"
                               class="form-control" placeholder="nama@email.com"
                               autocomplete="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="isian-sandi">
                            <input type="password" id="password" name="password"
                                   class="form-control" placeholder="Minimal 8 karakter"
                                   minlength="8" autocomplete="new-password" aria-describedby="bantuanPassword" required>
                            <button class="btn-mata" type="button" data-toggle-password="password"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div id="bantuanPassword" class="form-text">Minimal 8 karakter.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="konfirmasi">Ulangi password</label>
                        <div class="isian-sandi">
                            <input type="password" id="konfirmasi" name="konfirmasi"
                                   class="form-control" placeholder="Ketik password yang sama"
                                   autocomplete="new-password" required>
                            <button class="btn-mata" type="button" data-toggle-password="konfirmasi"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button class="btn btn-success w-100" type="submit">Daftar</button>
                </form>

                <p class="text-center text-muted mt-4 mb-2">Sudah punya akun? <a class="tautan-garis" href="<?= site_url('login') ?>">Masuk</a></p>
                <p class="text-center mb-0">
                    <a class="small text-muted text-decoration-none" href="<?= site_url('/') ?>"><i class="bi bi-arrow-left me-1"></i>Kembali ke katalog</a>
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