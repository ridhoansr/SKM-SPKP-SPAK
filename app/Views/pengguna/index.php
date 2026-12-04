<?= $this->extend('layout/utama') ?>

<?= $this->section('css') ?>
<style>
.pengguna-statistik{border:0;border-radius:14px;box-shadow:0 5px 22px rgba(20,45,75,.06)}
.pengguna-statistik .ikon{width:44px;height:44px;display:grid;place-items:center;border-radius:12px;background:#e8f6fb;color:#087e9b;font-size:1.25rem}
.tabel-pengguna thead th{font-size:.76rem;text-transform:uppercase;letter-spacing:.04em;color:#6c7a89;background:#f7f9fc;white-space:nowrap}
.tabel-pengguna td{vertical-align:middle}
.toast-pengguna{border:0;box-shadow:0 8px 30px #102b4926}
.toast-progress{height:3px;background:#0daec8;transition:width .1s linear}
</style>
<?= $this->endSection() ?>

<?= $this->section('konten') ?>
<div class="row g-3 mb-3">
    <div class="col-12 col-md-4"><div class="card pengguna-statistik h-100"><div class="card-body d-flex align-items-center gap-3"><div class="ikon"><i class="bi bi-people"></i></div><div><div class="text-secondary small">Total Pengguna</div><div class="fs-3 fw-bold" id="statTotal">0</div></div></div></div></div>
    <div class="col-12 col-md-4"><div class="card pengguna-statistik h-100"><div class="card-body d-flex align-items-center gap-3"><div class="ikon"><i class="bi bi-person-check"></i></div><div><div class="text-secondary small">Pengguna Aktif</div><div class="fs-3 fw-bold" id="statAktif">0</div></div></div></div></div>
    <div class="col-12 col-md-4"><div class="card pengguna-statistik h-100"><div class="card-body d-flex align-items-center gap-3"><div class="ikon"><i class="bi bi-shield-check"></i></div><div><div class="text-secondary small">ADMIN Aktif</div><div class="fs-3 fw-bold" id="statAdmin">0</div></div></div></div></div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-3"><div class="d-flex flex-wrap align-items-center justify-content-between gap-2"><div><h5 class="mb-1 fw-semibold">Daftar Pengguna</h5><div class="small text-secondary">Kelola akun dan hak akses aplikasi.</div></div><button type="button" class="btn btn-primary" id="tambahPengguna"><i class="bi bi-plus-lg me-1"></i> Tambah Pengguna</button></div></div>
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-12 col-lg-5"><input type="search" class="form-control" id="cariPengguna" placeholder="Cari nama atau username..."></div>
            <div class="col-6 col-lg-3"><select class="form-select" id="filterRole"><option value="">Semua Role</option><option value="ADMIN">ADMIN</option><option value="USER">USER</option></select></div>
            <div class="col-6 col-lg-2"><select class="form-select" id="filterStatus"><option value="">Semua Status</option><option value="1">Aktif</option><option value="0">Nonaktif</option></select></div>
            <div class="col-12 col-lg-2"><button type="button" class="btn btn-outline-secondary w-100" id="resetFilter"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</button></div>
        </div>
        <div class="table-responsive"><table class="table table-hover tabel-pengguna mb-0"><thead><tr><th>No.</th><th>Nama Pengguna</th><th>Username</th><th>Role</th><th>Status</th><th>Terakhir Login</th><th class="text-end">Aksi</th></tr></thead><tbody id="tabelPengguna"><tr><td colspan="7" class="text-center py-4 text-secondary">Memuat data...</td></tr></tbody></table></div>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3"><small class="text-secondary" id="infoPagination">Menyiapkan data...</small><nav aria-label="Navigasi halaman"><ul class="pagination pagination-sm mb-0" id="paginationPengguna"></ul></nav></div>
    </div>
</div>

<div class="modal fade" id="modalPengguna" tabindex="-1" aria-labelledby="judulModalPengguna" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow">
<form id="formPengguna">
    <?= csrf_field() ?>
    <div class="modal-header"><div><h5 class="modal-title fw-semibold" id="judulModalPengguna">Tambah Pengguna</h5><div class="small text-secondary">Lengkapi informasi akun pengguna.</div></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
    <div class="modal-body">
        <input type="hidden" name="id" id="penggunaId" value="0">
        <div class="mb-3"><label class="form-label" for="namaPengguna">Nama lengkap</label><input class="form-control" id="namaPengguna" name="nama" maxlength="120" required><div class="invalid-feedback" data-error="nama"></div></div>
        <div class="mb-3"><label class="form-label" for="usernamePengguna">Username</label><input class="form-control" id="usernamePengguna" name="username" maxlength="60" autocomplete="off" required><div class="invalid-feedback" data-error="username"></div></div>
        <div class="mb-3"><label class="form-label" for="rolePengguna">Role</label><select class="form-select" id="rolePengguna" name="role" required><option value="USER">USER</option><option value="ADMIN">ADMIN</option></select><div class="invalid-feedback" data-error="role"></div></div>
        <hr><div class="small text-secondary mb-2" id="petunjukPassword">Password minimal 8 karakter.</div>
        <div class="mb-3"><label class="form-label" for="passwordPengguna">Password <span class="text-danger" id="wajibPassword">*</span></label><input type="password" class="form-control" id="passwordPengguna" name="password" minlength="8" autocomplete="new-password"><div class="invalid-feedback" data-error="password"></div></div>
        <div><label class="form-label" for="konfirmasiPassword">Konfirmasi password <span class="text-danger" id="wajibKonfirmasi">*</span></label><input type="password" class="form-control" id="konfirmasiPassword" name="konfirmasi_password" minlength="8" autocomplete="new-password"><div class="invalid-feedback" data-error="konfirmasi_password"></div></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary" id="simpanPengguna"><i class="bi bi-check2 me-1"></i> Simpan</button></div>
</form>
</div></div></div>
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1090"><div id="toastPengguna" class="toast toast-pengguna" role="alert" aria-live="assertive" aria-atomic="true"><div class="d-flex"><div class="toast-body" id="isiToastPengguna">Notifikasi</div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button></div><div class="toast-progress" id="progressToastPengguna"></div></div></div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0"></script>
<script>
(() => {
    const urlDaftar = <?= json_encode(site_url('pengguna/daftar')) ?>;
    const urlSimpan = <?= json_encode(site_url('pengguna/simpan')) ?>;
    const urlStatus = <?= json_encode(site_url('pengguna/status')) ?>;
    const urlHapus = <?= json_encode(site_url('pengguna/hapus')) ?>;
    const namaToken = <?= json_encode(csrf_token()) ?>;
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPengguna'));
    const form = document.getElementById('formPengguna');
    const idSendiri = <?= (int) session()->get('pengguna_id') ?>;
    let halamanAktif = 1;
    let timerCari;

    function perbaruiToken(data) {
        if (!data || !data.csrf) return;
        if (csrfMeta) csrfMeta.content = data.csrf;
        form.querySelectorAll('input[name="' + namaToken + '"]').forEach(input => input.value = data.csrf);
    }
    function aman(nilai) {
        return String(nilai ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    }
    function toast(pesan, berhasil = true) {
        const el = document.getElementById('toastPengguna');
        const progress = document.getElementById('progressToastPengguna');
        document.getElementById('isiToastPengguna').textContent = pesan;
        progress.style.background = berhasil ? '#0daec8' : '#dc3545';
        progress.style.width = '100%';
        bootstrap.Toast.getOrCreateInstance(el, {delay:4000}).show();
        const mulai = Date.now();
        const animasi = () => {
            const sisa = Math.max(0, 100 - (Date.now() - mulai) / 40);
            progress.style.width = sisa + '%';
            if (sisa > 0 && el.classList.contains('show')) requestAnimationFrame(animasi);
        };
        requestAnimationFrame(animasi);
    }
    async function kirim(url, opsi = {}) {
        const response = await fetch(url, { ...opsi, headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json',...(opsi.headers || {})} });
        const hasil = await response.json();
        perbaruiToken(hasil.data);
        if (!response.ok || !hasil.status) throw Object.assign(new Error(hasil.pesan || 'Permintaan gagal.'), {hasil});
        return hasil;
    }
    function tanggal(nilai) {
        if (!nilai || nilai.startsWith('0000-00-00')) return '<span class="text-secondary">Belum pernah</span>';
        const d = new Date(nilai.replace(' ', 'T'));
        return Number.isNaN(d.getTime()) ? aman(nilai) : d.toLocaleString('id-ID', {dateStyle:'medium',timeStyle:'short'});
    }
    async function muatDaftar(halaman = 1) {
        halamanAktif = halaman;
        const p = new URLSearchParams({halaman,q:document.getElementById('cariPengguna').value.trim(),role:document.getElementById('filterRole').value,status:document.getElementById('filterStatus').value});
        const tbody = document.getElementById('tabelPengguna');
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4">Memuat data...</td></tr>';
        try {
            const hasil = await kirim(urlDaftar + '?' + p.toString());
            const d = hasil.data;
            document.getElementById('statTotal').textContent = d.statistik.total;
            document.getElementById('statAktif').textContent = d.statistik.aktif;
            document.getElementById('statAdmin').textContent = d.statistik.admin;
            if (!d.pengguna.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-5 text-secondary"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data pengguna.</td></tr>';
            } else {
                tbody.innerHTML = d.pengguna.map((u,i) => {
                    const diri = Number(u.id) === idSendiri;
                    const aktif = Number(u.aktif) === 1;
                    const roleBadge = u.role === 'ADMIN' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary';
                    const statusBadge = aktif ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                    let aksi = '<button class="btn btn-sm btn-outline-primary" data-aksi="edit" data-id="' + u.id + '" title="Edit"><i class="bi bi-pencil"></i></button>';
                    if (!diri) {
                        aksi += '<button class="btn btn-sm btn-outline-' + (aktif ? 'warning' : 'success') + '" data-aksi="status" data-id="' + u.id + '" data-aktif="' + (aktif ? 1 : 0) + '" title="' + (aktif ? 'Nonaktifkan' : 'Aktifkan') + '"><i class="bi bi-' + (aktif ? 'person-dash' : 'person-check') + '"></i></button>';
                        aksi += '<button class="btn btn-sm btn-outline-danger" data-aksi="hapus" data-id="' + u.id + '" title="Hapus"><i class="bi bi-trash"></i></button>';
                    }
                    return '<tr><td>' + ((d.halaman-1)*d.per_halaman+i+1) + '</td><td class="fw-semibold">' + aman(u.nama) + (diri ? ' <span class="badge text-bg-light">Anda</span>' : '') + '</td><td>' + aman(u.username) + '</td><td><span class="badge ' + roleBadge + '">' + aman(u.role) + '</span></td><td><span class="badge ' + statusBadge + '">' + (aktif ? 'Aktif' : 'Nonaktif') + '</span></td><td class="small">' + tanggal(u.terakhir_login_pada) + '</td><td class="text-end text-nowrap">' + aksi + '</td></tr>';
                }).join('');
            }
            const awal = d.total ? ((d.halaman-1)*d.per_halaman+1) : 0;
            document.getElementById('infoPagination').textContent = 'Menampilkan ' + awal + '–' + Math.min(d.halaman*d.per_halaman,d.total) + ' dari ' + d.total + ' pengguna';
            gambarHalaman(d.halaman,d.jumlah_halaman);
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-danger">' + aman(e.message) + '</td></tr>';
        }
    }
    function gambarHalaman(aktif,total) {
        let html = '<li class="page-item ' + (aktif<=1?'disabled':'') + '"><button class="page-link" data-halaman="' + (aktif-1) + '">‹</button></li>';
        for (let i=1;i<=total;i++) {
            if (total>7 && Math.abs(i-aktif)>2 && i!==1 && i!==total) continue;
            html += '<li class="page-item ' + (i===aktif?'active':'') + '"><button class="page-link" data-halaman="' + i + '">' + i + '</button></li>';
        }
        html += '<li class="page-item ' + (aktif>=total?'disabled':'') + '"><button class="page-link" data-halaman="' + (aktif+1) + '">›</button></li>';
        document.getElementById('paginationPengguna').innerHTML = html;
    }
    function bersihkanValidasi() {
        form.querySelectorAll('.is-invalid').forEach(e=>e.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error]').forEach(e=>e.textContent='');
    }
    function bukaForm(u = null) {
        form.reset();bersihkanValidasi();
        document.getElementById('penggunaId').value = u ? u.id : 0;
        document.getElementById('judulModalPengguna').textContent = u ? 'Edit Pengguna' : 'Tambah Pengguna';
        document.getElementById('namaPengguna').value = u ? u.nama : '';
        document.getElementById('usernamePengguna').value = u ? u.username : '';
        document.getElementById('rolePengguna').value = u ? u.role : 'USER';
        document.getElementById('passwordPengguna').required = !u;
        document.getElementById('konfirmasiPassword').required = !u;
        document.getElementById('wajibPassword').classList.toggle('d-none',!!u);
        document.getElementById('wajibKonfirmasi').classList.toggle('d-none',!!u);
        document.getElementById('petunjukPassword').textContent = u ? 'Kosongkan password jika tidak ingin mengubahnya.' : 'Password minimal 8 karakter.';
        modal.show();
    }
    document.getElementById('tambahPengguna').addEventListener('click',()=>bukaForm());
    document.getElementById('cariPengguna').addEventListener('input',()=>{clearTimeout(timerCari);timerCari=setTimeout(()=>muatDaftar(1),350);});
    ['filterRole','filterStatus'].forEach(id=>document.getElementById(id).addEventListener('change',()=>muatDaftar(1)));
    document.getElementById('resetFilter').addEventListener('click',()=>{document.getElementById('cariPengguna').value='';document.getElementById('filterRole').value='';document.getElementById('filterStatus').value='';muatDaftar(1);});
    document.getElementById('paginationPengguna').addEventListener('click',e=>{const b=e.target.closest('[data-halaman]');if(b&&!b.parentElement.classList.contains('disabled'))muatDaftar(Number(b.dataset.halaman));});
    document.getElementById('tabelPengguna').addEventListener('click',async e=>{
        const b=e.target.closest('[data-aksi]');if(!b)return;
        const id=b.dataset.id;const tr=b.closest('tr');const aksi=b.dataset.aksi;
        if(aksi==='edit'){bukaForm({id,nama:tr.children[1].textContent.replace('Anda','').trim(),username:tr.children[2].textContent,role:tr.children[3].textContent.trim()});return;}
        if(aksi==='status'){
            const nonaktif=b.dataset.aktif==='1';
            const tanya=await Swal.fire({icon:'question',title:nonaktif?'Nonaktifkan pengguna?':'Aktifkan pengguna?',text:nonaktif?'Pengguna tidak dapat masuk setelah dinonaktifkan.':'Pengguna akan dapat masuk kembali.',showCancelButton:true,confirmButtonText:nonaktif?'Ya, nonaktifkan':'Ya, aktifkan',cancelButtonText:'Batal',confirmButtonColor:nonaktif?'#d97706':'#0d9488'});
            if(!tanya.isConfirmed)return;
            try{const body=new URLSearchParams();body.set(namaToken,csrfMeta.content);const r=await kirim(urlStatus+'/'+id,{method:'POST',body});toast(r.pesan);muatDaftar(halamanAktif);}catch(err){toast(err.message,false);}return;
        }
        if(aksi==='hapus'){
            const tanya=await Swal.fire({icon:'warning',title:'Hapus pengguna?',text:'Hanya akun tanpa relasi dan riwayat yang dapat dihapus. Akun yang memiliki histori harus dinonaktifkan.',showCancelButton:true,confirmButtonText:'Ya, periksa dan hapus',cancelButtonText:'Batal',confirmButtonColor:'#dc3545'});
            if(!tanya.isConfirmed)return;
            try{const body=new URLSearchParams();body.set(namaToken,csrfMeta.content);const r=await kirim(urlHapus+'/'+id,{method:'POST',body});toast(r.pesan);muatDaftar(1);}catch(err){toast(err.message,false);}
        }
    });
    form.addEventListener('submit',async e=>{
        e.preventDefault();bersihkanValidasi();
        const tombol=document.getElementById('simpanPengguna');tombol.disabled=true;tombol.textContent='Menyimpan...';
        try{const r=await kirim(urlSimpan,{method:'POST',body:new FormData(form)});modal.hide();toast(r.pesan);muatDaftar(halamanAktif);}
        catch(err){const v=err.hasil?.validasi;if(v)Object.entries(v).forEach(([nama,pesan])=>{const input=form.querySelector('[name="'+nama+'"]');const tempat=form.querySelector('[data-error="'+nama+'"]');if(input)input.classList.add('is-invalid');if(tempat)tempat.textContent=pesan;});toast(err.message,false);}
        finally{tombol.disabled=false;tombol.innerHTML='<i class="bi bi-check2 me-1"></i> Simpan';}
    });
    muatDaftar();
})();
</script>
<?= $this->endSection() ?>
