<?php

namespace App\Controllers;

use App\Models\LogAktivitasModel;
use App\Models\PenggunaModel;
use CodeIgniter\Database\BaseConnection;
use Throwable;

/** Pengelolaan akun ADMIN dan USER. */
class Pengguna extends BaseController
{
    private PenggunaModel $penggunaModel;
    private BaseConnection $db;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
        $this->db = db_connect();
    }

    public function index()
    {
        return view('pengguna/index', ['judul' => 'Pengelolaan Pengguna']);
    }

    public function daftar()
    {
        $halaman = max(1, (int) $this->request->getGet('halaman'));
        $perHalaman = 10;
        $kataKunci = trim((string) $this->request->getGet('q'));
        $role = strtoupper(trim((string) $this->request->getGet('role')));
        $status = (string) $this->request->getGet('status');

        $pencarian = new PenggunaModel();
        if ($kataKunci !== '') {
            $pencarian->groupStart()->like('nama', $kataKunci)->orLike('username', $kataKunci)->groupEnd();
        }
        if (in_array($role, ['ADMIN', 'USER'], true)) {
            $pencarian->where('role', $role);
        }
        if ($status === '1' || $status === '0') {
            $pencarian->where('aktif', (int) $status);
        }

        $total = (clone $pencarian)->countAllResults();
        $data = $pencarian->orderBy('nama', 'ASC')->findAll($perHalaman, ($halaman - 1) * $perHalaman);

        $statistik = [
            'total' => (new PenggunaModel())->countAll(),
            'aktif' => (new PenggunaModel())->where('aktif', 1)->countAllResults(),
            'admin' => (new PenggunaModel())->where('role', 'ADMIN')->where('aktif', 1)->countAllResults(),
        ];

        return $this->jsonBerhasil('Daftar pengguna berhasil dimuat.', [
            'pengguna' => array_map(static function (array $baris): array {
                unset($baris['password_hash']);
                return $baris;
            }, $data),
            'statistik' => $statistik,
            'halaman' => $halaman,
            'per_halaman' => $perHalaman,
            'total' => $total,
            'jumlah_halaman' => max(1, (int) ceil($total / $perHalaman)),
        ]);
    }

    public function simpan()
    {
        $id = (int) $this->request->getPost('id');
        $nama = trim((string) $this->request->getPost('nama'));
        $username = trim((string) $this->request->getPost('username'));
        $role = strtoupper(trim((string) $this->request->getPost('role')));
        $password = (string) $this->request->getPost('password');
        $konfirmasi = (string) $this->request->getPost('konfirmasi_password');

        $aturan = [
            'nama' => 'required|min_length[3]|max_length[120]',
            'username' => 'required|min_length[3]|max_length[60]|alpha_numeric_punct',
            'role' => 'required|in_list[ADMIN,USER]',
        ];
        if ($id === 0) {
            $aturan['password'] = 'required|min_length[8]|max_length[255]';
            $aturan['konfirmasi_password'] = 'required|matches[password]';
        } elseif ($password !== '' || $konfirmasi !== '') {
            $aturan['password'] = 'required|min_length[8]|max_length[255]';
            $aturan['konfirmasi_password'] = 'required|matches[password]';
        }

        if (! $this->validateData($this->request->getPost(), $aturan)) {
            return $this->jsonGagal('Periksa kembali data pengguna.', 422, $this->validator->getErrors());
        }

        $ada = $id > 0 ? $this->penggunaModel->find($id) : null;
        if ($id > 0 && $ada === null) {
            return $this->jsonGagal('Data pengguna tidak ditemukan.', 404);
        }

        $duplikat = (new PenggunaModel())->where('username', $username)->where('id !=', $id)->first();
        if ($duplikat !== null) {
            return $this->jsonGagal('Username sudah digunakan pengguna lain.', 422, ['username' => 'Username sudah digunakan.']);
        }

        if ($id === (int) session()->get('pengguna_id') && $ada !== null && $ada['role'] !== $role) {
            return $this->jsonGagal('Role akun yang sedang digunakan tidak dapat diubah dari halaman ini.', 422);
        }

        $sebelum = $ada === null ? null : $this->ringkasPengguna($ada);
        $perubahan = ['nama' => $nama, 'username' => $username, 'role' => $role];
        if ($password !== '') {
            $perubahan['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($ada !== null && $ada['role'] === 'ADMIN' && $role !== 'ADMIN' && (int) $ada['aktif'] === 1 && $this->jumlahAdminAktif() <= 1) {
            return $this->jsonGagal('Role ADMIN tidak dapat diubah karena harus tersedia minimal satu ADMIN aktif.', 422);
        }

        $this->db->transBegin();
        try {
            if ($id === 0) {
                $perubahan['aktif'] = 1;
                $idBaru = $this->penggunaModel->insert($perubahan, true);
                if ($idBaru === false) {
                    throw new \RuntimeException('Data pengguna gagal disimpan.');
                }
                $sesudah = $this->ringkasPengguna($this->penggunaModel->find($idBaru));
                (new LogAktivitasModel())->catat('TAMBAH', 'PENGGUNA', null, $sesudah);
            } else {
                if (! $this->penggunaModel->update($id, $perubahan)) {
                    throw new \RuntimeException('Perubahan pengguna gagal disimpan.');
                }
                $sesudah = $this->ringkasPengguna($this->penggunaModel->find($id));
                (new LogAktivitasModel())->catat('UBAH', 'PENGGUNA', $sebelum, $sesudah);
            }

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $this->db->transCommit();
            return $this->jsonBerhasil($id === 0 ? 'Pengguna berhasil ditambahkan.' : 'Data pengguna berhasil diperbarui.');
        } catch (Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Gagal menyimpan pengguna: ' . $e->getMessage());
            return $this->jsonGagal('Terjadi kesalahan saat menyimpan pengguna.', 500);
        }
    }

    public function ubahStatus(int $id)
    {
        $pengguna = $this->penggunaModel->find($id);
        if ($pengguna === null) {
            return $this->jsonGagal('Data pengguna tidak ditemukan.', 404);
        }
        if ($id === (int) session()->get('pengguna_id')) {
            return $this->jsonGagal('Anda tidak dapat menonaktifkan atau mengaktifkan akun yang sedang digunakan.', 422);
        }

        $aktifBaru = (int) $pengguna['aktif'] === 1 ? 0 : 1;
        if ($aktifBaru === 0 && $pengguna['role'] === 'ADMIN' && $this->jumlahAdminAktif() <= 1) {
            return $this->jsonGagal('ADMIN aktif terakhir tidak dapat dinonaktifkan.', 422);
        }

        $sebelum = $this->ringkasPengguna($pengguna);
        $this->db->transBegin();
        try {
            $this->penggunaModel->update($id, ['aktif' => $aktifBaru]);
            $sesudah = $this->ringkasPengguna($this->penggunaModel->find($id));
            (new LogAktivitasModel())->catat($aktifBaru === 1 ? 'AKTIFKAN' : 'NONAKTIFKAN', 'PENGGUNA', $sebelum, $sesudah);
            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $this->db->transCommit();
            return $this->jsonBerhasil($aktifBaru === 1 ? 'Pengguna berhasil diaktifkan.' : 'Pengguna berhasil dinonaktifkan.');
        } catch (Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Gagal mengubah status pengguna: ' . $e->getMessage());
            return $this->jsonGagal('Status pengguna gagal diperbarui.', 500);
        }
    }

    public function hapus(int $id)
    {
        $pengguna = $this->penggunaModel->find($id);
        if ($pengguna === null) {
            return $this->jsonGagal('Data pengguna tidak ditemukan.', 404);
        }
        if ($id === (int) session()->get('pengguna_id')) {
            return $this->jsonGagal('Anda tidak dapat menghapus akun yang sedang digunakan.', 422);
        }
        if ($pengguna['role'] === 'ADMIN' && (int) $pengguna['aktif'] === 1 && $this->jumlahAdminAktif() <= 1) {
            return $this->jsonGagal('ADMIN aktif terakhir tidak dapat dihapus.', 422);
        }

        $referensi = $this->daftarReferensiPengguna($id);
        if ($referensi !== []) {
            return $this->jsonGagal(
                'Pengguna memiliki riwayat atau masih direferensikan. Gunakan fitur nonaktifkan agar histori tetap terjaga.',
                422,
                ['referensi' => $referensi]
            );
        }

        $sebelum = $this->ringkasPengguna($pengguna);
        $this->db->transBegin();
        try {
            if (! $this->penggunaModel->delete($id)) {
                throw new \RuntimeException('Pengguna gagal dihapus.');
            }
            (new LogAktivitasModel())->catat('HAPUS', 'PENGGUNA', $sebelum, null);
            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $this->db->transCommit();
            return $this->jsonBerhasil('Pengguna berhasil dihapus.');
        } catch (Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Gagal menghapus pengguna: ' . $e->getMessage());
            return $this->jsonGagal('Pengguna tidak dapat dihapus. Periksa relasi data terlebih dahulu.', 500);
        }
    }

    /** Temukan semua foreign key yang mengarah ke pengguna.id. */
    private function daftarReferensiPengguna(int $id): array
    {
        $hasil = [];
        $metadata = $this->db->query(
            "SELECT TABLE_NAME AS tabel, COLUMN_NAME AS kolom
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND REFERENCED_TABLE_NAME = 'pengguna'
               AND REFERENCED_COLUMN_NAME = 'id'"
        )->getResultArray();

        foreach ($metadata as $relasi) {
            if ($relasi['tabel'] === 'pengguna') {
                continue;
            }
            $jumlah = $this->db->table($relasi['tabel'])->where($relasi['kolom'], $id)->countAllResults();
            if ($jumlah > 0) {
                $hasil[] = ['tabel' => $relasi['tabel'], 'jumlah' => $jumlah];
            }
        }

        // Log aktivitas tetap dianggap histori, termasuk bila FK log memakai SET NULL.
        if ($this->db->tableExists('log_aktivitas')) {
            $jumlahLog = $this->db->table('log_aktivitas')->where('pengguna_id', $id)->countAllResults();
            if ($jumlahLog > 0) {
                $hasil[] = ['tabel' => 'log_aktivitas', 'jumlah' => $jumlahLog];
            }
        }
        return $hasil;
    }

    private function jumlahAdminAktif(): int
    {
        return (new PenggunaModel())->where('role', 'ADMIN')->where('aktif', 1)->countAllResults();
    }

    private function ringkasPengguna(?array $pengguna): array
    {
        return [
            'id' => (int) ($pengguna['id'] ?? 0),
            'nama' => (string) ($pengguna['nama'] ?? ''),
            'username' => (string) ($pengguna['username'] ?? ''),
            'role' => (string) ($pengguna['role'] ?? ''),
            'aktif' => (int) ($pengguna['aktif'] ?? 0),
        ];
    }

    private function jsonBerhasil(string $pesan, array $data = [])
    {
        $data['csrf'] = csrf_hash();
        return $this->response->setJSON(['status' => true, 'pesan' => $pesan, 'data' => $data, 'validasi' => null]);
    }

    private function jsonGagal(string $pesan, int $kode = 400, ?array $validasi = null)
    {
        return $this->response->setStatusCode($kode)->setJSON([
            'status' => false, 'pesan' => $pesan, 'data' => ['csrf' => csrf_hash()], 'validasi' => $validasi,
        ]);
    }
}
