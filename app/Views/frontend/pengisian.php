<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul) ?> | Survei DPMPTSP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--navy:#0b1b34;--cyan:#12bcd2}
        body{background:#f3f7fb;color:#172b46}
        .topbar{background:var(--navy);color:#fff}
        .brand-mark{width:40px;height:40px;display:grid;place-items:center;border-radius:12px;background:linear-gradient(135deg,#12c5d8,#2386c4);color:#05213b;font-weight:800}
        .panel{border:1px solid #e4ebf3;border-radius:18px;box-shadow:0 10px 30px rgba(17,43,73,.06);background:#fff}.survey-shell{max-width:1320px!important}.survey-hero{border:1px solid #e4ebf3;border-top:4px solid var(--cyan);border-radius:20px;background:linear-gradient(120deg,#fff,#f7fcff);box-shadow:0 10px 30px rgba(17,43,73,.05)}
        .question{border:1px solid #e5ecf3;border-radius:16px;padding:24px;background:linear-gradient(145deg,#fff,#fcfdff);box-shadow:0 5px 18px rgba(17,43,73,.035);margin-bottom:1.25rem!important}.question h2{font-size:1.05rem;line-height:1.55}.question .small.text-secondary{letter-spacing:.04em}.question .option{min-height:58px;align-items:center;background:#fbfdff;transition:.18s ease}.question .option:hover{border-color:#8adbe7;background:#f3fcfe}
        .option{display:flex;gap:10px;align-items:flex-start;padding:12px;border:1px solid #e8eef4;border-radius:10px;margin-top:9px;cursor:pointer}
        .option:has(input:checked){border-color:var(--cyan);background:#f0fcfe}
        .kicker{color:#078da8;font-size:.75rem;font-weight:800;letter-spacing:.12em}
    </style>
</head>
<body>
<header class="topbar py-3">
    <div class="container d-flex align-items-center gap-3">
        <span class="brand-mark">S</span>
        <div><strong class="d-block">SURVEI DPMPTSP</strong><small class="text-white-50">SKM · SPKP · SPAK</small></div>
    </div>
</header>
<main class="container survey-shell py-4 py-lg-5">
    <section class="survey-hero panel p-4 p-lg-5 mb-4">
        <div class="text-uppercase fw-bold small mb-2" style="letter-spacing:.14em;color:#1487aa">DPMPTSP PROVINSI KALIMANTAN SELATAN</div>
        <h1 class="display-6 fw-bold mb-2" style="color:#153f70">Survei Persepsi Kualitas Pelayanan &amp; Survei Persepsi Anti Korupsi</h1>
        <p class="text-secondary mb-3">Partisipasi Anda membantu peningkatan kualitas pelayanan dan penguatan integritas.</p>
        <div class="progress mb-3"><div class="progress-bar" style="width:<?= (int) round((($nomorTahap ?? 2) / max(1, ($jumlahTahap ?? 1) + 1)) * 100) ?>%;background:linear-gradient(90deg,#14558d,#14bfd5)"></div></div>
        <div class="d-flex justify-content-between flex-wrap gap-2 small">
            <span class="text-success fw-bold">01 IDENTITAS UMUM ✓</span>
            <?php foreach (($tahapan ?? []) as $i => $t): ?>
                <span class="<?= $i + 2 === ($nomorTahap ?? 2) ? 'fw-bold text-primary' : ($t['status'] === 'SELESAI' ? 'text-success' : 'text-secondary') ?>"><?= sprintf('%02d', $i + 2) ?> <?= esc($t['kode']) ?><?= $t['status'] === 'SELESAI' ? ' ✓' : '' ?></span>
            <?php endforeach; ?>
        </div>
    </section>
    <div class="mb-4">
        <a href="<?= site_url('survei?resi=' . rawurlencode($resi)) ?>" class="text-decoration-none small">&larr; Kembali ke informasi survei</a>
        <div class="kicker mt-3">FORMULIR RESPONDEN</div>
        <h1 class="h3 fw-bold mt-1"><?= esc($pengisian['nama']) ?> (<?= esc($pengisian['kode']) ?>)</h1>
        <p class="text-secondary mb-0">Versi instrumen <?= (int) $pengisian['nomor_versi'] ?> · Nomor resi <?= esc($resi) ?></p>
    </div>

    <?php $pesanForm = session()->getFlashdata('pesan_form'); ?>
    <?php if (!empty($pesanForm)): ?>
        <div class="alert alert-<?= esc($pesanForm['tipe']) ?>" role="alert"><?= esc($pesanForm['teks']) ?></div>
    <?php endif; ?>

    <div class="alert alert-info border-0">
        <strong>Petunjuk:</strong> Jawab seluruh pertanyaan bertanda wajib. Pertanyaan pilihan hanya dapat memilih satu jawaban. Pertanyaan teks/uraian diisi dengan jawaban tertulis.
    </div>

    <form method="post" action="<?= site_url('survei/simpan/' . (int) $pengisian['id']) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="resi" value="<?= esc($resi) ?>">
        <?php foreach ($pertanyaan as $i => $p): ?>
            <section class="question mb-3">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <div class="small text-secondary mb-1">PERTANYAAN <?= $i + 1 ?> · <?= esc($p['kode_pertanyaan']) ?></div>
                        <h2 class="h6 fw-semibold mb-2"><?= esc($p['teks_pertanyaan']) ?></h2>
                    </div>
                    <?php if ((int) $p['wajib_diisi'] === 1): ?><span class="badge text-bg-danger">Wajib</span><?php else: ?><span class="badge text-bg-secondary">Opsional</span><?php endif; ?>
                </div>

                <?php if (($p['tipe_jawaban'] ?? 'pilihan') === 'teks'): ?>
                    <label class="form-label small text-secondary" for="jawaban_<?= (int) $p['id'] ?>">Jawaban uraian</label>
                    <textarea class="form-control" id="jawaban_<?= (int) $p['id'] ?>" name="jawaban[<?= (int) $p['id'] ?>]" rows="4" maxlength="10000" <?= (int) $p['wajib_diisi'] === 1 ? 'required' : '' ?> placeholder="Tuliskan jawaban Anda..."></textarea>
                <?php else: ?>
                    <?php foreach ($p['pilihan'] as $o): ?>
                        <label class="option">
                            <input class="form-check-input mt-1" type="radio" name="jawaban[<?= (int) $p['id'] ?>]" value="<?= (int) $o['id'] ?>" <?= (int) $p['wajib_diisi'] === 1 ? 'required' : '' ?>>
                            <span><?= esc($o['teks_pilihan']) ?></span>
                        </label>
                    <?php endforeach; ?>
                    <?php if (!$p['pilihan']): ?><div class="alert alert-warning mb-0">Pilihan jawaban belum tersedia. Hubungi Admin.</div><?php endif; ?>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>

        <div class="panel p-3 p-md-4 mt-4">
            <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3">
                <a href="<?= site_url('survei?resi=' . rawurlencode($resi)) ?>" class="btn btn-light border px-4 py-3 fw-semibold" id="tombolKembali">&larr; Kembali</a>
                <div class="text-md-center flex-grow-1"><strong>Periksa kembali jawaban Anda.</strong><div class="small text-secondary">Setelah dikirim, survei ini akan berstatus selesai dan tidak dapat diubah.</div></div>
                <button class="btn btn-info text-white btn-lg px-5 py-3 fw-semibold" type="submit">Kirim Jawaban <span aria-hidden="true">&rarr;</span></button>
            </div>
        </div>
    </form>
</main>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('tombolKembali').addEventListener('click', function (event) { event.preventDefault(); if (window.history.length > 1) window.history.back(); else window.location.href = this.href; });
document.querySelector("form").addEventListener("submit", function (event) {
    event.preventDefault();
    const form = this;
    Swal.fire({
        title: "Kirim jawaban?",
        text: "Setelah dikirim, jawaban survei ini tidak dapat diubah.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Ya, kirim",
        cancelButtonText: "Periksa kembali",
        confirmButtonColor: "#0aa6bd"
    }).then((result) => { if (result.isConfirmed) form.submit(); });
});
</script>
</body>
</html>
