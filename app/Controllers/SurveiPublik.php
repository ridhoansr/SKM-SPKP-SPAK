<?php

namespace App\Controllers;

use App\Models\RespondenSurveiModel;
use App\Models\SimapanPemohonModel;
use Throwable;

/** Pengisian SKM, SPKP, dan SPAK oleh responden publik. */
class SurveiPublik extends BaseController
{
    private function verifikasiResi(string $resi): ?array
    {
        $resi = trim($resi);
        if ($resi === '' || strlen($resi) > 20 || !preg_match('/^[A-Za-z0-9._\/-]+$/', $resi)) {
            return null;
        }

        $permohonan = (new SimapanPemohonModel())->cariBerdasarkanResi($resi);
        if (!$permohonan || (int) ($permohonan['approve'] ?? 0) !== 2) {
            return null;
        }

        return $permohonan;
    }

    /** Menampilkan satu instrumen yang sudah dipilih pada submission. */
    public function isi(int $pengisianId)
    {
        $resi = trim((string) $this->request->getGet('resi'));
        if (!$this->verifikasiResi($resi)) {
            return redirect()->to(site_url('survei'))->with('pesan_form', [
                'tipe' => 'danger', 'teks' => 'Nomor resi tidak valid atau permohonan belum disetujui SIMAPAN.',
            ]);
        }

        $db = (new RespondenSurveiModel())->koneksi();
        $pengisian = $db->table('pengisian_survei ps')
            ->select('ps.*, s.id AS submission_uuid, r.nomor_resi, r.nama AS nama_responden, r.mobile AS telepon_responden, mg.nama AS jenis_kelamin, mp.nama AS pendidikan, mj.nama AS pekerjaan, js.kode, js.nama, v.nomor_versi')
            ->join('submission s', 's.id = ps.submission_id')
            ->join('responden r', 'r.id = s.responden_id')
            ->join('master_gender mg', 'mg.id = r.gender_id', 'left')
            ->join('master_pendidikan mp', 'mp.id = r.pendidikan_id', 'left')
            ->join('master_pekerjaan mj', 'mj.id = r.pekerjaan_id', 'left')
            ->join('jenis_survei js', 'js.id = ps.jenis_survei_id')
            ->join('versi_instrumen v', 'v.id = ps.versi_instrumen_id')
            ->where('ps.id', $pengisianId)
            ->where('r.nomor_resi', $resi)
            ->where('s.status', 'AKTIF')
            ->get()->getRowArray();

        if ($pengisian) {
            $tahapSebelumnyaBelumSelesai = $db->table('pengisian_survei ps')
                ->join('jenis_survei js', 'js.id = ps.jenis_survei_id')
                ->where('ps.submission_id', $pengisian['submission_id'])
                ->where('js.id <', (int) $pengisian['jenis_survei_id'])
                ->where('ps.status !=', 'SELESAI')
                ->countAllResults();

            if ($tahapSebelumnyaBelumSelesai > 0) {
                return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)));
            }
        }

        if (!$pengisian) {
            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'danger', 'teks' => 'Data pengisian tidak ditemukan.']);
        }
        if (!in_array($pengisian['status'], ['BELUM_MULAI', 'SEDANG_DIISI', 'SELESAI'], true)) {
            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)));
        }

        $pertanyaan = $db->table('pertanyaan')
            ->where('versi_instrumen_id', (int) $pengisian['versi_instrumen_id'])
            ->where('aktif', 1)->orderBy('urutan')->orderBy('id')
            ->get()->getResultArray();

        foreach ($pertanyaan as &$p) {
            $p['pilihan'] = [];
            if (($p['tipe_jawaban'] ?? 'pilihan') === 'pilihan') {
                $p['pilihan'] = $db->table('pilihan_jawaban')
                    ->where('pertanyaan_id', (int) $p['id'])
                    ->where('aktif', 1)->orderBy('urutan')->get()->getResultArray();
            }
        }
        unset($p);

        if (!$pertanyaan) {
            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'warning', 'teks' => 'Instrumen belum memiliki pertanyaan aktif. Hubungi Admin.']);
        }

        $tahapan = $db->table('pengisian_survei ps')
            ->select('ps.id, ps.status, js.kode, js.nama')
            ->join('jenis_survei js', 'js.id = ps.jenis_survei_id')
            ->where('ps.submission_id', $pengisian['submission_id'])
            ->orderBy('js.id', 'ASC')->get()->getResultArray();
        $indeksTahap = 0;
        foreach ($tahapan as $i => $tahap) {
            if ((int) $tahap['id'] === $pengisianId) {
                $indeksTahap = $i;
                break;
            }
        }
        $jumlahTahap = count($tahapan);
        $nomorTahap = $indeksTahap + 2;
        $tahapSebelumnyaId = $indeksTahap > 0 ? (int) $tahapan[$indeksTahap - 1]['id'] : null;
        $tahapBerikutnyaId = $indeksTahap < $jumlahTahap - 1 ? (int) $tahapan[$indeksTahap + 1]['id'] : null;
        $isTahapTerakhir = $tahapBerikutnyaId === null;
        $readOnly = $pengisian['status'] === 'SELESAI';

        $jawabanTersimpan = [];
        if ($readOnly) {
            foreach ($db->table('jawaban')->where('pengisian_survei_id', $pengisianId)->get()->getResultArray() as $jawaban) {
                $jawabanTersimpan[(int) $jawaban['pertanyaan_id']] = $jawaban;
            }
        }
        foreach ($pertanyaan as &$pertanyaanItem) {
            $pertanyaanItem['jawaban_tersimpan'] = $jawabanTersimpan[(int) $pertanyaanItem['id']] ?? null;
        }
        unset($pertanyaanItem);

        $indeksTahap = 0;
        foreach ($tahapan as $i => $tahap) {
            if ((int) $tahap['id'] === $pengisianId) {
                $indeksTahap = $i;
                break;
            }
        }
        $jumlahTahap = count($tahapan);
        $nomorTahap = $indeksTahap + 2;

        if ($pengisian['status'] === 'BELUM_MULAI') {
            $db->table('pengisian_survei')->where('id', $pengisianId)->update([
                'status' => 'SEDANG_DIISI',
                'mulai_pada' => date('Y-m-d H:i:s'),
            ]);
        }

        return view('frontend/pengisian', [
            'judul' => 'Pengisian ' . $pengisian['kode'],
            'pengisian' => $pengisian,
            'pertanyaan' => $pertanyaan,
            'resi' => $resi,
            'tahapan' => $tahapan,
            'nomorTahap' => $nomorTahap,
            'jumlahTahap' => $jumlahTahap,
            'indeksTahap' => $indeksTahap,
            'tahapSebelumnyaId' => $tahapSebelumnyaId,
            'tahapBerikutnyaId' => $tahapBerikutnyaId,
            'isTahapTerakhir' => $isTahapTerakhir,
            'readOnly' => $readOnly,
        ]);
    }

    /** Menyimpan seluruh jawaban secara atomik dan mengunci pengisian setelah selesai. */
    public function simpan(int $pengisianId)
    {
        $resi = trim((string) $this->request->getPost('resi'));
        if (!$this->verifikasiResi($resi)) {
            return redirect()->to(site_url('survei'))->with('pesan_form', [
                'tipe' => 'danger', 'teks' => 'Nomor resi tidak valid atau permohonan belum disetujui SIMAPAN.',
            ]);
        }

        $db = (new RespondenSurveiModel())->koneksi();
        $pengisian = $db->table('pengisian_survei ps')
            ->select('ps.*, r.nomor_resi, s.status AS status_submission')
            ->join('submission s', 's.id = ps.submission_id')
            ->join('responden r', 'r.id = s.responden_id')
            ->where('ps.id', $pengisianId)->where('r.nomor_resi', $resi)
            ->get()->getRowArray();

        if ($pengisian && $pengisian['status_submission'] === 'AKTIF') {
            $tahapSebelumnya = $db->table('pengisian_survei ps')
                ->join('jenis_survei js', 'js.id = ps.jenis_survei_id')
                ->where('ps.submission_id', $pengisian['submission_id'])
                ->where('js.id <', (int) $pengisian['jenis_survei_id'])
                ->where('ps.status !=', 'SELESAI')->countAllResults();
            if ($tahapSebelumnya > 0) {
                return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)));
            }
        }

        if (!$pengisian || $pengisian['status_submission'] !== 'AKTIF') {
            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'danger', 'teks' => 'Pengisian tidak ditemukan atau sudah diarsipkan.']);
        }
        if ($pengisian['status'] === 'SELESAI') {
            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'info', 'teks' => 'Survei ini sudah selesai dan tidak dapat diubah.']);
        }

        $pertanyaan = $db->table('pertanyaan')
            ->where('versi_instrumen_id', (int) $pengisian['versi_instrumen_id'])
            ->where('aktif', 1)->orderBy('urutan')->get()->getResultArray();

        $input = $this->request->getPost('jawaban');
        if (!is_array($input)) $input = [];
        $dataJawaban = [];
        $errors = [];

        foreach ($pertanyaan as $p) {
            $qid = (int) $p['id'];
            $nilai = $input[$qid] ?? null;
            $tipe = $p['tipe_jawaban'] ?? 'pilihan';

            if ($tipe === 'teks') {
                $teks = trim((string) $nilai);
                if ((int) $p['wajib_diisi'] === 1 && $teks === '') {
                    $errors[] = $p['kode_pertanyaan'] . ' wajib diisi.';
                    continue;
                }
                if (mb_strlen($teks) > 10000) {
                    $errors[] = $p['kode_pertanyaan'] . ' maksimal 10.000 karakter.';
                    continue;
                }
                if ($teks !== '') {
                    $dataJawaban[] = [
                        'pengisian_survei_id' => $pengisianId,
                        'pertanyaan_id' => $qid,
                        'pilihan_jawaban_id' => null,
                        'teks_pilihan_snapshot' => null,
                        'bobot_snapshot' => null,
                        'jawaban_teks' => $teks,
                    ];
                }
                continue;
            }

            $pilihanId = (int) $nilai;
            if ($pilihanId < 1) {
                if ((int) $p['wajib_diisi'] === 1) $errors[] = $p['kode_pertanyaan'] . ' wajib dijawab.';
                continue;
            }

            $pilihan = $db->table('pilihan_jawaban')
                ->where('id', $pilihanId)
                ->where('pertanyaan_id', $qid)
                ->where('aktif', 1)->get()->getRowArray();

            if (!$pilihan) {
                $errors[] = 'Pilihan jawaban ' . $p['kode_pertanyaan'] . ' tidak valid.';
                continue;
            }

            $dataJawaban[] = [
                'pengisian_survei_id' => $pengisianId,
                'pertanyaan_id' => $qid,
                'pilihan_jawaban_id' => $pilihanId,
                'teks_pilihan_snapshot' => $pilihan['teks_pilihan'],
                'bobot_snapshot' => $pilihan['bobot'],
                'jawaban_teks' => null,
            ];
        }

        if ($errors) {
            return redirect()->to(site_url('survei/isi/' . $pengisianId . '?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'warning', 'teks' => implode(' ', $errors)]);
        }

        $db->transBegin();
        try {
            // Kunci baris pengisian agar dua pengiriman bersamaan tidak membuat jawaban ganda.
            $terkunci = $db->query(
                'SELECT id, status FROM pengisian_survei WHERE id = ? FOR UPDATE',
                [$pengisianId]
            )->getRowArray();

            if (!$terkunci || $terkunci['status'] === 'SELESAI') {
                throw new \RuntimeException('Survei sudah selesai atau tidak tersedia.');
            }

            $sudahAdaJawaban = $db->table('jawaban')->where('pengisian_survei_id', $pengisianId)->countAllResults();
            if ($sudahAdaJawaban > 0) {
                throw new \RuntimeException('Pengisian sudah memiliki jawaban tersimpan dan perlu diperiksa Admin.');
            }
            foreach ($dataJawaban as $baris) {
                $db->table('jawaban')->insert($baris);
            }

            $db->table('pengisian_survei')->where('id', $pengisianId)->update([
                'status' => 'SELESAI',
                'mulai_pada' => $pengisian['mulai_pada'] ?: date('Y-m-d H:i:s'),
                'selesai_pada' => date('Y-m-d H:i:s'),
            ]);

            if (!$db->transStatus()) throw new \RuntimeException('Penyimpanan jawaban gagal.');
            $db->transCommit();

            $tahapBerikutnya = $db->table('pengisian_survei')
                ->where('submission_id', $pengisian['submission_id'])
                ->where('jenis_survei_id >', (int) $pengisian['jenis_survei_id'])
                ->orderBy('jenis_survei_id', 'ASC')->get()->getRowArray();

            if ($tahapBerikutnya) {
                return redirect()->to(site_url('survei/isi/' . (int) $tahapBerikutnya['id'] . '?resi=' . rawurlencode($resi)))
                    ->with('pesan_form', ['tipe' => 'success', 'teks' => 'Jawaban ' . $pengisian['kode'] . ' berhasil disimpan. Silakan lanjut ke tahap berikutnya.']);
            }

            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'success', 'teks' => 'Seluruh rangkaian survei berhasil diselesaikan.']);
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Simpan jawaban publik: ' . $e->getMessage());
            return redirect()->to(site_url('survei/isi/' . $pengisianId . '?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'danger', 'teks' => 'Jawaban belum dapat disimpan. Silakan coba kembali.']);
        }
    }
}
