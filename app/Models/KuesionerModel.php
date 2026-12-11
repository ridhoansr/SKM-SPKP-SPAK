<?php
namespace App\Models;

use CodeIgniter\Model;

/** Model akses data Kuesioner sesuai struktur database aplikasi. */
class KuesionerModel extends Model
{
    protected $table = 'jenis_survei';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['kode', 'nama', 'aktif'];
    protected $useTimestamps = false;

    public function koneksi() { return $this->db; }

    public function jenisByKode(string $kode): ?array
    {
        return $this->db->table('jenis_survei')
            ->select('id AS jenis_survei_id, kode, nama, aktif')
            ->where('kode', $kode)->get()->getRowArray();
    }

    public function jenisById(int $id): ?array
    {
        return $this->db->table('jenis_survei')
            ->select('id AS jenis_survei_id, kode, nama, aktif')
            ->where('id', $id)->get()->getRowArray();
    }

    public function daftarKomponen(int $jenisId, bool $aktifSaja = false): array
    {
        $q = $this->db->table('komponen_penilaian k')
            ->select('k.*, (SELECT COUNT(*) FROM pertanyaan p WHERE p.komponen_penilaian_id = k.id) AS jumlah_pertanyaan', false)
            ->where('k.jenis_survei_id', $jenisId)
            ->orderBy('k.urutan')->orderBy('k.nama_komponen');
        if ($aktifSaja) $q->where('k.aktif', 1);
        return $q->get()->getResultArray();
    }

    public function komponenById(int $id): ?array
    {
        return $this->db->table('komponen_penilaian')->where('id', $id)->get()->getRowArray();
    }

    public function buatKomponen(array $data): int
    {
        $this->db->table('komponen_penilaian')->insert($data);
        return (int) $this->db->insertID();
    }

    public function ubahKomponen(int $id, array $data): void
    {
        $this->db->table('komponen_penilaian')->where('id', $id)->update($data);
    }

    public function komponenSudahDipakai(int $id): bool
    {
        return $this->db->table('pertanyaan')->where('komponen_penilaian_id', $id)->countAllResults() > 0;
    }

    public function hapusKomponen(int $id): void
    {
        $this->db->table('komponen_penilaian')->where('id', $id)->delete();
    }

    public function daftarVersi(int $jenisId): array
    {
        return $this->db->table('versi_instrumen')
            ->select('id AS versi_instrumen_id, jenis_survei_id, nomor_versi, status, berlaku_mulai AS tanggal_berlaku, catatan_perubahan AS judul, dibuat_oleh, dibuat_pada')
            ->where('jenis_survei_id', $jenisId)
            ->orderBy('nomor_versi', 'DESC')->get()->getResultArray();
    }

    public function versiTerakhir(int $jenisId): ?array
    {
        return $this->db->table('versi_instrumen')
            ->select('id AS versi_instrumen_id, jenis_survei_id, nomor_versi, status, berlaku_mulai AS tanggal_berlaku, catatan_perubahan AS judul, dibuat_oleh, dibuat_pada')
            ->where('jenis_survei_id', $jenisId)
            ->orderBy('nomor_versi', 'DESC')->get()->getRowArray();
    }

    public function versiById(int $id, ?int $jenisId = null): ?array
    {
        $q = $this->db->table('versi_instrumen')
            ->select('id AS versi_instrumen_id, jenis_survei_id, nomor_versi, status, berlaku_mulai AS tanggal_berlaku, catatan_perubahan AS judul, dibuat_oleh, dibuat_pada')
            ->where('id', $id);
        if ($jenisId !== null) $q->where('jenis_survei_id', $jenisId);
        return $q->get()->getRowArray();
    }

    public function nomorVersiBerikutnya(int $jenisId): int
    {
        $last = $this->versiTerakhir($jenisId);
        return $last ? ((int) $last['nomor_versi'] + 1) : 1;
    }

    public function buatVersi(array $d): int
    {
        $this->db->table('versi_instrumen')->insert($d);
        return (int) $this->db->insertID();
    }

    public function ubahVersi(int $id, array $d): void
    {
        $this->db->table('versi_instrumen')->where('id', $id)->update($d);
    }

    public function arsipkanVersiAktif(int $jenisId): void
    {
        $this->db->table('versi_instrumen')
            ->where('jenis_survei_id', $jenisId)->where('status', 'AKTIF')
            ->update(['status' => 'NONAKTIF']);
    }

    public function daftarPertanyaan(int $versiId): array
    {
        $rows = $this->db->table('pertanyaan')
            ->select('id AS pertanyaan_id, versi_instrumen_id, komponen_penilaian_id, nama_komponen_snapshot, kode_pertanyaan, teks_pertanyaan, tipe_jawaban, urutan, wajib_diisi AS wajib, aktif')
            ->where('versi_instrumen_id', $versiId)
            ->orderBy('urutan')->orderBy('id')->get()->getResultArray();

        foreach ($rows as &$p) {
            $p['pilihan'] = $this->db->table('pilihan_jawaban')
                ->select('id AS pilihan_jawaban_id, pertanyaan_id, teks_pilihan, bobot, urutan, aktif')
                ->where('pertanyaan_id', $p['pertanyaan_id'])
                ->orderBy('urutan')->get()->getResultArray();
        }
        unset($p);
        return $rows;
    }

