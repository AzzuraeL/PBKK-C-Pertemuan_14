<?php
/** @var array<string, mixed> $event */
/** @var string $sectionKey */
$sectionKey = $sectionKey ?? 'catalog';
$searchText = $event['event_name'] . ' ' . $event['category_name'] . ' ' . $event['venue'] . ' ' . $event['city'] . ' ' . $event['organizer_name'];
$posterClass = 'poster-' . ($event['accent_theme'] ?? 'blue');
$tiersJson = htmlspecialchars(json_encode($event['ticket_categories'], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
?>
<div class="col-md-6 col-lg-4 js-event-item"
     data-category="<?= esc($event['category_slug']) ?>"
     data-search="<?= esc($searchText) ?>"
     data-section="<?= esc($sectionKey) ?>">
    <article class="event-card">
        <div class="event-poster <?= esc($posterClass) ?>">
            <div class="d-flex justify-content-between align-items-start gap-2 position-relative z-1">
                <span class="badge bg-white text-dark fw-semibold px-2 py-1">
                    <?= esc($event['category_name']) ?>
                </span>
                <?php if ($event['total_available'] > 0): ?>
                    <span class="stock-pill bg-warning text-dark">
                        <i class="bi bi-ticket-detailed me-1"></i>Sisa <?= esc((string) $event['total_available']) ?>
                    </span>
                <?php else: ?>
                    <span class="stock-pill bg-danger text-white">Kuota Habis</span>
                <?php endif; ?>
            </div>

            <div class="position-relative z-1">
                <div class="small text-white-50 mb-1">
                    <i class="bi bi-building me-1"></i><?= esc($event['organizer_name']) ?>
                </div>
                <h5 class="fw-bold mb-0 text-white" style="font-size: 1.05rem; line-height: 1.35;">
                    <?= esc($event['event_name']) ?>
                </h5>
            </div>

            <i class="bi bi-qr-code event-poster-pattern"></i>
        </div>

        <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="small text-muted d-grid gap-1 mb-3">
                <div>
                    <i class="bi bi-calendar-event text-primary me-2"></i>
                    <span><?= esc($event['date_label']) ?> &bull; <?= esc($event['start_time']) ?>–<?= esc($event['end_time']) ?> WIB</span>
                </div>
                <div>
                    <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                    <span><?= esc($event['venue']) ?>, <?= esc($event['city']) ?></span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-1 mb-3">
                <?php foreach ($event['ticket_categories'] as $tier): ?>
                    <span class="tier-chip">
                        <?= esc($tier['ticket_name']) ?>
                        <?php if ($tier['available_qty'] === 0): ?>
                            <span class="text-danger">(Habis)</span>
                        <?php endif; ?>
                    </span>
                <?php endforeach; ?>
            </div>

            <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                <div>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Mulai dari</small>
                    <span class="fw-bold fs-6 text-primary">
                        Rp<?= number_format((int) $event['starting_price'], 0, ',', '.') ?>
                    </span>
                </div>

                <div class="d-flex gap-2">
                    <a href="<?= site_url('events/' . $event['slug']) ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                        Detail
                    </a>
                    <button type="button"
                            class="btn btn-tiketin-primary btn-sm js-open-booking-modal"
                            data-bs-toggle="modal"
                            data-bs-target="#quickBookingModal"
                            data-event-name="<?= esc($event['event_name']) ?>"
                            data-event-meta="<?= esc($event['date_label'] . ' • ' . $event['venue'] . ', ' . $event['city']) ?>"
                            data-event-url="<?= site_url('events/' . $event['slug']) ?>"
                            data-tiers="<?= $tiersJson ?>">
                        Pesan
                    </button>
                </div>
            </div>
        </div>
    </article>
</div>
