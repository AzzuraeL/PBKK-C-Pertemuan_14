<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- 1. HERO SECTION + PENCARIAN ACARA (PRD Section 1.1, 1.4, 2.1, 9.2) -->
<section id="beranda" class="hero-section">
    <div class="container position-relative z-1">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-badge mb-3">
                    <i class="bi bi-shield-check"></i>
                    Online Ticket Booking &amp; Management System
                </span>

                <h1 class="display-5 fw-bold mb-3">
                    Pesan Tiket Acara Lebih Cepat, Aman, dengan <span style="color: var(--tiketin-accent);">E-Ticket QR Code</span> Instan
                </h1>

                <p class="lead text-white-50 mb-4" style="max-width: 620px;">
                    TIKETIN menggantikan pemesanan tiket konvensional dengan informasi ketersediaan stok real-time,
                    pembayaran digital terverifikasi otomatis, dan validasi check-in anti tiket ganda.
                </p>

                <!-- Search Bar Acara (FR-017 & Section 9.2) -->
                <form action="<?= site_url('events') ?>" method="get" class="hero-search-card mb-4">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-primary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text"
                                       id="landingSearchInput"
                                       name="q"
                                       class="form-control"
                                       placeholder="Cari acara, kota, atau lokasi..."
                                       aria-label="Cari acara">
                            </div>
                        </div>
                        <div class="col-md-4 border-md-start">
                            <select id="landingCategorySelect" name="category" class="form-select" aria-label="Pilih kategori tiket">
                                <option value="all">Semua Kategori Tiket</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= esc($cat['slug']) ?>"><?= esc($cat['category_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="submit" class="btn btn-tiketin-accent py-2">
                                <i class="bi bi-compass me-1"></i>Cari Acara
                            </button>
                        </div>
                    </div>
                </form>

                <!-- KPI Trust Indicators (PRD Section 2.1) -->
                <div class="row g-3 text-white">
                    <div class="col-6 col-sm-3">
                        <div class="p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="fw-bold fs-5 text-warning">100%</div>
                            <small class="text-white-50 d-block">Akurasi Stok</small>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="fw-bold fs-5 text-warning">&le; 1 Mnt</div>
                            <small class="text-white-50 d-block">Terbit E-Ticket</small>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="fw-bold fs-5 text-warning">&le; 3 Dtk</div>
                            <small class="text-white-50 d-block">Validasi QR</small>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="fw-bold fs-5 text-warning">&ge; 99%</div>
                            <small class="text-white-50 d-block">Uptime Sistem</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visual E-Ticket Mockup (PRD Section 4.6 & 11.4) -->
            <div class="col-lg-5">
                <div class="eticket-mockup">
                    <div class="eticket-mockup-header d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-uppercase opacity-75 d-block" style="font-size: 0.7rem;">TIKETIN DIGITAL PASS</small>
                            <h6 class="fw-bold mb-0">Indonesia Fullstack Summit</h6>
                        </div>
                        <span class="badge bg-warning text-dark fw-bold">Status: Valid</span>
                    </div>

                    <div class="p-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-7">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Nomor Booking</small>
                                    <span class="fw-bold font-monospace text-primary">TKT-2026-8841</span>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted d-block">Kategori Tiket</small>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">VIP Pass &bull; 1 Peserta</span>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Jadwal &amp; Lokasi</small>
                                    <span class="small fw-semibold">19 Des 2026 &bull; Surabaya</span>
                                </div>
                            </div>
                            <div class="col-5 text-center">
                                <div class="p-2 border rounded-3 bg-light d-inline-block">
                                    <svg width="88" height="88" viewBox="0 0 88 88" role="img" aria-label="Contoh QR Code E-Ticket TIKETIN">
                                        <rect width="88" height="88" fill="#ffffff"/>
                                        <rect x="6" y="6" width="24" height="24" fill="#123B72"/>
                                        <rect x="10" y="10" width="16" height="16" fill="#ffffff"/>
                                        <rect x="14" y="14" width="8" height="8" fill="#123B72"/>
                                        <rect x="58" y="6" width="24" height="24" fill="#123B72"/>
                                        <rect x="62" y="10" width="16" height="16" fill="#ffffff"/>
                                        <rect x="66" y="14" width="8" height="8" fill="#123B72"/>
                                        <rect x="6" y="58" width="24" height="24" fill="#123B72"/>
                                        <rect x="10" y="62" width="16" height="16" fill="#ffffff"/>
                                        <rect x="14" y="66" width="8" height="8" fill="#123B72"/>
                                        <rect x="36" y="10" width="6" height="6" fill="#123B72"/>
                                        <rect x="46" y="16" width="6" height="6" fill="#2563EB"/>
                                        <rect x="36" y="24" width="14" height="6" fill="#123B72"/>
                                        <rect x="10" y="38" width="12" height="6" fill="#123B72"/>
                                        <rect x="28" y="36" width="10" height="10" fill="#2563EB"/>
                                        <rect x="44" y="36" width="12" height="6" fill="#123B72"/>
                                        <rect x="62" y="36" width="18" height="6" fill="#123B72"/>
                                        <rect x="38" y="50" width="8" height="12" fill="#123B72"/>
                                        <rect x="52" y="48" width="12" height="8" fill="#2563EB"/>
                                        <rect x="68" y="50" width="12" height="12" fill="#123B72"/>
                                        <rect x="40" y="68" width="14" height="12" fill="#123B72"/>
                                        <rect x="60" y="68" width="8" height="14" fill="#2563EB"/>
                                        <rect x="74" y="70" width="8" height="10" fill="#123B72"/>
                                    </svg>
                                </div>
                                <small class="d-block text-muted mt-1" style="font-size: 0.7rem;">Token Acak Unik</small>
                            </div>
                        </div>

                        <div class="eticket-divider"></div>

                        <div class="d-flex justify-content-between align-items-center small">
                            <span class="text-success fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i>Pembayaran Terverifikasi (Paid)
                            </span>
                            <span class="text-muted">PDF Ready</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. KATEGORI TIKET AWAL (PRD Section 1.3 & 9.2) -->
