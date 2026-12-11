<?= $this->extend('layout/utama') ?>
<?= $this->section('css') ?>
<style>
.kuesioner-tabs{gap:.5rem}.kuesioner-tabs .nav-link{border:1px solid #e3eaf1;background:#fff;color:#43546a;border-radius:10px}.kuesioner-tabs .nav-link.active{background:#102b49;color:#fff;border-color:#102b49}
.kartu-pertanyaan{border:1px solid #e6edf4;border-radius:12px;background:#fff}.nomor-pertanyaan{width:34px;height:34px;display:grid;place-items:center;border-radius:10px;background:#eaf7fb;color:#087e9b;font-weight:700}.opsi-baris{display:flex;align-items:center;gap:.5rem;margin-bottom:.5rem} .opsi-baris input{flex:1;min-width:0}.opsi-baris .tombol-hapus-opsi{flex:0 0 auto}.aksi-pilihan{display:flex;gap:.5rem;flex-wrap:wrap;margin-top:.75rem}
</style>
<?= $this->endSection() ?>
<?= $this->section('konten') ?>
<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Kelola pertanyaan dan pilihan jawaban. Kuesioner yang sudah diterbitkan tidak diedit langsung; buat versi baru agar histori jawaban tetap terjaga.</div>
<div class="card border-0 shadow-sm"><div class="card-body">
<ul class="nav nav-pills kuesioner-tabs mb-4" id="tabJenis"><li class="nav-item"><button class="nav-link active" data-kode="SKM">SKM</button></li><li class="nav-item"><button class="nav-link" data-kode="SPKP">SPKP</button></li><li class="nav-item"><button class="nav-link" data-kode="SPAK">SPAK</button></li></ul>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h5 id="judulJenis" class="fw-semibold mb-1">Kuesioner SKM</h5><small id="deskripsiJenis" class="text-secondary"></small></div><button id="buatVersi" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Versi Baru</button></div>
<div class="row g-2 align-items-end mb-4"><div class="col-md-8"><label class="form-label" for="pilihVersi">Versi Kuesioner</label><select id="pilihVersi" class="form-select"><option value="">Belum ada versi</option></select></div><div class="col-md-4 d-flex gap-2"><span id="statusVersi" class="badge text-bg-secondary align-self-center">Belum tersedia</span><button id="aksiPublikasi" class="btn btn-success ms-auto" disabled><i class="bi bi-send me-1"></i>Terbitkan</button>
<button id="hapusVersi" class="btn btn-outline-danger" type="button" hidden><i class="bi bi-trash me-1"></i>Hapus Versi</button></div></div>
<div id="areaEditor" class="d-none"><div class="d-flex justify-content-between align-items-center mb-3"><div><h6 class="fw-semibold mb-0">Daftar Pertanyaan</h6><small id="aturanPilihan" class="text-secondary"></small></div><button id="tambahPertanyaan" class="btn btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pertanyaan</button></div><div id="daftarPertanyaan" class="d-grid gap-3"></div></div>
<div id="kosongKuesioner" class="text-center text-secondary py-5"><i class="bi bi-clipboard2-plus fs-1 d-block mb-2"></i>Belum ada versi Kuesioner. Klik Buat Versi Baru.</div>
</div></div>
<div class="modal fade" id="modalVersi" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form id="formVersi"><?= csrf_field() ?><div class="modal-header"><h5 class="modal-title">Buat Versi Kuesioner</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><label class="form-label" for="judulVersi">Judul</label><input class="form-control" id="judulVersi" name="judul" maxlength="150" required><small class="text-secondary">Pertanyaan dari versi terakhir akan disalin jika tersedia.</small></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Buat Draft</button></div></form></div></div></div>
<div class="modal fade" id="modalPertanyaan" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><form id="formPertanyaan" class="d-flex flex-column overflow-hidden" style="max-height: min(90vh, 900px);"><?= csrf_field() ?><div class="modal-header flex-shrink-0"><h5 class="modal-title" id="judulModalPertanyaan">Tambah Pertanyaan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body overflow-auto flex-grow-1" style="min-height: 0; overscroll-behavior: contain;">
<input type="hidden" id="pertanyaanId" name="pertanyaan_id"><div class="mb-3"><label class="form-label" for="komponenPertanyaan">Komponen Penilaian</label><select class="form-select" id="komponenPertanyaan" name="komponen_penilaian_id" required><option value="">Pilih komponen penilaian</option></select><div class="invalid-feedback">Pilih komponen penilaian yang aktif.</div></div><div class="mb-3"><label class="form-label" for="kodePertanyaan">Kode (opsional)</label><input class="form-control" id="kodePertanyaan" name="kode_pertanyaan" maxlength="30" placeholder="Q1"></div>
<div class="mb-3"><label class="form-label" for="teksPertanyaan">Teks Pertanyaan</label><textarea class="form-control" id="teksPertanyaan" name="teks_pertanyaan" rows="3" maxlength="5000" required></textarea></div>
<div class="row g-3 mb-3"><div class="col-md-6"><label class="form-label" for="tipeJawaban">Jenis Jawaban</label><select class="form-select" id="tipeJawaban" name="tipe_jawaban"><option value="pilihan">Pilihan Kustom</option><option value="teks">Teks / Uraian</option></select></div><div class="col-md-3"><label class="form-label d-block">Wajib diisi</label><input class="form-check-input" type="checkbox" id="pertanyaanWajib" checked> Ya</div><div class="col-md-3"><label class="form-label d-block">Status</label><input class="form-check-input" type="checkbox" id="pertanyaanAktif" checked> Aktif</div></div>
<div id="areaPilihan"><div class="d-flex justify-content-between mb-2"><label class="form-label">Pilihan Jawaban</label><span id="jumlahPilihan" class="badge text-bg-info"></span></div><div id="daftarPilihan"></div><small class="text-secondary">Bobot otomatis mengikuti urutan pilihan. Bobot tidak diinput manual.</small><div class="text-danger small" data-error="pilihan"></div></div>
</div><div class="modal-footer flex-shrink-0 bg-white"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button id="simpanPertanyaan" class="btn btn-primary" type="submit">Simpan Pertanyaan</button></div></form></div></div></div>
<div class="toast-container position-fixed top-0 end-0 p-3"><div id="toastKuesioner" class="toast border-0 shadow"><div class="d-flex"><div id="isiToast" class="toast-body">Notifikasi</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div></div></div>
<?= $this->endSection() ?>
<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(()=>{
const base=<?= json_encode(site_url('kuesioner'),JSON_UNESCAPED_SLASHES) ?>,csrf=<?= json_encode(csrf_token()) ?>,meta=document.querySelector('meta[name="csrf-token"]'),mv=new bootstrap.Modal(document.getElementById('modalVersi')),mp=new bootstrap.Modal(document.getElementById('modalPertanyaan'));
const nama={SKM:'Survei Kepuasan Masyarakat',SPKP:'Survei Persepsi Kualitas Pelayanan',SPAK:'Survei Persepsi Anti Korupsi'};let kode='SKM',versi=null,versiList=[],pertanyaan=[],komponen=[],maks=4,dapatDiedit=false,dapatDihapus=false;
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
function toast(s,ok=true){document.getElementById('isiToast').textContent=s;document.getElementById('isiToast').className='toast-body '+(ok?'text-success':'text-danger');bootstrap.Toast.getOrCreateInstance(document.getElementById('toastKuesioner'),{delay:3500}).show()}
async function req(url,opt={}){let method=(opt.method||'GET').toUpperCase(),headers={'X-Requested-With':'XMLHttpRequest','Accept':'application/json',...(opt.headers||{})};if(method!=='GET'&&meta?.content)headers['X-CSRF-TOKEN']=meta.content;let r=await fetch(url,{...opt,credentials:'same-origin',headers}),h;try{h=await r.json()}catch(e){throw Error('Server tidak mengirim respons JSON.')}if(h.data?.csrf&&meta)meta.content=h.data.csrf;if(!r.ok||!h.status){let x=Error(h.pesan||'Permintaan gagal.');x.hasil=h;throw x}return h}
function renderKomponenPertanyaan(){const aktif=komponen.filter(k=>Number(k.aktif)===1);const s=document.getElementById('komponenPertanyaan');if(!s)return;s.innerHTML='<option value="">Pilih komponen penilaian</option>'+aktif.map(k=>'<option value="'+k.id+'">'+esc(k.nama_komponen)+'</option>').join('')}
function render(){let ada=!!versi,draft=versi?.status==='DRAF';document.getElementById('pilihVersi').innerHTML=versiList.length?versiList.map(v=>'<option value="'+v.versi_instrumen_id+'">Versi '+esc(v.nomor_versi)+' — '+esc(v.judul)+' ('+esc(v.status)+')</option>').join(''):'<option value="">Belum ada versi</option>';if(versi)document.getElementById('pilihVersi').value=versi.versi_instrumen_id;let st=document.getElementById('statusVersi');st.textContent=versi?({DRAF:'DRAFT',AKTIF:'AKTIF',NONAKTIF:'ARSIP'}[versi.status]||versi.status):'Belum tersedia';st.className='badge align-self-center '+(versi?.status==='AKTIF'?'text-bg-success':draft?'text-bg-warning':'text-bg-secondary');document.getElementById('areaEditor').classList.toggle('d-none',!ada);document.getElementById('kosongKuesioner').classList.toggle('d-none',ada);const tombolPublikasi=document.getElementById('aksiPublikasi');
const sedangAktif=versi?.status==='AKTIF';
tombolPublikasi.innerHTML=sedangAktif?'<i class="bi bi-x-circle me-1"></i>Batalkan Publikasi':'<i class="bi bi-send me-1"></i>Terbitkan';
tombolPublikasi.className='btn ms-auto '+(sedangAktif?'btn-outline-danger':'btn-success');
tombolPublikasi.disabled=sedangAktif?!ada:!(dapatDiedit&&(draft||versi?.status==='NONAKTIF'));document.getElementById('tambahPertanyaan').disabled=!dapatDiedit;const tombolHapus=document.getElementById('hapusVersi');tombolHapus.hidden=!dapatDihapus;tombolHapus.disabled=!dapatDihapus;document.getElementById('tambahPertanyaan').disabled=!dapatDiedit;document.getElementById('aturanPilihan').textContent='Jumlah pilihan fleksibel (minimal 2, maksimal 20). Bobot otomatis dari 1 hingga jumlah pilihan. Pertanyaan uraian tidak dihitung dalam indeks.';
let box=document.getElementById('daftarPertanyaan');box.innerHTML=pertanyaan.length?pertanyaan.map((p,i)=>'<div class="kartu-pertanyaan p-3" data-id="'+p.pertanyaan_id+'"><div class="d-flex gap-3 align-items-start"><span class="nomor-pertanyaan">'+(i+1)+'</span><div class="flex-grow-1"><div class="d-flex flex-wrap gap-2 mb-2"><strong>'+esc(p.kode_pertanyaan)+'</strong><span class="badge text-bg-info">'+(p.tipe_jawaban==='teks'?'Teks / Uraian':'Pilihan Kustom')+'</span><span class="badge '+(Number(p.aktif)?'text-bg-success':'text-bg-secondary')+'">'+(Number(p.aktif)?'Aktif':'Nonaktif')+'</span><span class="badge text-bg-light">'+(Number(p.wajib)?'Wajib':'Opsional')+'</span></div><div class="mb-2"><span class="badge rounded-pill text-bg-light border text-primary mb-2"><i class="bi bi-folder2-open me-1"></i>'+esc(p.nama_komponen_snapshot||'Komponen belum ditentukan')+'</span><div>'+esc(p.teks_pertanyaan)+'</div></div>'+(p.tipe_jawaban==='pilihan'?(p.pilihan||[]).map((o,i)=>'<span class="badge text-bg-light border me-1 mb-1">'+esc(o.teks_pilihan)+' · Bobot '+(i+1)+'</span>').join(''):'<small class="text-secondary">Jawaban berupa teks bebas.</small>')+'</div><div class="d-flex gap-1">'+(dapatDiedit?'<button class="btn btn-sm btn-outline-secondary" data-a="up" '+(!i?'disabled':'')+'><i class="bi bi-arrow-up"></i></button><button class="btn btn-sm btn-outline-secondary" data-a="down" '+(i===pertanyaan.length-1?'disabled':'')+'><i class="bi bi-arrow-down"></i></button><button class="btn btn-sm btn-outline-primary" data-a="edit"><i class="bi bi-pencil"></i></button><button class="btn btn-sm btn-outline-danger" data-a="delete"><i class="bi bi-trash"></i></button>':(versi?.status==='NONAKTIF'?'<span class="text-secondary small" title="Data tidak bisa diedit karena data survei terisi."><i class="bi bi-lock-fill me-1"></i>Terkunci</span>':''))+'</div></div></div>').join(''):'<div class="text-center text-secondary border rounded-3 py-5">Belum ada pertanyaan.</div>'}
async function muat(id=null){try{let h=await req(base+'/'+kode+'/data'+(id?'?versi_id='+id:''));versiList=h.data.versi||[];versi=h.data.versi_aktif||null;pertanyaan=h.data.pertanyaan||[];komponen=h.data.komponen||[];renderKomponenPertanyaan();dapatDiedit=!!h.data.dapat_diedit;dapatDihapus=!!h.data.dapat_dihapus;maks=Number(h.data.konfigurasi.opsi);document.getElementById('judulJenis').textContent='Kuesioner '+kode;document.getElementById('deskripsiJenis').textContent=nama[kode];render()}catch(e){toast(e.message,false)}}
document.getElementById('tabJenis').addEventListener('click',e=>{let b=e.target.closest('[data-kode]');if(!b)return;kode=b.dataset.kode;document.querySelectorAll('#tabJenis .nav-link').forEach(x=>x.classList.toggle('active',x===b));muat()});
document.getElementById('buatVersi').addEventListener('click',()=>{document.getElementById('judulVersi').value='Kuesioner '+kode;mv.show()});
document.getElementById('formVersi').addEventListener('submit',async e=>{e.preventDefault();let f=e.currentTarget,b=e.submitter;b.disabled=true;try{let tokenInput=f.querySelector('input[name="'+csrf+'"]');if(tokenInput&&meta?.content)tokenInput.value=meta.content;let h=await req(base+'/'+kode+'/versi/buat',{method:'POST',body:new FormData(f)});mv.hide();toast(h.pesan);muat(h.data.versi_instrumen_id)}catch(x){toast(x.message,false)}finally{b.disabled=false}});
document.getElementById('pilihVersi').addEventListener('change',e=>muat(e.target.value));
function perbaruiBobot(){
 const box=document.getElementById('daftarPilihan');
 [...box.querySelectorAll('.opsi-baris')].forEach((baris,i)=>{
   baris.querySelector('.label-bobot').textContent='Bobot '+(i+1);
   baris.querySelector('input').placeholder='Teks pilihan '+(i+1);
   baris.querySelector('.tombol-hapus-opsi').disabled=box.querySelectorAll('.opsi-baris').length<=2;
 });
 const jumlah=box.querySelectorAll('.opsi-baris').length;
 document.getElementById('jumlahPilihan').textContent=jumlah+' pilihan';
}
function tambahOpsi(nilai=''){
 const box=document.getElementById('daftarPilihan'),d=document.createElement('div');
 d.className='opsi-baris';
 const n=document.createElement('span');n.className='badge text-bg-light border label-bobot';
 const inp=document.createElement('input');inp.className='form-control';inp.name='pilihan[]';inp.maxLength=255;inp.required=true;inp.value=nilai;
 const hapus=document.createElement('button');hapus.type='button';hapus.className='btn btn-sm btn-outline-danger tombol-hapus-opsi';hapus.innerHTML='<i class="bi bi-trash"></i>';hapus.title='Hapus pilihan';
 hapus.addEventListener('click',()=>{d.remove();perbaruiBobot()});
 d.append(n,inp, hapus);const aksi=box.querySelector('.aksi-pilihan');if(aksi)box.insertBefore(d,aksi);else box.append(d);perbaruiBobot();
}
function opsi(nilai=[]){
 const box=document.getElementById('daftarPilihan');box.innerHTML='';
 const awal=nilai.length?nilai:maks;
 if(Array.isArray(awal)){awal.forEach(x=>tambahOpsi(x))}else{for(let i=0;i<awal;i++)tambahOpsi('')}
 const aksi=document.createElement('div');aksi.className='aksi-pilihan';
 const tambah=document.createElement('button');tambah.type='button';tambah.className='btn btn-sm btn-outline-primary';tambah.innerHTML='<i class="bi bi-plus-lg me-1"></i>Tambah Pilihan';
 tambah.addEventListener('click',()=>{if(box.querySelectorAll('.opsi-baris').length>=20){toast('Maksimal 20 pilihan jawaban.',false);return}tambahOpsi()});
 aksi.append(tambah);box.append(aksi);perbaruiBobot();
}
function sinkronAreaPilihan(){
 const teks=document.getElementById('tipeJawaban').value==='teks';
 document.getElementById('areaPilihan').classList.toggle('d-none',teks);
 document.querySelectorAll('#daftarPilihan input[name="pilihan[]"]').forEach(input=>{
  input.required=!teks;
  input.disabled=teks;
 });
}
function buka(p=null){let f=document.getElementById('formPertanyaan');f.reset();let tokenInput=f.querySelector('input[name="'+csrf+'"]');if(tokenInput)tokenInput.value=meta.content;document.getElementById('pertanyaanId').value=p?.pertanyaan_id||'';document.getElementById('kodePertanyaan').value=p?.kode_pertanyaan||'';document.getElementById('teksPertanyaan').value=p?.teks_pertanyaan||'';document.getElementById('komponenPertanyaan').value=p?.komponen_penilaian_id||'';document.getElementById('tipeJawaban').value=p?.tipe_jawaban||'pilihan';document.getElementById('pertanyaanWajib').checked=p?Number(p.wajib)===1:true;document.getElementById('pertanyaanAktif').checked=p?Number(p.aktif)===1:true;document.getElementById('judulModalPertanyaan').textContent=p?'Edit Pertanyaan':'Tambah Pertanyaan';opsi((p?.pilihan||[]).map(x=>x.teks_pilihan));sinkronAreaPilihan();mp.show()}
document.getElementById('tambahPertanyaan').addEventListener('click',()=>buka());
document.getElementById('tipeJawaban').addEventListener('change',sinkronAreaPilihan);
document.getElementById('formPertanyaan').addEventListener('submit',async e=>{e.preventDefault();let f=e.currentTarget,b=document.getElementById('simpanPertanyaan'),d=new FormData(f);d.set('wajib',document.getElementById('pertanyaanWajib').checked?'1':'0');d.set('aktif',document.getElementById('pertanyaanAktif').checked?'1':'0');b.disabled=true;try{let h=await req(base+'/pertanyaan/simpan/'+versi.versi_instrumen_id,{method:'POST',body:d});mp.hide();toast(h.pesan);muat(versi.versi_instrumen_id)}catch(x){toast(x.message,false);if(x.hasil?.validasi?.pilihan)document.querySelector('[data-error="pilihan"]').textContent=x.hasil.validasi.pilihan}finally{b.disabled=false}});
document.getElementById('daftarPertanyaan').addEventListener('click',async e=>{let b=e.target.closest('[data-a]');if(!b)return;let card=b.closest('[data-id]'),id=Number(card.dataset.id),i=pertanyaan.findIndex(p=>Number(p.pertanyaan_id)===id),p=pertanyaan[i];if(b.dataset.a==='edit'){buka(p);return}if(b.dataset.a==='delete'){let a=await Swal.fire({icon:'warning',title:'Hapus pertanyaan?',text:'Penghapusan hanya tersedia untuk draft dan pertanyaan tanpa jawaban.',showCancelButton:true,confirmButtonText:'Ya, hapus',cancelButtonText:'Batal',confirmButtonColor:'#dc3545'});if(!a.isConfirmed)return;try{let d=new URLSearchParams();d.set(csrf,meta.content);let h=await req(base+'/pertanyaan/hapus/'+id,{method:'POST',body:d});toast(h.pesan);muat(versi.versi_instrumen_id)}catch(x){toast(x.message,false)}return}let j=b.dataset.a==='up'?i-1:i+1;if(j<0||j>=pertanyaan.length)return;[pertanyaan[i],pertanyaan[j]]=[pertanyaan[j],pertanyaan[i]];let d=new URLSearchParams();d.set('urutan',JSON.stringify(pertanyaan.map(x=>x.pertanyaan_id)));d.set(csrf,meta.content);try{let h=await req(base+'/pertanyaan/urutkan/'+versi.versi_instrumen_id,{method:'POST',body:d});toast(h.pesan);muat(versi.versi_instrumen_id)}catch(x){toast(x.message,false);muat(versi.versi_instrumen_id)}});
document.getElementById('hapusVersi').addEventListener('click',async()=>{
 if(!versi||!dapatDihapus)return;
 const a=await Swal.fire({icon:'warning',title:'Hapus versi Kuesioner?',html:'Versi <b>'+esc(versi.nomor_versi)+'</b> beserta seluruh pertanyaan dan pilihan jawabannya akan dihapus permanen. Tindakan ini hanya tersedia jika belum ada pengisian responden.',showCancelButton:true,confirmButtonText:'Ya, hapus versi',cancelButtonText:'Batal',confirmButtonColor:'#dc3545'});
 if(!a.isConfirmed)return;
 const id=versi.versi_instrumen_id,d=new URLSearchParams();d.set(csrf,meta.content);
 try{const h=await req(base+'/versi/hapus/'+id,{method:'POST',body:d});toast(h.pesan);muat()}catch(x){toast(x.message,false);muat(id)}
});
document.getElementById('aksiPublikasi').addEventListener('click',async()=>{
 if(!versi)return;
 const sedangAktif=versi.status==='AKTIF';
 const a=await Swal.fire(sedangAktif?{
  icon:'warning',title:'Batalkan publikasi?',
  html:'Versi akan menjadi <b>NONAKTIF</b> dan tetap tersimpan. Jika belum ada jawaban survei, versi dapat diedit kembali. Jika sudah ada jawaban, versi akan terkunci.',
  showCancelButton:true,confirmButtonText:'Ya, batalkan publikasi',cancelButtonText:'Kembali',confirmButtonColor:'#dc3545'
 }:{
  icon:'question',title:'Terbitkan Kuesioner?',
  text:'Versi aktif sebelumnya akan menjadi arsip. Versi NONAKTIF tanpa jawaban juga dapat diterbitkan kembali.',
  showCancelButton:true,confirmButtonText:'Ya, terbitkan',cancelButtonText:'Batal'
 });
 if(!a.isConfirmed)return;
 let d=new URLSearchParams();d.set(csrf,meta.content);
 try{
  const url=sedangAktif?base+'/versi/batalkan-publikasi/'+versi.versi_instrumen_id:base+'/versi/terbitkan/'+versi.versi_instrumen_id;
  let h=await req(url,{method:'POST',body:d});
  toast(h.pesan);muat(versi.versi_instrumen_id);
 }catch(x){toast(x.message,false)}
});

muat();
})();
</script>
<?= $this->endSection() ?>
