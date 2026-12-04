<?php

namespace App\Models;

use CodeIgniter\Model;

class LogAktivitasModel extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'pengguna_id', 'role_snapshot', 'aktivitas', 'modul',
        'data_sebelum', 'data_sesudah', 'ip_address', 'user_agent',
    ];
    protected $useTimestamps = false;

    public function catat(string $aktivitas, string $modul, ?array $sebelum = null, ?array $sesudah = null): bool
    {
        return (bool) $this->insert([
            'pengguna_id' => session()->get('pengguna_id'),
            'role_snapshot' => session()->get('role'),
            'aktivitas' => $aktivitas,
            'modul' => $modul,
            'data_sebelum' => $sebelum === null ? null : json_encode($sebelum, JSON_UNESCAPED_UNICODE),
            'data_sesudah' => $sesudah === null ? null : json_encode($sesudah, JSON_UNESCAPED_UNICODE),
            'ip_address' => service('request')->getIPAddress(),
            'user_agent' => substr((string) service('request')->getUserAgent(), 0, 500),
        ]);
    }
}