<section id="kategori" class="section-padding pb-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="section-eyebrow">Jenis Tiket Versi Awal</span>
                <h2 class="fw-bold mb-1">Jelajahi 5 Kategori Acara Utama</h2>
                <p class="text-muted mb-0">Pilih kategori untuk memfilter acara populer dan terbaru secara instan.</p>
            </div>
            <a href="<?= site_url('events') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                Lihat Semua Acara <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-3">
            <?php foreach ($categories as $cat): ?>
                <div class="col">
                    <button type="button"
                            class="category-card w-100 js-category-filter"
                            data-category-slug="<?= esc($cat['slug']) ?>">
                        <div class="category-icon-box">
                            <i class="bi <?= esc($cat['icon']) ?>"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark"><?= esc($cat['category_name']) ?></h6>
                        <p class="small text-muted mb-2"><?= esc($cat['description']) ?></p>
                        <span class="small fw-semibold text-primary">
                            <?= esc($cat['event_count']) ?>+ acara &rarr;
                        </span>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Live Filter Status Banner -->
        <div id="filterStatusBanner" class="alert alert-info d-none mt-4 d-flex flex-wrap justify-content-between align-items-center gap-2 mb-0">
            <div>
                <i class="bi bi-funnel-fill me-2"></i>
                Menampilkan <strong id="filterResultCount">0</strong> hasil acara yang sesuai dengan pencarian/kategori Anda.
            </div>
            <button type="button" id="resetFilterBtn" class="btn btn-sm btn-outline-primary fw-semibold">
                Reset Filter
            </button>
        </div>
    </div>
</section>