    public function pertanyaanById(int $id, ?int $versiId = null): ?array
    {
        $q = $this->db->table('pertanyaan')
            ->select('id AS pertanyaan_id, versi_instrumen_id, komponen_penilaian_id, nama_komponen_snapshot, kode_pertanyaan, teks_pertanyaan, tipe_jawaban, urutan, wajib_diisi AS wajib, aktif')
            ->where('id', $id);
        if ($versiId !== null) $q->where('versi_instrumen_id', $versiId);
        $p = $q->get()->getRowArray();
        if ($p) {
            $p['pilihan'] = $this->db->table('pilihan_jawaban')
                ->select('id AS pilihan_jawaban_id, pertanyaan_id, teks_pilihan, bobot, urutan, aktif')
                ->where('pertanyaan_id', $id)->orderBy('urutan')->get()->getResultArray();
        }
        return $p;
    }

    public function buatPertanyaan(array $d): int
    {
        $this->db->table('pertanyaan')->insert($d);
        return (int) $this->db->insertID();
    }

    public function ubahPertanyaan(int $id, array $d): void
    {
        unset($d['versi_instrumen_id']);
        $this->db->table('pertanyaan')->where('id', $id)->update($d);
    }

    public function urutanBerikutnya(int $versiId): int
    {
        $r = $this->db->table('pertanyaan')->selectMax('urutan')
            ->where('versi_instrumen_id', $versiId)->get()->getRowArray();
        return (int) ($r['urutan'] ?? 0) + 1;
    }

    public function aturUrutan(int $id, int $urutan): void
    {
        $this->db->table('pertanyaan')->where('id', $id)->update(['urutan' => $urutan]);
    }

    public function hapusPilihanPertanyaan(int $id): void
    {
        $this->db->table('pilihan_jawaban')->where('pertanyaan_id', $id)->delete();
    }

    public function buatPilihan(array $d): void
    {
        $this->db->table('pilihan_jawaban')->insert($d);
    }

    public function hapusPertanyaan(int $id): void
    {
        $this->db->table('pertanyaan')->where('id', $id)->delete();
    }

    public function salinPertanyaan(int $asal, int $tujuan): void
    {
        foreach ($this->daftarPertanyaan($asal) as $p) {
            $pertanyaanLama = (int) $p['pertanyaan_id'];
            $pilihan = $p['pilihan'];
            unset($p['pertanyaan_id'], $p['pilihan'], $p['wajib']);
            $p['versi_instrumen_id'] = $tujuan;
            $p['wajib_diisi'] = (int) $this->pertanyaanById($pertanyaanLama)['wajib'];
            $this->db->table('pertanyaan')->insert($p);
            $pertanyaanBaru = (int) $this->db->insertID();

            foreach ($pilihan as $o) {
                $this->db->table('pilihan_jawaban')->insert([
                    'pertanyaan_id' => $pertanyaanBaru,
                    'teks_pilihan' => $o['teks_pilihan'],
                    'bobot' => $o['bobot'],
                    'urutan' => $o['urutan'],
                    'aktif' => $o['aktif'],
                ]);
            }
        }
    }

    /**
     * Memeriksa apakah versi pernah menerima jawaban responden.
     * Pemeriksaan dilakukan melalui relasi jawaban -> pertanyaan -> versi_instrumen.
     */
    public function versiSudahMemilikiJawaban(int $versiId): bool
    {
        return $this->db->table('jawaban j')
            ->join('pertanyaan p', 'p.id = j.pertanyaan_id')
            ->where('p.versi_instrumen_id', $versiId)
            ->countAllResults() > 0;
    }

    /** Versi dianggap telah digunakan jika sudah direferensikan pengisian responden. */
    public function versiSudahDipakai(int $versiId): bool
    {
        return $this->db->table('pengisian_survei')
            ->where('versi_instrumen_id', $versiId)->countAllResults() > 0;
    }

    /** Hapus seluruh turunan versi; pemanggil wajib memastikan versi belum dipakai. */
    public function hapusVersi(int $versiId): void
    {
        $pertanyaan = $this->db->table('pertanyaan')
            ->select('id')->where('versi_instrumen_id', $versiId)->get()->getResultArray();

        foreach ($pertanyaan as $p) {
            $this->hapusPilihanPertanyaan((int) $p['id']);
        }

        $this->db->table('pertanyaan')->where('versi_instrumen_id', $versiId)->delete();
        $this->db->table('versi_instrumen')->where('id', $versiId)->delete();
    }

    public function pertanyaanSudahDipakai(int $id): bool
    {
        return $this->db->table('jawaban')
            ->where('pertanyaan_id', $id)->countAllResults() > 0;
    }
}
