<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

/** Akses data publik responden, master, disclaimer, dan instrumen aktif. */
class RespondenSurveiModel
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function opsiMaster(string $jenis): array
    {
        $tabel = [
            'gender' => 'master_gender',
            'umur' => 'master_umur',
            'pendidikan' => 'master_pendidikan',
            'pekerjaan' => 'master_pekerjaan',
        ][$jenis] ?? null;

        if ($tabel === null || !$this->db->tableExists($tabel)) {
            return [];
        }

        $builder = $this->db->table($tabel)
            ->select('id, nama')
            ->where('aktif', 1);

        if (in_array($jenis, ['pendidikan', 'pekerjaan', 'umur'], true)) {
            $builder->orderBy('urutan', 'ASC');
        }
        return $builder->orderBy('nama', 'ASC')->get()->getResultArray();
    }

    /** Satu versi AKTIF per jenis survei yang status jenisnya juga aktif. */
    public function surveiTersedia(): array
    {
        return $this->db->table('jenis_survei j')
            ->select('j.id AS jenis_survei_id, j.kode, j.nama, v.id AS versi_instrumen_id, v.nomor_versi')
            ->join('versi_instrumen v', 'v.jenis_survei_id = j.id AND v.status = \'AKTIF\'')
            ->where('j.aktif', 1)
            ->orderBy('j.id', 'ASC')
            ->orderBy('v.nomor_versi', 'DESC')
            ->get()->getResultArray();
    }

    /** Menghasilkan HTML disclaimer aman untuk ditampilkan pada halaman publik. */
    private function sanitasiHtmlDisclaimer(string $html): string
    {
        $html = trim($html);
        if ($html === '') return '';
        if (!class_exists('DOMDocument')) {
            return nl2br(esc(strip_tags($html)), false);
        }

        $dokumen = new \DOMDocument('1.0', 'UTF-8');
        $sebelumnya = libxml_use_internal_errors(true);
        $dokumen->loadHTML('<?xml encoding="UTF-8"><div id="wadah-disclaimer">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($sebelumnya);
        $wadah = $dokumen->getElementById('wadah-disclaimer');
        if (!$wadah) return nl2br(esc(strip_tags($html)), false);

        $tagDiizinkan = ['p','br','strong','b','em','i','u','s','ol','ul','li','h1','h2','h3','h4','blockquote','table','thead','tbody','tfoot','tr','td','th','a','hr'];
        $bersihkanNode = function (\DOMNode $induk) use (&$bersihkanNode, $tagDiizinkan): void {
            for ($anak = $induk->firstChild; $anak;) {
                $berikut = $anak->nextSibling;
                if ($anak instanceof \DOMElement) {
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

    public function disclaimerAktif(): ?array
    {
        $versi = $this->db->table('versi_disclaimer')
            ->select('id, nomor_versi, isi')
            ->where('aktif', 1)
            ->orderBy('nomor_versi', 'DESC')
            ->get()->getRowArray();

        if ($versi) {
            $versi['isi_aman'] = $this->sanitasiHtmlDisclaimer((string) $versi['isi']);
        }
        return $versi;
    }

    public function koneksi(): BaseConnection
    {
        return $this->db;
    }
}
