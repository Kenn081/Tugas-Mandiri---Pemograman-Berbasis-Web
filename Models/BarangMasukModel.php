<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\BarangMasukModel;
use App\Models\BarangModel;

class BarangMasukModel extends Model
{
    protected $table='barang_masuk';

    protected $primaryKey='id';

    protected $returnType='array';

    protected $allowedFields=[
        'barang_id',
        'tanggal',
        'jumlah',
        'keterangan'
        
    ];

    public function getBarangMasuk()
    {
        return $this->select('barang_masuk.*, barang.nama_barang')
                    ->join('barang','barang.id=barang_masuk.barang_id')
                    ->orderBy('tanggal','DESC')
                    ->findAll();
    }
}