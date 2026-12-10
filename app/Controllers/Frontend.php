<?php

namespace App\Controllers;

use App\Models\SimapanPemohonModel;
use RuntimeException;
use Throwable;

/** Dashboard publik dan pemeriksaan nomor resi untuk akses survei. */
class Frontend extends BaseController
{
    public function index()
    {
        $data = [
            'judul' => 'Hasil Survei DPMPTSP',
            'resi' => '',
            'hasilResi' => null,
            'pesanResi' => null,
        ];

        $resi = trim((string) $this->request->getGet('resi'));
        if ($resi === '') {
            return view('frontend/dashboard', $data);
        }

        $data['resi'] = $resi;
        if (strlen($resi) > 20 || !preg_match('/^[A-Za-z0-9._\/-]+$/', $resi)) {
            $data['pesanResi'] = ['tipe' => 'danger', 'teks' => 'Format nomor resi tidak valid.'];
            return view('frontend/dashboard', $data);
        }

        try {
            $permohonan = (new SimapanPemohonModel())->cariBerdasarkanResi($resi);

            if (!$permohonan) {
                $data['pesanResi'] = ['tipe' => 'danger', 'teks' => 'Nomor resi tidak terdaftar di SIMAPAN.'];
                return view('frontend/dashboard', $data);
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
                return view('frontend/dashboard', $data);
            }

            $data['hasilResi'] = [
                'no_resi' => $permohonan['no_resi'],
                'permohonan_id' => $permohonan['permohonan_id'],
                'nama_pemohon' => trim((string) ($permohonan['nama_pemohon'] ?? '')),
                'telepon_pemohon' => trim((string) ($permohonan['telepon_pemohon'] ?? '')),
                'nama_perizinan' => trim((string) ($permohonan['nama_perizinan'] ?? '')),
                'kode_izin' => trim((string) ($permohonan['kode_izin'] ?? '')),
                'trsektor_id' => $permohonan['trsektor_id'],
            ];

            $data['pesanResi'] = [
                'tipe' => $data['hasilResi']['nama_pemohon'] === '' ? 'warning' : 'success',
                'teks' => $data['hasilResi']['nama_pemohon'] === ''
                    ? 'Permohonan ditemukan dan disetujui, tetapi identitas pemohon tidak ditemukan pada relasi yang digunakan aplikasi SKM lama.'
                    : 'Nomor resi ditemukan dan persetujuan SIMAPAN telah terpenuhi.',
            ];
        } catch (RuntimeException $e) {
            log_message('error', 'Pemeriksaan resi SIMAPAN: ' . $e->getMessage());
            $data['pesanResi'] = ['tipe' => 'warning', 'teks' => 'Relasi data permohonan SIMAPAN perlu diperiksa oleh petugas.'];
        } catch (Throwable $e) {
            log_message('error', 'Koneksi/pemeriksaan SIMAPAN gagal: ' . $e->getMessage());
            $data['pesanResi'] = ['tipe' => 'danger', 'teks' => 'Data SIMAPAN belum dapat diakses. Silakan coba kembali beberapa saat lagi.'];
        }

        return view('frontend/dashboard', $data);
    }
}
