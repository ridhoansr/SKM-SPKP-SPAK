<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($judul ?? 'Survei DPMPTSP') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--navy:#103b69;--cyan:#13b9d1}body{background:#f3f7fb;color:#172b46}.topbar{background:#fff;border-top:4px solid var(--cyan);box-shadow:0 2px 14px #12395b12}
.shell{max-width:1120px;margin:auto}.hero{background:linear-gradient(115deg,#fff,#f8fcff);border:1px solid #e5edf5;border-radius:20px;box-shadow:0 10px 30px #153a5b08;position:relative;overflow:hidden}
.kicker{color:#1787b7;letter-spacing:.16em;font-size:.75rem;font-weight:800}.step{font-size:.78rem;font-weight:700;color:#8b98a8}.step.active{color:#176ca3}.step.done{color:#15956a}
.progress{height:7px;background:#e8eef4}.progress-bar{background:linear-gradient(90deg,#14558d,#14bfd5)}
.panel{background:#fff;border:1px solid #e4ebf2;border-radius:16px;box-shadow:0 8px 24px #153a5b08}
#formIdentitas .form-control,#formIdentitas .form-select{height:48px;min-height:48px;padding-top:.625rem;padding-bottom:.625rem;box-sizing:border-box}
#formIdentitas .form-text{min-height:1.25rem}
#formIdentitas .form-label{margin-bottom:.5rem}
.required:after{content:' *';color:#dc3545}
</style></head><body>
<header class="topbar py-3"><div class="shell container d-flex align-items-center gap-3"><div class="rounded-3 d-grid place-items-center text-white fw-bold" style="width:42px;height:42px;background:linear-gradient(135deg,#12c5d8,#2386c4)">S</div><div><strong class="d-block">SURVEI DPMPTSP</strong><small class="text-secondary">DPMPTSP PROVINSI KALIMANTAN SELATAN</small></div></div></header>
<main class="shell container py-4 py-lg-5">
<section class="hero p-4 p-lg-5 mb-4 text-center">
<div class="kicker mb-3">DPMPTSP PROVINSI KALIMANTAN SELATAN</div>
<h1 class="display-6 fw-bold mb-2" style="color:#153f70">Survei Pelayanan dan Integritas</h1>
<p class="text-secondary mb-4">Partisipasi Anda membantu peningkatan kualitas pelayanan dan penguatan integritas.</p>
<div class="progress mb-3"><div class="progress-bar" style="width:<?= (int) round(100 / (count($surveiTersedia ?? []) + 1)) ?>%"></div></div>
<div class="d-flex justify-content-between gap-2"><span class="step active">01 IDENTITAS RESPONDEN</span><?php foreach (($surveiTersedia ?? []) as $i => $s): ?><span class="step"><?= sprintf('%02d', $i + 2) ?> <?= esc($s['kode']) ?></span><?php endforeach; ?></div>
</section>
<?php $pesanForm=session()->getFlashdata('pesan_form'); ?>
<?php if(!empty($pesanForm)): ?><div class="alert alert-<?= esc($pesanForm['tipe']) ?>"><?= esc($pesanForm['teks']) ?></div><?php endif; ?>
<section class="panel p-3 p-md-4 p-lg-5">
<div class="kicker mb-2">STEP 01</div><h2 class="h4 fw-bold mb-1">Identitas Responden</h2><p class="text-secondary mb-4">Lengkapi data responden sebelum melanjutkan ke pengisian survei.</p>
<?php if(!empty($pesanResi)): ?><div class="alert alert-<?= esc($pesanResi['tipe']) ?>"><?= esc($pesanResi['teks']) ?></div><?php endif; ?>
<?php if(empty($hasilResi)): ?>
<form method="get" action="<?= site_url('survei') ?>" class="row g-2"><div class="col-md-9"><label class="form-label" for="resi">Nomor Resi SIMAPAN</label><input class="form-control form-control-lg" id="resi" name="resi" value="<?= esc($resi ?? '') ?>" maxlength="20" required></div><div class="col-md-3 d-flex align-items-end"><button class="btn btn-info btn-lg text-white w-100">Periksa Resi</button></div></form>
<?php elseif (($statusSubmission ?? null) === 'DIARSIPKAN'): ?>
<div class="alert alert-warning mb-0">Rangkaian survei pada nomor resi ini telah diarsipkan dan tidak dapat dilanjutkan. Silakan hubungi petugas.</div>
<?php else: ?>
<form id="formIdentitas" method="post" action="<?= site_url('survei/identitas') ?>">
<?= csrf_field() ?><input type="hidden" name="resi" value="<?= esc($hasilResi['no_resi'] ?? $resi ?? '') ?>">
<div class="row g-3 mb-4">
<div class="col-md-6"><label class="form-label">Nomor Resi</label><input class="form-control form-control-lg" value="<?= esc($hasilResi['no_resi'] ?? $resi ?? '') ?>" readonly></div>
<div class="col-md-6"><label class="form-label required" for="nama_pemohon">Nama Pemohon</label><input class="form-control form-control-lg" id="nama_pemohon" name="nama_pemohon" value="<?= esc($hasilResi['nama_pemohon'] ?? '') ?>" <?= !empty($hasilResi['nama_pemohon'])?'readonly':'' ?> required maxlength="200"><?php if(empty($hasilResi['nama_pemohon'])): ?><div class="form-text">Nama tidak tersedia dari SIMAPAN, silakan lengkapi.</div><?php endif; ?></div>
<div class="col-md-6"><label class="form-label required" for="gender_id">Jenis Kelamin</label><select class="form-select" id="gender_id" name="gender_id" required><option value="">Pilih jenis kelamin</option><?php foreach(($opsiGender??[]) as $o): ?><option value="<?= (int)$o['id'] ?>"><?= esc($o['nama']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label required" for="pendidikan_id">Pendidikan</label><select class="form-select" id="pendidikan_id" name="pendidikan_id" required><option value="">Pilih pendidikan</option><?php foreach(($opsiPendidikan??[]) as $o): ?><option value="<?= (int)$o['id'] ?>"><?= esc($o['nama']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label required" for="pekerjaan_id">Pekerjaan</label><select class="form-select" id="pekerjaan_id" name="pekerjaan_id" required><option value="">Pilih pekerjaan</option><?php foreach(($opsiPekerjaan??[]) as $o): ?><option value="<?= (int)$o['id'] ?>"><?= esc($o['nama']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Jenis Perizinan</label><input class="form-control form-control-lg" value="<?= esc(($hasilResi['nama_perizinan'] ?? '') ?: ($hasilResi['kode_izin'] ?? 'Tidak tersedia')) ?>" readonly></div>
</div>
<div class="border rounded-3 p-3 mb-4"><h3 class="h6 fw-bold mb-2">Persetujuan dan Disclaimer</h3>
<?php if(!empty($disclaimerAktif)): ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2"><p class="text-secondary small mb-0">Versi disclaimer <?= (int)$disclaimerAktif['nomor_versi'] ?> · Mohon baca seluruh ketentuan berikut.</p><a class="small" href="<?= site_url('disclaimer/publik') ?>" target="_blank" rel="noopener">Buka halaman disclaimer</a></div>
<div class="border rounded-3 bg-light p-3 mb-3" style="white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.75;color:#34465a"><?= esc($disclaimerAktif['isi']) ?></div>
<div class="form-check"><input class="form-check-input" type="checkbox" value="1" id="setuju_disclaimer" name="setuju_disclaimer" required><label class="form-check-label" for="setuju_disclaimer">Saya telah membaca dan menyetujui seluruh isi disclaimer di atas.</label></div>
<small class="text-secondary">Persetujuan dicatat satu kali per rangkaian survei.</small>
<?php else: ?><div class="alert alert-warning mb-0">Disclaimer belum tersedia atau belum diaktifkan oleh Admin.</div><?php endif; ?>
</div>
<?php if(empty($surveiTersedia)): ?><div class="alert alert-warning">Belum ada jenis survei aktif dengan instrumen yang telah diterbitkan.</div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3"><small class="text-secondary">Survei yang ditampilkan ditentukan oleh status aktif Admin.</small><button class="btn btn-info btn-lg text-white px-5" type="submit" <?= empty($surveiTersedia)||empty($disclaimerAktif)?'disabled':'' ?>>Lanjut <span aria-hidden="true">→</span></button></div>
</form>
<?php endif; ?>
</section>
<footer class="text-center text-secondary small py-4">DPMPTSP Provinsi Kalimantan Selatan · Sistem Survei Pelayanan · <a href="<?= site_url('disclaimer/publik') ?>" target="_blank" rel="noopener">Disclaimer</a></footer>
</main></body></html>