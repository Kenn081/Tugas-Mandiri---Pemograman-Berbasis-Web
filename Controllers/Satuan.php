<?php

namespace App\Controllers;

use App\Models\SatuanModel;

class Satuan extends BaseController
{
    protected $satuan;

    public function __construct()
    {
        $this->satuan = new SatuanModel();
    }

    public function index()
    {
        $data['satuan'] = $this->satuan->findAll();
        return view('satuan/index', $data);
    }

    public function create()
    {
        return view('satuan/create');
    }


    public function store()
    {
        $this->satuan->save([
            'nama_satuan'=>$this->request->getPost('nama_satuan')
        ]);

        return redirect()->to(site_url('satuan'));
    }

    public function edit($id)
    {
        $data['satuan'] = $this->satuan->find($id);
        return view('satuan/edit', $data);
    }

    public function update($id)
    {
        $this->satuan->update($id, [
            'nama_satuan'=>$this->request->getPost('nama_satuan')
        ]);

        return redirect()->to(site_url('satuan'));
    }

    public function delete($id)
    {
        $this->satuan->delete($id);

        return redirect()->to(site_url('satuan'));
    }
}