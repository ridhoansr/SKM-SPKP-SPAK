<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($judul ?? 'Beranda') ?> | Aplikasi Survei DPMPTSP</title>

    <!-- Seluruh aset antarmuka dimuat dari folder lokal public/assets. -->
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/overlayscrollbars/css/overlayscrollbars.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">

    <style>
        /* Tema terang untuk area kerja, dengan sidebar navy sebagai identitas aplikasi. */
        html, body { color-scheme: light; }
        body { background-color: #f4f7fb; color: #263445; }
        .app-sidebar { background: #102b49; }
        .sidebar-brand .brand-link { color: #fff; }
        .app-header { background-color: #fff !important; }
        .app-main { background-color: #f4f7fb; }
        .app-content { min-height: calc(100vh - 150px); }
        .app-content .card { background-color: #fff; color: #263445; }
    </style>
    <?= $this->renderSection('css') ?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary" data-bs-theme="light">
<div class="app-wrapper">

    <!-- Navbar utama -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka atau tutup menu">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="<?= site_url('/') ?>" class="nav-link">Lihat Dashboard Publik</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item d-none d-sm-block me-3">
                    <span class="small text-secondary">
                        <?= esc(session()->get('nama')) ?> · <?= esc(session()->get('role')) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <form method="post" action="<?= site_url('keluar') ?>" id="formKeluar">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline-secondary btn-sm" type="submit">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= site_url('beranda') ?>" class="brand-link">
                <span class="brand-text fw-light">SURVEI DPMPTSP</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Navigasi utama">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                    <li class="nav-item">
                        <a href="<?= site_url('beranda') ?>" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Beranda</p>
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="px-3 mt-3 small text-white-50">
                Modul SKM, SPKP, dan SPAK akan ditambahkan bertahap.
            </div>
        </div>
    </aside>

    <!-- Konten halaman -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0"><?= esc($judul ?? 'Beranda') ?></h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="<?= site_url('beranda') ?>">Beranda</a></li>
                            <?php if (($judul ?? 'Beranda') !== 'Beranda'): ?>
                                <li class="breadcrumb-item active"><?= esc($judul) ?></li>
                            <?php endif; ?>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <!-- Notifikasi menjadi bagian app-main, bukan anak langsung app-wrapper. -->
                <div id="notifikasiLayout" class="alert alert-danger d-none" role="alert"></div>
                <?= $this->renderSection('konten') ?>
            </div>
        </div>
    </main>

    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">SKM · SPKP · SPAK</div>
        <strong>Aplikasi Survei DPMPTSP</strong>
    </footer>
</div>

<!-- Bootstrap Bundle sudah menyertakan Popper.js. -->
<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/overlayscrollbars/js/overlayscrollbars.browser.es6.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>

<script>
document.getElementById('formKeluar')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.currentTarget;
    const tombol = form.querySelector('button[type="submit"]');
    tombol.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'}
        });
        const hasil = await response.json();

        if (response.ok && hasil.status) {
            window.location.assign(hasil.data.redirect);
            return;
        }

        tombol.disabled = false;
        const notifikasi = document.getElementById('notifikasiLayout');
        notifikasi.textContent = hasil.pesan || 'Tidak dapat keluar dari aplikasi.';
        notifikasi.classList.remove('d-none');
    } catch (error) {
        tombol.disabled = false;
        const notifikasi = document.getElementById('notifikasiLayout');
        notifikasi.textContent = 'Terjadi gangguan saat menghubungi server. Silakan coba kembali.';
        notifikasi.classList.remove('d-none');
    }
});

// Pemeriksaan koneksi hanya dijalankan pada halaman yang memiliki elemen statusDb.
const elemenStatusDb = document.getElementById('statusDb');
if (elemenStatusDb) {
    fetch(<?= json_encode(site_url('status-sistem')) ?>, {
        headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'}
    })
    .then(response => response.json())
    .then(hasil => {
        elemenStatusDb.textContent =
            `Survei: ${hasil.data.survei ? 'Terhubung' : 'Terputus'} · SIMAPAN: ${hasil.data.simapan ? 'Terhubung' : 'Belum dikonfigurasi'}`;
    })
    .catch(() => {
        elemenStatusDb.textContent = 'Status belum dapat diperiksa';
    });
}
</script>
<?= $this->renderSection('js') ?>
</body>
</html>
