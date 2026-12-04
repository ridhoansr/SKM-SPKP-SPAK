<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Memastikan halaman internal hanya diakses pengguna yang sudah login. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('sudah_login')) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'status' => false,
                    'pesan' => 'Sesi berakhir. Silakan masuk kembali.',
                    'data' => null,
                    'validasi' => null,
                ]);
            }
            return redirect()->to(site_url('masuk'));
        }

        if ($arguments !== null && ! in_array(session()->get('role'), $arguments, true)) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)->setJSON([
                    'status' => false,
                    'pesan' => 'Anda tidak memiliki hak akses.',
                    'data' => null,
                    'validasi' => null,
                ]);
            }
            return redirect()->to(site_url('beranda'))->with('pesan_gagal', 'Anda tidak memiliki hak akses.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada pemrosesan setelah controller.
    }
}
