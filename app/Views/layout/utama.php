<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Beranda') ?> | Aplikasi Survei DPMPTSP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css" rel="stylesheet">
    <style>
        body{background:#f2f6fb}.app-header{background:#fff;border-bottom:1px solid #e5edf5}.app-sidebar{background:linear-gradient(180deg,#0b1730,#102b49);min-height:calc(100vh - 56px);color:#dcecff}.app-sidebar .nav-link{color:#c7d7e9;border-radius:9px;margin:3px 10px}.app-sidebar .nav-link.active,.app-sidebar .nav-link:hover{background:#123e5c;color:#fff}.content-wrapper{min-height:calc(100vh - 56px);background:#f2f6fb}
    </style>
</head>
<body>
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-white px-3 shadow-sm">
        <a class="navbar-brand fw-bold text-primary" href="<?= site_url('beranda') ?>">SURVEI DPMPTSP</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="small text-secondary d-none d-sm-inline"><?= esc(session()->get('nama')) ?> · <?= esc(session()->get('role')) ?></span>
            <form method="post" action="<?= site_url('keluar') ?>" id="formKeluar">
                <?= csrf_field() ?>
                <button class="btn btn-outline-secondary btn-sm" type="submit">Keluar</button>
            </form>
        </div>
    </nav>
    <div class="d-flex">
        <aside class="app-sidebar py-3" style="width:245px;flex:0 0 245px">
            <div class="px-3 mb-3 small text-uppercase opacity-50">Menu utama</div>
            <nav class="nav flex-column"><a class="nav-link active" href="<?= site_url('beranda') ?>">▦ &nbsp; Beranda</a></nav>
            <div class="px-3 mt-4 small opacity-50">Modul survei ditambahkan bertahap</div>
        </aside>
        <main class="content-wrapper flex-grow-1 p-3 p-lg-4" style="min-width:0">
            <?= $this->renderSection('konten') ?>
        </main>
    </div>
</div>
<script>
document.getElementById('formKeluar').addEventListener('submit',async(e)=>{e.preventDefault();const form=e.currentTarget;try{const r=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}});const j=await r.json();if(j.status)location.href=j.data.redirect;}catch(err){location.href=<?= json_encode(site_url('masuk')) ?>;}});
fetch(<?= json_encode(site_url('status-sistem')) ?>,{headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}}).then(r=>r.json()).then(j=>{const el=document.getElementById('statusDb');el.textContent=`Survei: ${j.data.survei?'Terhubung':'Terputus'} · SIMAPAN: ${j.data.simapan?'Terhubung':'Belum dikonfigurasi'}`;}).catch(()=>{document.getElementById('statusDb').textContent='Status belum dapat diperiksa';});
</script>
</body>
</html>
