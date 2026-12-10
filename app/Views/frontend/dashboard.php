<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Hasil Survei') ?> | DPMPTSP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{--navy:#0b1b34;--cyan:#12bcd2;--muted:#687991}
        body{background:#f3f7fb;color:#172b46}
        .topbar{background:var(--navy);color:#fff}
        .brand-mark{width:42px;height:42px;display:grid;place-items:center;border-radius:13px;background:linear-gradient(135deg,#12c5d8,#2386c4);color:#05213b;font-weight:800;font-size:20px}
        .hero{background:linear-gradient(115deg,#0b1b34,#123b5b);color:#fff;border-radius:18px;overflow:hidden}
        .hero p{color:#c3d5e7}
        .survey-card,.form-card{height:100%;border:1px solid #e4ebf3;border-radius:16px;box-shadow:0 8px 24px rgba(17,43,73,.05)}
        .survey-label{font-size:.76rem;letter-spacing:.09em;font-weight:700;color:#6b7f96}
        .chart-placeholder{height:245px;position:relative;display:grid;place-items:center;background:repeating-linear-gradient(to bottom,#fff 0,#fff 48px,#edf2f7 49px,#fff 50px);border:1px dashed #d6e0eb;border-radius:12px;color:#8494a8}
        .chart-placeholder span{background:#fff;padding:8px 13px;border-radius:30px;border:1px solid #e5ebf2;font-size:.86rem}
        .footer{color:#7b8ba0}
        .form-control:disabled,.form-select:disabled{background:#edf3f8;color:#42546b;opacity:1}
        .section-kicker{color:#078da8;font-size:.75rem;font-weight:800;letter-spacing:.12em}
        .form-section{border:1px solid #e7edf4;border-radius:13px;padding:18px}
        .survey-choice{border:1px solid #e2eaf2;border-radius:12px;padding:14px;height:100%;background:#fff}
        .survey-choice:has(input:checked){border-color:#12bcd2;background:#f0fcfe}
        .required:after{content:' *';color:#dc3545}
    </style>
</head>
<body>
<header class="topbar py-3">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a href="<?= site_url('/') ?>" class="d-flex align-items-center gap-3 text-decoration-none text-white">
            <span class="brand-mark">S</span>
            <span><strong class="d-block">SURVEI DPMPTSP</strong><small class="text-white-50">SKM · SPKP · SPAK</small></span>
        </a>
        <a href="<?= site_url('masuk') ?>" class="btn btn-outline-light btn-sm px-3">Login Pengelola</a>
    </div>
</header>

<main class="container py-4 py-lg-5">
    <section class="hero p-4 p-lg-5 mb-4 mb-lg-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="small text-uppercase fw-semibold mb-2" style="color:#65d9e8;letter-spacing:.12em">Transparansi pelayanan publik</div>
                <h1 class="display-6 fw-bold mb-3">Hasil Survei Pelayanan</h1>
                <p class="mb-0">Informasi ringkasan hasil Survei Kepuasan Masyarakat, Persepsi Kualitas Pelayanan, dan Persepsi Anti Korupsi DPMPTSP Provinsi Kalimantan Selatan.</p>
            </div>
            <div class="col-lg-4 d-none d-lg-flex justify-content-end">
                <div class="text-end"><div class="display-3 fw-bold opacity-25">SKM</div><div class="small text-white-50">SPKP · SPAK</div></div>
            </div>
        </div>
    </section>

    <?php if (($resi ?? '') !== ''): ?>
    <section class="card form-card mb-4 mb-lg-5">
        <div class="card-body p-4 p-lg-5">
            <div class="section-kicker mb-2">AKSES SURVEI RESPONDEN</div>
            <h2 class="h4 fw-bold mb-2">Verifikasi Nomor Resi</h2>
            <p class="text-secondary mb-4">Masukkan nomor resi permohonan SIMAPAN untuk memeriksa kelayakan pengisian survei.</p>
            <form method="get" action="<?= site_url('/') ?>" class="row g-2 mb-4">
                <div class="col-md-9"><label for="resi" class="form-label fw-semibold">Nomor Resi</label><input class="form-control form-control-lg" id="resi" name="resi" value="<?= esc($resi) ?>" maxlength="20" required></div>
                <div class="col-md-3 d-flex align-items-end"><button class="btn btn-info btn-lg text-white w-100" type="submit">Periksa Resi</button></div>
            </form>

            <?php if (!empty($pesanResi)): ?>
                <div class="alert alert-<?= esc($pesanResi['tipe']) ?> mb-4" role="alert"><?= esc($pesanResi['teks']) ?></div>
            <?php endif; ?>
            <?php $pesanForm = session()->getFlashdata('pesan_form'); ?>
            <?php if (!empty($pesanForm)): ?>
                <div class="alert alert-<?= esc($pesanForm['tipe']) ?> mb-4" role="alert"><?= esc($pesanForm['teks']) ?></div>
            <?php endif; ?>

            <?php if (!empty($hasilResi)): ?>
                <?php if (!empty($daftarPengisian)): ?>
                    <div class="form-section mb-3">
                        <h3 class="h6 fw-bold mb-3">Status Pengisian Survei</h3>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead><tr><th>Survei</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                                <tbody>
                                <?php foreach ($daftarPengisian as $item): ?>
                                    <tr>
                                        <td><strong><?= esc($item['kode']) ?></strong><div class="small text-secondary"><?= esc($item['nama']) ?></div></td>
                                        <td>
                                            <?php if ($item['status'] === 'SELESAI'): ?><span class="badge text-bg-success">Selesai</span>
                                            <?php elseif ($item['status'] === 'SEDANG_DIISI'): ?><span class="badge text-bg-info">Sedang Diisi</span>
                                            <?php else: ?><span class="badge text-bg-secondary">Belum Mulai</span><?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if ($item['status'] !== 'SELESAI'): ?>
                                                <a class="btn btn-sm btn-info text-white" href="<?= site_url('survei/isi/' . (int) $item['id'] . '?resi=' . rawurlencode($resi)) ?>">Isi Survei</a>
                                            <?php else: ?><span class="small text-secondary">Terkunci</span><?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?= site_url('survei/identitas') ?>" class="border rounded-3 p-3 p-lg-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="resi" value="<?= esc($hasilResi['no_resi']) ?>">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div><h3 class="h6 fw-bold mb-1">Identitas Responden</h3><small class="text-secondary">Data permohonan telah diverifikasi melalui SIMAPAN.</small></div>
                        <span class="badge text-bg-success">Resi terverifikasi</span>
                    </div>

                    <div class="form-section mb-3">
                        <h4 class="h6 fw-bold mb-3">Data Pemohon</h4>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">No. Resi</label><input class="form-control" value="<?= esc($hasilResi['no_resi']) ?>" disabled></div>
                            <div class="col-md-6">
                                <label for="nama_pemohon" class="form-label required">Nama Pemohon</label>
                                <input class="form-control" id="nama_pemohon" name="nama_pemohon" value="<?= esc($hasilResi['nama_pemohon']) ?>" <?= $hasilResi['nama_pemohon'] !== '' ? 'readonly' : '' ?> required maxlength="200">
                                <?php if ($hasilResi['nama_pemohon'] !== ''): ?><div class="form-text">Nama diambil dari SIMAPAN dan tidak dapat diubah.</div><?php else: ?><div class="form-text">Nama tidak tersedia dari SIMAPAN. Silakan lengkapi.</div><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="gender_id" class="form-label required">Jenis Kelamin</label>
                                <select class="form-select" id="gender_id" name="gender_id" required><option value="">Pilih jenis kelamin</option>
                                    <?php foreach (($opsiGender ?? []) as $o): ?><option value="<?= (int) $o['id'] ?>"><?= esc($o['nama']) ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="pendidikan_id" class="form-label required">Pendidikan</label>
                                <select class="form-select" id="pendidikan_id" name="pendidikan_id" required><option value="">Pilih pendidikan</option>
                                    <?php foreach (($opsiPendidikan ?? []) as $o): ?><option value="<?= (int) $o['id'] ?>"><?= esc($o['nama']) ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="pekerjaan_id" class="form-label required">Pekerjaan</label>
                                <select class="form-select" id="pekerjaan_id" name="pekerjaan_id" required><option value="">Pilih pekerjaan</option>
                                    <?php foreach (($opsiPekerjaan ?? []) as $o): ?><option value="<?= (int) $o['id'] ?>"><?= esc($o['nama']) ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6"><label class="form-label">Jenis Perizinan</label><input class="form-control" value="<?= esc($hasilResi['nama_perizinan'] ?: $hasilResi['kode_izin'] ?: 'Tidak tersedia') ?>" disabled></div>
                        </div>
                    </div>

                    <div class="form-section mb-3">
                        <h4 class="h6 fw-bold mb-3">Pilih Survei</h4>
                        <?php if (!empty($surveiTersedia)): ?>
                            <div class="row g-2">
                                <?php foreach ($surveiTersedia as $s): ?>
                                    <div class="col-md-4"><label class="survey-choice d-block">
                                        <span class="form-check"><input class="form-check-input" type="checkbox" name="survei[]" value="<?= esc($s['kode']) ?>" id="survei_<?= esc($s['kode']) ?>">
                                        <span class="form-check-label fw-semibold" for="survei_<?= esc($s['kode']) ?>"><?= esc($s['kode']) ?></span></span>
                                        <small class="d-block text-secondary mt-2"><?= esc($s['nama']) ?></small>
                                    </label></div>
                                <?php endforeach; ?>
                            </div>
                            <div class="form-text mt-2">Anda dapat memilih satu, dua, atau ketiga jenis survei yang tersedia.</div>
                        <?php else: ?>
                            <div class="alert alert-warning mb-0">Belum ada survei yang aktif dan memiliki versi instrumen aktif. Admin perlu mengaktifkan jenis survei serta menerbitkan instrumennya terlebih dahulu.</div>
                        <?php endif; ?>
                    </div>

                    <div class="form-section mb-3">
                        <h4 class="h6 fw-bold mb-3">Persetujuan dan Disclaimer</h4>
                        <?php if (!empty($disclaimerAktif)): ?>
                            <div class="border rounded-3 p-3 mb-3 bg-light" style="max-height:220px;overflow:auto;white-space:pre-line"><?= esc($disclaimerAktif['isi']) ?></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" value="1" id="setuju_disclaimer" name="setuju_disclaimer" required>
                                <label class="form-check-label" for="setuju_disclaimer">Saya telah membaca dan menyetujui disclaimer di atas.</label></div>
                            <div class="form-text">Versi disclaimer <?= (int) $disclaimerAktif['nomor_versi'] ?>. Persetujuan dicatat satu kali untuk satu rangkaian submission.</div>
                        <?php else: ?>
                            <div class="alert alert-warning mb-0">Disclaimer belum tersedia atau belum diaktifkan oleh Admin. Pengiriman belum dapat dilakukan.</div>
                        <?php endif; ?>
                    </div>

                    <?php $siapKirim = !empty($surveiTersedia) && !empty($disclaimerAktif); ?>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <small class="text-secondary">Sektor dan Bidang tidak diminta pada formulir publik.</small>
                        <button class="btn btn-info btn-lg text-white px-4" type="submit" <?= !$siapKirim ? 'disabled' : '' ?>>Simpan Identitas dan Lanjutkan</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
        <div><h2 class="h4 fw-bold mb-1">Visualisasi Hasil Survei</h2><p class="text-secondary mb-0">Grafik akan terisi setelah data hasil survei tersedia.</p></div>
        <span class="badge text-bg-light border fw-normal px-3 py-2">Dashboard publik</span>
    </div>
    <div class="row g-3 g-xl-4">
        <?php foreach ([['01','Kepuasan Masyarakat','SKM'],['02','Persepsi Kualitas Pelayanan','SPKP'],['03','Persepsi Anti Korupsi','SPAK']] as $survei): ?>
        <div class="col-12 col-lg-4"><section class="card survey-card"><div class="card-body p-3 p-lg-4">
            <div class="survey-label mb-2">SURVEI <?= esc($survei[0]) ?></div>
            <h3 class="h5 fw-bold mb-1"><?= esc($survei[1]) ?></h3><p class="small text-secondary mb-3"><?= esc($survei[2]) ?></p>
            <div class="chart-placeholder" aria-label="Kontainer grafik <?= esc($survei[2]) ?>"><span>Data <?= esc($survei[2]) ?> belum tersedia</span></div>
        </div></section></div>
        <?php endforeach; ?>
    </div>
    <div class="alert alert-light border mt-4 mb-0 small text-secondary" role="note">Catatan: tampilan grafik ini merupakan kontainer sementara. Nilai, indeks, predikat, dan interpretasi hasil akan ditampilkan setelah sumber data serta pedoman perhitungannya ditetapkan.</div>
    <footer class="footer text-center small py-4">DPMPTSP Provinsi Kalimantan Selatan · Sistem Survei Pelayanan</footer>
</main>
<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
