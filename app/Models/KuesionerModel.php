<?php
namespace App\Models;
use CodeIgniter\Model;

/** Model akses data Kuesioner. */
class KuesionerModel extends Model
{
    protected $table='jenis_survei'; protected $primaryKey='jenis_survei_id'; protected $returnType='array'; protected $allowedFields=['kode','nama','aktif','urutan']; protected $useTimestamps=false;
    public function koneksi(){return $this->db;}
    public function jenisByKode(string $kode):?array{return $this->db->table('jenis_survei')->where('kode',$kode)->get()->getRowArray();}
    public function jenisById(int $id):?array{return $this->db->table('jenis_survei')->where('jenis_survei_id',$id)->get()->getRowArray();}
    public function daftarVersi(int $id):array{return $this->db->table('versi_instrumen')->where('jenis_survei_id',$id)->orderBy('versi_instrumen_id','DESC')->get()->getResultArray();}
    public function versiTerakhir(int $id):?array{return $this->db->table('versi_instrumen')->where('jenis_survei_id',$id)->orderBy('versi_instrumen_id','DESC')->get()->getRowArray();}
    public function versiById(int $id,?int $jenis=null):?array{$b=$this->db->table('versi_instrumen')->where('versi_instrumen_id',$id);if($jenis!==null)$b->where('jenis_survei_id',$jenis);return $b->get()->getRowArray();}
    public function nomorVersiBerikutnya(int $id):string{$v=$this->versiTerakhir($id);if(!$v)return '1.0';$a=explode('.',(string)$v['nomor_versi']);return max(1,(int)($a[0]??1)).'.'.((int)($a[1]??0)+1);}
    public function buatVersi(array $d):int{$this->db->table('versi_instrumen')->insert($d);return (int)$this->db->insertID();}
    public function ubahVersi(int $id,array $d):void{$this->db->table('versi_instrumen')->where('versi_instrumen_id',$id)->update($d);}
    public function arsipkanVersiAktif(int $id):void{$this->db->table('versi_instrumen')->where('jenis_survei_id',$id)->where('status','aktif')->update(['status'=>'arsip']);}
    public function daftarPertanyaan(int $id):array{$a=$this->db->table('pertanyaan')->where('versi_instrumen_id',$id)->orderBy('urutan')->orderBy('pertanyaan_id')->get()->getResultArray();foreach($a as &$p)$p['pilihan']=$this->db->table('pilihan_jawaban')->where('pertanyaan_id',$p['pertanyaan_id'])->orderBy('urutan')->get()->getResultArray();return $a;}
    public function pertanyaanById(int $id,?int $versi=null):?array{$b=$this->db->table('pertanyaan')->where('pertanyaan_id',$id);if($versi!==null)$b->where('versi_instrumen_id',$versi);$p=$b->get()->getRowArray();if($p)$p['pilihan']=$this->db->table('pilihan_jawaban')->where('pertanyaan_id',$id)->orderBy('urutan')->get()->getResultArray();return $p;}
    public function buatPertanyaan(array $d):int{$this->db->table('pertanyaan')->insert($d);return (int)$this->db->insertID();}
    public function ubahPertanyaan(int $id,array $d):void{unset($d['versi_instrumen_id']);$this->db->table('pertanyaan')->where('pertanyaan_id',$id)->update($d);}
    public function urutanBerikutnya(int $id):int{$r=$this->db->table('pertanyaan')->selectMax('urutan')->where('versi_instrumen_id',$id)->get()->getRowArray();return (int)($r['urutan']??0)+1;}
    public function aturUrutan(int $id,int $urutan):void{$this->db->table('pertanyaan')->where('pertanyaan_id',$id)->update(['urutan'=>$urutan]);}
    public function hapusPilihanPertanyaan(int $id):void{$this->db->table('pilihan_jawaban')->where('pertanyaan_id',$id)->delete();}
    public function buatPilihan(array $d):void{$this->db->table('pilihan_jawaban')->insert($d);}
    public function hapusPertanyaan(int $id):void{$this->db->table('pertanyaan')->where('pertanyaan_id',$id)->delete();}
    public function salinPertanyaan(int $asal,int $tujuan):void{foreach($this->daftarPertanyaan($asal) as $p){$lama=(int)$p['pertanyaan_id'];unset($p['pertanyaan_id'],$p['pilihan']);$p['versi_instrumen_id']=$tujuan;$this->db->table('pertanyaan')->insert($p);$baru=(int)$this->db->insertID();foreach($this->db->table('pilihan_jawaban')->where('pertanyaan_id',$lama)->orderBy('urutan')->get()->getResultArray() as $o){unset($o['pilihan_jawaban_id']);$o['pertanyaan_id']=$baru;$this->db->table('pilihan_jawaban')->insert($o);}}}
    public function pertanyaanSudahDipakai(int $id):bool{if(!$this->db->tableExists('jawaban'))return false;$f=$this->db->getFieldNames('jawaban');return in_array('pertanyaan_id',$f,true)&&$this->db->table('jawaban')->where('pertanyaan_id',$id)->countAllResults()>0;}
}
