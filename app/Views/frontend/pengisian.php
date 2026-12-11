<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($judul) ?> | Survei DPMPTSP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="<?= base_url('css/survei-form.css') ?>" rel="stylesheet">
<style>.survey-respondent-card{background:#fff;border:1px solid #dceaf3;border-radius:18px;padding:22px;box-shadow:0 8px 24px rgba(16,59,105,.045)}.respondent-field{height:100%;min-height:68px;padding:12px 14px;border:1px solid #e5edf4;border-radius:12px;background:#f8fbfe;display:flex;flex-direction:column;gap:5px}.respondent-field span{font-size:.75rem;color:#718096;font-weight:600}.respondent-field strong{color:#183d63;font-size:.92rem;font-weight:700;overflow-wrap:anywhere}.brand-mark{width:40px;height:40px;display:grid;place-items:center;color:#05213b;font-weight:800}.survey-shell{max-width:1040px!important}</style>
</head>
<body>
<header class="topbar py-3"><div class="container d-flex align-items-center gap-3"><span class="brand-mark">S</span><div><strong class="d-block">SURVEI DPMPTSP</strong><small class="text-white-50">SKM · SPKP · SPAK</small></div></div></header>
<main class="container survey-shell py-4 py-lg-5">
<section class="survey-hero p-4 p-lg-5 mb-4">
<div class="text-uppercase fw-bold small mb-2" style="letter-spacing:.14em;color:#1487aa">DPMPTSP PROVINSI KALIMANTAN SELATAN</div>
<h1 class="display-6 mb-2" style="color:#153f70">Survei Pelayanan dan Integritas</h1>
<p class="text-secondary mb-4">Partisipasi Anda membantu peningkatan kualitas pelayanan dan penguatan integritas.</p>
<div class="progress mb-3"><div class="progress-bar" style="width:<?= (int) round((($nomorTahap ?? 2) / max(1, ($jumlahTahap ?? 1) + 1)) * 100) ?>%;background:linear-gradient(90deg,#14558d,#14bfd5)"></div></div>
<div class="d-flex justify-content-between flex-wrap gap-2"><span class="survey-step-label text-success fw-bold small">01 IDENTITAS UMUM ✓</span>
<?php foreach (($tahapan ?? []) as $i => $t): ?><span class="survey-step-label small <?= $i + 2 === ($nomorTahap ?? 2) ? 'fw-bold text-primary' : ($t['status'] === 'SELESAI' ? 'text-success' : 'text-secondary') ?>"><?= sprintf('%02d', $i + 2) ?> <?= esc($t['kode']) ?><?= $t['status'] === 'SELESAI' ? ' ✓' : '' ?></span><?php endforeach; ?>
</div></section>
<div class="mb-4"><a href="<?= $tahapSebelumnyaId ? site_url('survei/isi/' . $tahapSebelumnyaId . '?resi=' . rawurlencode($resi)) : site_url('survei?resi=' . rawurlencode($resi) . '&tahap=identitas') ?>" class="text-decoration-none small">&larr; Kembali ke langkah sebelumnya</a><div class="survey-kicker mt-3">FORMULIR RESPONDEN</div><h1 class="h3 survey-title mt-1"><?= esc($pengisian['nama']) ?> (<?= esc($pengisian['kode']) ?>)</h1><p class="text-secondary mb-0">Versi instrumen <?= (int) $pengisian['nomor_versi'] ?> · Nomor resi <?= esc($resi) ?></p></div>
<?php $pesanForm = session()->getFlashdata('pesan_form'); ?>
<?php if (!empty($pesanForm)): ?><div class="alert alert-<?= esc($pesanForm['tipe']) ?> survey-alert" role="alert"><?= esc($pesanForm['teks']) ?></div><?php endif; ?>
<div class="survey-instructions mb-4"><strong>Petunjuk pengisian</strong><br>Jawab seluruh pertanyaan bertanda wajib. Pertanyaan pilihan hanya dapat memilih satu jawaban. Pertanyaan teks/uraian diisi dengan jawaban tertulis.</div>
<section class="survey-respondent-card mb-4" aria-labelledby="identitasResponden">
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
<div><div class="survey-kicker">DATA RESPONDEN</div><h2 class="h5 fw-bold mb-0" id="identitasResponden">Identitas Responden</h2></div>
<span class="badge rounded-pill text-bg-success">Terverifikasi</span>
</div>
<div class="row g-3">
<div class="col-12 col-md-6"><div class="respondent-field"><span>Nama responden</span><strong><?= esc($pengisian['nama_responden'] ?: 'Tidak tersedia') ?></strong></div></div>
<div class="col-12 col-md-6"><div class="respondent-field"><span>Nomor resi</span><strong><?= esc($pengisian['nomor_resi'] ?: $resi) ?></strong></div></div>
<div class="col-12 col-md-4"><div class="respondent-field"><span>Jenis kelamin</span><strong><?= esc($pengisian['jenis_kelamin'] ?: 'Tidak tersedia') ?></strong></div></div>
<div class="col-12 col-md-4"><div class="respondent-field"><span>Pendidikan</span><strong><?= esc($pengisian['pendidikan'] ?: 'Tidak tersedia') ?></strong></div></div>
<div class="col-12 col-md-4"><div class="respondent-field"><span>Pekerjaan</span><strong><?= esc($pengisian['pekerjaan'] ?: 'Tidak tersedia') ?></strong></div></div>
</div>
</section>
<form method="post" action="<?= site_url('survei/simpan/' . (int) $pengisian['id']) ?>" id="formPengisianSurvei">
<?= csrf_field() ?><input type="hidden" name="resi" value="<?= esc($resi) ?>">
<?php foreach ($pertanyaan as $i => $p): ?>
<section class="survey-question">
<div class="survey-question-head"><div class="flex-grow-1"><span class="survey-question-code">PERTANYAAN <?= sprintf('%02d', $i + 1) ?> · <?= esc($p['kode_pertanyaan']) ?></span><h2 class="survey-question-text"><span class="survey-question-number"><?= $i + 1 ?></span><?= esc($p['teks_pertanyaan']) ?></h2></div>
<span class="badge survey-required <?= (int) $p['wajib_diisi'] === 1 ? 'text-bg-danger' : 'text-bg-secondary' ?>"><?= (int) $p['wajib_diisi'] === 1 ? 'Wajib' : 'Opsional' ?></span></div>
<?php if (($p['tipe_jawaban'] ?? 'pilihan') === 'teks'): ?>
<label class="form-label small fw-semibold text-secondary" for="jawaban_<?= (int) $p['id'] ?>">Jawaban uraian</label>
<textarea class="form-control survey-answer-text" id="jawaban_<?= (int) $p['id'] ?>" name="jawaban[<?= (int) $p['id'] ?>]" rows="4" maxlength="10000" <?= (int) $p['wajib_diisi'] === 1 ? 'required' : '' ?> <?= !empty($readOnly) ? 'disabled' : '' ?> placeholder="Tuliskan jawaban atau saran Anda..."><?= esc($p['jawaban_tersimpan']['jawaban_teks'] ?? '') ?></textarea><small class="text-secondary d-block mt-2">Maksimal 10.000 karakter.</small>
<?php else: ?><div class="survey-options" role="radiogroup" aria-label="Pilihan jawaban pertanyaan <?= $i + 1 ?>">
<?php foreach ($p['pilihan'] as $j => $o): ?><label class="survey-option"><input type="radio" name="jawaban[<?= (int) $p['id'] ?>]" value="<?= (int) $o['id'] ?>" <?= (int) $p['wajib_diisi'] === 1 ? 'required' : '' ?> <?= (int) ($p['jawaban_tersimpan']['pilihan_jawaban_id'] ?? 0) === (int) $o['id'] ? 'checked' : '' ?> <?= !empty($readOnly) ? 'disabled' : '' ?>><span class="survey-option-mark"><?= $j + 1 ?></span><span class="survey-option-text"><?= esc($o['teks_pilihan']) ?></span></label><?php endforeach; ?>
</div><?php if (!$p['pilihan']): ?><div class="alert alert-warning survey-alert mb-0">Pilihan jawaban belum tersedia. Hubungi Admin.</div><?php endif; ?><?php endif; ?>
</section><?php endforeach; ?>
<div class="survey-actions-panel p-3 p-md-4 mt-4"><div class="survey-actions">
<a href="<?= $tahapSebelumnyaId ? site_url('survei/isi/' . $tahapSebelumnyaId . '?resi=' . rawurlencode($resi)) : site_url('survei?resi=' . rawurlencode($resi) . '&tahap=identitas') ?>" class="btn-survey btn-survey-light text-decoration-none">&larr; Kembali</a>
<div class="text-md-center flex-grow-1"><strong><?= !empty($readOnly) ? 'Tahap ini sudah selesai.' : (!empty($isTahapTerakhir) ? 'Periksa kembali seluruh jawaban Anda.' : 'Periksa jawaban sebelum melanjutkan.') ?></strong><div class="small text-secondary"><?= !empty($readOnly) ? 'Jawaban yang telah dikirim hanya dapat dilihat.' : (!empty($isTahapTerakhir) ? 'Ini adalah tahap survei terakhir.' : 'Jawaban tahap ini akan disimpan saat Anda melanjutkan.') ?></div></div>
<?php if (!empty($readOnly)): ?>
<a class="btn-survey btn-survey-primary text-decoration-none" href="<?= $tahapBerikutnyaId ? site_url('survei/isi/' . $tahapBerikutnyaId . '?resi=' . rawurlencode($resi)) : site_url('survei?resi=' . rawurlencode($resi)) ?>"><?= $tahapBerikutnyaId ? 'Lanjut' : 'Lihat Ringkasan' ?> <span aria-hidden="true">→</span></a>
<?php else: ?>
<button class="btn-survey btn-survey-primary" type="submit"><?= !empty($isTahapTerakhir) ? 'Kirim Jawaban' : 'Lanjut' ?> <span aria-hidden="true">→</span></button>
<?php endif; ?>
</div></div></form></main>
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