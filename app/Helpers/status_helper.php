<?php
/**
 * Status pesanan: label, warna badge, dan langkah berikutnya.
 * Satu tempat untuk semua halaman pesanan, supaya tulisan dan warnanya selalu sama.
 * Dimuat otomatis lewat $helpers di app/Config/Autoload.php.
 *
 * Alur: dipesan -> diproses -> siap -> selesai. Pesanan bisa dibatalkan selama belum selesai.
 */

if (! function_exists('status_label')) {
    /** Tulisan status untuk ditampilkan. "siap" mengikuti metode: siap diambil / siap diantar. */
    function status_label(string $status, ?string $metode = null): string
    {
        return match ($status) {
            'dipesan'  => 'Dipesan',
            'diproses' => 'Diproses',
            'siap'     => $metode === 'ambil' ? 'Siap diambil' : ($metode === 'antar' ? 'Siap diantar' : 'Siap'),
            'selesai'  => 'Selesai',
            'batal'    => 'Dibatalkan',
            default    => ucfirst($status),
        };
    }
}

if (! function_exists('status_warna')) {
    /** Warna badge Bootstrap: dipakai sebagai class "bg-<warna>". */
    function status_warna(string $status): string
    {
        return [
            'dipesan'  => 'warning',
            'diproses' => 'info',
            'siap'     => 'primary',
            'selesai'  => 'success',
            'batal'    => 'secondary',
        ][$status] ?? 'secondary';
    }
}

if (! function_exists('status_aktif')) {
    /** Status yang masih berjalan: masih bisa dilanjutkan atau dibatalkan. */
    function status_aktif(): array
    {
        return ['dipesan', 'diproses', 'siap'];
    }
}

if (! function_exists('status_berikutnya')) {
    /**
     * Langkah berikutnya untuk kasir: [segmen URL, tulisan tombol], atau null kalau sudah tidak ada.
     * Contoh: dipesan -> ['proses', 'Proses'].
     */
    function status_berikutnya(string $status): ?array
    {
        return [
            'dipesan'  => ['proses', 'Proses'],
            'diproses' => ['siap', 'Tandai siap'],
            'siap'     => ['selesai', 'Selesaikan'],
        ][$status] ?? null;
    }
}
if (! function_exists('status_pesan')) {
    /** Kalimat singkat untuk pelanggan sesuai status pesanan. */
    function status_pesan(string $status, ?string $metode = null, ?string $kodeAmbil = null): string
    {
        $ambil = $metode === 'ambil';

        return match ($status) {
            'dipesan'  => 'Toko sudah menerima pesanan dan akan segera memprosesnya.',
            'diproses' => 'Kasir sedang menyiapkan pesananmu.',
            'siap'     => $ambil ? 'Pesanan sudah siap di toko. Tunjukkan kode ' . ($kodeAmbil ?: 'QR') . ' ke kasir.' : 'Pesanan sedang diantar ke alamatmu. Siapkan uang tunai.',
            'selesai'  => 'Pesanan selesai. Terima kasih sudah belanja.',
            'batal'    => 'Pesanan dibatalkan.',
            default    => '',
        };
    }
}

if (! function_exists('status_langkah')) {
    /** Urutan langkah pesanan (0-3) untuk lingkaran progres dan garis waktu. Batal = -1. */
    function status_langkah(string $status): int
    {
        return ['dipesan' => 0, 'diproses' => 1, 'siap' => 2, 'selesai' => 3][$status] ?? -1;
    }
}