<?php
/**
 * Potongan tampilan yang dipakai di banyak halaman: ikon, rupiah, logo, foto produk, tanggal.
 * Dimuat otomatis lewat $helpers di app/Config/Autoload.php.
 */

if (! function_exists('ikon')) {
    /** Ikon garis (SVG) yang ikut warna teks di sekitarnya. */
    function ikon(string $nama, int $ukuran = 20, float $tebal = 2): string
    {
        static $p = [
            'minus' => '<path d="M5 12h14"/>', 'plus' => '<path d="M12 5v14M5 12h14"/>', 'x' => '<path d="M6 6l12 12M18 6L6 18"/>',
            'trash' => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>', 'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
            'back' => '<path d="M15 5l-7 7 7 7"/>', 'right' => '<path d="M5 12h14M13 6l6 6-6 6"/>', 'chev' => '<path d="M9 6l6 6-6 6"/>', 'down' => '<path d="M6 9l6 6 6-6"/>',
            'atas' => '<path d="M12 19V5"/><path d="M5 12l7-7 7 7"/>',
            'beras' => '<path d="M8 3h8l-1.5 4C18 9 19 12 19 15.5c0 3.5-2 5.5-7 5.5s-7-2-7-5.5C5 12 6 9 9.5 7z"/><path d="M9.5 7h5M12 12v5M9.5 14l2.5 2 2.5-2"/>',
            'kopi' => '<path d="M5 10h11v6a4 4 0 0 1-4 4H9a4 4 0 0 1-4-4z"/><path d="M16 11h2a2.5 2.5 0 0 1 0 5h-2M8 3v3M12 3v3"/>',
            'mie' => '<path d="M3 12h18c0 4-3 8-9 8s-9-4-9-8z"/><path d="M7 12V5M11 12V5M15 12V4M5 5l13-1.5"/>',
            'tepung' => '<path d="M4 12l5-3 5 3v6l-5 3-5-3z"/><path d="M4 12l5 3 5-3M9 15v6M11 7l4-3 5 3v6l-6 3"/>',
            'minyak' => '<path d="M10 3h4v4l2.5 3.5V21h-9V10.5L10 7z"/><path d="M12 13c1.5 1.7 1.5 4 0 4s-1.5-2.3 0-4z"/>',
            'susu' => '<path d="M8 3h8M9 3v3l-2 3v12h10V9l-2-3V3"/><path d="M7 13h10"/>',
            'telur' => '<path d="M12 3c3.5 0 6 5.5 6 10a6 6 0 0 1-12 0c0-4.5 2.5-10 6-10z"/>',
            'gula' => '<circle cx="12" cy="12" r="8"/><circle cx="9" cy="10" r="1"/><circle cx="14" cy="9" r="1"/><circle cx="15" cy="14" r="1"/><circle cx="10" cy="15" r="1"/>',
            'store' => '<path d="M4 10v10h16V10M3 10l2-6h14l2 6z"/><path d="M10 20v-6h4v6"/>', 'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/>',
            'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
            'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
            'moon' => '<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/>', 'search' => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>', 'truck' => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
            'bag' => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>', 'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
            'lock' => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
            'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
            'eyeoff' => '<path d="M3 3l18 18"/><path d="M10.6 5.1A10.9 10.9 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.2M6.6 6.6C3.9 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
            'list' => '<path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/>', 'box' => '<path d="M4 8l8-4 8 4v8l-8 4-8-4z"/><path d="M4 8l8 4 8-4M12 12v8"/>',
            'tag' => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="7.5" r="1.5"/>', 'chart' => '<path d="M4 20V10M10 20V4M16 20v-7M21 20H3"/>',
            'print' => '<path d="M7 9V3h10v6M7 17H4v-7h16v7h-3"/><rect x="7" y="14" width="10" height="7"/>', 'edit' => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
            'wa' => '<path d="M4 20l1.3-4A8 8 0 1 1 8 19z"/>', 'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'upload' => '<path d="M12 16V4M7 9l5-5 5 5M4 20h16"/>', 'cal' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
            'gear' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
            'layers' => '<path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/>', 'phone' => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
            'home' => '<path d="M4 11l8-7 8 7v9h-5v-6H9v6H4z"/>', 'pin' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
            'wifioff' => '<path d="M2 8.5a15 15 0 0 1 4.2-2.6M9.5 5.2A15 15 0 0 1 22 8.5M5 12a10 10 0 0 1 3.6-2.2M15.5 10a10 10 0 0 1 3.5 2M8.5 15.5a5 5 0 0 1 7 0"/><path d="M12 19h.01"/><path d="M3 3l18 18"/>',
            'refresh' => '<path d="M20 11a8 8 0 1 0-2.3 5.7"/><path d="M20 5v6h-6"/>',
            'phonecall' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
            'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>', 'bell' => '<path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4z"/><path d="M10 20a2 2 0 0 0 4 0"/>',
            'scan' => '<path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3"/><path d="M7 12h10"/>',
            'flash' => '<path d="M13 2L5 14h6l-1 8 8-12h-6z"/>', 'cam' => '<path d="M3 8h4l2-3h6l2 3h4v11H3z"/><circle cx="12" cy="13" r="3.5"/>',
            'swap' => '<path d="M7 7h12l-3-3M17 17H5l3 3"/>', 'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 17l-5-5-9 8"/>',
            'warn' => '<path d="M12 3l10 18H2z"/><path d="M12 10v4M12 17h.01"/>', 'logout' => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
            'filter' => '<path d="M4 6h16M7 12h10M10 18h4"/>',
        ];
        $isi = $p[$nama] ?? $p['box'];

        return '<svg viewBox="0 0 24 24" width="' . $ukuran . '" height="' . $ukuran . '" fill="none" stroke="currentColor" stroke-width="' . $tebal
            . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $isi . '</svg>';
    }
}

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }
}

