<?php

namespace App\Controllers;

use App\Models\LogAktivitasModel;
use App\Models\PenggunaModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('sudah_login')) {
            return redirect()->to(site_url('beranda'));
        }

        return view('auth/masuk', ['judul' => 'Masuk Aplikasi Survei']);
    }

    public function prosesMasuk()
    {
        $aturan = [
            'username' => 'required|min_length[3]|max_length[60]',
            'password' => 'required|min_length[1]|max_length[255]',
        ];

        if (! $this->validate($aturan)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => false,
                'pesan' => 'Periksa kembali isian Anda.',
                'data' => null,
                'validasi' => $this->validator->getErrors(),
            ]);
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $model = new PenggunaModel();
        $pengguna = $model->cariAktifDenganUsername($username);

        if ($pengguna === null || ! password_verify($password, $pengguna['password_hash'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'pesan' => 'Username atau kata sandi tidak sesuai.',
                'data' => null,
                'validasi' => null,
            ]);
        }

        if (! in_array($pengguna['role'], ['ADMIN', 'USER'], true)) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => false,
                'pesan' => 'Role pengguna tidak dikenali.',
                'data' => null,
                'validasi' => null,
            ]);
        }

        session()->regenerate(true);
        session()->set([
            'sudah_login' => true,
            'pengguna_id' => (int) $pengguna['id'],
            'nama' => $pengguna['nama'],
            'username' => $pengguna['username'],
            'role' => $pengguna['role'],
        ]);

        $model->update($pengguna['id'], ['terakhir_login_pada' => date('Y-m-d H:i:s')]);
        (new LogAktivitasModel())->catat('LOGIN', 'AUTENTIKASI');

        return $this->response->setJSON([
            'status' => true,
            'pesan' => 'Berhasil masuk. Mengalihkan ke beranda.',
            'data' => ['redirect' => site_url('beranda')],
            'validasi' => null,
        ]);
    }

    public function keluar()
    {
        (new LogAktivitasModel())->catat('LOGOUT', 'AUTENTIKASI');
        session()->destroy();

        return $this->response->setJSON([
            'status' => true,
            'pesan' => 'Anda berhasil keluar.',
            'data' => ['redirect' => site_url('masuk')],
            'validasi' => null,
        ]);
    }
}