<!-- 3. EVENT POPULER (PRD Section 9.2) -->
<section id="event-populer" class="section-padding pt-4 pb-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-eyebrow">Paling Diminati</span>
                <h2 class="fw-bold mb-1">Event Populer</h2>
                <p class="text-muted mb-0">Stok tiket dihitung real-time (Kuota &minus; Reservasi &minus; Terjual) agar terhindar dari overselling.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($popularEvents as $event): ?>
                <?= view('partials/event_card', ['event' => $event, 'sectionKey' => 'popular']) ?>
            <?php endforeach; ?>
        </div>

        <div id="emptyPopularState" class="text-center py-4 bg-white rounded-4 border mt-3 d-none">
            <i class="bi bi-calendar-x fs-2 text-muted"></i>
            <p class="text-muted mb-0 mt-2">Tidak ada event populer yang cocok dengan kata kunci/kategori saat ini.</p>
        </div>
    </div>
</section>

<!-- 4. EVENT TERBARU (PRD Section 9.2) -->
<section id="event-terbaru" class="section-padding pt-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-eyebrow">Baru Dipublikasikan</span>
                <h2 class="fw-bold mb-1">Event Terbaru</h2>
                <p class="text-muted mb-0">Temukan jadwal terbaru dari seminar, festival, pendidikan, hingga komunitas.</p>
            </div>
            <a href="<?= site_url('events') ?>" class="fw-semibold text-decoration-none">
                Katalog Lengkap <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($latestEvents as $event): ?>
                <?= view('partials/event_card', ['event' => $event, 'sectionKey' => 'latest']) ?>
            <?php endforeach; ?>
        </div>

        <div id="emptyLatestState" class="text-center py-4 bg-white rounded-4 border mt-3 d-none">
            <i class="bi bi-calendar-x fs-2 text-muted"></i>
            <p class="text-muted mb-0 mt-2">Tidak ada event terbaru yang cocok dengan kata kunci/kategori saat ini.</p>
        </div>
    </div>
</section>

<!-- 5. ALUR PEMESANAN & CHECK-IN (PRD Section 5.1, 5.2, 8.4, 17) -->
<section id="alur-pemesanan" class="section-padding bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 720px;">
            <span class="section-eyebrow">Business Process &amp; Workflow</span>
            <h2 class="fw-bold mb-2">Dari Pilih Tiket Hingga Check-In dalam Satu Alur Terintegrasi</h2>
            <p class="text-muted mb-0">
                Setiap booking mengunci kuota secara atomik selama <strong>15 menit</strong> batas pembayaran. Jika kedaluwarsa, stok otomatis dilepas kembali.
            </p>
        </div>

        <div class="row g-3 row-cols-1 row-cols-md-3 row-cols-lg-5">
            <div class="col">
                <div class="step-card">
                    <span class="step-number">1</span>
                    <h6 class="fw-bold">Cari &amp; Pilih Tiket</h6>
                    <p class="small text-muted mb-0">Pilih acara dan kategori tiket (Early Bird, Regular, VIP) dengan sisa kuota transparan.</p>
                </div>
            </div>
            <div class="col">
                <div class="step-card">
                    <span class="step-number">2</span>
                    <h6 class="fw-bold">Booking &amp; Reservasi</h6>
                    <p class="small text-muted mb-0">Isi data peserta. Sistem membuat kode booking unik dan mereservasi stok sementara.</p>
                </div>
            </div>
            <div class="col">
                <div class="step-card">
                    <span class="step-number">3</span>
                    <h6 class="fw-bold">Bayar Digital</h6>
                    <p class="small text-muted mb-0">Selesaikan via Virtual Account, QRIS, E-Wallet, atau Transfer Bank sebelum 15 menit.</p>
                </div>
            </div>
            <div class="col">
                <div class="step-card">
                    <span class="step-number">4</span>
                    <h6 class="fw-bold">Terbit E-Ticket QR</h6>
                    <p class="small text-muted mb-0">Callback terverifikasi otomatis menerbitkan e-ticket PDF dan token QR acak unik.</p>
                </div>
            </div>
            <div class="col">
                <div class="step-card">
                    <span class="step-number">5</span>
                    <h6 class="fw-bold">Check-In Anti Ganda</h6>
                    <p class="small text-muted mb-0">Ticket Officer scan QR (&le; 3 detik). Status berubah <code>Used</code> sehingga tidak bisa dipakai ulang.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. PORTAL & USER ROLES (PRD Section 3, 9.3, 9.4, 18) -->
