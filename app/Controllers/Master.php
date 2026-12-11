<?php
namespace App\Controllers;

use App\Models\LogAktivitasModel;
use CodeIgniter\Database\BaseConnection;
use Throwable;

/** CRUD AJAX master data aplikasi. */
class Master extends BaseController
{
    private BaseConnection $db;
    private array $master = [
        'gender'=>['tabel'=>'master_gender','label'=>'Gender'],
        'umur'=>['tabel'=>'master_umur','label'=>'Umur Responden'],
        'pekerjaan'=>['tabel'=>'master_pekerjaan','label'=>'Pekerjaan'],
        'pendidikan'=>['tabel'=>'master_pendidikan','label'=>'Pendidikan'],
        'status-responden'=>['tabel'=>'master_status_responden','label'=>'Status Responden'],
        'bidang'=>['tabel'=>'master_bidang','label'=>'Bidang'],
        'sektor'=>['tabel'=>'master_sektor','label'=>'Sektor'],
    ];
    public function __construct(){ $this->db=db_connect(); }
    public function index(){ return view('master/index',['judul'=>'Master Data']); }

    public function daftar(string $jenis)
    {
        $c=$this->konfig($jenis); if(!$c) return $this->gagal('Jenis master tidak dikenal.',404);
        if(!$this->db->tableExists($c['tabel'])) return $this->gagal('Tabel '.$c['tabel'].' belum tersedia. Jalankan SQL master terlebih dahulu.',409);
        $hal=max(1,(int)$this->request->getGet('halaman')); $per=10;
        $q=trim((string)$this->request->getGet('q')); $st=(string)$this->request->getGet('status');
        $b=$this->db->table($c['tabel'].' m');
        if($jenis==='sektor') $b->select('m.id,m.nama,m.aktif,m.bidang_id AS id_bidang,b.nama AS nama_bidang')->join('master_bidang b','b.id=m.bidang_id','left');
        else $b->select('m.id,m.nama,m.aktif');
        if($q!=='') $b->like('m.nama',$q);
        if($st==='0'||$st==='1') $b->where('m.aktif',(int)$st);
        $total=(clone $b)->countAllResults(false);
        $items=$jenis==='umur' ? $b->orderBy('m.urutan','ASC')->orderBy('m.id','ASC')->limit($per,($hal-1)*$per)->get()->getResultArray() : $b->orderBy('m.id','ASC')->limit($per,($hal-1)*$per)->get()->getResultArray();
        $opsi=[];
        if($jenis==='sektor' && $this->db->tableExists('master_bidang')) $opsi=$this->db->table('master_bidang')->select('id,nama')->where('aktif',1)->orderBy('nama')->get()->getResultArray();
        return $this->berhasil('Data berhasil dimuat.',['items'=>$items,'opsi_bidang'=>$opsi,'halaman'=>$hal,'per_halaman'=>$per,'total'=>$total,'jumlah_halaman'=>max(1,(int)ceil($total/$per))]);
    }

