<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                    <div class="text-center mb-4">
                        <span class="brand-mark mb-2"><i class="bi bi-person-plus-fill"></i></span>
                        <h3 class="fw-bold mb-1">Daftar Akun TIKETIN</h3>
                        <p class="text-muted small mb-0">Buat akun Customer untuk memesan acara dan mengunduh e-ticket QR Code.</p>
                    </div>

                    <form action="<?= site_url('register') ?>" method="get">
                        <div class="mb-3">
                            <label for="regName" class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" id="regName" class="form-control" placeholder="Nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label for="regEmail" class="form-label small fw-semibold">Email</label>
                            <input type="email" id="regEmail" class="form-control" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="regPhone" class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="tel" id="regPhone" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="mb-3">
                            <label for="regPassword" class="form-label small fw-semibold">Password</label>
                            <input type="password" id="regPassword" class="form-control" placeholder="Minimal 8 karakter" required>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-tiketin-primary py-2">Buat Akun</button>
                        </div>
                    </form>

                    <p class="text-center small text-muted mb-0">
                        Sudah punya akun? <a href="<?= site_url('login') ?>" class="fw-semibold">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
