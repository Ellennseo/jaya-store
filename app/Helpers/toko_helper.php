<?php
/**
 * Data toko (nama, alamat, WhatsApp, jam buka, ongkir) yang dipakai di banyak halaman.
 * Nilai awal dari app/Config/Toko.php, lalu ditimpa isi tabel pengaturan yang disimpan admin.
 * Dimuat otomatis lewat $helpers di app/Config/Autoload.php.
 */

if (! function_exists('toko')) {
    /** Semua data toko, atau satu nilai kalau $kunci diisi. */
    function toko(?string $kunci = null)
    {
        static $data = null;
        if ($data === null || $kunci === '__ulang__') {
            $c    = config('Toko');
            $data = [
                'nama'          => $c->nama,
                'alamat'        => $c->alamat,
                'wa'            => $c->waNomor,
                'jam_buka'      => $c->jamBuka,
                'jam_tutup'     => $c->jamTutup,
                'hari_buka'     => $c->hariBuka,
                'tutup_sementara' => '0',
                'ongkir'        => (string) $c->ongkir,
                'jarak_maks'    => (string) $c->jarakMaks,
                'gratis_ongkir' => (string) $c->gratisOngkirMulai,
                'terima_antar'  => '1',
            ];
            try {
                $db = db_connect();
                if ($db->tableExists('pengaturan')) {
                    foreach ($db->table('pengaturan')->get()->getResultArray() as $r) {
                        if (array_key_exists($r['kunci'], $data)) {
                            $data[$r['kunci']] = (string) $r['nilai'];
                        }
                    }
                }
            } catch (Throwable $e) {
                // database belum siap: pakai nilai awal
            }
            if ($kunci === '__ulang__') {
                return $data;
            }
        }

        return $kunci === null ? $data : ($data[$kunci] ?? null);
    }
}

if (! function_exists('toko_simpan')) {
    /** Simpan beberapa nilai data toko sekaligus. */
    function toko_simpan(array $nilai): void
    {
        $db  = db_connect();
        $kini = date('Y-m-d H:i:s');
        foreach ($nilai as $k => $v) {
            $ada = $db->table('pengaturan')->where('kunci', $k)->countAllResults() > 0;
            if ($ada) {
                $db->table('pengaturan')->where('kunci', $k)->update(['nilai' => (string) $v, 'updated_at' => $kini]);
            } else {
                $db->table('pengaturan')->insert(['kunci' => $k, 'nilai' => (string) $v, 'updated_at' => $kini]);
            }
        }
        toko('__ulang__');
    }
}

if (! function_exists('nomor_wa')) {
    /** Ubah nomor HP Indonesia ke format WhatsApp internasional: 0812... jadi 62812... */
    function nomor_wa(string $nomor): string
    {
        $d = preg_replace('/\D+/', '', $nomor);
        if (str_starts_with($d, '0')) {
            $d = '62' . substr($d, 1);
        } elseif (str_starts_with($d, '8')) {
            $d = '62' . $d;
        }

        return $d;
    }
}

if (! function_exists('tampil_hp')) {
    /** Nomor untuk dibaca orang: 6281255550123 jadi 0812 5555 0123. */
    function tampil_hp(?string $nomor): string
    {
        $d = preg_replace('/\D+/', '', (string) $nomor);
        if ($d === '') {
            return '';
        }
        if (str_starts_with($d, '62')) {
            $d = '0' . substr($d, 2);
        }

        return trim(implode(' ', str_split(substr($d, 0, 4), 4)) . ' ' . implode(' ', str_split(substr($d, 4), 4)));
    }
}

if (! function_exists('wa_toko')) {
    /** Tautan chat WhatsApp ke toko, dengan pesan pertama yang sudah terisi. */
    function wa_toko(string $teks = 'Halo Jaya Store, saya mau tanya soal produk di website.'): string
    {
        return 'https://wa.me/' . nomor_wa((string) toko('wa')) . ($teks !== '' ? '?text=' . rawurlencode($teks) : '');
    }
}

if (! function_exists('jam_titik')) {
    /** 07:00 jadi 07.00 (gaya penulisan jam Indonesia). */
    function jam_titik(string $jam): string
    {
        return str_replace(':', '.', substr($jam, 0, 5));
    }
}

if (! function_exists('toko_jam')) {
    /** "07.00 - 21.00" */
    function toko_jam(): string
    {
        return jam_titik((string) toko('jam_buka')) . ' - ' . jam_titik((string) toko('jam_tutup'));
    }
}

if (! function_exists('toko_hari')) {
    /** Hari buka dalam kalimat: "Buka setiap hari" atau "Buka Sen, Sel, Rab". */
    function toko_hari(): string
    {
        $nama = [1 => 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $hari = array_filter(array_map('intval', explode(',', (string) toko('hari_buka'))));
        sort($hari);
        if (count($hari) === 7) {
            return 'Buka setiap hari';
        }
        if (! $hari) {
            return 'Belum ada hari buka';
        }

        return 'Buka ' . implode(', ', array_map(static fn ($h) => $nama[$h] ?? '', $hari));
    }
}

if (! function_exists('toko_status')) {
    /**
     * Keadaan toko sekarang:
     * ['buka' => bool, 'bisa_pesan' => bool, 'teks' => 'Buka sampai 21.00' | 'Tutup, buka lagi 07.00' | 'Tutup sementara']
     * Di luar jam buka pesanan tetap bisa dibuat (diproses saat toko buka). Tutup sementara: tidak bisa memesan.
     */
    function toko_status(): array
    {
        if (toko('tutup_sementara') === '1') {
            return ['buka' => false, 'bisa_pesan' => false, 'teks' => 'Tutup sementara'];
        }
        $hari  = array_map('intval', explode(',', (string) toko('hari_buka')));
        $jam   = date('H:i');
        $buka  = (string) toko('jam_buka');
        $tutup = (string) toko('jam_tutup');
        $hariIni = in_array((int) date('N'), $hari, true);

        if ($hariIni && $jam >= $buka && $jam < $tutup) {
            return ['buka' => true, 'bisa_pesan' => true, 'teks' => 'Buka sampai ' . jam_titik($tutup)];
        }

        return ['buka' => false, 'bisa_pesan' => true, 'teks' => 'Tutup, buka lagi ' . jam_titik($buka)];
    }
}

if (! function_exists('toko_ongkir')) {
    /** Ongkir untuk belanja sebesar $subtotal (0 kalau sudah mencapai batas gratis ongkir). */
    function toko_ongkir(float $subtotal = 0): int
    {
        $gratis = (int) toko('gratis_ongkir');
        if ($gratis > 0 && $subtotal >= $gratis) {
            return 0;
        }

        return (int) toko('ongkir');
    }
}

if (! function_exists('toko_antar')) {
    /** Apakah pesanan diantar sedang diterima. */
    function toko_antar(): bool
    {
        return toko('terima_antar') !== '0';
    }
}