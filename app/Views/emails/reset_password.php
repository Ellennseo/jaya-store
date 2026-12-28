<?php
/**
 * Isi email "Buat password baru".
 * @var string $nama
 * @var string $tautan
 * @var int    $menit
 */
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;padding:24px 12px;background:#F2F3EE;font-family:Arial,Helvetica,sans-serif;color:#141612">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#FFFFFF;border-radius:20px;border:1px solid #D3D7CC">
    <tr><td style="padding:22px 26px;background:#0C0D0B;border-radius:20px 20px 0 0;font-size:22px;color:#F3F5EF"><b style="color:#B6F23E">Jaya</b> Store</td></tr>
    <tr><td style="padding:26px">
        <p style="margin:0 0 12px;font-size:16px">Halo <?= esc($nama) ?>,</p>
        <p style="margin:0 0 18px;font-size:15px;line-height:1.5">Ada permintaan membuat password baru untuk akun Anda di <?= esc(toko('nama')) ?>. Tekan tombol di bawah untuk membuatnya.</p>
        <p style="margin:0 0 18px"><a href="<?= esc($tautan, 'attr') ?>" style="display:inline-block;background:#B6F23E;color:#0C0D0B;text-decoration:none;font-weight:bold;padding:14px 24px;border-radius:999px">Buat password baru</a></p>
        <p style="margin:0 0 8px;font-size:13px;color:#4B5146;line-height:1.5">Link berlaku <?= (int) $menit ?> menit dan hanya bisa dipakai sekali. Kalau tombol tidak bisa ditekan, salin alamat ini ke browser:</p>
        <p style="margin:0 0 18px;font-size:12px;word-break:break-all;color:#3A5A00"><?= esc($tautan) ?></p>
        <p style="margin:0;font-size:13px;color:#4B5146;line-height:1.5">Tidak merasa meminta? Abaikan saja email ini. Password Anda tidak berubah.</p>
    </td></tr>
    <tr><td style="padding:16px 26px;border-top:1px solid #E9EBE4;font-size:12px;color:#6B7166"><?= esc(toko('nama')) ?> · <?= esc(toko('alamat')) ?></td></tr>
</table></td></tr></table>
</body></html>