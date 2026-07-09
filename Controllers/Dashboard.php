<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\BarangMasukModel;
use App\Models\BarangKeluarModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $masukModel = new BarangMasukModel();
        $keluarModel = new BarangKeluarModel();

        $totalBarang = $barangModel->countAllResults();

        $totalMasuk = $masukModel->selectSum('jumlah')
                                 ->first()['jumlah'] ?? 0;

        $totalKeluar = $keluarModel->selectSum('jumlah')
                                   ->first()['jumlah'] ?? 0;

        $stok = $barangModel->selectSum('stok')
                            ->first()['stok'] ?? 0;

        $bulan = [];
        $masuk = [];
        $keluar = [];

        $db = \Config\Database::connect();

        for ($i = 1; $i <= 12; $i++) {

        $bulan[] = date('M', mktime(0,0,0,$i,1));

        $m = $db->table('barang_masuk')
        ->selectSum('jumlah')
        ->where('MONTH(tanggal)', $i)
        ->get()
        ->getRow();

        $k = $db->table('barang_keluar')
        ->selectSum('jumlah')
        ->where('MONTH(tanggal)', $i)
        ->get()
        ->getRow();

        $masuk[] = $m->jumlah ?? 0;
        $keluar[] = $k->jumlah ?? 0;

        $kategori = $db->table('barang')
        ->select('kategori.nama_kategori, SUM(stok) as total')
        ->join('kategori','kategori.id=barang.kategori_id')
        ->groupBy('kategori.nama_kategori')
        ->get()
        ->getResultArray();

        $labelKategori = [];
        $stokKategori = [];

        foreach($kategori as $k){

        $labelKategori[] = $k['nama_kategori'];

        $stokKategori[] = (int)$k['total'];

        $stokMinimum = $barangModel
        ->where('stok <= stok_minimum')
        ->findAll();

        }
    }

        return view('dashboard/index',[
            'totalBarang'=>$totalBarang,
            'totalMasuk'=>$totalMasuk,
            'totalKeluar'=>$totalKeluar,
            'totalStok'=>$stok,
            'bulan' => json_encode($bulan),
            'masuk' => json_encode($masuk),
            'keluar' => json_encode($keluar),
            'labelKategori' => json_encode($labelKategori),
            'stokKategori'  => json_encode($stokKategori),
            'stokMinimum' => $stokMinimum
        ]);
    }
}