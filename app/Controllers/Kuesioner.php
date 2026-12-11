<?php
namespace App\Controllers;

use App\Models\KuesionerModel;
use App\Models\LogAktivitasModel;
use Throwable;

/** Pengelolaan Kuesioner SKM, SPKP, dan SPAK. */
class Kuesioner extends BaseController
{
    private KuesionerModel $m;
    private array $jenis = [
        'SKM' => ['nama' => 'Survei Kepuasan Masyarakat', 'opsi' => 4],
        'SPKP' => ['nama' => 'Survei Persepsi Kualitas Pelayanan', 'opsi' => 6],
        'SPAK' => ['nama' => 'Survei Persepsi Anti Korupsi', 'opsi' => 6],
    ];

    public function __construct() { $this->m = new KuesionerModel(); }
    public function index() { return view('kuesioner/index', ['judul' => 'Kuesioner']); }

    public function data(string $kode)
    {
        $kode = strtoupper($kode);
        if (!isset($this->jenis[$kode])) return $this->gagal('Jenis survei tidak dikenal.', 404);
        $jenis = $this->m->jenisByKode($kode);
        if (!$jenis) return $this->gagal('Master jenis survei belum tersedia.', 409);

        if (!$this->skemaKomponenSiap()) return $this->gagal('Struktur master komponen belum lengkap. Jalankan migration komponen penilaian terlebih dahulu.', 409);

        $versi = $this->m->daftarVersi((int) $jenis['jenis_survei_id']);
        $vid = (int) $this->request->getGet('versi_id');
        if (!$vid && $versi) $vid = (int) $versi[0]['versi_instrumen_id'];
        $detail = $vid ? $this->m->versiById($vid, (int) $jenis['jenis_survei_id']) : null;
        if ($vid && !$detail) return $this->gagal('Versi Kuesioner tidak ditemukan.', 404);

        return $this->ok('Data dimuat.', [
            'jenis' => $jenis, 'konfigurasi' => $this->jenis[$kode],
            'versi' => $versi, 'versi_aktif' => $detail,
            'pertanyaan' => $detail ? $this->m->daftarPertanyaan($vid) : [],
            'komponen' => $this->m->daftarKomponen((int) $jenis['jenis_survei_id']),
            'dapat_diedit' => $detail ? ($detail['status'] === 'DRAF' || ($detail['status'] === 'NONAKTIF' && !$this->m->versiSudahMemilikiJawaban($vid))) : false,
            'dapat_dihapus' => $detail ? (in_array($detail['status'], ['DRAF', 'NONAKTIF'], true) && !$this->m->versiSudahDipakai($vid) && !$this->m->versiSudahMemilikiJawaban($vid)) : false,
        ]);
    }

    public function buatVersi(string $kode)
    {
        $kode = strtoupper($kode);
        if (!isset($this->jenis[$kode])) return $this->gagal('Jenis survei tidak dikenal.', 404);
        $jenis = $this->m->jenisByKode($kode);
        if (!$jenis) return $this->gagal('Jenis survei belum tersedia.', 409);

        $judul = trim((string) $this->request->getPost('judul'));
        if ($judul === '') $judul = 'Kuesioner ' . $kode;
        if (mb_strlen($judul) > 150) return $this->gagal('Judul maksimal 150 karakter.', 422);

        $jenisId = (int) $jenis['jenis_survei_id'];
        $last = $this->m->versiTerakhir($jenisId);
        $nomor = $this->m->nomorVersiBerikutnya($jenisId);
        $db = $this->m->koneksi();
        $db->transBegin();

        try {
            $id = $this->m->buatVersi([
                'jenis_survei_id' => $jenisId,
                'nomor_versi' => $nomor,
                'status' => 'DRAF',
                'berlaku_mulai' => null,
                'catatan_perubahan' => $judul,
                'dibuat_oleh' => session()->get('pengguna_id'),
            ]);

            if ($last) $this->m->salinPertanyaan((int) $last['versi_instrumen_id'], $id);
            (new LogAktivitasModel())->catat('BUAT_VERSI', 'KUESIONER_' . $kode, null, [
                'versi_instrumen_id' => $id, 'nomor_versi' => $nomor, 'judul' => $judul,
            ]);

            if (!$db->transStatus()) throw new \RuntimeException('Transaksi database gagal.');
            $db->transCommit();
            return $this->ok('Draft versi ' . $nomor . ' berhasil dibuat.', ['versi_instrumen_id' => $id]);
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Buat versi Kuesioner: ' . $e->getMessage());
            return $this->gagal('Gagal membuat draft. Periksa log aplikasi untuk detail teknis.', 500);
        }
    }

