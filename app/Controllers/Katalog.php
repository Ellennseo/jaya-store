<?php
namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;

class Katalog extends BaseController
{
    /** Produk yang dijual (produk yang disembunyikan admin tidak tampil). */
    private function produkAktif(): ProdukModel
    {
        return model(ProdukModel::class, false)
            ->select('produk.*, kategori.nama AS kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->where('produk.aktif', 1);
    }

    public function index()
    {
        $cari   = trim((string) $this->request->getGet('cari'));
        $model  = $this->produkAktif();
        if ($cari !== '') {
            $model->groupStart()->like('produk.nama', $cari)->orLike('kategori.nama', $cari)->groupEnd();
        }
        $produk = $model->orderBy('produk.stok = 0', '', false)->orderBy('produk.nama')->findAll();

        // Saran kata lain kalau pencarian tidak menemukan apa-apa
        $saran = [];
        if ($cari !== '' && ! $produk) {
            $saran = $this->saran($cari);
        }

        // Kategori yang punya produk, urut nama
        $kategori = model(KategoriModel::class)
            ->select('kategori.id, kategori.nama, COUNT(produk.id) AS jumlah')
            ->join('produk', 'produk.kategori_id = kategori.id AND produk.aktif = 1', 'inner')
            ->groupBy('kategori.id, kategori.nama')
            ->orderBy('kategori.nama')
            ->findAll();

        return view('katalog', [
            'judul'     => $cari !== '' ? 'Cari "' . $cari . '"' : 'Katalog',
            'produk'    => $produk,
            'cari'      => $cari,
            'saran'     => $saran,
            'kategori'  => $kategori,
            'keranjang' => session()->get('keranjang') ?? [],
            'semua'     => model(ProdukModel::class, false)->where('aktif', 1)->countAllResults(),
        ]);
    }

    /** Nama produk yang mirip dengan kata yang dicari, untuk tombol "Mungkin maksudnya". */
    private function saran(string $cari): array
    {
        $kata  = array_filter(preg_split('/\s+/', strtolower($cari)));
        $nilai = [];
        foreach ($this->produkAktif()->findAll() as $p) {
            $nama = strtolower($p['nama']);
            $skor = 0;
            foreach ($kata as $k) {
                foreach (preg_split('/\s+/', $nama) as $n) {
                    similar_text($k, $n, $persen);
                    $skor = max($skor, $persen - levenshtein($k, $n) * 3);
                }
            }
            if ($skor > 55) {
                $nilai[$p['nama']] = $skor;
            }
        }
        arsort($nilai);

        return array_slice(array_keys($nilai), 0, 3);
    }

    /** Detail satu produk. */
    public function produk(int $id)
    {
        $p = $this->produkAktif()->where('produk.id', $id)->first();
        if (! $p) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mirip = $this->produkAktif()->where('produk.id !=', $id)->where('produk.stok >', 0);
        if ($p['kategori_id']) {
            $mirip->orderBy('produk.kategori_id = ' . (int) $p['kategori_id'], 'DESC', false);
        }
        $mirip = $mirip->orderBy('RAND()', '', false)->limit(6)->findAll();

        return view('produk', [
            'judul' => $p['nama'],
            'p'     => $p,
            'mirip' => $mirip,
            'diKeranjang' => (int) ((session()->get('keranjang') ?? [])[$id] ?? 0),
        ]);
    }
}