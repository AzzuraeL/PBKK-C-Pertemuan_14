<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm">
                    <div class="text-center mb-4">
                        <span class="brand-mark mb-2"><i class="bi bi-shield-lock-fill"></i></span>
                        <h3 class="fw-bold mb-1">Masuk ke TIKETIN</h3>
                        <p class="text-muted small mb-0">Akses Customer, Event Organizer, Ticket Officer, atau Super Admin.</p>
                    </div>

                    <form action="<?= site_url('login') ?>" method="get">
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label small fw-semibold">Email</label>
                            <input type="email" id="loginEmail" class="form-control" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label small fw-semibold">Password</label>
                            <input type="password" id="loginPassword" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-tiketin-primary py-2">Masuk</button>
                        </div>
                    </form>

                    <div class="alert alert-light border small mb-3">
                        <i class="bi bi-info-circle text-primary me-1"></i>
                        Halaman autentikasi ini terhubung dari Landing Page sesuai route <code>GET /login</code> pada PRD Section 10.1.
                    </div>

                    <p class="text-center small text-muted mb-0">
                        Belum punya akun? <a href="<?= site_url('register') ?>" class="fw-semibold">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