    public function simpanPertanyaan(int $versiId)
    {
        $v = $this->m->versiById($versiId);
        if (!$v) return $this->gagal('Versi tidak ditemukan.', 404);
        if (!$this->versiDapatDiedit($v, $versiId)) return $this->gagal('Data tidak dapat diedit karena data survei sudah terisi. Buat versi baru untuk melakukan revisi.', 422);

        $j = $this->m->jenisById((int) $v['jenis_survei_id']);
        $kode = strtoupper((string) ($j['kode'] ?? ''));
        if (!isset($this->jenis[$kode])) return $this->gagal('Jenis survei tidak valid.', 422);

        $id = (int) $this->request->getPost('pertanyaan_id');
        $teks = trim((string) $this->request->getPost('teks_pertanyaan'));
        $kodeP = trim((string) $this->request->getPost('kode_pertanyaan'));
        $tipe = (string) $this->request->getPost('tipe_jawaban');
        $komponenId = (int) $this->request->getPost('komponen_penilaian_id');
        $wajib = (int) $this->request->getPost('wajib') ? 1 : 0;
        $aktif = (int) $this->request->getPost('aktif') ? 1 : 0;
        $opsi = $this->request->getPost('pilihan');
        if (!is_array($opsi)) $opsi = [];

        $err = [];
        if ($teks === '' || mb_strlen($teks) > 5000) $err['teks_pertanyaan'] = 'Pertanyaan wajib diisi (maksimal 5.000 karakter).';
        if (!in_array($tipe, ['pilihan', 'teks'], true)) $err['tipe_jawaban'] = 'Jenis jawaban tidak valid.';
        $komponen = $komponenId ? $this->m->komponenById($komponenId) : null;
        if (!$komponen || (int) $komponen['jenis_survei_id'] !== (int) $v['jenis_survei_id'] || (int) $komponen['aktif'] !== 1) $err['komponen_penilaian_id'] = 'Pilih komponen aktif yang sesuai dengan jenis survei.';
        if ($tipe === 'pilihan') {
            $opsi = array_values(array_filter(array_map(static fn($x) => trim((string) $x), $opsi), static fn($x) => $x !== ''));
            if (count($opsi) < 2) $err['pilihan'] = 'Minimal harus ada 2 pilihan jawaban.';
            if (count($opsi) > 20) $err['pilihan'] = 'Maksimal 20 pilihan jawaban.';
            if (count(array_unique(array_map('mb_strtolower', $opsi))) !== count($opsi)) $err['pilihan'] = 'Pilihan jawaban tidak boleh duplikat.';
        } else {
            $opsi = [];
        }
        if ($err) return $this->gagal('Periksa isian pertanyaan.', 422, $err);

        $lama = $id ? $this->m->pertanyaanById($id, $versiId) : null;
        if ($id && !$lama) return $this->gagal('Pertanyaan tidak ditemukan.', 404);
        if ($id && $this->m->pertanyaanSudahDipakai($id)) return $this->gagal('Pertanyaan sudah memiliki jawaban dan tidak dapat diubah.', 422);

        $urutan = $lama ? (int) $lama['urutan'] : $this->m->urutanBerikutnya($versiId);
        $data = [
            'versi_instrumen_id' => $versiId,
            'kode_pertanyaan' => $kodeP !== '' ? $kodeP : 'Q' . str_pad((string) $urutan, 2, '0', STR_PAD_LEFT),
            'teks_pertanyaan' => $teks, 'tipe_jawaban' => $tipe,
            'komponen_penilaian_id' => $komponenId, 'nama_komponen_snapshot' => $komponen['nama_komponen'],
            'urutan' => $urutan, 'wajib_diisi' => $wajib, 'aktif' => $aktif,
        ];

        $db = $this->m->koneksi();
        $db->transBegin();
        try {
            if ($id) $this->m->ubahPertanyaan($id, $data);
            else $id = $this->m->buatPertanyaan($data);

            $this->m->hapusPilihanPertanyaan($id);
            foreach ($opsi as $i => $label) {
                $this->m->buatPilihan(['pertanyaan_id' => $id, 'teks_pilihan' => $label, 'bobot' => $i + 1, 'urutan' => $i + 1, 'aktif' => 1]);
            }
            $baru = $this->m->pertanyaanById($id, $versiId);
            (new LogAktivitasModel())->catat($lama ? 'UBAH_PERTANYAAN' : 'TAMBAH_PERTANYAAN', 'KUESIONER_' . $kode, $lama, $baru);
            if (!$db->transStatus()) throw new \RuntimeException('Transaksi database gagal.');
            $db->transCommit();
            return $this->ok('Pertanyaan berhasil disimpan.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Simpan pertanyaan: ' . $e->getMessage());
            return $this->gagal('Pertanyaan gagal disimpan. Periksa log aplikasi.', 500);
        }
    }

