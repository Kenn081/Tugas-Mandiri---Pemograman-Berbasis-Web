<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'satuan_id',
        'supplier_id',
        'stok',
        'stok_minimum',
        'harga_beli',
        'harga_jual',
        'foto'
    ];

    public function getBarang()
    {
    return $this->select('
        barang.*,
        kategori.nama_kategori,
        satuan.nama_satuan,
        supplier.nama_supplier
    ')
    ->join('kategori','kategori.id=barang.kategori_id')
    ->join('satuan','satuan.id=barang.satuan_id')
    ->join('supplier','supplier.id=barang.supplier_id')
    ->findAll();
    }
}