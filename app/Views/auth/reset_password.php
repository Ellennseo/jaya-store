<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Buat password baru dari tautan reset (Auth::reset).
 * @var string $token
 */
?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Buat password baru</h1>
                <p class="text-muted mb-4">Minimal 8 karakter. Setelah diganti, semua perangkat yang memakai "Ingat saya" harus masuk ulang.</p>

                <form method="post" action="<?= site_url('reset-password/' . esc($token, 'url')) ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">Password baru</label>
                        <input type="password" id="password" name="password" class="form-control"
                               minlength="8" autocomplete="new-password" autofocus required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="konfirmasi">Ulangi password baru</label>
                        <input type="password" id="konfirmasi" name="konfirmasi" class="form-control"
                               minlength="8" autocomplete="new-password" required>
                    </div>
                    <button class="btn btn-success w-100" type="submit">Simpan password baru</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>