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
        .form-control:disabled{background:#edf3f8;color:#42546b;opacity:1}
        .section-kicker{color:#078da8;font-size:.75rem;font-weight:800;letter-spacing:.12em}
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

            <?php if (!empty($hasilResi)): ?>
                <div class="border rounded-3 p-3 p-lg-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <h3 class="h6 fw-bold mb-0">Data Permohonan dari SIMAPAN</h3>
                        <span class="badge text-bg-success">Resi terverifikasi</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">No. Resi</label><input class="form-control" value="<?= esc($hasilResi['no_resi']) ?>" disabled></div>
                        <div class="col-md-6"><label class="form-label">Nama Pemohon</label><input class="form-control" value="<?= esc($hasilResi['nama_pemohon']) ?>" disabled></div>
                        <div class="col-md-6"><label class="form-label">Jenis Kelamin</label><input class="form-control" value="Diisi pada tahap identitas responden" disabled></div>
                        <div class="col-md-6"><label class="form-label">Pendidikan</label><input class="form-control" value="Diisi pada tahap identitas responden" disabled></div>
                        <div class="col-md-6"><label class="form-label">Pekerjaan</label><input class="form-control" value="Diisi pada tahap identitas responden" disabled></div>
                        <div class="col-md-6"><label class="form-label">Jenis Perizinan</label><input class="form-control" value="<?= esc($hasilResi['nama_perizinan'] ?: $hasilResi['kode_izin'] ?: 'Tidak tersedia') ?>" disabled></div>
                    </div>
                    <div class="alert alert-info mt-4 mb-0 small">Nomor resi telah ditemukan dan persetujuan SIMAPAN telah terpenuhi. Form identitas lanjutan dan penyimpanan submission akan dihubungkan pada tahap berikutnya setelah skema tabel jawaban aplikasi baru diverifikasi. Sektor dan Bidang tidak ditampilkan kepada responden.</div>
                </div>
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
