<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Lupa password (Auth::lupa). Membuat tautan reset yang berlaku beberapa menit.
 * Tanpa server email, tautan hanya ditampilkan di layar saat CI_ENVIRONMENT = development.
 */
$linkReset = session()->getFlashdata('link_reset');
?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Lupa password</h1>
                <p class="text-muted mb-4">Masukkan email akun Anda. Kami buatkan tautan untuk membuat password baru.</p>

                <?php if ($linkReset): ?>
                    <div class="alert alert-warning small">
                        <strong>Mode development:</strong> belum ada server email, jadi tautannya ditampilkan di sini.
                        <a href="<?= esc($linkReset) ?>" class="btn btn-success btn-sm d-block mt-2">Buka tautan reset password</a>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= site_url('lupa-password') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>"
                               class="form-control" placeholder="nama@email.com" autocomplete="email" autofocus required>
                    </div>
                    <button class="btn btn-success w-100" type="submit">Kirim tautan reset</button>
                </form>

                <p class="text-center mt-4 mb-0">
                    <a class="text-decoration-none" href="<?= site_url('login') ?>"><i class="bi bi-arrow-left me-1"></i>Kembali ke halaman masuk</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>