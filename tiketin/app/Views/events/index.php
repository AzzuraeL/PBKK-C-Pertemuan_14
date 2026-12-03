<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="bg-white border rounded-4 p-4 mb-4 shadow-sm">
            <div class="row align-items-center g-3">
                <div class="col-lg-5">
                    <span class="section-eyebrow mb-1">Katalog Acara</span>
                    <h2 class="fw-bold mb-1">Daftar Acara TIKETIN</h2>
                    <p class="text-muted small mb-0">Menampilkan acara berstatus Published beserta kuota tiket tersedia secara real-time.</p>
                </div>
                <div class="col-lg-7">
                    <form action="<?= site_url('events') ?>" method="get" class="row g-2">
                        <div class="col-sm-6">
                            <input type="text" name="q" value="<?= esc($activeQuery) ?>" class="form-control" placeholder="Cari nama acara, kota, lokasi...">
                        </div>
                        <div class="col-sm-4">
                            <select name="category" class="form-select">
                                <option value="all">Semua Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= esc($cat['slug']) ?>" <?= $activeCategory === $cat['slug'] ? 'selected' : '' ?>>
                                        <?= esc($cat['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-2 d-grid">
                            <button type="submit" class="btn btn-tiketin-primary">Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php if (empty($events)): ?>
            <div class="text-center py-5 bg-white border rounded-4">
                <i class="bi bi-search fs-1 text-muted"></i>
                <h5 class="fw-bold mt-3">Acara Tidak Ditemukan</h5>
                <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih semua kategori.</p>
                <a href="<?= site_url('events') ?>" class="btn btn-tiketin-primary btn-sm">Tampilkan Semua Acara</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($events as $event): ?>
                    <?= view('partials/event_card', ['event' => $event, 'sectionKey' => 'catalog']) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
