<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;

class Produk extends BaseController
{
    private function aturan(?int $id = null): array
    {
        // Saat edit, kode milik produk itu sendiri dikecualikan dari cek unik
        $unik = $id ? "is_unique[produk.kode,id,$id]" : 'is_unique[produk.kode]';
        return [
            'kode'   => "required|max_length[20]|$unik",
            'nama'   => 'required|max_length[100]',
            'satuan' => 'required|max_length[20]',
            'harga'  => 'required|numeric|greater_than[0]',
            'stok'   => 'required|is_natural',
        ];
    }

    public function index()
    {
        return view('admin/produk/index', [
            'judul'  => 'Kelola Produk',
            'produk' => model(ProdukModel::class)->orderBy('nama')->findAll(),
        ]);
    }

    public function tambah()
    {
        if ($this->request->is('post')) {
            if (! $this->validate($this->aturan())) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            model(ProdukModel::class)->insert($this->request->getPost(['kode', 'nama', 'satuan', 'harga', 'stok']));
            return redirect()->to('/admin/produk')->with('success', 'Produk berhasil ditambahkan.');
        }
        return view('admin/produk/form', ['judul' => 'Tambah Produk', 'produk' => null]);
    }

    public function edit(int $id)
    {
        $model  = model(ProdukModel::class);
        $produk = $model->find($id);
        if (! $produk) {
            return redirect()->to('/admin/produk')->with('errors', ['Produk tidak ditemukan.']);
        }

        if ($this->request->is('post')) {
            if (! $this->validate($this->aturan($id))) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            $model->update($id, $this->request->getPost(['kode', 'nama', 'satuan', 'harga', 'stok']));
            return redirect()->to('/admin/produk')->with('success', 'Produk berhasil diperbarui.');
        }
        return view('admin/produk/form', ['judul' => 'Ubah Produk', 'produk' => $produk]);
    }

    public function hapus(int $id)
    {
        // Produk yang sudah pernah dipesan tidak boleh dihapus (menjaga riwayat transaksi)
        $dipakai = model(DetailTransaksiModel::class)->where('produk_id', $id)->countAllResults();
        if ($dipakai > 0) {
            return redirect()->to('/admin/produk')
                ->with('errors', ['Produk sudah pernah dipesan, tidak dapat dihapus.']);
        }
        model(ProdukModel::class)->delete($id);
        return redirect()->to('/admin/produk')->with('success', 'Produk dihapus.');
    }
}