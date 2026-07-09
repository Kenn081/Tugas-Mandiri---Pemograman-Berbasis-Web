<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\BarangMasukModel;
use App\Models\BarangKeluarModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    protected $barang;
    protected $masuk;
    protected $keluar;

    public function __construct()
    {
        $this->barang = new BarangModel();
        $this->masuk = new BarangMasukModel();
        $this->keluar = new BarangKeluarModel();
    }

    public function index()
    {
        return view('laporan/index');
    }

    public function stok()
    {
        $data['barang'] = $this->barang->getBarang();

        return view('laporan/stok', $data);
    }

   public function barangMasuk()
    {
    $builder = (new \App\Models\BarangMasukModel())
                ->select('barang_masuk.*, barang.nama_barang')
                ->join('barang','barang.id=barang_masuk.barang_id');

    $tgl1 = $this->request->getPost('tanggal_awal');
    $tgl2 = $this->request->getPost('tanggal_akhir');

    if($tgl1 && $tgl2){
        $builder->where('tanggal >=',$tgl1)
                ->where('tanggal <=',$tgl2);
    }

    $data['masuk']=$builder
                    ->orderBy('tanggal','DESC')
                    ->findAll();

    return view('laporan/barang_masuk',$data);
    }

    public function barangKeluar()
    {
    $builder = (new \App\Models\BarangKeluarModel())
                ->select('barang_keluar.*, barang.nama_barang')
                ->join('barang','barang.id=barang_keluar.barang_id');

    $tgl1 = $this->request->getPost('tanggal_awal');
    $tgl2 = $this->request->getPost('tanggal_akhir');

    if($tgl1 && $tgl2){
        $builder->where('tanggal >=',$tgl1)
                ->where('tanggal <=',$tgl2);
    }

    $data['keluar']=$builder
                    ->orderBy('tanggal','DESC')
                    ->findAll();

    return view('laporan/barang_keluar',$data);
    }

    public function stokPdf()
    {
    $data['barang']=$this->barang->getBarang();

    $html=view('laporan/pdf_stok',$data);

    $dompdf=new Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4','landscape');

    $dompdf->render();

    $dompdf->stream(
        'laporan_stok.pdf',
        ['Attachment'=>false]
    );
    }

    public function stokExcel()
    {
    $spreadsheet=new Spreadsheet();

    $sheet=$spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1','Kode');

    $sheet->setCellValue('B1','Nama Barang');

    $sheet->setCellValue('C1','Stok');

    $barang=$this->barang->getBarang();

    $baris=2;

    foreach($barang as $b){

        $sheet->setCellValue('A'.$baris,$b['kode_barang']);

        $sheet->setCellValue('B'.$baris,$b['nama_barang']);

        $sheet->setCellValue('C'.$baris,$b['stok']);

        $baris++;

    }

    $writer=new Xlsx($spreadsheet);

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    header('Content-Disposition: attachment;filename="laporan_stok.xlsx"');

    $writer->save('php://output');

    exit;
    }
}