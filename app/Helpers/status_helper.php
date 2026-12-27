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