    public function simpan(string $jenis)
    {
        $c=$this->konfig($jenis); if(!$c) return $this->gagal('Jenis master tidak dikenal.',404);
        $t=$c['tabel']; if(!$this->db->tableExists($t)) return $this->gagal('Tabel master belum tersedia.',409);
        $id=(int)$this->request->getPost('id'); $nama=trim((string)$this->request->getPost('nama'));
        $aturan=['nama'=>'required|min_length[2]|max_length[150]']; $data=['nama'=>$nama];
        if($jenis==='umur'){
            $urutan=(int)$this->request->getPost('urutan');
            $data['urutan']=$urutan>0?$urutan:($id?(int)($this->db->table($t)->select('urutan')->where('id',$id)->get()->getRowArray()['urutan']??1):((int)$this->db->table($t)->selectMax('urutan')->get()->getRowArray()['urutan']+1));
        }
        if($jenis==='sektor'){
            $bidang=(int)$this->request->getPost('id_bidang');
            $aturan['id_bidang']='required|is_natural_no_zero';
            if($bidang<1 || !$this->db->table('master_bidang')->where(['id'=>$bidang,'aktif'=>1])->countAllResults()) return $this->gagal('Pilih Bidang yang aktif.',422,['id_bidang'=>'Bidang wajib dipilih dan harus aktif.']);
            $data['bidang_id']=$bidang;
        }
        if(!$this->validateData($this->request->getPost(),$aturan)) return $this->gagal('Periksa kembali isian master.',422,$this->validator->getErrors());
        $lama=$id?$this->db->table($t)->where('id',$id)->get()->getRowArray():null;
        if($id && !$lama) return $this->gagal('Data tidak ditemukan.',404);
        $duplikat=$this->db->table($t)->where('nama',$nama)->where('id !=',$id);
        if($jenis==='sektor') $duplikat->where('bidang_id',$bidang);
        if($duplikat->countAllResults()) return $this->gagal('Nama sudah digunakan.',422,['nama'=>'Nama sudah digunakan.']);
        $this->db->transBegin();
        try{
            if(!$id){$data['aktif']=1;$this->db->table($t)->insert($data);$id=(int)$this->db->insertID();}
            else $this->db->table($t)->where('id',$id)->update($data);
            $baru=$this->db->table($t)->where('id',$id)->get()->getRowArray();
            (new LogAktivitasModel())->catat($lama?'UBAH':'TAMBAH','MASTER_'.strtoupper(str_replace('-','_',$jenis)),$this->ringkas($lama),$this->ringkas($baru));
            if(!$this->db->transStatus()) throw new \RuntimeException('Transaksi gagal.');
            $this->db->transCommit(); return $this->berhasil('Data '.$c['label'].' berhasil disimpan.');
        }catch(Throwable $e){$this->db->transRollback();log_message('error','Simpan master '.$jenis.': '.$e->getMessage());return $this->gagal('Terjadi kesalahan saat menyimpan data.',500);}
    }

    public function ubahStatus(string $jenis,int $id)
    {
        $c=$this->konfig($jenis);if(!$c)return $this->gagal('Jenis master tidak dikenal.',404);
        $t=$c['tabel'];$lama=$this->db->table($t)->where('id',$id)->get()->getRowArray();if(!$lama)return $this->gagal('Data tidak ditemukan.',404);
        $aktif=(int)$lama['aktif']===1?0:1;
        if($jenis==='bidang' && !$aktif && $this->db->table('master_sektor')->where('bidang_id',$id)->where('aktif',1)->countAllResults())return $this->gagal('Nonaktifkan Sektor terkait terlebih dahulu.',422);
        $this->db->transBegin();
        try{$this->db->table($t)->where('id',$id)->update(['aktif'=>$aktif]);$baru=$this->db->table($t)->where('id',$id)->get()->getRowArray();
            (new LogAktivitasModel())->catat($aktif?'AKTIFKAN':'NONAKTIFKAN','MASTER_'.strtoupper(str_replace('-','_',$jenis)),$this->ringkas($lama),$this->ringkas($baru));
            if(!$this->db->transStatus())throw new \RuntimeException('Transaksi gagal.');$this->db->transCommit();return $this->berhasil($aktif?'Data diaktifkan.':'Data dinonaktifkan.');
        }catch(Throwable $e){$this->db->transRollback();log_message('error','Status master: '.$e->getMessage());return $this->gagal('Status gagal diperbarui.',500);}
    }

