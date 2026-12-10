<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use RuntimeException;

/**
 * Pembacaan data permohonan dari SIMAPAN.
 * Mengikuti relasi yang digunakan aplikasi SKM lama (skm_form.php).
 */
class SimapanPemohonModel
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = Database::connect('simapan');
    }

    /**
     * Cari permohonan berdasarkan nomor resi.
     * Kolom dipilih eksplisit agar kolom id dari tabel yang berbeda tidak tertukar.
     */
    public function cariBerdasarkanResi(string $resi): ?array
    {
        $builder = $this->db->table('tmpermohonan AS p')
            ->select([
                'p.id AS permohonan_id',
                'p.pendaftaran_id AS no_resi',
                'p.id_pemohon_portal',
                'p.approve',
                'p.trsektor_id',
                'pem.id AS pemohon_id',
                'pem.n_pemohon AS nama_pemohon',
                'pem.telp_pemohon AS telepon_pemohon',
                'izin.kd_izin AS kode_izin',
                'izin.n_perizinan AS nama_perizinan',
            ])
            ->join('tmpemohon_tmpermohonan AS rel_pemohon', 'rel_pemohon.tmpermohonan_id = p.id', 'left')
            ->join('tmpemohon AS pem', 'pem.id = rel_pemohon.tmpemohon_id', 'left')
            ->join('tmpermohonan_trperizinan AS rel_izin', 'rel_izin.tmpermohonan_id = p.id', 'left')
            ->join('trperizinan AS izin', 'izin.id = rel_izin.trperizinan_id', 'left')
            ->where('p.pendaftaran_id', $resi)
            ->limit(2);

        $rows = $builder->get()->getResultArray();

        if (count($rows) > 1) {
            throw new RuntimeException('Nomor resi memiliki lebih dari satu relasi permohonan/perizinan. Perlu pemeriksaan data SIMAPAN.');
        }

        return $rows[0] ?? null;
    }
}
