<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'nama', 'username', 'password_hash', 'role', 'aktif', 'terakhir_login_pada',
    ];
    protected $useTimestamps = false;

    public function cariAktifDenganUsername(string $username): ?array
    {
        return $this->where('username', $username)
            ->where('aktif', 1)
            ->first();
    }
}
