<?= $this->extend('layout/utama') ?>
<?= $this->section('css') ?>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
.disclaimer-row{border:1px solid #e5ebf2;border-radius:14px;padding:1rem;background:#fff}
.disclaimer-preview{max-height:280px;overflow:auto;overflow-wrap:anywhere;background:#f8fafc;border:1px solid #e7edf4;border-radius:10px;padding:1rem;color:#34465a}
.disclaimer-preview table{width:100%;border-collapse:collapse}.disclaimer-preview td,.disclaimer-preview th{border:1px solid #ccd6e1;padding:.4rem}
#editorDisclaimer{min-height:360px;background:#fff;font-size:15px}
#editorDisclaimer .ql-editor{min-height:360px;line-height:1.65}
.ql-toolbar.ql-snow{border-radius:10px 10px 0 0;background:#f8fafc}
.ql-container.ql-snow{border-radius:0 0 10px 10px}
</style>
<?= $this->endSection() ?>
<?= $this->section('konten') ?>
<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Gunakan editor untuk mengatur paragraf, judul, daftar, tabel, dan penekanan teks. Setiap penyimpanan membuat versi baru. Versi lama tetap dipertahankan sebagai histori persetujuan. <a href="<?= site_url('disclaimer/publik') ?>" target="_blank" rel="noopener" class="alert-link">Lihat halaman publik</a>.</div>
<div class="row g-3">
 <div class="col-12">
  <div class="card border-0 shadow-sm">
   <div class="card-header bg-white border-0 pt-4 px-4"><div class="d-flex flex-wrap justify-content-between align-items-center gap-2"><div><h5 class="fw-bold mb-1">Formulir Data Disclaimer</h5><small class="text-secondary">Susun isi disclaimer dengan format dokumen yang rapi.</small></div><span class="badge text-bg-info">Editor Rich Text</span></div></div>
   <div class="card-body px-4 pb-4">
    <form id="formDisclaimer"><?= csrf_field() ?>
     <label class="form-label fw-semibold" for="editorDisclaimer">Data Disclaimer</label>
     <div id="toolbarDisclaimer">
      <span class="ql-formats"><select class="ql-header"><option selected></option><option value="1"></option><option value="2"></option><option value="3"></option></select></span>
      <span class="ql-formats"><button class="ql-bold"></button><button class="ql-italic"></button><button class="ql-underline"></button><button class="ql-strike"></button></span>
      <span class="ql-formats"><button class="ql-list" value="ordered"></button><button class="ql-list" value="bullet"></button></span>
      <span class="ql-formats"><button class="ql-indent" value="-1"></button><button class="ql-indent" value="+1"></button></span>
      <span class="ql-formats"><select class="ql-align"></select><select class="ql-color"></select></span>
      <span class="ql-formats"><button class="ql-blockquote"></button><button class="ql-link"></button><button class="ql-clean"></button></span>
     </div>
     <div id="editorDisclaimer"></div>
     <textarea class="d-none" id="isiDisclaimer" name="isi"></textarea>
     <div class="d-flex justify-content-between flex-wrap gap-2 mt-2"><small class="text-secondary">Maksimal 20.000 karakter teks.</small><small id="hitungKarakter" class="text-secondary">0 / 20.000</small></div>
     <div class="invalid-feedback d-block" id="errorIsiDisclaimer"></div>
     <div class="alert alert-warning mt-3 mb-3 small"><i class="bi bi-shield-lock me-1"></i>Versi baru dibuat sebagai draft/nonaktif. Periksa isi dan aktifkan setelah disetujui.</div>
     <div class="d-flex flex-wrap justify-content-between gap-2"><button type="button" class="btn btn-outline-secondary" id="bersihkanEditor"><i class="bi bi-eraser me-1"></i>Kosongkan Editor</button><button type="submit" id="simpanDisclaimer" class="btn btn-primary px-4"><i class="bi bi-plus-lg me-1"></i>Simpan Versi Disclaimer</button></div>
    </form>
   </div>
  </div>
 </div>
 <div class="col-12">
  <div class="card border-0 shadow-sm">
   <div class="card-header bg-white border-0 pt-4 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2"><div><h5 class="fw-bold mb-1">Riwayat Versi Disclaimer</h5><small class="text-secondary">Versi aktif digunakan pada rangkaian survei baru.</small></div><button id="muatUlang" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-clockwise me-1"></i>Muat Ulang</button></div>
   <div class="card-body px-4"><div id="daftarDisclaimer" class="d-grid gap-3"><div class="text-center text-secondary py-4">Memuat riwayat...</div></div></div>
  </div>
 </div>
</div>
<div class="toast-container position-fixed top-0 end-0 p-3"><div id="toastDisclaimer" class="toast border-0 shadow"><div class="d-flex"><div class="toast-body" id="isiToastDisclaimer">Notifikasi</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div></div></div>
<?= $this->endSection() ?>
<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(()=> {
 const dasar=<?= json_encode(site_url('disclaimer'),JSON_UNESCAPED_SLASHES) ?>,token=<?= json_encode(csrf_token()) ?>,meta=document.querySelector('meta[name="csrf-token"]'),form=document.getElementById('formDisclaimer');
 const quill=new Quill('#editorDisclaimer',{theme:'snow',modules:{toolbar:'#toolbarDisclaimer'},placeholder:'Ketik isi disclaimer di sini. Anda dapat menggunakan judul, paragraf, daftar, tautan, dan format teks...'});
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 function notif(pesan,ok=true){document.getElementById('isiToastDisclaimer').textContent=pesan;document.getElementById('isiToastDisclaimer').className='toast-body '+(ok?'text-success':'text-danger');bootstrap.Toast.getOrCreateInstance(document.getElementById('toastDisclaimer'),{delay:4500}).show()}
 function isiEditor(){let html=quill.getSemanticHTML();document.getElementById('isiDisclaimer').value=html;let teks=quill.getText().trim();document.getElementById('hitungKarakter').textContent=teks.length.toLocaleString('id-ID')+' / 20.000';return {html,teks}}
 quill.on('text-change',()=>{isiEditor();document.getElementById('errorIsiDisclaimer').textContent=''});
 async function req(url,opt={}){let method=(opt.method||'GET').toUpperCase(),headers={'X-Requested-With':'XMLHttpRequest','Accept':'application/json'};if(method!=='GET'&&meta?.content)headers['X-CSRF-TOKEN']=meta.content;let r=await fetch(url,{...opt,credentials:'same-origin',headers}),h;try{h=await r.json()}catch(_){throw Error('Server tidak mengirim respons JSON.')}if(h.data?.csrf&&meta)meta.content=h.data.csrf;if(!r.ok||!h.status){let e=Error(h.pesan||'Permintaan gagal.');e.hasil=h;throw e}return h}
 function render(items){let el=document.getElementById('daftarDisclaimer');if(!items.length){el.innerHTML='<div class="text-center text-secondary py-5"><i class="bi bi-file-earmark-text fs-1 d-block mb-2"></i>Belum ada versi disclaimer.</div>';return}
 el.innerHTML=items.map(x=>'<article class="disclaimer-row"><div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2"><div><strong>Disclaimer v'+esc(x.nomor_versi)+'</strong> <span class="badge '+(Number(x.aktif)?'text-bg-success':'text-bg-secondary')+'">'+(Number(x.aktif)?'Aktif':'Nonaktif')+'</span></div><small class="text-secondary">'+esc(x.dibuat_pada||'')+'</small></div><div class="disclaimer-preview">'+(x.isi_aman||'')+'</div><div class="d-flex justify-content-end flex-wrap gap-2 mt-3"><button class="btn btn-sm btn-outline-primary" data-revisi="'+x.id+'"><i class="bi bi-copy me-1"></i>Jadikan Dasar Versi Baru</button><button class="btn btn-sm '+(Number(x.aktif)?'btn-outline-danger':'btn-outline-success')+'" data-id="'+x.id+'" data-aktif="'+x.aktif+'">'+(Number(x.aktif)?'Nonaktifkan':'Aktifkan versi ini')+'</button></div></article>').join('')}
 async function muat(){try{let h=await req(dasar+'/daftar');render(h.data.items||[])}catch(e){document.getElementById('daftarDisclaimer').innerHTML='<div class="alert alert-danger mb-0">'+esc(e.message)+'</div>';notif(e.message,false)}}
 document.getElementById('bersihkanEditor').addEventListener('click',async()=>{let a=await Swal.fire({icon:'warning',title:'Kosongkan editor?',text:'Isi yang sedang diketik akan dihapus.',showCancelButton:true,confirmButtonText:'Kosongkan',cancelButtonText:'Batal'});if(a.isConfirmed){quill.setText('');isiEditor()}});
 form.addEventListener('submit',async e=>{e.preventDefault();let v=isiEditor(),b=document.getElementById('simpanDisclaimer');if(!v.teks){document.getElementById('errorIsiDisclaimer').textContent='Isi disclaimer wajib diisi.';return}if(v.teks.length>20000){document.getElementById('errorIsiDisclaimer').textContent='Isi disclaimer maksimal 20.000 karakter.';return}b.disabled=true;try{let fd=new FormData(form);fd.set('isi',v.html);let h=await req(dasar+'/simpan',{method:'POST',body:fd});quill.setText('');isiEditor();notif(h.pesan);muat()}catch(x){notif(x.message,false);let msg=x.hasil?.validasi?.isi;if(msg)document.getElementById('errorIsiDisclaimer').textContent=msg}finally{b.disabled=false}});
 document.getElementById('muatUlang').addEventListener('click',muat);
 document.getElementById('daftarDisclaimer').addEventListener('click',async e=>{let copy=e.target.closest('[data-revisi]');if(copy){let item=copy.closest('.disclaimer-row').querySelector('.disclaimer-preview');quill.clipboard.dangerouslyPasteHTML(item.innerHTML);isiEditor();document.getElementById('editorDisclaimer').scrollIntoView({behavior:'smooth',block:'center'});notif('Isi versi disalin ke editor. Simpan sebagai versi baru setelah diperiksa.');return}let b=e.target.closest('[data-id]');if(!b)return;let aktif=Number(b.dataset.aktif)===1;let a=await Swal.fire({icon:'question',title:aktif?'Nonaktifkan disclaimer?':'Aktifkan disclaimer?',text:aktif?'Responden baru tidak dapat menyetujui disclaimer sampai versi lain diaktifkan.':'Versi aktif sebelumnya akan dinonaktifkan. Persetujuan lama tetap mengacu pada versi yang disetujui.',showCancelButton:true,confirmButtonText:aktif?'Ya, nonaktifkan':'Ya, aktifkan',cancelButtonText:'Batal'});if(!a.isConfirmed)return;let d=new URLSearchParams();d.set(token,meta.content);try{let h=await req(dasar+'/status/'+b.dataset.id,{method:'POST',body:d});notif(h.pesan);muat()}catch(x){notif(x.message,false)}});
 muat();
})();
</script>
<?= $this->endSection() ?>