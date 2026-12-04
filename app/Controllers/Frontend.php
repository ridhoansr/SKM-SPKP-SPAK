<?php

namespace App\Controllers;

/** Halaman publik untuk menampilkan ringkasan hasil survei. */
class Frontend extends BaseController
{
    public function index(): string
    {
        return view('frontend/dashboard', [
            'judul' => 'Hasil Survei DPMPTSP',
        ]);
    }
}
