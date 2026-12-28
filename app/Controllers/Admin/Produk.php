<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DetailTransaksiModel;
use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class Produk extends BaseController
{
    // Lokasi foto produk, relatif terhadap folder public
    private const FOLDER = 'uploads/produk';

    private function aturan(?int $id = null, bool $adaFoto = false): array
    {
        $unik = $id ? "is_unique[produk.kode,id,$id]" : 'is_unique[produk.kode]';
        $aturan = [
            'kode'        => "required|max_length[20]|$unik",
            'nama'        => 'required|max_length[100]',
            'satuan'      => 'required|max_length[20]',
            'harga'       => 'required|numeric|greater_than[0]',
            'stok'        => 'required|is_natural',
            'kategori_id' => 'permit_empty|is_natural_no_zero|is_not_unique[kategori.id]',
            'deskripsi'   => 'permit_empty|max_length[1000]',
        ];
        if ($adaFoto) {
            $aturan['gambar'] = 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]|max_size[gambar,2048]';
        }
        return $aturan;
    }

    private function pesan(): array
    {
        return [
            'kode'   => ['required' => 'Kode wajib diisi.', 'is_unique' => 'Kode ini sudah dipakai produk lain.'],
            'nama'   => ['required' => 'Nama produk wajib diisi.'],
            'satuan' => ['required' => 'Satuan wajib diisi, misalnya kg, pcs, karung.'],
            'harga'  => ['required' => 'Harga wajib diisi.', 'numeric' => 'Harga harus angka.', 'greater_than' => 'Harga harus lebih dari 0.'],
            'stok'   => ['required' => 'Stok wajib diisi.', 'is_natural' => 'Stok harus angka bulat 0 atau lebih.'],
            'gambar' => [
                'uploaded' => 'Foto gagal diunggah. Coba pilih file lain.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Foto harus berformat JPG, PNG, atau WebP.',
                'max_size' => 'Ukuran foto maksimal 2 MB.',
            ],
        ];
    }

    /** Data teks dari form (tanpa foto). Kategori kosong disimpan sebagai NULL. */
    private function dataForm(): array
    {
        $data = $this->request->getPost(['kode', 'nama', 'satuan', 'harga', 'stok', 'kategori_id', 'deskripsi']);
        $data['kategori_id'] = ($data['kategori_id'] ?? '') !== '' ? (int) $data['kategori_id'] : null;
        $data['deskripsi']   = trim((string) ($data['deskripsi'] ?? '')) ?: null;
        $data['kode']        = strtoupper(trim((string) $data['kode']));
        return $data;
    }

    private function fotoDiunggah(): ?UploadedFile
    {
        $file = $this->request->getFile('gambar');
        return ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) ? $file : null;
    }

    private function simpanFoto(UploadedFile $file): string
    {
        $nama = $file->getRandomName();
        $file->move(FCPATH . self::FOLDER, $nama);
        return $nama;
    }

    private function hapusFile(?string $nama): void
    {
        if ($nama) {
            $path = FCPATH . self::FOLDER . '/' . basename($nama);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public function index()
    {
        $saring = (string) $this->request->getGet('saring');
        $cari   = trim((string) $this->request->getGet('cari'));
        $batas  = config('Toko')->batasStokMenipis;

        $model = model(ProdukModel::class)
            ->select('produk.*, kategori.nama AS kategori, (SELECT COUNT(*) FROM detail_transaksi d WHERE d.produk_id = produk.id) AS dipesan')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left');
        if ($saring === 'tersembunyi') {
            $model->where('produk.aktif', 0);
        } else {
            $model->where('produk.aktif', 1);
            if ($saring === 'restok') {
                $model->where('produk.stok <=', $batas);
            }
        }
        if ($cari !== '') {
            $model->groupStart()->like('produk.nama', $cari)->orLike('produk.kode', $cari)->groupEnd();
        }

        $db = db_connect();

        return view('admin/produk/index', [
            'judul'       => 'Kelola Produk',
            'produk'      => $model->orderBy('produk.nama')->findAll(),
            'saring'      => in_array($saring, ['restok', 'tersembunyi'], true) ? $saring : 'semua',
            'cari'        => $cari,
            'batas'       => $batas,
            'jumlah'      => $db->table('produk')->where('aktif', 1)->countAllResults(),
            'restok'      => $db->table('produk')->where('aktif', 1)->where('stok <=', $batas)->countAllResults(),
            'tersembunyi' => $db->table('produk')->where('aktif', 0)->countAllResults(),
        ]);
    }

    public function tambah()
    {
        if ($this->request->is('post')) {
            $foto = $this->fotoDiunggah();
            if (! $this->validate($this->aturan(null, $foto !== null), $this->pesan())) {
                return $this->balik('admin/produk')->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = $this->dataForm();
            if ($foto) {
                $data['gambar'] = $this->simpanFoto($foto);
            }
            model(ProdukModel::class)->insert($data);
            return redirect()->to('/admin/produk')->with('success', 'Produk berhasil ditambahkan.');
        }

        return view('admin/produk/form', [
            'judul'    => 'Tambah Produk',
            'produk'   => null,
            'kategori' => model(KategoriModel::class)->orderBy('nama')->findAll(),
        ]);
    }

    public function edit(int $id)
    {
        $model  = model(ProdukModel::class);
        $produk = $model->find($id);
        if (! $produk) {
            return redirect()->to('/admin/produk')->with('errors', ['Produk tidak ditemukan.']);
        }

        if ($this->request->is('post')) {
            $foto = $this->fotoDiunggah();
            if (! $this->validate($this->aturan($id, $foto !== null), $this->pesan())) {
                return $this->balik('admin/produk')->withInput()->with('errors', $this->validator->getErrors());
            }

            $data      = $this->dataForm();
            $fotoLama  = $produk['gambar'] ?? null;
            $hapusFoto = $this->request->getPost('hapus_gambar') === '1';
            $gantiFile = false;

            if ($foto) {
                $data['gambar'] = $this->simpanFoto($foto);
                $gantiFile = true;
            } elseif ($hapusFoto) {
                $data['gambar'] = null;
                $gantiFile = true;
            }

            $model->update($id, $data);
            if ($gantiFile) {
                $this->hapusFile($fotoLama);
            }
            return redirect()->to('/admin/produk')->with('success', 'Produk berhasil diperbarui.');
        }

        return view('admin/produk/form', [
            'judul'    => 'Ubah Produk',
            'produk'   => $produk,
            'kategori' => model(KategoriModel::class)->orderBy('nama')->findAll(),
        ]);
    }

    public function tambahStok(int $id)
    {
        if (! $this->validate(['jumlah' => 'required|is_natural_no_zero|less_than_equal_to[100000]'])) {
            return $this->balik('admin/produk')
                ->with('errors', ['Jumlah stok harus berupa angka bulat lebih dari 0.']);
        }

        $produk = model(ProdukModel::class)->find($id);
        if (! $produk) {
            return $this->balik('admin/produk')->with('errors', ['Produk tidak ditemukan.']);
        }

        $jumlah = (int) $this->request->getPost('jumlah');
        db_connect()->table('produk')
            ->where('id', $id)
            ->set('stok', 'stok + ' . $jumlah, false)
            ->update();

        return $this->balik('admin/produk')
            ->with('success', 'Stok ' . $produk['nama'] . ' bertambah ' . $jumlah . '.');
    }

    /**
     * Hapus produk. Produk yang sudah pernah dipesan tidak dihapus, tapi disembunyikan dari katalog
     * supaya riwayat pesanan dan laporan tetap utuh.
     */
    public function hapus(int $id)
    {
        $model  = model(ProdukModel::class);
        $produk = $model->find($id);
        if (! $produk) {
            return redirect()->to('/admin/produk')->with('errors', ['Produk tidak ditemukan.']);
        }
        $dipakai = model(DetailTransaksiModel::class)->where('produk_id', $id)->countAllResults();
        if ($dipakai > 0) {
            $model->update($id, ['aktif' => 0]);

            return redirect()->to('/admin/produk')->with('success', $produk['nama'] . ' disembunyikan dari katalog. Riwayat pesanan tetap utuh.');
        }
        $model->delete($id);
        $this->hapusFile($produk['gambar'] ?? null);

        return redirect()->to('/admin/produk')->with('success', $produk['nama'] . ' dihapus.');
    }

    /** Tampilkan lagi produk yang disembunyikan. */
    public function tampilkan(int $id)
    {
        $produk = model(ProdukModel::class)->find($id);
        if ($produk) {
            model(ProdukModel::class)->update($id, ['aktif' => 1]);
        }

        return redirect()->to('/admin/produk')->with('success', ($produk['nama'] ?? 'Produk') . ' tampil lagi di katalog.');
    }
}