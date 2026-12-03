(function () {
    'use strict';

    const formatRupiah = (value) => {
        return 'Rp' + Number(value || 0).toLocaleString('id-ID');
    };

    // Landing page live search & category filter
    const searchInput = document.getElementById('landingSearchInput');
    const categorySelect = document.getElementById('landingCategorySelect');
    const categoryCards = document.querySelectorAll('.js-category-filter');
    const eventItems = document.querySelectorAll('.js-event-item');
    const filterStatusBanner = document.getElementById('filterStatusBanner');
    const filterResultCount = document.getElementById('filterResultCount');
    const resetFilterBtn = document.getElementById('resetFilterBtn');

    function applyLandingFilters() {
        if (!eventItems.length) return;

        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const activeCat = categorySelect ? categorySelect.value : 'all';

        let visiblePopular = 0;
        let visibleLatest = 0;

        eventItems.forEach((item) => {
            const itemCat = item.getAttribute('data-category') || '';
            const itemText = (item.getAttribute('data-search') || '').toLowerCase();

            const matchesCategory = activeCat === 'all' || itemCat === activeCat;
            const matchesQuery = query === '' || itemText.includes(query);
            const show = matchesCategory && matchesQuery;

            item.classList.toggle('d-none', !show);

            if (show) {
                if (item.getAttribute('data-section') === 'popular') visiblePopular++;
                if (item.getAttribute('data-section') === 'latest') visibleLatest++;
            }
        });

        const emptyPopular = document.getElementById('emptyPopularState');
        const emptyLatest = document.getElementById('emptyLatestState');
        if (emptyPopular) emptyPopular.classList.toggle('d-none', visiblePopular > 0);
        if (emptyLatest) emptyLatest.classList.toggle('d-none', visibleLatest > 0);

        categoryCards.forEach((card) => {
            const cardCat = card.getAttribute('data-category-slug');
            card.classList.toggle('active', cardCat === activeCat);
        });

        if (filterStatusBanner && filterResultCount) {
            const isFiltered = query !== '' || activeCat !== 'all';
            filterStatusBanner.classList.toggle('d-none', !isFiltered);
            filterResultCount.textContent = String(visiblePopular + visibleLatest);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyLandingFilters);
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', applyLandingFilters);
    }

    categoryCards.forEach((card) => {
        card.addEventListener('click', () => {
            const slug = card.getAttribute('data-category-slug') || 'all';
            if (categorySelect) {
                categorySelect.value = categorySelect.value === slug ? 'all' : slug;
            }
            applyLandingFilters();

            const targetSection = document.getElementById('event-populer');
            if (targetSection) {
                targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (categorySelect) categorySelect.value = 'all';
            applyLandingFilters();
        });
    }

    // Quick Booking Preview Modal (PRD Section 11.1 & 8.4)
    const bookingModalEl = document.getElementById('quickBookingModal');
    const bookingButtons = document.querySelectorAll('.js-open-booking-modal');

    if (bookingModalEl && bookingButtons.length) {
        const modalEventName = document.getElementById('modalEventName');
        const modalEventMeta = document.getElementById('modalEventMeta');
        const modalTierSelect = document.getElementById('modalTierSelect');
        const modalQtyInput = document.getElementById('modalQtyInput');
        const modalAvailableBadge = document.getElementById('modalAvailableBadge');
        const modalSubtotal = document.getElementById('modalSubtotal');
        const modalAdminFee = document.getElementById('modalAdminFee');
        const modalTotal = document.getElementById('modalTotal');
        const modalDetailLink = document.getElementById('modalDetailLink');
        const modalConfirmPreviewBtn = document.getElementById('modalConfirmPreviewBtn');
        const modalPreviewFeedback = document.getElementById('modalPreviewFeedback');

        const ADMIN_FEE = 5000;
        let currentTiers = [];

        function updateModalCalculation() {
            if (!currentTiers.length || !modalTierSelect || !modalQtyInput) return;

            const idx = parseInt(modalTierSelect.value, 10) || 0;
            const tier = currentTiers[idx] || currentTiers[0];
            const maxAllowed = Math.max(1, Math.min(tier.max_per_order, tier.available_qty));

            modalQtyInput.max = String(maxAllowed);
            let qty = parseInt(modalQtyInput.value, 10) || 1;
            if (tier.available_qty <= 0) {
                qty = 0;
            } else {
                qty = Math.max(1, Math.min(maxAllowed, qty));
                modalQtyInput.value = String(qty);
            }

            if (modalAvailableBadge) {
                modalAvailableBadge.textContent = tier.available_qty > 0
                    ? `Tersedia ${tier.available_qty} tiket (Maks ${tier.max_per_order}/order)`
                    : 'Kuota habis';
            }

            const subtotal = tier.price * qty;
            const total = qty > 0 ? subtotal + ADMIN_FEE : 0;

            if (modalSubtotal) modalSubtotal.textContent = formatRupiah(subtotal);
            if (modalAdminFee) modalAdminFee.textContent = formatRupiah(qty > 0 ? ADMIN_FEE : 0);
            if (modalTotal) modalTotal.textContent = formatRupiah(total);
        }

        bookingButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const name = btn.getAttribute('data-event-name') || '';
                const meta = btn.getAttribute('data-event-meta') || '';
                const url = btn.getAttribute('data-event-url') || '#';
                const tiersRaw = btn.getAttribute('data-tiers') || '[]';

                try {
                    currentTiers = JSON.parse(tiersRaw);
                } catch (e) {
                    currentTiers = [];
                }

                if (modalEventName) modalEventName.textContent = name;
                if (modalEventMeta) modalEventMeta.textContent = meta;
                if (modalDetailLink) modalDetailLink.setAttribute('href', url);
                if (modalPreviewFeedback) modalPreviewFeedback.classList.add('d-none');

                if (modalTierSelect) {
                    modalTierSelect.innerHTML = '';
                    currentTiers.forEach((tier, i) => {
                        const opt = document.createElement('option');
                        opt.value = String(i);
                        const stockText = tier.available_qty > 0
                            ? `Sisa ${tier.available_qty}`
                            : 'Habis';
                        opt.textContent = `${tier.ticket_name} — ${formatRupiah(tier.price)} (${stockText})`;
                        if (tier.available_qty <= 0) opt.disabled = true;
                        modalTierSelect.appendChild(opt);
                    });

                    const firstAvailable = currentTiers.findIndex((t) => t.available_qty > 0);
                    if (firstAvailable >= 0) modalTierSelect.value = String(firstAvailable);
                }

                if (modalQtyInput) modalQtyInput.value = '1';
                updateModalCalculation();
            });
        });

        if (modalTierSelect) modalTierSelect.addEventListener('change', updateModalCalculation);
        if (modalQtyInput) modalQtyInput.addEventListener('input', updateModalCalculation);

        if (modalConfirmPreviewBtn && modalPreviewFeedback) {
            modalConfirmPreviewBtn.addEventListener('click', () => {
                const bookingCode = 'TKT-' + Math.random().toString(36).substring(2, 8).toUpperCase();
                modalPreviewFeedback.innerHTML = `
                    <i class="bi bi-clock-history me-1"></i>
                    Simulasi reservasi stok dibuat dengan kode <strong>${bookingCode}</strong>.
                    Batas waktu pembayaran awal: <strong>15 menit</strong> (VA / QRIS / E-Wallet).
                `;
                modalPreviewFeedback.classList.remove('d-none');
            });
        }
    }

    // Event Detail page interactive calculator
    const detailCalculator = document.getElementById('detailBookingCalculator');
    if (detailCalculator) {
        const tierRadios = detailCalculator.querySelectorAll('input[name="ticket_tier"]');
        const qtyInput = document.getElementById('detailQtyInput');
        const subtotalEl = document.getElementById('detailSubtotal');
        const totalEl = document.getElementById('detailTotal');
        const adminFee = parseInt(detailCalculator.getAttribute('data-admin-fee') || '5000', 10);

        const recalculateDetail = () => {
            const checked = detailCalculator.querySelector('input[name="ticket_tier"]:checked');
            if (!checked || !qtyInput) return;

            const price = parseInt(checked.getAttribute('data-price') || '0', 10);
            const max = parseInt(checked.getAttribute('data-max') || '1', 10);
            qtyInput.max = String(Math.max(1, max));

            const qty = Math.max(1, Math.min(max, parseInt(qtyInput.value || '1', 10)));
            qtyInput.value = String(qty);

            const subtotal = price * qty;
            const total = subtotal + adminFee;

            if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
            if (totalEl) totalEl.textContent = formatRupiah(total);
        };

        tierRadios.forEach((r) => r.addEventListener('change', recalculateDetail));
        if (qtyInput) qtyInput.addEventListener('input', recalculateDetail);
        recalculateDetail();
    }
})();
