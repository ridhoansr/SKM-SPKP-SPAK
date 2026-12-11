<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($judul) ?> | DPMPTSP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--navy:#0b1b34;--cyan:#12bcd2}body{background:#f3f7fb;color:#172b46;min-height:100vh;display:flex;flex-direction:column}
.topbar{background:var(--navy);color:#fff}.brand{width:44px;height:44px;border-radius:13px;background:linear-gradient(135deg,#12c5d8,#2386c4);display:grid;place-items:center;color:#06223d;font-weight:900;font-size:21px}
.access-card{max-width:760px;margin:auto;border:1px solid #e3eaf2;border-radius:22px;box-shadow:0 18px 48px rgba(14,39,68,.08)}
.icon-wrap{width:76px;height:76px;border-radius:22px;background:#e9faff;color:#078da8;display:grid;place-items:center;font-size:36px;margin:auto}
.btn-login{background:linear-gradient(100deg,#0c4776,#12bcd2);border:0;color:white;font-weight:700;padding:13px 28px;border-radius:12px}
.footer{color:#7c8ba0}
</style></head><body>
<header class="topbar py-3"><div class="container d-flex align-items-center gap-3"><span class="brand">S</span><div><strong class="d-block">SURVEI DPMPTSP</strong><small class="text-white-50">SKM · SPKP · SPAK</small></div></div></header>
<main class="container flex-grow-1 d-flex py-5"><section class="access-card bg-white p-4 p-md-5 text-center w-100 align-self-center">
<div class="icon-wrap mb-4"><i class="bi bi-clipboard-check"></i></div>
<div class="small text-uppercase fw-bold mb-2" style="letter-spacing:.15em;color:#0b91ae">DPMPTSP PROVINSI KALIMANTAN SELATAN</div>
<h1 class="h2 fw-bold mb-3">Akses Survei Pelayanan</h1>
<p class="text-secondary mb-4">Pengisian Survei Kepuasan Masyarakat, Survei Persepsi Kualitas Pelayanan, dan Survei Persepsi Anti Korupsi dilakukan melalui aplikasi SIMAPAN.</p>
<div class="alert alert-info text-start"><strong>Petunjuk akses</strong><ol class="mb-0 mt-2"><li>Masuk ke aplikasi SIMAPAN menggunakan akun Anda.</li><li>Buka permohonan perizinan yang telah disetujui.</li><li>Gunakan tautan atau tombol survei pada permohonan untuk memulai pengisian.</li></ol></div>
<a class="btn btn-login btn-lg mt-2" href="https://simapan.kalselprov.go.id/main/login" target="_blank" rel="noopener">LOGIN SIMAPAN <span aria-hidden="true">↗</span></a>
<div class="small text-secondary mt-3">Akses survei menggunakan nomor resi permohonan SIMAPAN.</div><div class="small mt-3"><a href="<?= site_url('disclaimer/publik') ?>" target="_blank" rel="noopener">Baca Disclaimer Survei</a></div>
</section></main><footer class="footer text-center small py-4">DPMPTSP Provinsi Kalimantan Selatan</footer>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"></body></html>