<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            session()->set('redirect_url', current_url());
            return redirect()->to('/login')->with('errors', ['Silakan login atau daftar dulu untuk memesan.']);
        }
        if ($arguments && ! in_array(session()->get('role'), $arguments, true)) {
            return redirect()->to('/')->with('errors', ['Akses ditolak.']);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}