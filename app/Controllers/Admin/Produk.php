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
        ];
        if ($adaFoto) {
            $aturan['gambar'] = 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]|max_size[gambar,2048]';
        }
        return $aturan;
    }

    private function pesan(): array
    {
        return [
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
        $data = $this->request->getPost(['kode', 'nama', 'satuan', 'harga', 'stok', 'kategori_id']);
        $data['kategori_id'] = ($data['kategori_id'] ?? '') !== '' ? (int) $data['kategori_id'] : null;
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
        $produk = model(ProdukModel::class)
            ->select('produk.*, kategori.nama AS kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->orderBy('produk.nama')
            ->findAll();

        return view('admin/produk/index', [
            'judul'  => 'Kelola Produk',
            'produk' => $produk,
        ]);
    }

    public function tambah()
    {
        if ($this->request->is('post')) {
            $foto = $this->fotoDiunggah();
            if (! $this->validate($this->aturan(null, $foto !== null), $this->pesan())) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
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
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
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
            return redirect()->to('/admin/produk')
                ->with('errors', ['Jumlah stok harus berupa angka bulat lebih dari 0.']);
        }

        $produk = model(ProdukModel::class)->find($id);
        if (! $produk) {
            return redirect()->to('/admin/produk')->with('errors', ['Produk tidak ditemukan.']);
        }

        $jumlah = (int) $this->request->getPost('jumlah');
        db_connect()->table('produk')
            ->where('id', $id)
            ->set('stok', 'stok + ' . $jumlah, false)
            ->update();

        return redirect()->to('/admin/produk')
            ->with('success', 'Stok ' . $produk['nama'] . ' bertambah ' . $jumlah . '.');
    }

    public function hapus(int $id)
    {
        $dipakai = model(DetailTransaksiModel::class)->where('produk_id', $id)->countAllResults();
        if ($dipakai > 0) {
            return redirect()->to('/admin/produk')
                ->with('errors', ['Produk sudah pernah dipesan, tidak dapat dihapus.']);
        }

        $model  = model(ProdukModel::class);
        $produk = $model->find($id);
        $model->delete($id);
        if ($produk) {
            $this->hapusFile($produk['gambar'] ?? null);
        }
        return redirect()->to('/admin/produk')->with('success', 'Produk dihapus.');
    }
}