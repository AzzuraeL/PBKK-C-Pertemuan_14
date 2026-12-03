<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'TIKETIN — Online Ticket Booking & Management System') ?></title>
    <meta name="description" content="TIKETIN adalah platform pemesanan dan pengelolaan tiket berbasis web dengan CodeIgniter 4, e-ticket QR Code unik, stok real-time, dan dashboard penyelenggara.">

    <!-- Google Fonts: Inter & Poppins (PRD Section 9.1) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons (PRD Section 7.2 & 9.1) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Design System -->
    <link href="<?= base_url('assets/css/tiketin.css') ?>" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg tiketin-navbar sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
                <span class="brand-mark">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </span>
                <span>
                    <span class="brand-wordmark fs-5 d-block lh-1">TIKETIN</span>
                    <small class="text-muted" style="font-size: 0.68rem;">E-Ticketing Platform</small>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#tiketinNav" aria-controls="tiketinNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="tiketinNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= site_url('/') ?>#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= site_url('/') ?>#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= site_url('events') ?>">Jelajah Acara</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= site_url('/') ?>#alur-pemesanan">Cara Kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="<?= site_url('/') ?>#portal-fitur">Fitur &amp; Role</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="<?= site_url('login') ?>" class="btn btn-outline-primary btn-sm px-3 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </a>
                    <a href="<?= site_url('register') ?>" class="btn btn-tiketin-primary btn-sm px-3 py-2">
                        Daftar Akun
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="tiketin-footer pt-5 pb-4 mt-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-mark">
                            <i class="bi bi-ticket-perforated-fill"></i>
                        </span>
                        <span class="fs-5 fw-bold text-white font-heading">TIKETIN</span>
                    </div>
                    <p class="small mb-3">
                        Platform pemesanan dan pengelolaan tiket digital yang mudah digunakan, aman, transparan, dan efisien bagi penyelenggara maupun pelanggan.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-primary bg-opacity-25 border border-primary border-opacity-50 text-light">CodeIgniter 4</span>
                        <span class="badge bg-primary bg-opacity-25 border border-primary border-opacity-50 text-light">MySQL 8</span>
                        <span class="badge bg-primary bg-opacity-25 border border-primary border-opacity-50 text-light">Bootstrap 5</span>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-semibold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= site_url('/') ?>">Beranda</a></li>
                        <li><a href="<?= site_url('events') ?>">Daftar Acara</a></li>
                        <li><a href="<?= site_url('/') ?>#kategori">Kategori Tiket</a></li>
                        <li><a href="<?= site_url('/') ?>#alur-pemesanan">Alur Pemesanan</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-semibold mb-3">Kategori Awal</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= site_url('events?category=seminar-workshop') ?>">Seminar dan Workshop</a></li>
                        <li><a href="<?= site_url('events?category=konser-pertunjukan') ?>">Konser dan Pertunjukan</a></li>
                        <li><a href="<?= site_url('events?category=kegiatan-pendidikan') ?>">Kegiatan Pendidikan</a></li>
                        <li><a href="<?= site_url('events?category=festival-pameran') ?>">Festival dan Pameran</a></li>
                        <li><a href="<?= site_url('events?category=kegiatan-komunitas') ?>">Kegiatan Komunitas</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6 class="text-white fw-semibold mb-3">Akses Portal</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="<?= site_url('login') ?>"><i class="bi bi-person me-1"></i>Portal Customer</a></li>
                        <li><a href="<?= site_url('login') ?>"><i class="bi bi-building me-1"></i>Dashboard Event Organizer</a></li>
                        <li><a href="<?= site_url('login') ?>"><i class="bi bi-qr-code-scan me-1"></i>Portal Ticket Officer</a></li>
                        <li><a href="<?= site_url('login') ?>"><i class="bi bi-shield-lock me-1"></i>Super Admin Panel</a></li>
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small text-secondary">
                <div>&copy; <?= date('Y') ?> TIKETIN — Online Ticket Booking &amp; Management System.</div>
                <div>Sesuai PRD v1.0 &bull; Arsitektur MVC CodeIgniter 4</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/tiketin.js') ?>"></script>
</body>
</html>