    public function hapus(string $jenis,int $id)
    {
        $c=$this->konfig($jenis);if(!$c)return $this->gagal('Jenis master tidak dikenal.',404);$t=$c['tabel'];
        $lama=$this->db->table($t)->where('id',$id)->get()->getRowArray();if(!$lama)return $this->gagal('Data tidak ditemukan.',404);
        $refs=$this->db->query("SELECT TABLE_NAME tabel,COLUMN_NAME kolom FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME=? AND REFERENCED_COLUMN_NAME='id'",[$t])->getResultArray();
        $dipakai=[];
        foreach($refs as $r){$n=$this->db->table($r['tabel'])->where($r['kolom'],$id)->countAllResults();if($n)$dipakai[]=$r['tabel'].' ('.$n.')';}
        if($t==='master_bidang' && $this->db->tableExists('master_sektor')){$n=$this->db->table('master_sektor')->where('bidang_id',$id)->countAllResults();if($n)$dipakai[]='master_sektor ('.$n.')';}
        if($dipakai)return $this->gagal('Data masih direferensikan: '.implode(', ',$dipakai).'. Nonaktifkan agar histori terjaga.',422);
        $this->db->transBegin();
        try{$this->db->table($t)->where('id',$id)->delete();(new LogAktivitasModel())->catat('HAPUS','MASTER_'.strtoupper(str_replace('-','_',$jenis)),$this->ringkas($lama),null);
            if(!$this->db->transStatus())throw new \RuntimeException('Transaksi gagal.');$this->db->transCommit();return $this->berhasil('Data berhasil dihapus.');
        }catch(Throwable $e){$this->db->transRollback();log_message('error','Hapus master: '.$e->getMessage());return $this->gagal('Data tidak dapat dihapus.',500);}
    }
    public function daftarJenisSurvei()
    {
        if (!$this->db->tableExists('jenis_survei')) return $this->gagal('Tabel jenis_survei belum tersedia.', 409);
        $items = $this->db->table('jenis_survei')
            ->select('id, kode, nama, aktif')
            ->whereIn('kode', ['SKM', 'SPKP', 'SPAK'])
            ->orderBy('id', 'ASC')->get()->getResultArray();

        foreach ($items as &$item) {
            $versiTerakhir = $this->db->table('versi_instrumen')
                ->select('status')->where('jenis_survei_id', $item['id'])
                ->orderBy('nomor_versi', 'DESC')->get()->getRowArray();
            $item['status_instrumen'] = $versiTerakhir['status'] ?? 'BELUM ADA';
        }
        unset($item);

        return $this->berhasil('Status jenis survei berhasil dimuat.', ['items' => $items]);
    }

    public function ubahStatusJenisSurvei(int $id)
    {
        if (!$this->db->tableExists('jenis_survei')) return $this->gagal('Tabel jenis_survei belum tersedia.', 409);
        $lama = $this->db->table('jenis_survei')->where('id', $id)
            ->whereIn('kode', ['SKM', 'SPKP', 'SPAK'])->get()->getRowArray();
        if (!$lama) return $this->gagal('Jenis survei tidak ditemukan.', 404);

        $aktif = (int) $lama['aktif'] === 1 ? 0 : 1;
        if ($aktif === 1) {
            $versiAktif = $this->db->table('versi_instrumen')
                ->where('jenis_survei_id', $id)->where('status', 'AKTIF')->countAllResults();
            if (!$versiAktif) return $this->gagal('Jenis survei belum dapat diaktifkan karena belum memiliki instrumen berstatus AKTIF.', 422);
        }

        $this->db->transBegin();
        try {
            $this->db->table('jenis_survei')->where('id', $id)->update(['aktif' => $aktif]);
            $baru = $this->db->table('jenis_survei')->where('id', $id)->get()->getRowArray();
            (new LogAktivitasModel())->catat(
                $aktif ? 'AKTIFKAN_JENIS_SURVEI' : 'NONAKTIFKAN_JENIS_SURVEI',
                'MASTER_JENIS_SURVEI',
                $this->ringkas($lama),
                $this->ringkas($baru)
            );
            if (!$this->db->transStatus()) throw new \RuntimeException('Transaksi gagal.');
            $this->db->transCommit();
            return $this->berhasil($aktif ? 'Jenis survei berhasil diaktifkan.' : 'Jenis survei berhasil dinonaktifkan.');
        } catch (Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Ubah status jenis survei: ' . $e->getMessage());
            return $this->gagal('Status jenis survei gagal diperbarui.', 500);
        }
    }

    private function konfig(string $jenis):?array{return $this->master[$jenis]??null;}
    private function ringkas(?array $a):?array{if($a===null)return null;unset($a['created_at'],$a['updated_at'],$a['dibuat_pada'],$a['diperbarui_pada']);return $a;}
    private function berhasil(string $pesan,array $data=[]){$data['csrf']=csrf_hash();return $this->response->setJSON(['status'=>true,'pesan'=>$pesan,'data'=>$data,'validasi'=>null]);}
    private function gagal(string $pesan,int $kode=400,?array $validasi=null){return $this->response->setStatusCode($kode)->setJSON(['status'=>false,'pesan'=>$pesan,'data'=>['csrf'=>csrf_hash()],'validasi'=>$validasi]);}
}
