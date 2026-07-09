<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function auth()
    {
        $model = new UserModel();

        $user = $model->where('username', $this->request->getPost('username'))->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Username salah');
        }

        if (password_verify($this->request->getPost('password'), $user['password'])) {

            session()->set([
                'id'    => $user['id'],
                'nama'  => $user['nama'],
                'role'  => $user['role'],
                'login' => true,
            ]);

            return redirect()->to(site_url('dashboard'));
        }

        return redirect()->back()->with('error', 'Password salah');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('/'));
    }
}