if (! function_exists('rupiah_ringkas')) {
    /** 1284500 jadi "Rp 1,28 jt" untuk kartu kecil di HP. */
    function rupiah_ringkas($n): string
    {
        $n = (float) $n;
        if ($n >= 1000000) {
            return 'Rp ' . rtrim(rtrim(number_format($n / 1000000, 2, ',', '.'), '0'), ',') . ' jt';
        }

        return rupiah($n);
    }
}

if (! function_exists('logo_tanda')) {
    /**
     * Tanda logo: blok bangunan dua warna + pita lime (dari tembok toko asli).
     * $paksa = 'gelap' untuk logo di atas latar hitam (ikon aplikasi, pemberitahuan).
     */
    function logo_tanda(int $ukuran = 36, string $paksa = ''): string
    {
        return '<svg class="tanda' . ($paksa === 'gelap' ? ' tanda-gelap' : '') . '" viewBox="0 0 64 64" width="' . $ukuran . '" height="' . $ukuran . '" role="img" aria-label="Logo Jaya Store">'
            . '<path class="tg-atas" d="M32 10 56 16 32 22 8 16z"/><path class="tg-kiri" d="M8 16 32 22v36L8 52z"/>'
            . '<path class="tg-kanan" d="M32 22 56 16v36l-24 6z"/><path class="tg-pita" d="M6.5 27.6 32 34v8L6.5 35.6z"/>'
            . '<path class="tg-pita2" d="M32 34l25.5-6.4v8L32 42z"/></svg>';
    }
}

if (! function_exists('logo')) {
    /** Logo lengkap: tanda + tulisan "Jaya Store" ("Jaya" berwarna hijau). */
    function logo(int $ukuran = 20, string $kelas = ''): string
    {
        return '<span class="logo ' . $kelas . '" style="font-size:' . $ukuran . 'px">' . logo_tanda((int) round($ukuran * 1.8))
            . '<span><b class="jaya">Jaya</b><span class="store"> Store</span></span></span>';
    }
}

if (! function_exists('nama_toko_html')) {
    /** "Jaya Store" dengan "Jaya" hijau, untuk judul. */
    function nama_toko_html(): string
    {
        $nama = esc((string) toko('nama'));
        if (stripos($nama, 'Jaya') === 0) {
            return '<span class="jaya">Jaya</span>' . substr($nama, 4);
        }

        return $nama;
    }
}

if (! function_exists('inisial')) {
    function inisial(?string $nama): string
    {
        $kata = preg_split('/\s+/', trim((string) $nama)) ?: [];
        $huruf = '';
        foreach (array_slice($kata, 0, 2) as $k) {
            $huruf .= mb_strtoupper(mb_substr($k, 0, 1));
        }

        return $huruf ?: '?';
    }
}

if (! function_exists('jenis_produk')) {
    /** Jenis produk dari namanya, untuk warna dan ikon pengganti foto. */
    function jenis_produk(string $nama): string
    {
        $n = strtolower($nama);
        foreach (['beras', 'gula', 'kopi', 'mie', 'minyak', 'susu', 'telur', 'tepung'] as $k) {
            if (str_contains($n, $k)) {
                return $k;
            }
        }

        return 'lain';
    }
}

