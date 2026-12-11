<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($judul) ?> | Survei DPMPTSP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="<?= base_url('css/survei-form.css') ?>" rel="stylesheet">
<style>
.survey-shell{max-width:1040px!important}
.survey-page-card{position:relative;overflow:hidden;padding:32px 34px 30px;border:1px solid #e1eaf2;border-radius:24px;background:#fff;box-shadow:0 15px 42px rgba(18,59,115,.07)}
.survey-page-card:before{content:"";position:absolute;left:0;right:0;top:0;height:4px;background:linear-gradient(90deg,#123b73,#1769b0,#16b9e8)}
.survey-hero-centered{display:block;min-height:0;padding:22px 0 26px!important;margin:0!important;border:0;border-radius:0;background:transparent;box-shadow:none}
.survey-hero-centered:before,.survey-hero-centered:after{display:none}
.survey-organization{color:#1685b7;letter-spacing:.17em;font-size:.72rem;font-weight:800;margin:4px 0 18px}
.survey-main-heading{max-width:900px;margin:0 auto 10px;color:#153f70;font-family:"Plus Jakarta Sans",Inter,sans-serif;font-size:clamp(1.8rem,3.5vw,2.55rem);font-weight:800;line-height:1.16}
.survey-main-subtitle{color:#687991;font-size:.94rem;margin-bottom:24px}
.survey-hero-centered .progress{height:7px;width:100%;margin:0 0 12px;border-radius:20px;background:#e7edf5}
.survey-hero-centered .progress-bar{border-radius:20px}
.survey-stage-labels{display:flex;justify-content:space-between;gap:12px;color:#8491a1;font-size:.72rem;font-weight:700;text-align:left}
.survey-stage-label.is-current{color:#1769b0}
.survey-stage-label.is-complete{color:#198754}
.survey-stage-heading{display:flex;align-items:center;gap:15px;margin-top:42px;padding-bottom:22px;border-bottom:1px solid #e8edf3;text-align:left}
.survey-stage-number{display:grid;place-items:center;flex:0 0 58px;width:58px;height:58px;border-radius:16px;background:linear-gradient(145deg,#123b73,#078fc1);color:#fff;font:800 22px "Plus Jakarta Sans",sans-serif;box-shadow:0 7px 18px rgba(18,59,115,.18)}
.survey-stage-copy{min-width:0}
.survey-stage-kicker{margin-bottom:6px;color:#1685b7;font-size:.65rem;font-weight:800;letter-spacing:1.7px}
.survey-stage-copy h2{margin:0;color:#153f70;font:800 clamp(1.2rem,2.4vw,1.55rem)/1.25 "Plus Jakarta Sans",Inter,sans-serif}
.survey-stage-copy p{margin:4px 0 0;color:#687991;font-size:.88rem}
.survey-content-meta{display:flex;justify-content:space-between;align-items:center;gap:12px;margin:14px 0 18px;font-size:.75rem}
.survey-back-link{color:#1769b0;text-decoration:none}
.survey-back-link:hover{text-decoration:underline}
.survey-version{color:#8190a1}
.survey-question{min-width:0;margin:18px 0!important;padding:12px 18px 16px;border:1px solid #dce7f0;border-radius:16px;background:#fff;box-shadow:none}
.survey-question-legend{float:none;width:auto;max-width:100%;display:flex;align-items:center;gap:9px;margin:0 0 12px;padding:0 7px;color:#263b53;font:700  .94rem/1.3 "Plus Jakarta Sans",Inter,sans-serif}
.survey-question-legend .survey-question-number{width:26px;height:26px;flex:0 0 26px;margin:0;border-radius:8px;font-size:11px}
.survey-question-star{color:#dc3545}
.survey-question-body{padding:0 0 0 0}
.survey-question-text{margin:4px 0 14px;color:#35465b;font:400 .88rem/1.65 Inter,sans-serif}
.survey-options{grid-template-columns:repeat(auto-fit,minmax(110px,1fr));gap:8px}
.survey-option{min-height:76px;justify-content:center;padding:9px 8px;gap:7px;border-radius:12px}
.survey-option-mark{width:31px;height:31px;flex-basis:31px}
.survey-option-text{min-height:1.4em;font-size:.65rem}
.survey-actions-panel{margin-top:24px!important}
@media(max-width:767.98px){
 .survey-page-card{padding:22px 16px;border-radius:18px}
 .survey-stage-heading{margin-top:30px;gap:12px}
 .survey-stage-number{width:50px;height:50px;flex-basis:50px;font-size:19px}
 .survey-stage-copy h2{font-size:1.12rem}
 .survey-stage-labels{font-size:.62rem;gap:6px}
 .survey-content-meta{align-items:flex-start;flex-direction:column}
 .survey-question{padding:10px 12px 14px}
 .survey-options{grid-template-columns:repeat(3,minmax(0,1fr))}
}
</style>
</head>
<body>
<main class="container survey-shell py-4 py-lg-5">
<div class="survey-page-card">
<section class="survey-hero survey-hero-centered text-center">
<div class="survey-organization">DPMPTSP PROVINSI KALIMANTAN SELATAN</div>
<h1 class="survey-main-heading">Survei Persepsi Kualitas Pelayanan<br class="d-none d-md-block">&amp; Survei Persepsi Anti Korupsi</h1>
<p class="survey-main-subtitle">Partisipasi Anda membantu peningkatan kualitas pelayanan dan penguatan integritas.</p>
<div class="progress"><div class="progress-bar" style="width:<?= (int) round((($nomorTahap ?? 2) / max(1, ($jumlahTahap ?? 1) + 1)) * 100) ?>%;background:linear-gradient(90deg,#14558d,#14bfd5)"></div></div>
<div class="survey-stage-labels">
<span class="survey-stage-label <?= ($nomorTahap ?? 2) > 1 ? 'is-complete' : '' ?>">01 Informasi Umum<?= ($nomorTahap ?? 2) > 1 ? ' ✓' : '' ?></span>
<?php foreach (($tahapan ?? []) as $i => $t): ?>
<span class="survey-stage-label <?= $i + 2 === ($nomorTahap ?? 2) ? 'is-current' : ($t['status'] === 'SELESAI' ? 'is-complete' : '') ?>"><?= sprintf('%02d', $i + 2) ?> <?= esc($t['kode']) ?><?= $t['status'] === 'SELESAI' ? ' ✓' : '' ?></span>
<?php endforeach; ?>
</div>
<div class="survey-stage-heading">
<div class="survey-stage-number"><?= sprintf('%02d', $nomorTahap ?? 2) ?></div>
<div class="survey-stage-copy">
<div class="survey-stage-kicker">TAHAP <?= ($nomorTahap ?? 2) === 2 ? 'KEDUA' : 'KETIGA' ?></div>
<h2><?= esc($pengisian['nama']) ?> (<?= esc($pengisian['kode']) ?>)</h2>
<p>Pilih satu jawaban yang paling sesuai dengan pengalaman Anda.</p>
</div>
</div>
</section>
<div class="survey-content-meta">
<a href="<?= $tahapSebelumnyaId ? site_url('survei/isi/' . $tahapSebelumnyaId . '?resi=' . rawurlencode($resi)) : site_url('survei?resi=' . rawurlencode($resi) . '&tahap=identitas') ?>" class="survey-back-link">&larr; Kembali ke langkah sebelumnya</a>
<div class="survey-version">Versi instrumen <?= (int) $pengisian['nomor_versi'] ?> · Nomor resi <?= esc($resi) ?></div>
</div>
<?php $pesanForm = session()->getFlashdata('pesan_form'); ?>
<?php if (!empty($pesanForm)): ?><div class="alert alert-<?= esc($pesanForm['tipe']) ?> survey-alert" role="alert"><?= esc($pesanForm['teks']) ?></div><?php endif; ?>
"<?= $tahapSebelumnyaId ? site_url('survei/isi/' . $tahapSebelumnyaId . '?resi=' . rawurlencode($resi)) : site_url('survei?resi=' . rawurlencode($resi) . '&tahap=identitas') ?>" class="text-decoration-none small">&larr; Kembali ke langkah sebelumnya</a><div class="survey-kicker mt-3">FORMULIR RESPONDEN</div><h1 class="h3 survey-title mt-1"><?= esc($pengisian['nama']) ?> (<?= esc($pengisian['kode']) ?>)</h1><p class="text-secondary mb-0">Versi instrumen <?= (int) $pengisian['nomor_versi'] ?> · Nomor resi <?= esc($resi) ?></p></div>
<?php $pesanForm = session()->getFlashdata('pesan_form'); ?>
<?php if (!empty($pesanForm)): ?><div class="alert alert-<?= esc($pesanForm['tipe']) ?> survey-alert" role="alert"><?= esc($pesanForm['teks']) ?></div><?php endif; ?>
<form method="post" action="<?= site_url('survei/simpan/' . (int) $pengisian['id']) ?>" id="formPengisianSurvei">
<?= csrf_field() ?><input type="hidden" name="resi" value="<?= esc($resi) ?>">
<?php foreach ($pertanyaan as $i => $p): ?>
<fieldset class="survey-question">
<legend class="survey-question-legend"><span class="survey-question-number"><?= $i + 1 ?></span><span><?= esc($p['kode_pertanyaan']) ?></span><?php if ((int) $p['wajib_diisi'] === 1): ?><span class="survey-question-star">*</span><?php endif; ?></legend>
<div class="survey-question-body"><p class="survey-question-text"><?= esc($p['teks_pertanyaan']) ?></p>
<?php if (($p['tipe_jawaban'] ?? 'pilihan') === 'teks'): ?>
<label class="form-label small fw-semibold text-secondary" for="jawaban_<?= (int) $p['id'] ?>">Jawaban uraian</label>
<textarea class="form-control survey-answer-text" id="jawaban_<?= (int) $p['id'] ?>" name="jawaban[<?= (int) $p['id'] ?>]" rows="4" maxlength="10000" <?= (int) $p['wajib_diisi'] === 1 ? 'required' : '' ?> <?= !empty($readOnly) ? 'disabled' : '' ?> placeholder="Tuliskan jawaban atau saran Anda..."><?= esc($p['jawaban_tersimpan']['jawaban_teks'] ?? '') ?></textarea><small class="text-secondary d-block mt-2">Maksimal 10.000 karakter.</small>
<?php else: ?><div class="survey-options" role="radiogroup" aria-label="Pilihan jawaban pertanyaan <?= $i + 1 ?>">
<?php foreach ($p['pilihan'] as $j => $o): ?><label class="survey-option"><input type="radio" name="jawaban[<?= (int) $p['id'] ?>]" value="<?= (int) $o['id'] ?>" <?= (int) $p['wajib_diisi'] === 1 ? 'required' : '' ?> <?= (int) ($p['jawaban_tersimpan']['pilihan_jawaban_id'] ?? 0) === (int) $o['id'] ? 'checked' : '' ?> <?= !empty($readOnly) ? 'disabled' : '' ?>><span class="survey-option-mark"><?= $j + 1 ?></span><span class="survey-option-text"><?= esc($o['teks_pilihan']) ?></span></label><?php endforeach; ?>
</div><?php if (!$p['pilihan']): ?><div class="alert alert-warning survey-alert mb-0">Pilihan jawaban belum tersedia. Hubungi Admin.</div><?php endif; ?><?php endif; ?>
</div></fieldset><?php endforeach; ?>
<div class="survey-actions-panel p-3 p-md-4 mt-4"><div class="survey-actions">
<a href="<?= $tahapSebelumnyaId ? site_url('survei/isi/' . $tahapSebelumnyaId . '?resi=' . rawurlencode($resi)) : site_url('survei?resi=' . rawurlencode($resi) . '&tahap=identitas') ?>" class="btn-survey btn-survey-light text-decoration-none">&larr; Kembali</a>
<div class="text-md-center flex-grow-1"><strong><?= !empty($readOnly) ? 'Tahap ini sudah selesai.' : (!empty($isTahapTerakhir) ? 'Periksa kembali seluruh jawaban Anda.' : 'Periksa jawaban sebelum melanjutkan.') ?></strong><div class="small text-secondary"><?= !empty($readOnly) ? 'Jawaban yang telah dikirim hanya dapat dilihat.' : (!empty($isTahapTerakhir) ? 'Ini adalah tahap survei terakhir.' : 'Jawaban tahap ini akan disimpan saat Anda melanjutkan.') ?></div></div>
<?php if (!empty($readOnly)): ?>
<a class="btn-survey btn-survey-primary text-decoration-none" href="<?= $tahapBerikutnyaId ? site_url('survei/isi/' . $tahapBerikutnyaId . '?resi=' . rawurlencode($resi)) : site_url('survei?resi=' . rawurlencode($resi)) ?>"><?= $tahapBerikutnyaId ? 'Lanjut' : 'Lihat Ringkasan' ?> <span aria-hidden="true">→</span></a>
<?php else: ?>
<button class="btn-survey btn-survey-primary" type="submit"><?= !empty($isTahapTerakhir) ? 'Kirim Jawaban' : 'Lanjut' ?> <span aria-hidden="true">→</span></button>
<?php endif; ?>
</div></div></form></div></main>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const formPengisian = document.getElementById('formPengisianSurvei');
if (formPengisian && <?= !empty($readOnly) ? 'false' : 'true' ?>) {
 formPengisian.addEventListener('submit', function(e) {
  e.preventDefault();
  if (!this.reportValidity()) return;
  const form = this;
  const tahapTerakhir = <?= !empty($isTahapTerakhir) ? 'true' : 'false' ?>;
  Swal.fire({
   title: tahapTerakhir ? 'Kirim jawaban terakhir?' : 'Simpan dan lanjutkan?',
   text: tahapTerakhir ? 'Setelah dikirim, seluruh rangkaian survei selesai.' : 'Jawaban tahap ini akan disimpan dan tidak dapat diubah. Anda akan melanjutkan ke tahap berikutnya.',
   icon: 'question', showCancelButton: true,
   confirmButtonText: tahapTerakhir ? 'Ya, kirim jawaban' : 'Simpan dan lanjut',
   cancelButtonText: 'Periksa kembali',
   confirmButtonColor: '#087fb8', cancelButtonColor: '#64748b', reverseButtons: true
  }).then(result => { if (result.isConfirmed) form.submit(); });
 });
}
</script></body></html>