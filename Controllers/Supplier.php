<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class Supplier extends BaseController
{
    protected $supplier;

    public function __construct()
    {
        $this->supplier = new SupplierModel();
    }

    public function index()
    {
        $data['supplier'] = $this->supplier->findAll();

        return view('supplier/index', $data);
    }

    public function create()
    {
        return view('supplier/create');
    }

    public function store()
    {
        $this->supplier->save([

            'nama_supplier'=>$this->request->getPost('nama_supplier'),

            'alamat'    => $this->request->getPost('alamat'),

            'telepon'   => $this->request->getPost('telepon'),

            'email'     => $this->request->getPost('email'),

        ]);

        return redirect()->to(site_url('supplier'));
    }

    public function edit($id)
    {
        $data['supplier'] = $this->supplier->find($id);

        return view('supplier/edit', $data);
    }

    public function update($id)
    {
        $this->supplier->update($id, [

            'nama_supplier'=>$this->request->getPost('nama_supplier'),

            'alamat'    => $this->request->getPost('alamat'),

            'telepon'   => $this->request->getPost('telepon'),

            'email'     => $this->request->getPost('email'),

        ]);

        return redirect()->to(site_url('supplier'));
    }

    public function delete($id)
    {
        $this->supplier->delete($id);

        return redirect()->to(site_url('supplier'));
    }
}