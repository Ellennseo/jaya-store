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
        if (! $this->validate(['nama' => 'required|max_length[50]|is_unique[kategori.nama]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(KategoriModel::class)->insert(['nama' => trim((string) $this->request->getPost('nama'))]);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function ubah(int $id)
    {
        $model = model(KategoriModel::class);
        if (! $model->find($id)) {
            return redirect()->to('/admin/kategori')->with('errors', ['Kategori tidak ditemukan.']);
        }

        if (! $this->validate(['nama' => "required|max_length[50]|is_unique[kategori.nama,id,$id]"])) {
            return redirect()->to('/admin/kategori')->with('errors', $this->validator->getErrors());
        }

        $model->update($id, ['nama' => trim((string) $this->request->getPost('nama'))]);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori diperbarui.');
    }

    public function hapus(int $id)
    {
        $model = model(KategoriModel::class);
        if (! $model->find($id)) {
            return redirect()->to('/admin/kategori')->with('errors', ['Kategori tidak ditemukan.']);
        }

        // Produk di kategori ini tidak ikut terhapus, hanya menjadi tanpa kategori
        db_connect()->table('produk')->where('kategori_id', $id)->update(['kategori_id' => null]);
        $model->delete($id);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori dihapus. Produk di dalamnya menjadi tanpa kategori.');
    }
}