    public function hapusPertanyaan(int $id)
    {
        $p = $this->m->pertanyaanById($id);
        if (!$p) return $this->gagal('Pertanyaan tidak ditemukan.', 404);
        $v = $this->m->versiById((int) $p['versi_instrumen_id']);
        if (!$v || !$this->versiDapatDiedit($v, (int) $v['versi_instrumen_id'])) return $this->gagal('Data tidak dapat diedit karena data survei sudah terisi. Buat versi baru untuk melakukan revisi.', 422);
        if ($this->m->pertanyaanSudahDipakai($id)) return $this->gagal('Pertanyaan sudah memiliki jawaban. Histori dilindungi.', 422);

        $db = $this->m->koneksi();
        $db->transBegin();
        try {
            $this->m->hapusPilihanPertanyaan($id);
            $this->m->hapusPertanyaan($id);
            (new LogAktivitasModel())->catat('HAPUS_PERTANYAAN', 'KUESIONER', $p, null);
            if (!$db->transStatus()) throw new \RuntimeException('Transaksi database gagal.');
            $db->transCommit();
            return $this->ok('Pertanyaan dihapus.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Hapus pertanyaan: ' . $e->getMessage());
            return $this->gagal('Pertanyaan gagal dihapus.', 500);
        }
    }

    public function urutkan(int $versiId)
    {
        $v = $this->m->versiById($versiId);
        if (!$v || !$this->versiDapatDiedit($v, $versiId)) return $this->gagal('Data tidak dapat diedit karena data survei sudah terisi. Buat versi baru untuk melakukan revisi.', 422);
        $ids = $this->request->getPost('urutan');
        if (is_string($ids)) $ids = json_decode($ids, true);
        if (!is_array($ids)) return $this->gagal('Urutan tidak valid.', 422);
        if (count($ids) !== count($this->m->daftarPertanyaan($versiId))) return $this->gagal('Daftar urutan tidak lengkap.', 422);

        $db = $this->m->koneksi();
        $db->transBegin();
        try {
            foreach (array_values($ids) as $i => $id) {
                if (!$this->m->pertanyaanById((int) $id, $versiId)) throw new \RuntimeException('Pertanyaan tidak sesuai versi.');
                // Hindari benturan indeks unik saat posisi ditukar.
                $this->m->aturUrutan((int) $id, 10000 + $i);
            }
            foreach (array_values($ids) as $i => $id) $this->m->aturUrutan((int) $id, $i + 1);
            if (!$db->transStatus()) throw new \RuntimeException('Transaksi database gagal.');
            $db->transCommit();
            return $this->ok('Urutan diperbarui.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Urutkan pertanyaan: ' . $e->getMessage());
            return $this->gagal('Urutan gagal diperbarui.', 422);
        }
    }

