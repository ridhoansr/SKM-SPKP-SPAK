<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($judul ?? 'Survei DPMPTSP') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.survey-respondent-card{background:#fff;border:1px solid #dceaf3;border-radius:18px;padding:22px;box-shadow:0 8px 24px rgba(16,59,105,.045)}.respondent-field{height:100%;min-height:68px;padding:12px 14px;border:1px solid #e5edf4;border-radius:12px;background:#f8fbfe;display:flex;flex-direction:column;gap:5px}.respondent-field span{font-size:.75rem;color:#718096;font-weight:600}.respondent-field strong{color:#183d63;font-size:.92rem;font-weight:700;overflow-wrap:anywhere}
:root{--navy:#103b69;--cyan:#13b9d1}body{background:#f3f7fb;color:#172b46}.topbar{background:#fff;border-top:4px solid var(--cyan);box-shadow:0 2px 14px #12395b12}
.shell{max-width:1120px;margin:auto}.hero{background:linear-gradient(115deg,#fff,#f8fcff);border:1px solid #e5edf5;border-radius:20px;box-shadow:0 10px 30px #153a5b08;position:relative;overflow:hidden}
.kicker{color:#1787b7;letter-spacing:.16em;font-size:.75rem;font-weight:800}.step{font-size:.78rem;font-weight:700;color:#8b98a8}.step.active{color:#176ca3}.step.done{color:#15956a}
.progress{height:7px;background:#e8eef4}.progress-bar{background:linear-gradient(90deg,#14558d,#14bfd5)}
.panel{background:#fff;border:1px solid #e4ebf2;border-radius:16px;box-shadow:0 8px 24px #153a5b08}
#formIdentitas .form-control,#formIdentitas .form-select{height:48px;min-height:48px;padding-top:.625rem;padding-bottom:.625rem;box-sizing:border-box}
#formIdentitas .form-text{min-height:1.25rem}
#formIdentitas .form-label{margin-bottom:.5rem}
#formIdentitas .respondent-info-box{height:100%;min-width:0;margin:0;padding:10px 14px 13px;border:1px solid #dce5ed;border-radius:16px;background:#fff;box-shadow:0 4px 14px rgba(16,59,105,.035)}
#formIdentitas .respondent-info-box legend{float:none;width:auto;margin:0 0 7px;padding:0 5px;font-size:.92rem;font-weight:700;color:#243b53}
#formIdentitas .respondent-info-box .form-control,#formIdentitas .respondent-info-box .form-select{border-radius:10px}
#formIdentitas .respondent-info-box .form-control:disabled{background:#f8fbfe;color:#334155;opacity:1}
#formIdentitas .survey-radio-option{min-height:52px;background:#f8fbfe;border-color:#e3ebf2!important;cursor:pointer;transition:border-color .15s,background .15s}
#formIdentitas .survey-radio-option:has(input:checked){border-color:#1689c3!important;background:#eef8ff}
#formIdentitas .survey-radio-option input{width:19px;height:19px;flex:0 0 auto}
#formIdentitas .survey-radio-option span{font-weight:600;color:#34465a}
.required:after{content:' *';color:#dc3545}
.disclaimer-content{overflow-wrap:anywhere;line-height:1.75;color:#34465a}.disclaimer-content p{margin-bottom:.65rem}.disclaimer-content ol,.disclaimer-content ul{padding-left:1.5rem}.disclaimer-content table{width:100%;border-collapse:collapse;margin:.75rem 0}.disclaimer-content td,.disclaimer-content th{border:1px solid #cbd5e1;padding:.45rem;vertical-align:top}
</style>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="<?= base_url('css/survei-form.css') ?>" rel="stylesheet">
</head><body>
<header class="topbar py-3"><div class="shell container d-flex align-items-center gap-3"><div class="rounded-3 d-grid place-items-center text-white fw-bold" style="width:42px;height:42px;background:linear-gradient(135deg,#12c5d8,#2386c4)">S</div><div><strong class="d-block">SURVEI DPMPTSP</strong><small class="text-secondary">DPMPTSP PROVINSI KALIMANTAN SELATAN</small></div></div></header>
<main class="shell container py-4 py-lg-5">
<section class="hero p-4 p-lg-5 mb-4 text-center">
<div class="kicker mb-3">DPMPTSP PROVINSI KALIMANTAN SELATAN</div>
<h1 class="display-6 fw-bold mb-2" style="color:#153f70">Survei Pelayanan dan Integritas</h1>
<p class="text-secondary mb-4">Partisipasi Anda membantu peningkatan kualitas pelayanan dan penguatan integritas.</p>
<?php $daftarLangkah = !empty($daftarPengisian) ? $daftarPengisian : ($surveiTersedia ?? []); $jumlahLangkah = count($daftarLangkah) + 1; ?>
<div class="progress mb-3"><div class="progress-bar" style="width:<?= (int) round(100 / max(1, $jumlahLangkah)) ?>%"></div></div>
<div class="d-flex justify-content-between gap-2 flex-wrap"><span class="step active">01 IDENTITAS RESPONDEN</span><?php foreach ($daftarLangkah as $i => $s): ?><span class="step"><?= sprintf('%02d', $i + 2) ?> <?= esc($s['kode']) ?></span><?php endforeach; ?></div>
</section>
<?php $pesanForm=session()->getFlashdata('pesan_form'); ?>
<?php if(!empty($pesanForm)): ?><div class="alert alert-<?= esc($pesanForm['tipe']) ?>"><?= esc($pesanForm['teks']) ?></div><?php endif; ?>
<section class="panel p-3 p-md-4 p-lg-5">
<div class="kicker mb-2">STEP 01</div><h2 class="h4 fw-bold mb-1">Identitas Responden</h2><p class="text-secondary mb-4">Lengkapi data responden sebelum melanjutkan ke pengisian survei.</p>
<?php if(!empty($pesanResi)): ?><div class="alert alert-<?= esc($pesanResi['tipe']) ?>"><?= esc($pesanResi['teks']) ?></div><?php endif; ?>
<?php if(empty($hasilResi)): ?>
<div class="alert alert-danger mb-0">Nomor resi belum berhasil diverifikasi. Silakan buka kembali tautan survei yang memuat nomor resi dari SIMAPAN.</div>
<?php elseif (($statusSubmission ?? null) === 'DIARSIPKAN'): ?>
<div class="alert alert-warning mb-0">Rangkaian survei pada nomor resi ini telah diarsipkan dan tidak dapat dilanjutkan. Silakan hubungi petugas.</div>
<?php elseif (!empty($sudahAdaSubmission) && ($statusSubmission ?? '') === 'AKTIF' && empty($bolehUbahIdentitas)): ?>
<div class="survey-respondent-card mb-4">
<div class="survey-kicker">STEP 01 · IDENTITAS RESPONDEN</div>
<h3 class="h5 fw-bold mb-3">Identitas yang telah tersimpan</h3>
<div class="row g-3">
<div class="col-md-6"><div class="respondent-field"><span>Nomor resi</span><strong><?= esc($identitasTersimpan['nomor_resi'] ?? $resi) ?></strong></div></div>
<div class="col-md-6"><div class="respondent-field"><span>Nama pemohon</span><strong><?= esc($identitasTersimpan['nama'] ?? '-') ?></strong></div></div>
<div class="col-12"><div class="respondent-field"><span>Jenis perizinan</span><strong><?= esc(($hasilResi['nama_perizinan'] ?? '') ?: ($hasilResi['kode_izin'] ?? 'Tidak tersedia')) ?></strong></div></div>
<div class="col-md-4"><div class="respondent-field"><span>Umur</span><strong><?= esc($identitasTersimpan['umur_snapshot'] ?? $identitasTersimpan['umur'] ?? 'Belum diisi') ?></strong></div></div>
<div class="col-md-4"><div class="respondent-field"><span>Jenis kelamin</span><strong><?= esc($identitasTersimpan['jenis_kelamin'] ?? '-') ?></strong></div></div>
<div class="col-md-4"><div class="respondent-field"><span>Pendidikan</span><strong><?= esc($identitasTersimpan['pendidikan'] ?? '-') ?></strong></div></div>
<div class="col-md-4"><div class="respondent-field"><span>Pekerjaan</span><strong><?= esc($identitasTersimpan['pekerjaan'] ?? '-') ?></strong></div></div>
</div>
<div class="d-flex justify-content-between mt-4 gap-2 flex-wrap">
<a href="<?= site_url('/') ?>" class="btn-survey btn-survey-light text-decoration-none">Dashboard Survei</a>
<?php $langkahBerikutnya = $tahapBerikutnya ?? null; ?>
<?php if ($langkahBerikutnya): ?><a href="<?= site_url('survei/isi/' . (int) $langkahBerikutnya['id'] . '?resi=' . rawurlencode($resi)) ?>" class="btn-survey btn-survey-primary text-decoration-none">Lanjut ke <?= esc($langkahBerikutnya['kode']) ?> →</a><?php else: ?><span class="text-success fw-semibold">Seluruh survei telah selesai.</span><?php endif; ?>
</div>
</div>
<?php else: ?>
<form id="formIdentitas" method="post" action="<?= site_url('survei/identitas') ?>">
<?= csrf_field() ?><input type="hidden" name="resi" value="<?= esc($hasilResi['no_resi'] ?? $resi ?? '') ?>">
<div class="row g-3 mb-4">
<div class="col-md-6">
<fieldset class="respondent-info-box">
<legend>Nomor Resi</legend>
<input class="form-control" value="<?= esc($hasilResi['no_resi'] ?? $resi ?? '') ?>" disabled aria-disabled="true">
</fieldset></div>
<div class="col-md-6">
<fieldset class="respondent-info-box">
<legend>Nama Pemohon</legend>
<input class="form-control" value="<?= esc($hasilResi['nama_pemohon'] ?? '') ?>" disabled aria-disabled="true">
</fieldset></div>
<div class="col-12">
<fieldset class="respondent-info-box">
<legend>Jenis Perizinan</legend>
<input class="form-control" value="<?= esc(($hasilResi['nama_perizinan'] ?? '') ?: ($hasilResi['kode_izin'] ?? 'Tidak tersedia')) ?>" disabled aria-disabled="true">
</fieldset></div>
<div class="col-12">
<fieldset class="border rounded-4 p-3">
<legend class="float-none w-auto px-2 fs-6 fw-semibold mb-2 <?= !empty($opsiUmur) ? 'required' : '' ?>">Umur</legend>
<?php if (!empty($opsiUmur)): ?>
<div class="row g-2">
<?php foreach ($opsiUmur as $i => $o): ?>
<div class="col-12 col-md-6">
<label class="survey-radio-option d-flex align-items-center gap-2 border rounded-3 p-3 h-100">
<input class="form-check-input mt-0" type="radio" name="umur_id" value="<?= (int) $o['id'] ?>" <?= (int) ($identitasTersimpan['umur_id'] ?? 0) === (int) $o['id'] ? 'checked' : '' ?> required>
<span><?= esc($o['nama']) ?></span>
</label>
</div>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="text-secondary small">Pilihan umur belum tersedia. Isian ini dikosongkan sementara dan dapat dikelola Admin melalui Master Umur Responden.</div>
<?php endif; ?>
</fieldset>
</div>
<div class="col-md-4"><fieldset class="respondent-info-box"><legend class="required">Jenis Kelamin</legend><select class="form-select" id="gender_id" name="gender_id" required><option value="">Pilih jenis kelamin</option><?php foreach(($opsiGender??[]) as $o): ?><option value="<?= (int)$o['id'] ?>" <?= (int) ($identitasTersimpan['gender_id'] ?? 0) === (int) $o['id'] ? 'selected' : '' ?>><?= esc($o['nama']) ?></option><?php endforeach; ?></select></fieldset></div>
<div class="col-md-4"><fieldset class="respondent-info-box"><legend class="required">Pendidikan</legend><select class="form-select" id="pendidikan_id" name="pendidikan_id" required><option value="">Pilih pendidikan</option><?php foreach(($opsiPendidikan??[]) as $o): ?><option value="<?= (int)$o['id'] ?>" <?= (int) ($identitasTersimpan['pendidikan_id'] ?? 0) === (int) $o['id'] ? 'selected' : '' ?>><?= esc($o['nama']) ?></option><?php endforeach; ?></select></fieldset></div>
<div class="col-md-4"><fieldset class="respondent-info-box"><legend class="required">Pekerjaan</legend><select class="form-select" id="pekerjaan_id" name="pekerjaan_id" required><option value="">Pilih pekerjaan</option><?php foreach(($opsiPekerjaan??[]) as $o): ?><option value="<?= (int)$o['id'] ?>" <?= (int) ($identitasTersimpan['pekerjaan_id'] ?? 0) === (int)$o['id'] ? 'selected' : '' ?>><?= esc($o['nama']) ?></option><?php endforeach; ?></select></fieldset></div>
</div>
<div class="border rounded-3 p-3 mb-4"><h3 class="h6 fw-bold mb-2">Persetujuan dan Disclaimer</h3>
<?php if(!empty($disclaimerAktif)): ?>
<div class="border rounded-3 bg-light p-3 mb-3 disclaimer-content"><?= $disclaimerAktif['isi_aman'] ?? esc($disclaimerAktif['isi']) ?></div>
<div class="form-check"><input class="form-check-input" type="checkbox" value="1" id="setuju_disclaimer" name="setuju_disclaimer" <?= !empty($sudahSetujuDisclaimer) ? 'checked' : '' ?> required><label class="form-check-label" for="setuju_disclaimer">Saya telah membaca dan menyetujui seluruh isi disclaimer di atas.</label></div>
<?php else: ?><div class="alert alert-warning mb-0">Disclaimer belum tersedia atau belum diaktifkan oleh Admin.</div><?php endif; ?>
</div>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3"><a href="<?= site_url('/') ?>" class="btn-survey btn-survey-light text-decoration-none">Dashboard Survei</a><button class="btn-survey btn-survey-primary px-5" type="submit" <?= empty($disclaimerAktif)?'disabled':'' ?>>Lanjut <span aria-hidden="true">→</span></button></div>
</form>
<?php endif; ?>
</section>
<footer class="text-center text-secondary small py-4">DPMPTSP Provinsi Kalimantan Selatan · Sistem Survei Pelayanan</footer>
</main></body></html>