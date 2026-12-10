<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use RuntimeException;

/**
 * Pembacaan data permohonan dan identitas pemohon dari SIMAPAN.
 * Relasi permohonan mengikuti aplikasi SKM lama.
 */
class SimapanPemohonModel
{
    private BaseConnection $db;
    private BaseConnection $dbPortal;

    public function __construct()
    {
        $this->db = Database::connect('simapan');
        $this->dbPortal = Database::connect('portal');
    }

    /**
     * Cari permohonan berdasarkan nomor resi.
     * Kolom dipilih eksplisit agar kolom id dari tabel berbeda tidak tertukar.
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

    /**
     * Ambil nama dan telepon dari SIMAPAN Portal sesuai get_info.php
     * pada aplikasi SKM lama: tmpemohon_portal.referensi = nomor resi.
     */
    public function cariIdentitasPortal(string $resi): ?array
    {
        $rows = $this->dbPortal->table('tmpemohon_portal')
            ->select('id AS pemohon_portal_id, namaPemohon AS nama_pemohon, telpPemohon AS telepon_pemohon')
            ->where('referensi', $resi)
            ->limit(2)
            ->get()
            ->getResultArray();

        if (count($rows) > 1) {
            throw new RuntimeException('Nomor resi memiliki lebih dari satu data pemohon pada SIMAPAN Portal.');
        }

        return $rows[0] ?? null;
    }
}
