<?php

namespace App\Controllers;

use App\Models\LogAktivitasModel;
use CodeIgniter\Database\BaseConnection;
use Throwable;

/** Pengelolaan versi disclaimer; isi versi lama tidak pernah ditimpa. */
class Disclaimer extends BaseController
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function index()
    {
        return view('disclaimer/index', ['judul' => 'Disclaimer']);
    }

    /** Membersihkan HTML editor dengan daftar tag dan atribut yang diizinkan. */
    private function bersihkanIsi(string $html): string
    {
        $html = trim($html);
        if ($html === '') return '';
        if (!class_exists(\\DOMDocument::class)) {
            return nl2br(esc(strip_tags($html)), false);
        }

        $dokumen = new \\DOMDocument('1.0', 'UTF-8');
        $sebelumnya = libxml_use_internal_errors(true);
        $dokumen->loadHTML('<?xml encoding="UTF-8"><div id="wadah-disclaimer">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($sebelumnya);
        $wadah = $dokumen->getElementById('wadah-disclaimer');
        if (!$wadah) return nl2br(esc(strip_tags($html)), false);

        $tagDiizinkan = ['p','br','strong','b','em','i','u','s','ol','ul','li','h1','h2','h3','h4','blockquote','table','thead','tbody','tfoot','tr','td','th','a','hr'];
        $bersihkanNode = function (\\DOMNode $induk) use (&$bersihkanNode, $tagDiizinkan): void {
            for ($anak = $induk->firstChild; $anak;) {
                $berikut = $anak->nextSibling;
                if ($anak instanceof \\DOMElement) {
                    $tag = strtolower($anak->tagName);
                    if (in_array($tag, ['script','style','iframe','object','embed','svg','math','form','input','button'], true)) {
                        $induk->removeChild($anak);
                    } elseif (!in_array($tag, $tagDiizinkan, true)) {
                        $bersihkanNode($anak);
                        while ($anak->firstChild) $induk->insertBefore($anak->firstChild, $anak);
                        $induk->removeChild($anak);
                    } else {
                        $href = $tag === 'a' ? trim($anak->getAttribute('href')) : '';
                        while ($anak->attributes->length) $anak->removeAttributeNode($anak->attributes->item(0));
                        if ($tag === 'a' && preg_match('#^https?://#i', $href)) {
                            $anak->setAttribute('href', $href);
                            $anak->setAttribute('target', '_blank');
                            $anak->setAttribute('rel', 'noopener noreferrer');
                        }
                        $bersihkanNode($anak);
                    }
                } elseif ($anak->nodeType !== XML_TEXT_NODE) {
                    $induk->removeChild($anak);
                }
                $anak = $berikut;
            }
        };
        $bersihkanNode($wadah);
        $hasil = '';
        foreach ($wadah->childNodes as $anak) $hasil .= $dokumen->saveHTML($anak);
        return trim($hasil);
    }

    /** Halaman publik untuk membaca versi disclaimer yang sedang aktif. */
    public function publik()
    {
        $versi = $this->db->table('versi_disclaimer')
            ->select('nomor_versi, isi, dibuat_pada')
            ->where('aktif', 1)
            ->orderBy('nomor_versi', 'DESC')
            ->get()->getRowArray();

        return view('disclaimer/publik', [
            'judul' => 'Disclaimer Survei DPMPTSP',
            'versi' => $versi ? array_merge($versi, ['isi_aman' => $this->bersihkanIsi((string) $versi['isi'])]) : null,
        ]);
    }

    public function daftar()
    {
        $items = $this->db->table('versi_disclaimer')
            ->select('id, nomor_versi, isi, aktif, dibuat_oleh, dibuat_pada')
            ->orderBy('nomor_versi', 'DESC')
            ->get()->getResultArray();

        foreach ($items as &$item) {
            $item['isi_aman'] = $this->bersihkanIsi((string) $item['isi']);
        }
        unset($item);

        return $this->ok('Riwayat disclaimer berhasil dimuat.', ['items' => $items]);
    }

    /** Membuat versi baru sebagai DRAFT/nonaktif. */
    public function simpan()
    {
        $isi = $this->bersihkanIsi((string) $this->request->getPost('isi'));
        $teksIsi = trim(html_entity_decode(strip_tags($isi), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($teksIsi === '' || mb_strlen($teksIsi) > 20000) {
            return $this->gagal('Isi disclaimer wajib diisi dan maksimal 20.000 karakter.', 422, [
                'isi' => 'Isi disclaimer wajib diisi dan tidak boleh hanya berupa format kosong (maksimal 20.000 karakter).',
            ]);
        }

        $db = $this->db;
        $db->transBegin();
        try {
            $terakhir = $db->table('versi_disclaimer')
                ->selectMax('nomor_versi', 'nomor_versi')->get()->getRowArray();
            $nomor = ((int) ($terakhir['nomor_versi'] ?? 0)) + 1;

            $db->table('versi_disclaimer')->insert([
                'nomor_versi' => $nomor,
                'isi' => $isi,
                'aktif' => 0,
                'dibuat_oleh' => session()->get('pengguna_id'),
            ]);
            $id = (int) $db->insertID();
            (new LogAktivitasModel())->catat('BUAT_VERSI', 'DISCLAIMER', null, [
                'id' => $id, 'nomor_versi' => $nomor, 'aktif' => 0,
            ]);

            if (!$db->transStatus()) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $db->transCommit();
            return $this->ok('Versi disclaimer ' . $nomor . ' berhasil dibuat sebagai draft.', ['id' => $id]);
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Buat versi disclaimer: ' . $e->getMessage());
            return $this->gagal('Versi disclaimer gagal dibuat.', 500);
        }
    }

    /** Aktivasi versi baru otomatis menonaktifkan versi yang sebelumnya aktif. */
    public function ubahStatus(int $id)
    {
        $versi = $this->db->table('versi_disclaimer')->where('id', $id)->get()->getRowArray();
        if (!$versi) {
            return $this->gagal('Versi disclaimer tidak ditemukan.', 404);
        }

        $akanAktif = (int) $versi['aktif'] !== 1;
        $db = $this->db;
        $db->transBegin();
        try {
            if ($akanAktif) {
                $db->table('versi_disclaimer')->where('aktif', 1)->update(['aktif' => 0]);
            }
            $db->table('versi_disclaimer')->where('id', $id)->update(['aktif' => $akanAktif ? 1 : 0]);

            (new LogAktivitasModel())->catat(
                $akanAktif ? 'AKTIFKAN' : 'NONAKTIFKAN',
                'DISCLAIMER',
                ['id' => $id, 'nomor_versi' => $versi['nomor_versi'], 'aktif' => (int) $versi['aktif']],
                ['id' => $id, 'nomor_versi' => $versi['nomor_versi'], 'aktif' => $akanAktif ? 1 : 0]
            );

            if (!$db->transStatus()) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $db->transCommit();
            return $this->ok($akanAktif
                ? 'Versi disclaimer berhasil diaktifkan. Versi aktif sebelumnya dinonaktifkan.'
                : 'Versi disclaimer dinonaktifkan.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Ubah status disclaimer: ' . $e->getMessage());
            return $this->gagal('Status disclaimer gagal diperbarui.', 500);
        }
    }

    private function ok(string $pesan, array $data = [])
    {
        $data['csrf'] = csrf_hash();
        return $this->response->setJSON([
            'status' => true, 'pesan' => $pesan, 'data' => $data, 'validasi' => null,
        ]);
    }

    private function gagal(string $pesan, int $kode = 400, ?array $validasi = null)
    {
        return $this->response->setStatusCode($kode)->setJSON([
            'status' => false, 'pesan' => $pesan,
            'data' => ['csrf' => csrf_hash()], 'validasi' => $validasi,
        ]);
    }
}
