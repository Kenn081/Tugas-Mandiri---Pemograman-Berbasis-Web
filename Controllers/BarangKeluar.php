<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\BarangKeluarModel;

class BarangKeluar extends BaseController
{
    protected $barang;
    protected $keluar;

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
        $this->keluar = new BarangKeluarModel();
    }

    public function index()
    {
        $data['keluar']=$this->keluar->getBarangKeluar();

        return view('barang_keluar/index',$data);
    }

    public function create()
    {
        $data['barang']=$this->barang->findAll();

        return view('barang_keluar/create',$data);
    }

    public function store()
    {
    $barangId = $this->request->getPost('barang_id');
    $jumlah   = (int)$this->request->getPost('jumlah');

    
    $barang = $this->barang->find($barangId);

    if (!$barang) {
        return redirect()->back()->with('error', 'Barang tidak ditemukan.');
    }

    
    if ($jumlah > $barang['stok']) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Stok tidak mencukupi. Stok tersedia: '.$barang['stok']);
    }

    
    $this->keluar->insert([
        'barang_id'  => $barangId,
        'tanggal'    => $this->request->getPost('tanggal'),
        'jumlah'     => $jumlah,
        'keterangan' => $this->request->getPost('keterangan')
    ]);

    
    $this->barang->update($barangId, [
        'stok' => $barang['stok'] - $jumlah
    ]);

    return redirect()->to(site_url('barangkeluar'))
                     ->with('success', 'Transaksi barang keluar berhasil disimpan.');
    }

    public function edit($id)
    {
    $data['keluar'] = $this->keluar->find($id);

    if (!$data['keluar']) {
        return redirect()->to(site_url('barangkeluar'));
    }

    $data['barang'] = $this->barang->findAll();

    return view('barang_keluar/edit', $data);
    }

    public function update($id)
    {
    $lama = $this->keluar->find($id);

    if (!$lama) {
        return redirect()->to(site_url('barangkeluar'));
    }

    $barangLama = $this->barang->find($lama['barang_id']);

    
    $this->barang->update($barangLama['id'], [
        'stok' => $barangLama['stok'] + $lama['jumlah']
    ]);

    $barangBaruId = $this->request->getPost('barang_id');
    $jumlahBaru = (int)$this->request->getPost('jumlah');

    $barangBaru = $this->barang->find($barangBaruId);

    
    if ($jumlahBaru > $barangBaru['stok']) {

        
        $this->barang->update($barangLama['id'], [
            'stok' => $barangLama['stok']
        ]);

        return redirect()->back()
            ->withInput()
            ->with('error', 'Stok tidak mencukupi.');
    }

    
    $this->barang->update($barangBaruId, [
        'stok' => $barangBaru['stok'] - $jumlahBaru
    ]);

    
    $this->keluar->update($id, [

        'barang_id'   => $barangBaruId,
        'tanggal'     => $this->request->getPost('tanggal'),
        'jumlah'      => $jumlahBaru,
        'keterangan'  => $this->request->getPost('keterangan')

    ]);

    return redirect()->to(site_url('barangkeluar'))
                     ->with('success', 'Data berhasil diperbarui.');
    }

    public function delete($id)
    {
    
    $transaksi = $this->keluar->find($id);

    if (!$transaksi) {
        return redirect()->to(site_url('barangkeluar'))
                         ->with('error', 'Data tidak ditemukan.');
    }

    
    $barang = $this->barang->find($transaksi['barang_id']);

    if ($barang) {

        
        $this->barang->update($barang['id'], [
            'stok' => $barang['stok'] + $transaksi['jumlah']
        ]);
    }

    
    $this->keluar->delete($id);

    return redirect()->to(site_url('barangkeluar'))
                     ->with('success', 'Data barang keluar berhasil dihapus.');
    }
}