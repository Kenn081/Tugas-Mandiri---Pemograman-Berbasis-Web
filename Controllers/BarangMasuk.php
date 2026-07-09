<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\BarangMasukModel;

class BarangMasuk extends BaseController
{
    protected $barangMasuk;

    public function __construct()
    {
        if(
        session()->get('role') != 'admin' &&
        session()->get('role') != 'petugas'
        ){
        return redirect()->to('/dashboard')->send();
        exit;
        }
        
        $this->barang = new BarangModel();
        $this->masuk = new BarangMasukModel();
        $this->barangMasuk = new BarangMasukModel();
    }

    public function index()
    {
        $data['masuk'] = $this->masuk->getBarangMasuk();

        return view('barang_masuk/index',$data);
    }

    public function create()
    {
        $data['barang']=$this->barang->findAll();

        return view('barang_masuk/create',$data);
    }

    public function store()
    {
    $barangModel = new \App\Models\BarangModel();

    $this->barangMasuk->save([
        'barang_id' => $this->request->getPost('barang_id'),
        'tanggal'   => $this->request->getPost('tanggal'),
        'jumlah'    => $this->request->getPost('jumlah'),
        'keterangan'=> $this->request->getPost('keterangan')
    ]);

    $barang = $barangModel
        ->find($this->request->getPost('barang_id'));

    $barangModel->update(
        $barang['id'],
        [
            'stok' => $barang['stok'] + $this->request->getPost('jumlah')
        ]
    );

    return redirect()->to(site_url('barangmasuk'));
    }

    public function edit($id)
    {
    $data['barangmasuk'] = $this->barangMasuk->find($id);

    $data['barang'] = (new \App\Models\BarangModel())->findAll();

    return view('barang_masuk/edit', $data);
    }

    public function update($id)
    {
    $barangModel = new \App\Models\BarangModel();

    $lama = $this->barangMasuk->find($id);

    $barang = $barangModel->find($lama['barang_id']);

    $stok = $barang['stok'] - $lama['jumlah'];

    $stok += $this->request->getPost('jumlah');

    $barangModel->update($lama['barang_id'], [
        'stok' => $stok
    ]);

    $this->barangMasuk->update($id, [

        'barang_id'   => $this->request->getPost('barang_id'),
        'tanggal'     => $this->request->getPost('tanggal'),
        'jumlah'      => $this->request->getPost('jumlah'),
        'keterangan'  => $this->request->getPost('keterangan')

    ]);

    return redirect()->to(site_url('barangmasuk'));
    }

    public function delete($id)
    {
    $barangModel = new \App\Models\BarangModel();

    // Ambil data transaksi barang masuk
    $transaksi = $this->barangMasuk->find($id);

    if (!$transaksi) {
        return redirect()->to(site_url('barangmasuk'));
    }

    // Ambil data barang
    $barang = $barangModel->find($transaksi['barang_id']);

    // Kurangi stok sesuai jumlah transaksi yang dihapus
    $stokBaru = $barang['stok'] - $transaksi['jumlah'];

    if ($stokBaru < 0) {
        $stokBaru = 0;
    }

    // Update stok barang
    $barangModel->update($barang['id'], [
        'stok' => $stokBaru
    ]);

    // Hapus transaksi
    $this->barangMasuk->delete($id);

    return redirect()->to(site_url('barangmasuk'));
    }
}