    /**
     * Membatalkan publikasi versi aktif. Versi tetap tersimpan.
     * Jika sudah memiliki jawaban, versi otomatis terkunci dari perubahan.
     */
    public function batalkanPublikasi(int $versiId)
    {
        $v = $this->m->versiById($versiId);
        if (!$v) return $this->gagal('Versi Kuesioner tidak ditemukan.', 404);
        if ($v['status'] !== 'AKTIF') {
            return $this->gagal('Hanya versi AKTIF yang dapat dibatalkan publikasinya.', 422);
        }

        $jenis = $this->m->jenisById((int) $v['jenis_survei_id']);
        $kode = strtoupper((string) ($jenis['kode'] ?? ''));
        $memilikiJawaban = $this->m->versiSudahMemilikiJawaban($versiId);
        $db = $this->m->koneksi();
        $db->transBegin();

        try {
            $this->m->ubahVersi($versiId, ['status' => 'NONAKTIF']);
            (new LogAktivitasModel())->catat(
                'BATALKAN_PUBLIKASI',
                'KUESIONER_' . ($kode ?: 'TIDAK_DIKETAHUI'),
                $v,
                ['versi_instrumen_id' => $versiId, 'status' => 'NONAKTIF', 'terkunci' => $memilikiJawaban]
            );
            if (!$db->transStatus()) throw new \RuntimeException('Transaksi database gagal.');
            $db->transCommit();

            return $this->ok(
                $memilikiJawaban
                    ? 'Publikasi dibatalkan. Versi terkunci karena sudah memiliki jawaban survei.'
                    : 'Publikasi dibatalkan. Versi dapat direvisi karena belum memiliki jawaban survei.',
                ['dapat_diedit' => !$memilikiJawaban]
            );
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Batalkan publikasi Kuesioner: ' . $e->getMessage());
            return $this->gagal('Publikasi gagal dibatalkan. Periksa log aplikasi.', 500);
        }
    }

    /** Menghapus versi uji/draft yang belum pernah direferensikan pengisian responden. */
    public function hapusVersi(int $versiId)
    {
        $v = $this->m->versiById($versiId);
        if (!$v) return $this->gagal('Versi Kuesioner tidak ditemukan.', 404);
        if (!in_array($v['status'], ['DRAF', 'NONAKTIF'], true)) {
            return $this->gagal('Versi AKTIF tidak dapat dihapus. Batalkan publikasi terlebih dahulu.', 422);
        }
        if ($this->m->versiSudahDipakai($versiId) || $this->m->versiSudahMemilikiJawaban($versiId)) {
            return $this->gagal('Versi tidak dapat dihapus karena sudah memiliki histori pengisian atau jawaban responden.', 422);
        }

        $jenis = $this->m->jenisById((int) $v['jenis_survei_id']);
        $kode = strtoupper((string) ($jenis['kode'] ?? ''));
        $db = $this->m->koneksi();
        $db->transBegin();
        try {
            // Periksa ulang di dalam transaksi sebelum menghapus agar tidak menghapus versi yang baru dipakai.
            $terkunci = $db->query('SELECT id, status FROM versi_instrumen WHERE id = ? FOR UPDATE', [$versiId])->getRowArray();
            if (!$terkunci || !in_array($terkunci['status'], ['DRAF', 'NONAKTIF'], true)
                || $this->m->versiSudahDipakai($versiId) || $this->m->versiSudahMemilikiJawaban($versiId)) {
                throw new \RuntimeException('Versi sudah digunakan atau statusnya berubah.');
            }

            (new LogAktivitasModel())->catat('HAPUS_VERSI', 'KUESIONER_' . ($kode ?: 'TIDAK_DIKETAHUI'), $v, null);
            $this->m->hapusVersi($versiId);
            if (!$db->transStatus()) throw new \RuntimeException('Transaksi database gagal.');
            $db->transCommit();
            return $this->ok('Versi Kuesioner berhasil dihapus. Nomor versi berikutnya tetap berurutan.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Hapus versi Kuesioner: ' . $e->getMessage());
            return $this->gagal('Versi gagal dihapus. Periksa log aplikasi.', 500);
        }
    }

