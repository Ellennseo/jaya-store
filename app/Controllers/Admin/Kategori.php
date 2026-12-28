<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class Kategori extends BaseController
{
    public function index()
    {
        $kategori = model(KategoriModel::class)
            ->select('kategori.*, COUNT(produk.id) AS jumlah')
            ->join('produk', 'produk.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->orderBy('kategori.nama')
            ->findAll();

        return view('admin/kategori/index', [
            'judul'    => 'Kelola Kategori',
            'kategori' => $kategori,
        ]);
    }

    public function tambah()
    {
        if (! $this->validate(['nama' => 'required|max_length[50]|is_unique[kategori.nama]'], $this->pesan())) {
            return $this->balik('admin/kategori')->withInput()->with('errors', $this->validator->getErrors());
        }

        model(KategoriModel::class)->insert(['nama' => trim((string) $this->request->getPost('nama'))]);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori ' . trim((string) $this->request->getPost('nama')) . ' ditambahkan.');
    }

    public function ubah(int $id)
    {
        $model = model(KategoriModel::class);
        if (! $model->find($id)) {
            return redirect()->to('/admin/kategori')->with('errors', ['Kategori tidak ditemukan.']);
        }

        if (! $this->validate(['nama' => "required|max_length[50]|is_unique[kategori.nama,id,$id]"], $this->pesan())) {
            return redirect()->to('/admin/kategori')->with('errors', $this->validator->getErrors());
        }

        $model->update($id, ['nama' => trim((string) $this->request->getPost('nama'))]);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori diperbarui.');
    }

    public function hapus(int $id)
    {
        $model    = model(KategoriModel::class);
        $kategori = $model->find($id);
        if (! $kategori) {
            return redirect()->to('/admin/kategori')->with('errors', ['Kategori tidak ditemukan.']);
        }

        // Kategori yang masih dipakai produk tidak bisa dihapus
        $dipakai = db_connect()->table('produk')->where('kategori_id', $id)->countAllResults();
        if ($dipakai > 0) {
            return redirect()->to('/admin/kategori')->with('errors', ['Kategori ' . $kategori['nama'] . ' masih dipakai ' . $dipakai . ' produk. Pindahkan produknya ke kategori lain dulu.']);
        }
        $model->delete($id);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori ' . $kategori['nama'] . ' dihapus.');
    }

    private function pesan(): array
    {
        return ['nama' => ['required' => 'Nama kategori wajib diisi.', 'max_length' => 'Nama kategori maksimal 50 huruf.', 'is_unique' => 'Kategori dengan nama ini sudah ada.']];
    }
}