if (! function_exists('foto_produk')) {
    /** Foto produk, atau kotak berwarna dengan ikon kalau belum ada foto. */
    function foto_produk(array $p, int $ukuran = 104, int $sudut = 18, bool $mati = false): string
    {
        $gaya = 'width:' . $ukuran . 'px;height:' . $ukuran . 'px;border-radius:' . $sudut . 'px';
        $kelas = 'foto' . ($mati ? ' mati' : '');
        if (! empty($p['gambar'])) {
            return '<span class="' . $kelas . '" style="' . $gaya . '"><img src="' . esc(base_url('uploads/produk/' . $p['gambar']), 'attr')
                . '" alt="" loading="lazy" decoding="async"></span>';
        }
        $jenis = jenis_produk((string) ($p['nama'] ?? ''));

        return '<span class="' . $kelas . ' tile tl-' . $jenis . '" style="' . $gaya . '" aria-hidden="true">'
            . ikon($jenis === 'lain' ? 'box' : $jenis, (int) round($ukuran * .46), 1.6) . '</span>';
    }
}

if (! function_exists('ikon_kategori')) {
    /** Ikon untuk tombol kategori, ditebak dari namanya. */
    function ikon_kategori(string $nama): string
    {
        $n = strtolower($nama);
        $peta = ['beras' => 'beras', 'minum' => 'kopi', 'kopi' => 'kopi', 'minyak' => 'minyak', 'gula' => 'gula', 'tepung' => 'tepung',
                 'instan' => 'mie', 'mie' => 'mie', 'telur' => 'telur', 'susu' => 'susu', 'bumbu' => 'tag', 'sabun' => 'box'];
        foreach ($peta as $kata => $ik) {
            if (str_contains($n, $kata)) {
                return $ik;
            }
        }

        return 'tag';
    }
}

if (! function_exists('pil_status')) {
    /** Label status pesanan berwarna (Dipesan, Diproses, Siap diambil, Selesai, Dibatalkan). */
    function pil_status(string $status, ?string $metode = null): string
    {
        return '<span class="pl st-' . esc($status, 'attr') . '"><span class="titik"></span>' . esc(status_label($status, $metode)) . '</span>';
    }
}

if (! function_exists('tgl')) {
    /** Tanggal Indonesia: "28 Des 2026, 15.23". $jam = false untuk tanggal saja, 'pendek' untuk "28 Des, 15.23". */
    function tgl(?string $waktu, $jam = true): string
    {
        if (! $waktu) {
            return '-';
        }
        $t     = strtotime($waktu);
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $s     = date('j', $t) . ' ' . $bulan[(int) date('n', $t)];
        if ($jam !== 'pendek') {
            $s .= ' ' . date('Y', $t);
        }

        return $jam ? $s . ', ' . date('H.i', $t) : $s;
    }
}

if (! function_exists('bulan_id')) {
    function bulan_id(int $n, bool $panjang = true): string
    {
        $p = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $panjang ? $p[$n] : mb_substr($p[$n], 0, 3);
    }
}

if (! function_exists('hari_id')) {
    function hari_id(int $n): string
    {
        return ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'][$n] ?? '';
    }
}

if (! function_exists('kapan')) {
    /** Waktu relatif singkat: "Hari ini, 08.01", "Kemarin, 20.45", atau "12 Des 2026". */
    function kapan(?string $waktu): string
    {
        if (! $waktu) {
            return 'Belum pernah';
        }
        $t = strtotime($waktu);
        if (date('Y-m-d', $t) === date('Y-m-d')) {
            return 'Hari ini, ' . date('H.i', $t);
        }
        if (date('Y-m-d', $t) === date('Y-m-d', strtotime('-1 day'))) {
            return 'Kemarin, ' . date('H.i', $t);
        }

        return tgl($waktu, false);
    }
}

if (! function_exists('lama_lalu')) {
    /** "2 bulan lalu", "3 hari lalu", "hari ini". */
    function lama_lalu(?string $waktu): string
    {
        if (! $waktu) {
            return '';
        }
        $hari = (int) floor((time() - strtotime($waktu)) / 86400);
        if ($hari < 1) {
            return 'hari ini';
        }
        if ($hari < 30) {
            return $hari . ' hari lalu';
        }
        if ($hari < 365) {
            return floor($hari / 30) . ' bulan lalu';
        }

        return floor($hari / 365) . ' tahun lalu';
    }
}