    public function terbitkan(int $versiId)
    {
        $v = $this->m->versiById($versiId);
        if (!$v) return $this->gagal('Versi tidak ditemukan.', 404);
        if (!in_array($v['status'], ['DRAF', 'NONAKTIF'], true) || !$this->versiDapatDiedit($v, $versiId)) return $this->gagal('Versi ini tidak dapat diterbitkan. Periksa status dan histori jawaban.', 422);
        $j = $this->m->jenisById((int) $v['jenis_survei_id']);
        $kode = strtoupper((string) ($j['kode'] ?? ''));
        if (!isset($this->jenis[$kode])) return $this->gagal('Jenis survei tidak valid.', 422);

        $ps = $this->m->daftarPertanyaan($versiId);
        if (!$ps) return $this->gagal('Tambahkan minimal satu pertanyaan.', 422);
        $aktif = array_values(array_filter($ps, static fn($p) => (int) $p['aktif'] === 1));
        if (!$aktif) return $this->gagal('Aktifkan minimal satu pertanyaan sebelum menerbitkan.', 422);
        foreach ($aktif as $p) {
            if ($p['tipe_jawaban'] === 'pilihan' && count($p['pilihan']) < 2) {
                return $this->gagal($p['kode_pertanyaan'] . ' minimal harus memiliki 2 pilihan jawaban.', 422);
            }
        }

        $db = $this->m->koneksi();
        $db->transBegin();
        try {
            $this->m->arsipkanVersiAktif((int) $v['jenis_survei_id']);
            $this->m->ubahVersi($versiId, ['status' => 'AKTIF', 'berlaku_mulai' => date('Y-m-d H:i:s')]);
            (new LogAktivitasModel())->catat('TERBITKAN_KUESIONER', 'KUESIONER_' . $kode, $v, ['versi_instrumen_id' => $versiId, 'status' => 'AKTIF']);
            if (!$db->transStatus()) throw new \RuntimeException('Transaksi database gagal.');
            $db->transCommit();
            return $this->ok('Kuesioner berhasil diterbitkan.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Terbitkan Kuesioner: ' . $e->getMessage());
            return $this->gagal('Kuesioner gagal diterbitkan.', 500);
        }
    }

    public function daftarKomponen(string $kode)
    {
        $jenis = $this->m->jenisByKode(strtoupper($kode));
        if (!$jenis) return $this->gagal('Jenis survei tidak dikenal.', 404);
        if (!$this->skemaKomponenSiap()) {
            return $this->gagal('Struktur master komponen belum lengkap. Jalankan migration komponen penilaian terlebih dahulu.', 409);
        }
        return $this->ok('Komponen berhasil dimuat.', [
            'komponen' => $this->m->daftarKomponen((int) $jenis['jenis_survei_id']),
        ]);
    }

    public function simpanKomponen(string $kode)
    {
        $jenis = $this->m->jenisByKode(strtoupper($kode));
        if (!$jenis) return $this->gagal('Jenis survei tidak dikenal.', 404);
        if (!$this->m->koneksi()->tableExists('komponen_penilaian')) return $this->gagal('Tabel master komponen belum tersedia. Jalankan migration terlebih dahulu.', 409);

        $id = (int) $this->request->getPost('id');
        $nama = trim((string) $this->request->getPost('nama_komponen'));
        if ($nama === '' || mb_strlen($nama) > 150) {
            return $this->gagal('Nama komponen wajib diisi maksimal 150 karakter.', 422, ['nama_komponen' => 'Nama komponen wajib diisi maksimal 150 karakter.']);
        }

        $lama = $id ? $this->m->komponenById($id) : null;
        if ($id && (!$lama || (int) $lama['jenis_survei_id'] !== (int) $jenis['jenis_survei_id'])) {
            return $this->gagal('Komponen tidak ditemukan pada jenis survei ini.', 404);
        }

        $data = [
            'nama_komponen' => $nama,
            'urutan' => max(1, (int) $this->request->getPost('urutan')),
            'aktif' => (int) $this->request->getPost('aktif') === 1 ? 1 : 0,
            'diubah_pada' => date('Y-m-d H:i:s'),
        ];

        try {
            if ($lama) {
                $this->m->ubahKomponen($id, $data);
            } else {
                $data['jenis_survei_id'] = (int) $jenis['jenis_survei_id'];
                $data['dibuat_pada'] = date('Y-m-d H:i:s');
                $id = $this->m->buatKomponen($data);
            }
            (new LogAktivitasModel())->catat(
                $lama ? 'UBAH_KOMPONEN_PENILAIAN' : 'TAMBAH_KOMPONEN_PENILAIAN',
                'KUESIONER_' . strtoupper($kode),
                $lama,
                ['id' => $id] + $data
            );
            return $this->ok('Komponen penilaian berhasil disimpan.');
        } catch (Throwable $e) {
            log_message('error', 'Simpan komponen penilaian: ' . $e->getMessage());
            return $this->gagal('Komponen gagal disimpan. Pastikan nama komponen tidak duplikat.', 422);
        }
    }

