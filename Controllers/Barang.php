<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;
use App\Models\SatuanModel;
use App\Models\SupplierModel;

class Barang extends BaseController
{
    protected $barang;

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
    }

    public function index()
    {
        $data['barang']=$this->barang->getBarang();

        return view('barang/index',$data);
    }

    public function create()
    {
        $data['kategori']=(new KategoriModel())->findAll();

        $data['satuan']=(new SatuanModel())->findAll();

        $data['supplier']=(new SupplierModel())->findAll();

        return view('barang/create',$data);
    }

    public function store()
    {
    $foto = $this->request->getFile('foto');

    $namaFoto = null;

    if ($foto && $foto->isValid() && !$foto->hasMoved()) {

        $namaFoto = $foto->getRandomName();

        $foto->move(FCPATH . 'uploads', $namaFoto);
    }

    $this->barang->insert([

        'kode_barang'   => $this->request->getPost('kode_barang'),

        'nama_barang'   => $this->request->getPost('nama_barang'),

        'kategori_id'   => $this->request->getPost('kategori_id'),

        'satuan_id'     => $this->request->getPost('satuan_id'),

        'supplier_id'   => $this->request->getPost('supplier_id'),

        'stok'          => $this->request->getPost('stok'),

        'stok_minimum'  => $this->request->getPost('stok_minimum'),

        'harga_beli'    => $this->request->getPost('harga_beli'),

        'harga_jual'    => $this->request->getPost('harga_jual'),

        'foto'          => $namaFoto

    ]);

    return redirect()->to(site_url('barang'));
    }

    public function edit($id)
    {
    $data['barang'] = $this->barang->find($id);

    $data['kategori'] = (new KategoriModel())->findAll();

    $data['satuan'] = (new SatuanModel())->findAll();

    $data['supplier'] = (new SupplierModel())->findAll();

    return view('barang/edit', $data);
    }

    public function update($id)
    {
    $barang = $this->barang->find($id);

    $foto = $this->request->getFile('foto');

    $namaFoto = $barang['foto'];

    if ($foto && $foto->isValid() && !$foto->hasMoved()) {

        if (!empty($barang['foto']) && file_exists(FCPATH.'uploads/'.$barang['foto'])) {

            unlink(FCPATH.'uploads/'.$barang['foto']);

        }

        $namaFoto = $foto->getRandomName();

        $foto->move(FCPATH.'uploads', $namaFoto);
    }

    $this->barang->update($id,[

        'kode_barang'=>$this->request->getPost('kode_barang'),

        'nama_barang'=>$this->request->getPost('nama_barang'),

        'kategori_id'=>$this->request->getPost('kategori_id'),

        'satuan_id'=>$this->request->getPost('satuan_id'),

        'supplier_id'=>$this->request->getPost('supplier_id'),

        'stok'=>$this->request->getPost('stok'),

        'stok_minimum'=>$this->request->getPost('stok_minimum'),

        'harga_beli'=>$this->request->getPost('harga_beli'),

        'harga_jual'=>$this->request->getPost('harga_jual'),

        'foto'=>$namaFoto

    ]);

    return redirect()->to(site_url('barang'));
    }

    public function delete($id)
    {
    $barang = $this->barang->find($id);

    if (!$barang) {
        return redirect()->to(site_url('barang'));
    }

    // Hapus file foto jika ada
    if (!empty($barang['foto'])) {

        $path = FCPATH . 'uploads/' . $barang['foto'];

        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Hapus data dari database
    $this->barang->delete($id);

    return redirect()->to(site_url('barang'));
    }
}