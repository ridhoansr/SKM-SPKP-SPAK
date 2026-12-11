<?php

namespace App\Controllers;

use App\Models\RespondenSurveiModel;
use App\Models\SimapanPemohonModel;
use Throwable;

/** Dashboard publik, verifikasi resi, dan pendaftaran pengisian survei. */
class Frontend extends BaseController
{
    public function index()
    {
        $data = [
            'judul' => 'Hasil Survei DPMPTSP',
            'resi' => '',
            'hasilResi' => null,
            'pesanResi' => null,
            'opsiGender' => [],
            'opsiUmur' => [],
            'opsiPendidikan' => [],
            'opsiPekerjaan' => [],
            'surveiTersedia' => [],
            'disclaimerAktif' => null,
            'sudahAdaSubmission' => false,
            'statusSubmission' => null,
            'daftarPengisian' => [],
        ];

        $resi = trim((string) $this->request->getGet('resi'));
        $pathPermintaan = trim($this->request->getUri()->getPath(), '/');
        $halamanSurvei = $pathPermintaan === 'survei' || str_ends_with($pathPermintaan, '/survei');
        if ($resi !== '' && !$halamanSurvei) {
            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)));
        }
        if ($resi === '') {
            return $halamanSurvei ? view('frontend/akses_survei', ['judul' => 'Akses Survei DPMPTSP']) : view('frontend/dashboard', $data);
        }

        $data['resi'] = $resi;
        if (strlen($resi) > 20 || !preg_match('/^[A-Za-z0-9._\/-]+$/', $resi)) {
            $data['pesanResi'] = ['tipe' => 'danger', 'teks' => 'Format nomor resi tidak valid.'];
            return view($halamanSurvei ? 'frontend/survei' : 'frontend/dashboard', $data);
        }

        try {
            $simapan = new SimapanPemohonModel();
            $permohonan = $simapan->cariBerdasarkanResi($resi);

            if (!$permohonan) {
                $data['pesanResi'] = ['tipe' => 'danger', 'teks' => 'Nomor resi tidak terdaftar di SIMAPAN.'];
                return view($halamanSurvei ? 'frontend/survei' : 'frontend/dashboard', $data);
            }

            $approve = (int) ($permohonan['approve'] ?? 0);
            if ($approve !== 2) {
                $status = [
                    1 => 'Menunggu Approval Eselon 4',
                    4 => 'Menunggu Approval Eselon 3',
                    3 => 'Menunggu Approval Eselon 2',
                ];
                $data['pesanResi'] = [
                    'tipe' => 'warning',
                    'teks' => $status[$approve] ?? 'Permohonan belum dapat digunakan untuk pengisian survei.',
                ];
                return view($halamanSurvei ? 'frontend/survei' : 'frontend/dashboard', $data);
            }

            $identitasPortal = $simapan->cariIdentitasPortal($resi) ?? [];
            $namaPemohon = trim((string) ($identitasPortal['nama_pemohon'] ?? ''));
            $teleponPemohon = trim((string) ($identitasPortal['telepon_pemohon'] ?? ''));
            if ($namaPemohon === '') $namaPemohon = trim((string) ($permohonan['nama_pemohon'] ?? ''));
            if ($teleponPemohon === '') $teleponPemohon = trim((string) ($permohonan['telepon_pemohon'] ?? ''));

            $data['hasilResi'] = [
                'no_resi' => $permohonan['no_resi'],
                'permohonan_id' => $permohonan['permohonan_id'],
                'pemohon_portal_id' => $identitasPortal['pemohon_portal_id'] ?? $permohonan['id_pemohon_portal'] ?? null,
                'nama_pemohon' => $namaPemohon,
                'telepon_pemohon' => $teleponPemohon,
                'nama_perizinan' => trim((string) ($permohonan['nama_perizinan'] ?? '')),
                'kode_izin' => trim((string) ($permohonan['kode_izin'] ?? '')),
                'trsektor_id' => $permohonan['trsektor_id'],
            ];

            $lokal = new RespondenSurveiModel();
            $data['opsiGender'] = $lokal->opsiMaster('gender');
            $data['opsiUmur'] = $lokal->opsiMaster('umur');
            $data['opsiPendidikan'] = $lokal->opsiMaster('pendidikan');
            $data['opsiPekerjaan'] = $lokal->opsiMaster('pekerjaan');
            $data['surveiTersedia'] = $lokal->surveiTersedia();
            $data['disclaimerAktif'] = $lokal->disclaimerAktif();
            $dbLokal = $lokal->koneksi();
            $submission = $dbLokal->table('responden r')
                ->select('s.id, s.status, r.id AS responden_id, r.nama, r.mobile, r.nomor_resi, r.gender_id, r.umur_id, r.pendidikan_id, r.pekerjaan_id, mu.nama AS umur, r.umur_snapshot, mg.nama AS jenis_kelamin, mp.nama AS pendidikan, mj.nama AS pekerjaan')
                ->join('submission s', 's.responden_id = r.id')
                ->join('master_gender mg', 'mg.id = r.gender_id', 'left')
                ->join('master_umur mu', 'mu.id = r.umur_id', 'left')
                ->join('master_pendidikan mp', 'mp.id = r.pendidikan_id', 'left')
                ->join('master_pekerjaan mj', 'mj.id = r.pekerjaan_id', 'left')
                ->where('r.nomor_resi', $resi)
                ->get()->getRowArray();
            $data['sudahAdaSubmission'] = (bool) $submission;
            $data['statusSubmission'] = $submission['status'] ?? null;
            $data['identitasTersimpan'] = $submission ?: null;
            if ($submission) {
                $data['daftarPengisian'] = $dbLokal->table('pengisian_survei ps')
                    ->select('ps.id, ps.status, js.kode, js.nama, ps.mulai_pada, ps.selesai_pada')
                    ->join('jenis_survei js', 'js.id = ps.jenis_survei_id')
                    ->where('ps.submission_id', $submission['id'])
                    ->orderBy('js.id', 'ASC')->get()->getResultArray();
                $sudahDipilih = array_column($data['daftarPengisian'], 'kode');
                $data['surveiTersedia'] = array_values(array_filter($data['surveiTersedia'], static function ($item) use ($sudahDipilih) {
                    return !in_array($item['kode'], $sudahDipilih, true);
                }));

                $surveiBelumSelesai = array_values(array_filter(
                    $data['daftarPengisian'],
                    static fn ($tahap) => $tahap['status'] !== 'SELESAI'
                ));
                $data['tahapBerikutnya'] = $surveiBelumSelesai[0] ?? null;
                $adaJawabanTerkirim = $dbLokal->table('jawaban j')
                    ->join('pengisian_survei ps', 'ps.id = j.pengisian_survei_id')
                    ->where('ps.submission_id', $submission['id'])->countAllResults() > 0;
                $data['bolehUbahIdentitas'] = $submission['status'] === 'AKTIF'
                    && !$adaJawabanTerkirim
                    && !array_filter($data['daftarPengisian'], static fn ($tahap) => $tahap['status'] === 'SELESAI');
                $data['sudahSetujuDisclaimer'] = $dbLokal->table('persetujuan_disclaimer')
                    ->where('submission_id', $submission['id'])->countAllResults() > 0;

                if ($halamanSurvei && $submission['status'] === 'AKTIF' && !$data['tahapBerikutnya'] && !empty($data['daftarPengisian'])) {
                    return view('frontend/survei_selesai', [
                        'judul' => 'Survei Selesai',
                        'daftarPengisian' => $data['daftarPengisian'],
                        'resi' => $resi,
                    ]);
                }
            }

            $data['pesanResi'] = $submission && $submission['status'] !== 'AKTIF'
                ? ['tipe' => 'warning', 'teks' => 'Rangkaian survei pada nomor resi ini telah diarsipkan dan tidak dapat dilanjutkan. Silakan hubungi petugas.']
                : [
                'tipe' => $namaPemohon === '' ? 'warning' : 'success',
                'teks' => $namaPemohon === ''
                    ? 'Permohonan ditemukan dan disetujui. Nama pemohon perlu dilengkapi secara manual.'
                    : 'Nomor resi ditemukan dan persetujuan SIMAPAN telah terpenuhi.',
            ];
        } catch (Throwable $e) {
            log_message('error', 'Pemeriksaan resi/formulir publik: ' . $e->getMessage());
            $data['pesanResi'] = ['tipe' => 'danger', 'teks' => 'Data belum dapat dimuat. Silakan coba kembali atau hubungi petugas.'];
        }

        return view($halamanSurvei ? 'frontend/survei' : 'frontend/dashboard', $data);
    }

    /** Menyimpan identitas dan menetapkan rangkaian survei aktif beserta versi instrumennya. */
    public function simpanIdentitas()
    {
        $resi = trim((string) $this->request->getPost('resi'));
        if ($resi === '' || strlen($resi) > 20 || !preg_match('/^[A-Za-z0-9._\/-]+$/', $resi)) {
            return redirect()->to(site_url('survei'))->with('pesan_form', ['tipe' => 'danger', 'teks' => 'Nomor resi tidak valid.']);
        }

        $dbModel = new RespondenSurveiModel();
        $db = $dbModel->koneksi();
        $dbSimapan = new SimapanPemohonModel();

        $transaksiMulai = false;
        try {
            // Selalu verifikasi ulang di server; jangan percaya nilai otomatis dari browser.
            $permohonan = $dbSimapan->cariBerdasarkanResi($resi);
            if (!$permohonan || (int) ($permohonan['approve'] ?? 0) !== 2) {
                return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                    ->with('pesan_form', ['tipe' => 'danger', 'teks' => 'Permohonan tidak ditemukan atau belum disetujui SIMAPAN.']);
            }

            $portal = $dbSimapan->cariIdentitasPortal($resi) ?? [];
            $namaServer = trim((string) ($portal['nama_pemohon'] ?? ''));
            if ($namaServer === '') $namaServer = trim((string) ($permohonan['nama_pemohon'] ?? ''));
            $mobileServer = trim((string) ($portal['telepon_pemohon'] ?? ''));
            if ($mobileServer === '') $mobileServer = trim((string) ($permohonan['telepon_pemohon'] ?? ''));

            // Nama pemohon wajib berasal dari SIMAPAN, bukan dari input browser.
            $nama = $namaServer;
            $genderId = (int) $this->request->getPost('gender_id');
            $umurId = (int) $this->request->getPost('umur_id');
            $pendidikanId = (int) $this->request->getPost('pendidikan_id');
            $pekerjaanId = (int) $this->request->getPost('pekerjaan_id');

            $submissionAwal = $db->table('submission s')
                ->select('s.id, s.status')
                ->join('responden r', 'r.id = s.responden_id')
                ->where('r.nomor_resi', $resi)->get()->getRowArray();
            $sudahSetujuSebelumnya = $submissionAwal
                ? $db->table('persetujuan_disclaimer')->where('submission_id', $submissionAwal['id'])->countAllResults() > 0
                : false;

            $errors = [];
            if ($nama === '' || mb_strlen($nama) > 200) $errors['nama_pemohon'] = 'Nama pemohon tidak tersedia dari SIMAPAN. Silakan hubungi petugas.';
            $umurWajib = $db->table('master_umur')->where('aktif', 1)->countAllResults() > 0;
            if ($umurWajib && $umurId < 1) {
                $errors['umur_id'] = 'Umur wajib dipilih.';
            }
            if ($umurId > 0 && !$db->table('master_umur')->where(['id' => $umurId, 'aktif' => 1])->countAllResults()) {
                $errors['umur_id'] = 'Pilihan umur tidak tersedia atau sudah dinonaktifkan.';
            }

            $umurMaster = $umurId > 0
                ? $db->table('master_umur')->where(['id' => $umurId, 'aktif' => 1])->get()->getRowArray()
                : null;

            foreach ([
                'gender_id' => [$genderId, 'master_gender'],
                'pendidikan_id' => [$pendidikanId, 'master_pendidikan'],
                'pekerjaan_id' => [$pekerjaanId, 'master_pekerjaan'],
            ] as $field => [$id, $table]) {
                if ($id < 1 || !$db->table($table)->where(['id' => $id, 'aktif' => 1])->countAllResults()) {
                    $errors[$field] = 'Pilih data yang tersedia dan masih aktif.';
                }
            }

            $tersedia = [];
            foreach ($dbModel->surveiTersedia() as $s) {
                if (!isset($tersedia[$s['kode']])) $tersedia[$s['kode']] = $s;
            }
            $disclaimer = $dbModel->disclaimerAktif();
            if (!$disclaimer) $errors['disclaimer'] = 'Disclaimer belum tersedia atau belum diaktifkan oleh Admin.';
            if (!$sudahSetujuSebelumnya && (string) $this->request->getPost('setuju_disclaimer') !== '1') {
                $errors['setuju_disclaimer'] = 'Persetujuan disclaimer wajib diberikan.';
            }
            if ($errors) {
                return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                    ->with('pesan_form', ['tipe' => 'warning', 'teks' => implode(' ', array_values($errors))]);
            }

            $db->transBegin();
            $transaksiMulai = true;
            $responden = $db->table('responden')->where('nomor_resi', $resi)->get()->getRowArray();
            if (!$responden) {
                $db->table('responden')->insert([
                    'nomor_resi' => $resi,
                    'nama' => $nama,
                    'mobile' => $mobileServer !== '' ? $mobileServer : null,
                    'gender_id' => $genderId,
                    'umur_id' => $umurId > 0 ? $umurId : null,
                    'umur_snapshot' => $umurMaster['nama'] ?? null,
                    'pendidikan_id' => $pendidikanId,
                    'pekerjaan_id' => $pekerjaanId,
                ]);
                $respondenId = (int) $db->insertID();
            } else {
                $respondenId = (int) $responden['id'];
                $submissionKunci = $db->table('submission')
                    ->where('responden_id', $respondenId)->get()->getRowArray();
                if ($submissionKunci) {
                    if ($submissionKunci['status'] !== 'AKTIF') {
                        throw new \RuntimeException('Submission ini telah diarsipkan dan tidak dapat diubah.');
                    }
                    $surveiSudahDikirim = $db->table('pengisian_survei')
                        ->where('submission_id', $submissionKunci['id'])
                        ->where('status', 'SELESAI')->countAllResults() > 0;
                    $sudahAdaJawaban = $db->table('jawaban j')
                        ->join('pengisian_survei ps', 'ps.id = j.pengisian_survei_id')
                        ->where('ps.submission_id', $submissionKunci['id'])->countAllResults() > 0;
                    if ($surveiSudahDikirim || $sudahAdaJawaban) {
                        throw new \RuntimeException('Identitas tidak dapat diubah karena sudah ada survei yang dikirim.');
                    }
                }
                $db->table('responden')->where('id', $respondenId)->update([
                    'nama' => $nama,
                    'mobile' => $mobileServer !== '' ? $mobileServer : null,
                    'gender_id' => $genderId,
                    'umur_id' => $umurId > 0 ? $umurId : null,
                    'umur_snapshot' => $umurMaster['nama'] ?? null,
                    'pendidikan_id' => $pendidikanId,
                    'pekerjaan_id' => $pekerjaanId,
                ]);
            }

            $submission = $db->table('submission')->where('responden_id', $respondenId)->get()->getRowArray();
            if (!$submission) {
                $submissionId = $this->buatUuid();
                $db->table('submission')->insert([
                    'id' => $submissionId,
                    'responden_id' => $respondenId,
                    'status' => 'AKTIF',
                ]);
            } else {
                $submissionId = (string) $submission['id'];
                if ($submission['status'] !== 'AKTIF') {
                    throw new \RuntimeException('Submission ini telah diarsipkan dan tidak dapat digunakan untuk pengisian baru.');
                }
            }

            $sudahSetuju = $db->table('persetujuan_disclaimer')
                ->where('submission_id', $submissionId)->countAllResults() > 0;
            if (!$sudahSetuju) {
                $db->table('persetujuan_disclaimer')->insert([
                    'submission_id' => $submissionId,
                    'versi_disclaimer_id' => (int) $disclaimer['id'],
                    'status_setuju' => 1,
                    'ip_address' => $this->request->getIPAddress(),
                ]);
            }

            $jumlahPengisian = $db->table('pengisian_survei')
                ->where('submission_id', $submissionId)->countAllResults();
            if ($jumlahPengisian === 0) {
                foreach ($tersedia as $survei) {
                    $db->table('pengisian_survei')->insert([
                        'submission_id' => $submissionId,
                        'jenis_survei_id' => (int) $survei['jenis_survei_id'],
                        'versi_instrumen_id' => (int) $survei['versi_instrumen_id'],
                        'status' => 'BELUM_MULAI',
                    ]);
                }
            }

            if (!$db->transStatus()) throw new \RuntimeException('Transaksi penyimpanan gagal.');
            $db->transCommit();

            // Setelah identitas tersimpan, langsung arahkan ke tahap survei pertama yang belum selesai.
            $tahapPertama = $db->table('pengisian_survei')
                ->where('submission_id', $submissionId)
                ->where('status !=', 'SELESAI')
                ->orderBy('jenis_survei_id', 'ASC')
                ->get()->getRowArray();

            if ($tahapPertama) {
                return redirect()->to(site_url('survei/isi/' . (int) $tahapPertama['id'] . '?resi=' . rawurlencode($resi)))
                    ->with('pesan_form', ['tipe' => 'success', 'teks' => 'Identitas berhasil disimpan. Silakan lanjutkan pengisian survei.']);
            }

            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'warning', 'teks' => 'Identitas berhasil disimpan, tetapi belum ada tahap survei aktif yang dapat diisi.']);
        } catch (Throwable $e) {
            if ($transaksiMulai) $db->transRollback();
            log_message('error', 'Simpan identitas responden publik: ' . $e->getMessage());
            $pesan = str_contains($e->getMessage(), 'sudah pernah dimulai')
                || str_contains($e->getMessage(), 'diarsipkan')
                || str_contains($e->getMessage(), 'Identitas tidak dapat diubah')
                ? $e->getMessage()
                : 'Data belum dapat disimpan. Periksa kembali data atau hubungi petugas.';
            return redirect()->to(site_url('survei?resi=' . rawurlencode($resi)))
                ->with('pesan_form', ['tipe' => 'warning', 'teks' => $pesan]);
        }
    }

    private function buatUuid(): string
    {
        $b = random_bytes(16);
        $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
        $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);
        $h = bin2hex($b);
        return substr($h, 0, 8) . '-' . substr($h, 8, 4) . '-' . substr($h, 12, 4) . '-' . substr($h, 16, 4) . '-' . substr($h, 20);
    }
}