    public function hapusKomponen(string $kode, int $id)
    {
        $jenis = $this->m->jenisByKode(strtoupper($kode));
        if (!$jenis) return $this->gagal('Jenis survei tidak dikenal.', 404);
        if (!$this->m->koneksi()->tableExists('komponen_penilaian')) return $this->gagal('Tabel master komponen belum tersedia. Jalankan migration terlebih dahulu.', 409);

        $komponen = $this->m->komponenById($id);
        if (!$komponen || (int) $komponen['jenis_survei_id'] !== (int) $jenis['jenis_survei_id']) {
            return $this->gagal('Komponen tidak ditemukan pada jenis survei ini.', 404);
        }
        if ($this->m->komponenSudahDipakai($id)) {
            return $this->gagal('Komponen sudah digunakan oleh pertanyaan. Komponen tidak dapat dihapus; silakan nonaktifkan agar histori tetap terjaga.', 422);
        }

        $db = $this->m->koneksi();
        $db->transBegin();
        try {
            $terkunci = $db->query('SELECT id FROM komponen_penilaian WHERE id = ? AND jenis_survei_id = ? FOR UPDATE', [$id, (int) $jenis['jenis_survei_id']])->getRowArray();
            if (!$terkunci || $this->m->komponenSudahDipakai($id)) {
                throw new \RuntimeException('Komponen sudah digunakan atau tidak tersedia.');
            }
            $this->m->hapusKomponen($id);
            (new LogAktivitasModel())->catat('HAPUS_KOMPONEN_PENILAIAN', 'KUESIONER_' . strtoupper($kode), $komponen, null);
            if (!$db->transStatus()) throw new \RuntimeException('Transaksi database gagal.');
            $db->transCommit();
            return $this->ok('Komponen berhasil dihapus.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Hapus komponen penilaian: ' . $e->getMessage());
            return $this->gagal('Komponen gagal dihapus. Periksa log aplikasi.', 500);
        }
    }

    public function statusKomponen(string $kode, int $id)
    {
        $jenis = $this->m->jenisByKode(strtoupper($kode));
        if (!$this->m->koneksi()->tableExists('komponen_penilaian')) return $this->gagal('Tabel master komponen belum tersedia. Jalankan migration terlebih dahulu.', 409);
        $komponen = $this->m->komponenById($id);
        if (!$jenis || !$komponen || (int) $komponen['jenis_survei_id'] !== (int) $jenis['jenis_survei_id']) {
            return $this->gagal('Komponen tidak ditemukan.', 404);
        }

        $aktif = (int) $this->request->getPost('aktif') === 1 ? 1 : 0;
        $this->m->ubahKomponen($id, ['aktif' => $aktif, 'diubah_pada' => date('Y-m-d H:i:s')]);
        (new LogAktivitasModel())->catat('STATUS_KOMPONEN_PENILAIAN', 'KUESIONER_' . strtoupper($kode), $komponen, ['aktif' => $aktif]);
        return $this->ok($aktif ? 'Komponen diaktifkan.' : 'Komponen dinonaktifkan.');
    }

    private function skemaKomponenSiap(): bool
    {
        $db = $this->m->koneksi();
        return $db->tableExists('komponen_penilaian')
            && $db->tableExists('pertanyaan')
            && $db->fieldExists('komponen_penilaian_id', 'pertanyaan')
            && $db->fieldExists('nama_komponen_snapshot', 'pertanyaan');
    }

    private function versiDapatDiedit(array $versi, int $versiId): bool
    {
        if ($versi['status'] === 'DRAF') return true;
        return $versi['status'] === 'NONAKTIF' && !$this->m->versiSudahMemilikiJawaban($versiId);
    }

    private function ok(string $pesan, array $data = [])
    {
        $data['csrf'] = csrf_hash();
        return $this->response->setJSON(['status' => true, 'pesan' => $pesan, 'data' => $data, 'validasi' => null]);
    }

    private function gagal(string $pesan, int $kode = 400, ?array $validasi = null)
    {
        return $this->response->setStatusCode($kode)->setJSON([
            'status' => false, 'pesan' => $pesan, 'data' => ['csrf' => csrf_hash()], 'validasi' => $validasi,
        ]);
    }
}
