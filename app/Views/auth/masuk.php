<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Masuk') ?> | Aplikasi Survei DPMPTSP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css" rel="stylesheet">
    <style>
        :root{--cyan:#13c8df;--muted:#93a4bd}
        body{min-height:100vh;background:radial-gradient(circle at 15% 15%,#173b61 0,transparent 34%),linear-gradient(135deg,#071226,#101f3c 65%,#082e43);color:#eaf4ff}
        .login-wrap{min-height:100vh;display:grid;place-items:center;padding:24px}
        .login-card{width:min(100%,430px);background:rgba(13,29,54,.92);border:1px solid rgba(117,204,224,.2);border-radius:22px;box-shadow:0 25px 80px #0007}
        .brand-mark{width:58px;height:58px;display:grid;place-items:center;border-radius:18px;background:linear-gradient(135deg,#0bc2d9,#2878b9);font-size:25px;font-weight:800;color:#04172b}
        .form-control{background:#0b1b34;border-color:#29415f;color:#fff}
        .form-control:focus{background:#0b1b34;color:#fff;border-color:var(--cyan);box-shadow:0 0 0 .2rem #13c8df22}
        .form-control::placeholder{color:#8093ad}.btn-primary{background:linear-gradient(90deg,#0daec8,#1685c7);border:0}.small-muted{color:var(--muted)}
    </style>
</head>
<body>
<div class="login-wrap">
    <main class="login-card p-4 p-md-5">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-mark">S</div>
            <div><div class="fw-bold fs-5">SURVEI DPMPTSP</div><div class="small-muted small">SKM · SPKP · SPAK</div></div>
        </div>
        <h1 class="h4 fw-bold mb-1">Selamat datang</h1>
        <p class="small-muted mb-4">Masuk untuk mengelola aplikasi survei pelayanan.</p>
        <div id="pesanMasuk" class="alert d-none" role="alert"></div>
        <form id="formMasuk" autocomplete="on">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input class="form-control form-control-lg" id="username" name="username" maxlength="60" autocomplete="username" required>
                <div class="invalid-feedback" data-error="username"></div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Kata sandi</label>
                <input type="password" class="form-control form-control-lg" id="password" name="password" autocomplete="current-password" required>
                <div class="invalid-feedback" data-error="password"></div>
            </div>
            <button class="btn btn-primary btn-lg w-100" id="tombolMasuk" type="submit">Masuk ke aplikasi</button>
        </form>
        <div class="text-center small small-muted mt-4">DPMPTSP · Sistem Survei Pelayanan</div>
    </main>
</div>
<script>
const formMasuk=document.getElementById('formMasuk');
formMasuk.addEventListener('submit',async(e)=>{
    e.preventDefault();
    const tombol=document.getElementById('tombolMasuk');
    const pesan=document.getElementById('pesanMasuk');
    document.querySelectorAll('[data-error]').forEach(el=>el.textContent='');
    document.querySelectorAll('.is-invalid').forEach(el=>el.classList.remove('is-invalid'));
    tombol.disabled=true;tombol.textContent='Memeriksa...';pesan.className='alert d-none';
    try{
        const response=await fetch(<?= json_encode(site_url('masuk')) ?>,{method:'POST',body:new FormData(formMasuk),headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}});
        const hasil=await response.json();
        if(!response.ok||!hasil.status){
            pesan.className='alert alert-danger';pesan.textContent=hasil.pesan||'Tidak dapat masuk.';
            if(hasil.validasi){Object.entries(hasil.validasi).forEach(([nama,teks])=>{const input=formMasuk.querySelector(`[name="${nama}"]`);const error=formMasuk.querySelector(`[data-error="${nama}"]`);if(input)input.classList.add('is-invalid');if(error)error.textContent=teks;});}
            return;
        }
        pesan.className='alert alert-success';pesan.textContent=hasil.pesan;
        window.location.assign(hasil.data.redirect);
    }catch(error){pesan.className='alert alert-danger';pesan.textContent='Terjadi gangguan komunikasi. Silakan coba kembali.';}
    finally{tombol.disabled=false;tombol.textContent='Masuk ke aplikasi';}
});
</script>
</body>
</html>
