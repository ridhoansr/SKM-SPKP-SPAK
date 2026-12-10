<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

/** Akses data publik responden, master, disclaimer, dan instrumen aktif. */
class RespondenSurveiModel
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function opsiMaster(string $jenis): array
    {
        $tabel = [
            'gender' => 'master_gender',
            'pendidikan' => 'master_pendidikan',
            'pekerjaan' => 'master_pekerjaan',
        ][$jenis] ?? null;

        if ($tabel === null || !$this->db->tableExists($tabel)) {
            return [];
        }

        $builder = $this->db->table($tabel)
            ->select('id, nama')
            ->where('aktif', 1);

        if (in_array($jenis, ['pendidikan', 'pekerjaan'], true)) {
            $builder->orderBy('urutan', 'ASC');
        }
        return $builder->orderBy('nama', 'ASC')->get()->getResultArray();
    }

    /** Satu versi AKTIF per jenis survei yang status jenisnya juga aktif. */
    public function surveiTersedia(): array
    {
        return $this->db->table('jenis_survei j')
            ->select('j.id AS jenis_survei_id, j.kode, j.nama, v.id AS versi_instrumen_id, v.nomor_versi')
            ->join('versi_instrumen v', 'v.jenis_survei_id = j.id AND v.status = \'AKTIF\'')
            ->where('j.aktif', 1)
            ->orderBy('j.id', 'ASC')
            ->orderBy('v.nomor_versi', 'DESC')
            ->get()->getResultArray();
    }

    public function disclaimerAktif(): ?array
    {
        return $this->db->table('versi_disclaimer')
            ->select('id, nomor_versi, isi')
            ->where('aktif', 1)
            ->orderBy('nomor_versi', 'DESC')
            ->get()->getRowArray();
    }

    public function koneksi(): BaseConnection
    {
        return $this->db;
    }
}
