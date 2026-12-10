<?php

namespace Config;

use CodeIgniter\Database\Config;

/** Konfigurasi koneksi database aplikasi Survei dan SIMAPAN. */
class Database extends Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';

    /** Database utama aplikasi SKM, SPKP, dan SPAK. */
    public array $default = [
        'DSN' => '',
        'hostname' => 'localhost',
        'username' => '',
        'password' => '',
        'database' => 'db_survei-dpmptsp',
        'DBDriver' => 'MySQLi',
        'DBPrefix' => '',
        'pConnect' => false,
        'DBDebug' => ENVIRONMENT !== 'production',
        'charset' => 'utf8mb4',
        'DBCollat' => 'utf8mb4_unicode_ci',
        'swapPre' => '',
        'encrypt' => false,
        'compress' => false,
        'strictOn' => true,
        'failover' => [],
        'port' => 3306,
        'numberNative' => false,
        'foundRows' => false,
        'dateFormat' => [
            'date' => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time' => 'H:i:s',
        ],
    ];

    /** Koneksi terpisah untuk integrasi SIMAPAN. */
    public array $simapan = [
        'DSN' => '',
        'hostname' => 'localhost',
        'username' => '',
        'password' => '',
        'database' => 'simapan_backoffice',
        'DBDriver' => 'MySQLi',
        'DBPrefix' => '',
        'pConnect' => false,
        'DBDebug' => ENVIRONMENT !== 'production',
        'charset' => 'utf8mb4',
        'DBCollat' => 'utf8mb4_unicode_ci',
        'swapPre' => '',
        'encrypt' => false,
        'compress' => false,
        'strictOn' => true,
        'failover' => [],
        'port' => 3306,
        'numberNative' => false,
        'foundRows' => false,
        'dateFormat' => [
            'date' => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time' => 'H:i:s',
        ],
    ];

    /** Koneksi SIMAPAN Portal untuk data pemohon. */
    public array $portal = [
        'DSN' => '',
        'hostname' => 'localhost',
        'username' => '',
        'password' => '',
        'database' => 'simapan_portal',
        'DBDriver' => 'MySQLi',
        'DBPrefix' => '',
        'pConnect' => false,
        'DBDebug' => ENVIRONMENT !== 'production',
        'charset' => 'utf8mb4',
        'DBCollat' => 'utf8mb4_unicode_ci',
        'swapPre' => '',
        'encrypt' => false,
        'compress' => false,
        'strictOn' => true,
        'failover' => [],
        'port' => 3306,
        'numberNative' => false,
        'foundRows' => false,
        'dateFormat' => [
            'date' => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time' => 'H:i:s',
        ],
    ];

    /** Koneksi khusus pengujian; tidak diarahkan ke database produksi. */
    public array $tests = [
        'DSN' => '',
        'hostname' => '127.0.0.1',
        'username' => '',
        'password' => '',
        'database' => ':memory:',
        'DBDriver' => 'SQLite3',
        'DBPrefix' => 'db_',
        'pConnect' => false,
        'DBDebug' => true,
        'charset' => 'utf8',
        'DBCollat' => '',
        'swapPre' => '',
        'encrypt' => false,
        'compress' => false,
        'strictOn' => true,
        'failover' => [],
        'port' => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
        'synchronous' => null,
        'dateFormat' => [
            'date' => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time' => 'H:i:s',
        ],
    ];

    public function __construct()
    {
        parent::__construct();

        // Ambil kredensial dari .env; jangan menaruh rahasia di source code.
        foreach (['hostname', 'username', 'password', 'database', 'DBDriver', 'port'] as $kunci) {
            $nilai = env('database.default.' . $kunci);
            if ($nilai !== null) {
                $this->default[$kunci] = $kunci === 'port' ? (int) $nilai : $nilai;
            }
        }

        foreach (['hostname', 'username', 'password', 'database', 'DBDriver', 'port'] as $kunci) {
            $nilai = env('database.simapan.' . $kunci);
            if ($nilai !== null) {
                $this->simapan[$kunci] = $kunci === 'port' ? (int) $nilai : $nilai;
            }
        }

        foreach (['hostname', 'username', 'password', 'database', 'DBDriver', 'port'] as $kunci) {
            $nilai = env('database.portal.' . $kunci);
            if ($nilai !== null) {
                $this->portal[$kunci] = $kunci === 'port' ? (int) $nilai : $nilai;
            }
        }

        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}