if (! function_exists('flash_errors')) {
    /** Daftar pesan kesalahan dari flashdata 'errors' (selalu array). */
    function flash_errors(): array
    {
        return array_values(array_filter((array) session()->getFlashdata('errors')));
    }
}

if (! function_exists('tombol_tema')) {
    /** Tombol ganti mode terang/gelap (ikon bulan di mode terang, matahari di mode gelap). */
    function tombol_tema(int $ukuran = 44, string $kelas = 'ik'): string
    {
        $i = (int) round($ukuran * .42);

        return '<button type="button" class="' . $kelas . '" data-tema-ganti aria-label="Ganti mode warna" style="width:' . $ukuran . 'px;height:' . $ukuran . 'px">'
            . '<span class="i-bulan">' . ikon('moon', $i) . '</span><span class="i-matahari">' . ikon('sun', $i) . '</span></button>';
    }
}

if (! function_exists('galat')) {
    /** Pesan kesalahan untuk satu kolom dari flashdata 'errors' (hasil validasi), atau null. */
    function galat(string $kolom): ?string
    {
        $e = session()->getFlashdata('errors');

        return is_array($e) && isset($e[$kolom]) ? (string) $e[$kolom] : null;
    }
}

if (! function_exists('isian')) {
    /**
     * Kolom isian lengkap: label, input/textarea, petunjuk, dan pesan salah (kalau ada).
     * $o: nama, label, tipe (text|email|password|tel|textarea|number), nilai, ph, petunjuk, id, wajib, attr, galat
     */
    function isian(array $o): string
    {
        $nama  = $o['nama'];
        $id    = $o['id'] ?? 'f-' . preg_replace('/\W+/', '-', $nama);
        $tipe  = $o['tipe'] ?? 'text';
        $salah = $o['galat'] ?? galat($nama);
        $nilai = array_key_exists('nilai', $o) ? $o['nilai'] : old($nama);
        $attr  = ($o['attr'] ?? '') . (! empty($o['wajib']) ? ' required' : '');
        if ($salah) {
            $attr .= ' aria-invalid="true" aria-describedby="' . $id . '-p"';
        } elseif (! empty($o['petunjuk'])) {
            $attr .= ' aria-describedby="' . $id . '-p"';
        }
        $ph = isset($o['ph']) ? ' placeholder="' . esc($o['ph'], 'attr') . '"' : '';
        if ($tipe === 'textarea') {
            $input = '<textarea id="' . $id . '" name="' . esc($nama, 'attr') . '" class="in"' . $ph . $attr . '>' . esc((string) $nilai) . '</textarea>';
        } elseif ($tipe === 'password') {
            $input = '<div class="kolom-sandi"><input id="' . $id . '" name="' . esc($nama, 'attr') . '" type="password" class="in"' . $ph . $attr . '>'
                . '<button type="button" class="lihat" data-lihat-sandi aria-label="Tampilkan password" aria-pressed="false"><span class="i-buka">' . ikon('eye', 18)
                . '</span><span class="i-tutup" hidden>' . ikon('eyeoff', 18) . '</span></button></div>';
        } else {
            $input = '<input id="' . $id . '" name="' . esc($nama, 'attr') . '" type="' . $tipe . '" class="in" value="' . esc((string) $nilai, 'attr') . '"' . $ph . $attr . '>';
        }
        $label = isset($o['label']) ? '<label class="lb" for="' . $id . '">' . esc($o['label']) . '</label>' : '';
        $bawah = $salah
            ? '<div id="' . $id . '-p" class="pesan-salah">' . ikon('warn', 14, 2.4) . esc($salah) . '</div>'
            : (! empty($o['petunjuk']) ? '<div id="' . $id . '-p" class="petunjuk">' . esc($o['petunjuk']) . '</div>' : '');

        return '<div' . (isset($o['kelas']) ? ' class="' . $o['kelas'] . '"' : '') . '>' . $label . $input . $bawah . '</div>';
    }
}

if (! function_exists('url_asal')) {
    /** Alamat halaman sebelumnya di website ini (untuk tombol Kembali), atau $cadangan. */
    function url_asal(string $cadangan = '/'): string
    {
        $ref   = service('request')->getHeaderLine('Referer');
        $dasar = rtrim(site_url('/'), '/');

        return ($ref !== '' && str_starts_with($ref, $dasar) && ! str_contains($ref, uri_string() ?: '§')) ? $ref : site_url($cadangan);
    }
}