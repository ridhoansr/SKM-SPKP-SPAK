<?= $this->extend('layout/utama') ?>
<?= $this->section('css') ?>
<style>
.disclaimer-preview{white-space:pre-wrap;overflow-wrap:anywhere;max-height:260px;overflow:auto;background:#f7f9fc;border:1px solid #e5ebf2;border-radius:10px;padding:1rem;color:#34465a}
.disclaimer-row{border:1px solid #e7edf3;border-radius:12px;padding:1rem;background:#fff}
</style>
<?= $this->endSection() ?>
<?= $this->section('konten') ?>
<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Setiap perubahan isi disclaimer dibuat sebagai versi baru. Versi yang pernah digunakan untuk persetujuan responden tetap disimpan dan tidak dapat ditimpa. <a href="<?= site_url('disclaimer/publik') ?>" target="_blank" rel="noopener" class="alert-link">Lihat tampilan publik</a>.</div>
<div class="row g-3">
 <div class="col-lg-5">
  <div class="card border-0 shadow-sm">
   <div class="card-header bg-white border-0 pt-3"><h5 class="fw-semibold mb-0">Buat Versi Disclaimer</h5></div>
   <div class="card-body">
    <form id="formDisclaimer"><?= csrf_field() ?>
     <label class="form-label" for="isiDisclaimer">Isi Disclaimer</label>
     <textarea class="form-control" id="isiDisclaimer" name="isi" rows="12" maxlength="20000" placeholder="Tuliskan ketentuan, tujuan penggunaan data, dan pernyataan persetujuan..." required></textarea>
     <div class="d-flex justify-content-between mt-1"><small class="text-secondary">Maksimal 20.000 karakter.</small><small id="hitungKarakter" class="text-secondary">0 / 20.000</small></div>
     <div class="invalid-feedback" data-error="isi"></div>
     <div class="alert alert-warning mt-3 mb-3 small"><i class="bi bi-shield-lock me-1"></i>Versi baru dibuat dalam status nonaktif. Aktifkan setelah isi diperiksa.</div>
     <button type="submit" id="simpanDisclaimer" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Versi Baru</button>
    </form>
   </div>
  </div>
 </div>
 <div class="col-lg-7">
  <div class="card border-0 shadow-sm">
   <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center"><div><h5 class="fw-semibold mb-0">Riwayat Versi</h5><small class="text-secondary">Versi aktif digunakan untuk persetujuan submission baru.</small></div><button id="muatUlang" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-clockwise me-1"></i>Muat Ulang</button></div>
   <div class="card-body"><div id="daftarDisclaimer" class="d-grid gap-3"><div class="text-center text-secondary py-4">Memuat riwayat...</div></div></div>
  </div>
 </div>
</div>
<div class="toast-container position-fixed top-0 end-0 p-3"><div id="toastDisclaimer" class="toast border-0 shadow"><div class="d-flex"><div class="toast-body" id="isiToastDisclaimer">Notifikasi</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div></div></div>
<?= $this->endSection() ?>
<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(()=>{
 const dasar=<?= json_encode(site_url('disclaimer'),JSON_UNESCAPED_SLASHES) ?>,token=<?= json_encode(csrf_token()) ?>,meta=document.querySelector('meta[name="csrf-token"]'),form=document.getElementById('formDisclaimer');
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 function notif(pesan,ok=true){document.getElementById('isiToastDisclaimer').textContent=pesan;document.getElementById('isiToastDisclaimer').className='toast-body '+(ok?'text-success':'text-danger');bootstrap.Toast.getOrCreateInstance(document.getElementById('toastDisclaimer'),{delay:4000}).show()}
 async function req(url,opt={}){let method=(opt.method||'GET').toUpperCase(),headers={'X-Requested-With':'XMLHttpRequest','Accept':'application/json'};if(method!=='GET'&&meta?.content)headers['X-CSRF-TOKEN']=meta.content;let r=await fetch(url,{...opt,credentials:'same-origin',headers}),h;try{h=await r.json()}catch(_){throw Error('Server tidak mengirim respons JSON.')}if(h.data?.csrf&&meta)meta.content=h.data.csrf;if(!r.ok||!h.status){let e=Error(h.pesan||'Permintaan gagal.');e.hasil=h;throw e}return h}
 function render(items){let el=document.getElementById('daftarDisclaimer');if(!items.length){el.innerHTML='<div class="text-center text-secondary py-5"><i class="bi bi-file-earmark-text fs-1 d-block mb-2"></i>Belum ada versi disclaimer. Buat versi pertama melalui formulir.</div>';return}
 el.innerHTML=items.map(x=>'<article class="disclaimer-row"><div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2"><div><strong>Disclaimer v'+esc(x.nomor_versi)+'</strong> <span class="badge '+(Number(x.aktif)?'text-bg-success':'text-bg-secondary')+'">'+(Number(x.aktif)?'Aktif':'Nonaktif')+'</span></div><small class="text-secondary">'+esc(x.dibuat_pada||'')+'</small></div><div class="disclaimer-preview">'+esc(x.isi)+'</div><div class="d-flex justify-content-end flex-wrap gap-2 mt-3"><button class="btn btn-sm btn-outline-primary" data-revisi="'+x.id+'"><i class="bi bi-copy me-1"></i>Jadikan Dasar Versi Baru</button><button class="btn btn-sm '+(Number(x.aktif)?'btn-outline-danger':'btn-outline-success')+'" data-id="'+x.id+'" data-aktif="'+x.aktif+'"><i class="bi '+(Number(x.aktif)?'bi-power':'bi-check-circle')+' me-1"></i>'+(Number(x.aktif)?'Nonaktifkan':'Aktifkan versi ini')+'</button></div></article>').join('')}
 async function muat(){try{let h=await req(dasar+'/daftar');render(h.data.items||[])}catch(e){document.getElementById('daftarDisclaimer').innerHTML='<div class="alert alert-danger mb-0">'+esc(e.message)+'</div>';notif(e.message,false)}}
 document.getElementById('isiDisclaimer').addEventListener('input',e=>document.getElementById('hitungKarakter').textContent=e.target.value.length.toLocaleString('id-ID')+' / 20.000');
 form.addEventListener('submit',async e=>{e.preventDefault();let b=document.getElementById('simpanDisclaimer');b.disabled=true;form.querySelector('#isiDisclaimer').classList.remove('is-invalid');form.querySelector('[data-error="isi"]').textContent='';try{let h=await req(dasar+'/simpan',{method:'POST',body:new FormData(form)});form.reset();document.getElementById('hitungKarakter').textContent='0 / 20.000';notif(h.pesan);muat()}catch(x){notif(x.message,false);let msg=x.hasil?.validasi?.isi;if(msg){form.querySelector('#isiDisclaimer').classList.add('is-invalid');form.querySelector('[data-error="isi"]').textContent=msg}}finally{b.disabled=false}});
 document.getElementById('muatUlang').addEventListener('click',muat);
 document.getElementById('daftarDisclaimer').addEventListener('click',e=>{let b=e.target.closest('[data-revisi]');if(!b)return;let kartu=b.closest('.disclaimer-row'),isi=kartu?.querySelector('.disclaimer-preview')?.textContent||'';document.getElementById('isiDisclaimer').value=isi;document.getElementById('isiDisclaimer').dispatchEvent(new Event('input'));document.getElementById('isiDisclaimer').focus();document.getElementById('isiDisclaimer').scrollIntoView({behavior:'smooth',block:'center'});notif('Isi versi dipindahkan ke formulir. Simpan sebagai versi baru setelah disunting.');});
 document.getElementById('daftarDisclaimer').addEventListener('click',async e=>{let b=e.target.closest('[data-id]');if(!b)return;let aktif=Number(b.dataset.aktif)===1;let konfirmasi=await Swal.fire({icon:'question',title:aktif?'Nonaktifkan disclaimer?':'Aktifkan disclaimer?',text:aktif?'Responden baru tidak dapat menyetujui disclaimer sampai versi lain diaktifkan.':'Versi aktif sebelumnya akan dinonaktifkan. Persetujuan lama tetap mengacu ke versi yang disetujui.',showCancelButton:true,confirmButtonText:aktif?'Ya, nonaktifkan':'Ya, aktifkan',cancelButtonText:'Batal'});if(!konfirmasi.isConfirmed)return;let d=new URLSearchParams();d.set(token,meta.content);try{let h=await req(dasar+'/status/'+b.dataset.id,{method:'POST',body:d});notif(h.pesan);muat()}catch(x){notif(x.message,false)}});
 muat();
})();
</script>
<?= $this->endSection() ?>
