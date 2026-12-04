<?= $this->extend('layout/utama') ?>
<?= $this->section('konten') ?>
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 fw-bold mb-1">Beranda</h1>
        <p class="text-secondary mb-0">Ringkasan awal sistem Survei Kepuasan Masyarakat, Persepsi Kualitas Pelayanan, dan Persepsi Anti Korupsi.</p>
    </div>
</div>
<div class="row g-3">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Survei tersedia</div>
                <div class="fs-4 fw-bold">SKM · SPKP · SPAK</div>
                <div class="small text-secondary">Status instrumen ditampilkan setelah modul instrumen tersedia.</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Pengguna aktif</div>
                <div class="fs-4 fw-bold"><?= esc(session()->get('nama')) ?></div>
                <div class="small text-secondary">Role: <?= esc(session()->get('role')) ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Integrasi database</div>
                <div id="statusDb" class="fs-5 fw-bold">Memeriksa...</div>
                <div class="small text-secondary">Survei dan SIMAPAN</div>
            </div>
        </div>
    </div>
</div>
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <h2 class="h5">Fondasi aplikasi</h2>
        <p class="text-secondary mb-0">Autentikasi, pembatasan akses, pencatatan aktivitas, dan dua konfigurasi koneksi database disiapkan sebagai fondasi awal.</p>
    </div>
</div>
<?= $this->endSection() ?>
