<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($judul) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--navy:#103b69;--cyan:#13b9d1}
body{min-height:100vh;background:#f3f7fb;color:#172b46}
.topbar{background:#fff;border-top:4px solid var(--cyan);box-shadow:0 2px 14px #12395b12}
.panel{max-width:1180px;margin:3rem auto;background:#fff;border:1px solid #e4ebf2;border-radius:18px;box-shadow:0 12px 34px #153a5b0b}
.isi-disclaimer{overflow-wrap:anywhere;line-height:1.8;color:#34465a}.isi-disclaimer table{width:100%;border-collapse:collapse;margin:1rem 0}.isi-disclaimer td,.isi-disclaimer th{border:1px solid #cbd5e1;padding:.55rem}.isi-disclaimer img{max-width:100%;height:auto}
</style></head>
<body>
<header class="topbar py-3"><div class="container d-flex align-items-center gap-3"><div class="rounded-3 d-grid text-white fw-bold" style="width:42px;height:42px;place-items:center;background:linear-gradient(135deg,#12c5d8,#2386c4)">S</div><div><strong class="d-block">SURVEI DPMPTSP</strong><small class="text-secondary">DPMPTSP PROVINSI KALIMANTAN SELATAN</small></div></div></header>
<main class="container">
<section class="panel p-4 p-md-5">
<div class="small fw-bold text-uppercase mb-2" style="letter-spacing:.14em;color:#1687aa">INFORMASI PUBLIK</div>
<h1 class="h2 fw-bold mb-2" style="color:var(--navy)">Disclaimer Survei</h1>
<p class="text-secondary mb-4">Ketentuan dan informasi persetujuan pengisian survei SKM, SPKP, dan SPAK.</p>
<?php if(!empty($versi)): ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-3 mb-4"><span class="badge text-bg-success">Versi <?= (int)$versi['nomor_versi'] ?> · Aktif</span><small class="text-secondary">Diperbarui <?= esc($versi['dibuat_pada'] ?? '-') ?></small></div>
<div class="isi-disclaimer"><?= $versi['isi_aman'] ?></div>
<?php else: ?>
<div class="alert alert-warning mb-0">Disclaimer belum tersedia atau belum diaktifkan oleh Admin. Pengisian survei belum dapat dilanjutkan sampai disclaimer diterbitkan.</div>
<?php endif; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top mt-4 pt-4"><small class="text-secondary">DPMPTSP Provinsi Kalimantan Selatan</small><a class="btn btn-outline-primary" href="<?= site_url('survei') ?>">Kembali ke Survei</a></div>
</section>
</main></body></html>