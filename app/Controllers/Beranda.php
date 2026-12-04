<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class Beranda extends BaseController
{
    public function index(): string
    {
        return view('beranda/index', ['judul' => 'Beranda']);
    }

    /** Memeriksa koneksi tanpa menampilkan kredensial database. */
    public function statusSistem()
    {
        $status = ['survei' => false, 'simapan' => false];

        try {
            db_connect('default')->query('SELECT 1');
            $status['survei'] = true;
        } catch (DatabaseException $e) {
            log_message('error', 'Pemeriksaan database Survei gagal: {pesan}', ['pesan' => $e->getMessage()]);
        }

        // Kegagalan koneksi SIMAPAN tidak mematikan database utama.
        try {
            db_connect('simapan')->query('SELECT 1');
            $status['simapan'] = true;
        } catch (DatabaseException $e) {
            log_message('error', 'Pemeriksaan database SIMAPAN gagal: {pesan}', ['pesan' => $e->getMessage()]);
        }

        return $this->response->setJSON([
            'status' => $status['survei'],
            'pesan' => $status['survei'] ? 'Koneksi database Survei tersedia.' : 'Koneksi database Survei belum tersedia.',
            'data' => $status,
            'validasi' => null,
        ]);
    }
}
