<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('events') ?>">Acara</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($event['event_name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white border rounded-4 overflow-hidden shadow-sm">
                    <div class="event-poster poster-<?= esc($event['accent_theme']) ?>" style="height: 230px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-white text-dark fw-semibold"><?= esc($event['category_name']) ?></span>
                            <span class="badge bg-warning text-dark fw-semibold">Status: <?= esc($event['status']) ?></span>
                        </div>
                        <div>
                            <small class="text-white-50 d-block mb-1">Diselenggarakan oleh <?= esc($event['organizer_name']) ?></small>
                            <h1 class="h3 fw-bold text-white mb-0"><?= esc($event['event_name']) ?></h1>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="row g-3 mb-4 pb-3 border-bottom small">
                            <div class="col-md-4">
                                <span class="text-muted d-block">Tanggal</span>
                                <strong><i class="bi bi-calendar-event text-primary me-1"></i><?= esc($event['date_label']) ?></strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block">Waktu</span>
                                <strong><i class="bi bi-clock text-primary me-1"></i><?= esc($event['start_time']) ?> – <?= esc($event['end_time']) ?> WIB</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block">Lokasi</span>
                                <strong><i class="bi bi-geo-alt text-danger me-1"></i><?= esc($event['venue']) ?></strong>
                                <div class="text-muted"><?= esc($event['address']) ?></div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-2">Deskripsi Acara</h5>
                        <p class="text-muted mb-4"><?= esc($event['description']) ?></p>

                        <h5 class="fw-bold mb-3">Ketersediaan Kategori Tiket</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th>Kuota</th>
                                        <th>Reservasi</th>
                                        <th>Terjual</th>
                                        <th>Sisa Tersedia</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($event['ticket_categories'] as $tier): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= esc($tier['ticket_name']) ?></td>
                                            <td>Rp<?= number_format((int) $tier['price'], 0, ',', '.') ?></td>
                                            <td><?= esc((string) $tier['quota']) ?></td>
                                            <td><?= esc((string) $tier['reserved_qty']) ?></td>
                                            <td><?= esc((string) $tier['sold_qty']) ?></td>
                                            <td>
                                                <?php if ($tier['available_qty'] > 0): ?>
                                                    <span class="badge bg-success-subtle text-success"><?= esc((string) $tier['available_qty']) ?> tiket</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">Habis</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Calculator Card (PRD Section 9.2 & 11.1) -->
            <div class="col-lg-4">
                <div id="detailBookingCalculator"
                     data-admin-fee="<?= esc((string) $adminFee) ?>"
                     class="bg-white border rounded-4 p-4 shadow-sm sticky-top" style="top: 84px;">
                    <h5 class="fw-bold mb-3">Pilih Tiket &amp; Estimasi Biaya</h5>

                    <div class="d-grid gap-2 mb-3">
                        <?php $firstChecked = false; ?>
                        <?php foreach ($event['ticket_categories'] as $tier): ?>
                            <?php
                            $disabled = $tier['available_qty'] <= 0;
                            $checked = ! $disabled && ! $firstChecked;
                            if ($checked) {
                                $firstChecked = true;
                            }
                            ?>
                            <label class="border rounded-3 p-3 d-flex justify-content-between align-items-center <?= $disabled ? 'opacity-50 bg-light' : '' ?>" style="cursor: pointer;">
                                <div class="form-check mb-0">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="ticket_tier"
                                           value="<?= esc((string) $tier['id']) ?>"
                                           data-price="<?= esc((string) $tier['price']) ?>"
                                           data-max="<?= esc((string) min($tier['max_per_order'], $tier['available_qty'])) ?>"
                                           <?= $checked ? 'checked' : '' ?>
                                           <?= $disabled ? 'disabled' : '' ?>>
                                    <span class="fw-semibold d-block"><?= esc($tier['ticket_name']) ?></span>
                                    <small class="text-muted">Sisa <?= esc((string) $tier['available_qty']) ?> &bull; Maks <?= esc((string) $tier['max_per_order']) ?></small>
                                </div>
                                <strong class="text-primary">Rp<?= number_format((int) $tier['price'], 0, ',', '.') ?></strong>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label for="detailQtyInput" class="form-label small fw-semibold">Jumlah Tiket</label>
                        <input type="number" id="detailQtyInput" class="form-control" value="1" min="1" max="5">
                    </div>

                    <div class="p-3 rounded-3 bg-light border small mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Subtotal</span>
                            <strong id="detailSubtotal">Rp0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Biaya Admin</span>
                            <strong>Rp<?= number_format((int) $adminFee, 0, ',', '.') ?></strong>
                        </div>
                        <div class="border-top pt-2 mt-2 d-flex justify-content-between fs-6">
                            <span class="fw-bold">Total</span>
                            <strong class="text-primary" id="detailTotal">Rp0</strong>
                        </div>
                    </div>

                    <a href="<?= site_url('login') ?>" class="btn btn-tiketin-primary w-100 py-2 mb-2">
                        <i class="bi bi-ticket-perforated me-1"></i>Lanjutkan Pemesanan
                    </a>
                    <small class="text-muted d-block text-center">
                        Login diperlukan untuk membuat booking &amp; menerima e-ticket PDF.
                    </small>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
