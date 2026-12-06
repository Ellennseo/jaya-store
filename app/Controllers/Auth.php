<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        if ($this->request->is('post')) {
            $rules = [
                'nama'       => 'required|min_length[3]|max_length[100]',
                'email'      => 'required|valid_email|is_unique[users.email]',
                'password'   => 'required|min_length[8]',
                'konfirmasi' => 'required|matches[password]',
            ];
            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            model(UserModel::class)->insert([
                'nama'     => $this->request->getPost('nama'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'     => 'pelanggan', // registrasi publik selalu pelanggan
            ]);
            return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login.');
        }
        return view('auth/register');
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->is('post')) {
            $user = model(UserModel::class)
                ->where('email', $this->request->getPost('email'))
                ->first();

            if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
                return redirect()->back()->withInput()->with('errors', ['Email atau password salah.']);
            }

            session()->regenerate();
            session()->set([
                'user_id'   => $user['id'],
                'nama'      => $user['nama'],
                'role'      => $user['role'],
                'logged_in' => true,
            ]);
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}