<section id="portal-fitur" class="section-padding">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 720px;">
            <span class="section-eyebrow">Dua Area Utama &amp; 4 Role RBAC</span>
            <h2 class="fw-bold mb-2">Dirancang untuk Pelanggan maupun Pengelola Acara</h2>
            <p class="text-muted mb-0">
                Memisahkan pengalaman belanja tiket yang praktis bagi Customer dan dashboard operasional lengkap bagi penyelenggara.
            </p>
        </div>

        <!-- Dual Portal Summary -->
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="bg-white border rounded-4 p-4 h-100 shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="category-icon-box mb-0">
                            <i class="bi bi-bag-check-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Customer Portal</h5>
                            <small class="text-muted">Pemesanan cepat tanpa antre manual</small>
                        </div>
                    </div>
                    <ul class="list-unstyled d-grid gap-2 mb-0 small">
                        <li><i class="bi bi-check2-circle text-primary me-2"></i>Pencarian dan filter acara berdasarkan nama, kategori, dan lokasi</li>
                        <li><i class="bi bi-check2-circle text-primary me-2"></i>Perhitungan otomatis: <code>Total = (Harga &times; Qty) + Admin Fee &minus; Diskon</code></li>
                        <li><i class="bi bi-check2-circle text-primary me-2"></i>Riwayat transaksi lengkap dengan status (Pending, Paid, Expired, Cancelled, Refunded)</li>
                        <li><i class="bi bi-check2-circle text-primary me-2"></i>Akses E-Ticket, QR Code unik, dan unduh PDF langsung dari akun pelanggan</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bg-white border rounded-4 p-4 h-100 shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="category-icon-box mb-0" style="background: rgba(245, 158, 11, 0.15); color: #B45309;">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Management Portal</h5>
                            <small class="text-muted">Dashboard operasional Admin, Organizer &amp; Officer</small>
                        </div>
                    </div>
                    <ul class="list-unstyled d-grid gap-2 mb-0 small">
                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Kelola acara, poster, jadwal, kategori tiket, kuota, dan periode penjualan</li>
                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Pantau statistik penjualan, pendapatan per acara, dan grafik transaksi terbaru</li>
                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Pemindai QR Code petugas untuk validasi keaslian tiket dan pencatatan waktu check-in</li>
                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Ekspor laporan acara, penjualan, transaksi, peserta, dan kehadiran (PDF / Excel)</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 4 User Roles (PRD Section 3) -->
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="role-card role-admin">
                    <span class="badge bg-primary-subtle text-primary mb-2">Role 01</span>
                    <h6 class="fw-bold">Super Admin</h6>
                    <p class="small text-muted mb-0">Akses penuh terhadap pengguna, persetujuan acara, seluruh transaksi, konfigurasi sistem, dan laporan terpusat.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="role-card role-organizer">
                    <span class="badge bg-info-subtle text-primary mb-2">Role 02</span>
                    <h6 class="fw-bold">Event Organizer</h6>
                    <p class="small text-muted mb-0">Mengelola acara yang menjadi kewenangannya, kategori tiket, kuota, daftar peserta, serta laporan acara terkait.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="role-card role-officer">
                    <span class="badge bg-warning-subtle text-dark mb-2">Role 03</span>
                    <h6 class="fw-bold">Ticket Officer</h6>
                    <p class="small text-muted mb-0">Memindai QR Code di pintu masuk, memvalidasi status pembayaran &amp; keaslian tiket, serta memantau status kehadiran.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="role-card role-customer">
                    <span class="badge bg-success-subtle text-success mb-2">Role 04</span>
                    <h6 class="fw-bold">Customer</h6>
                    <p class="small text-muted mb-0">Mencari acara, memesan tiket, menyelesaikan pembayaran, mengunduh e-ticket PDF, dan memeriksa riwayat sendiri.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. METODE PEMBAYARAN & KEAMANAN (PRD Section 4.5, 6, 11.4, 11.5) -->
