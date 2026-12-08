<?php
namespace App\Filters;

use App\Libraries\IngatSaya;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class IngatFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('logged_in')) {
            return;
        }
        $cookie = $request->getCookie(IngatSaya::COOKIE);
        if ($cookie) {
            (new IngatSaya())->masuk($cookie);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}