<section class="py-5 bg-white border-top">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <span class="section-eyebrow">Pembayaran &amp; Keamanan</span>
                <h3 class="fw-bold mb-2">Transaksi Aman dengan Verifikasi Callback &amp; Token QR Acak</h3>
                <p class="text-muted mb-3">
                    Didukung transaksi database dan locking stok atomik untuk mencegah overselling, proteksi CSRF, serta idempotency webhook payment gateway.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="payment-chip"><i class="bi bi-bank"></i>Virtual Account</span>
                    <span class="payment-chip"><i class="bi bi-qr-code"></i>QRIS</span>
                    <span class="payment-chip"><i class="bi bi-wallet2"></i>E-Wallet</span>
                    <span class="payment-chip"><i class="bi bi-arrow-left-right"></i>Transfer Bank</span>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-4 rounded-4" style="background: var(--tiketin-primary); color: #fff;">
                    <h5 class="fw-bold mb-2">Siap Memesan Tiket atau Mengelola Acara Anda?</h5>
                    <p class="text-white-50 small mb-4">
                        Daftar sekarang sebagai Customer untuk mulai memesan e-ticket, atau masuk ke portal penyelenggara untuk publikasi acara perdana Anda.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= site_url('events') ?>" class="btn btn-tiketin-accent px-4">
                            <i class="bi bi-search me-1"></i>Jelajah Semua Acara
                        </a>
                        <a href="<?= site_url('register') ?>" class="btn btn-outline-light px-4 fw-semibold">
                            Daftar Gratis
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Booking Preview Modal (PRD Section 11.1 & 8.4) -->
<div class="modal fade" id="quickBookingModal" tabindex="-1" aria-labelledby="quickBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: var(--tiketin-primary);">
                <div>
                    <h5 class="modal-title fw-bold" id="quickBookingModalLabel">Simulasi Pemesanan Tiket</h5>
                    <small class="text-white-50" id="modalEventMeta">Pilih kategori dan jumlah tiket</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <h6 class="fw-bold text-primary mb-3" id="modalEventName">Nama Acara</h6>

                <div class="mb-3">
                    <label for="modalTierSelect" class="form-label small fw-semibold">Kategori Tiket</label>
                    <select id="modalTierSelect" class="form-select"></select>
                    <small class="text-muted d-block mt-1" id="modalAvailableBadge"></small>
                </div>

                <div class="mb-3">
                    <label for="modalQtyInput" class="form-label small fw-semibold">Jumlah Tiket</label>
                    <input type="number" id="modalQtyInput" class="form-control" value="1" min="1" max="5">
                </div>

                <div class="p-3 rounded-3 bg-light border mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal</span>
                        <strong id="modalSubtotal">Rp0</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Biaya Admin</span>
                        <strong id="modalAdminFee">Rp5.000</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Diskon</span>
                        <strong>Rp0</strong>
                    </div>
                    <div class="border-top pt-2 d-flex justify-content-between fs-6">
                        <span class="fw-bold">Total Pembayaran</span>
                        <strong class="text-primary" id="modalTotal">Rp0</strong>
                    </div>
                </div>

                <div id="modalPreviewFeedback" class="alert alert-success small d-none mb-0"></div>
            </div>
            <div class="modal-footer bg-light border-0 d-flex justify-content-between">
                <a id="modalDetailLink" href="#" class="btn btn-outline-primary btn-sm fw-semibold">
                    Halaman Detail Acara
                </a>
                <button type="button" id="modalConfirmPreviewBtn" class="btn btn-tiketin-primary btn-sm px-3">
                    <i class="bi bi-lock-fill me-1"></i>Simulasi Reservasi Stok
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
