/*
 * Interaksi Ringan GroupBuy (Vanilla JavaScript)
 * Mencakup: menu HP, sidebar drawer HP, dropdown akun, hitung mundur WIB,
 * kalkulator estimasi harga grup, pratinjau tingkat diskon penjual,
 * pratinjau unggah gambar, dan cegah klik ganda.
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Menu Navigasi HP (Pembeli)
    const mobileMenuBtn = document.querySelector('[data-mobile-nav-toggle]');
    const mobileDrawer = document.getElementById('mobileBuyerNav');
    if (mobileMenuBtn && mobileDrawer) {
        mobileMenuBtn.addEventListener('click', () => {
            const expanded = mobileDrawer.classList.toggle('is-open');
            mobileMenuBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }

    // 2. Sidebar Drawer HP (Seller Center & Admin)
    const sidebar = document.getElementById('panelSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const openSidebarBtns = document.querySelectorAll('[data-sidebar-toggle]');

    const closeSidebar = () => {
        if (sidebar) sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
    };

    openSidebarBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (sidebar) sidebar.classList.toggle('is-open');
            if (backdrop) backdrop.classList.toggle('is-open');
        });
    });

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeSidebar();
            document.querySelectorAll('details.gb-dropdown[open]').forEach((d) => d.removeAttribute('open'));
        }
    });

    // Tutup dropdown profil saat klik di luar
    document.addEventListener('click', (e) => {
        document.querySelectorAll('details.gb-dropdown[open]').forEach((dropdown) => {
            if (!dropdown.contains(e.target)) {
                dropdown.removeAttribute('open');
            }
        });
    });

    // 3. Hitung Mundur Waktu Server (hanya membantu tampilan, server tetap menjadi sumber kebenaran)
    const countdownNodes = document.querySelectorAll('[data-countdown-end]');
    if (countdownNodes.length > 0) {
        const formatDiff = (secondsLeft) => {
            if (secondsLeft <= 0) {
                return 'Periode berakhir';
            }
            const days = Math.floor(secondsLeft / 86400);
            const hours = Math.floor((secondsLeft % 86400) / 3600);
            const mins = Math.floor((secondsLeft % 3600) / 60);
            const secs = secondsLeft % 60;

            if (days > 0) {
                return `${days} hari ${hours} jam ${mins} menit`;
            }
            if (hours > 0) {
                return `${hours} jam ${mins} menit ${secs} detik`;
            }
            return `${mins} menit ${secs} detik`;
        };

        countdownNodes.forEach((node) => {
            const endTs = parseInt(node.getAttribute('data-countdown-end') || '0', 10);
            const serverNow = parseInt(node.getAttribute('data-server-now') || '0', 10);
            if (!endTs || !serverNow) return;

            const clientStart = Math.floor(Date.now() / 1000);
            const tick = () => {
                const elapsed = Math.floor(Date.now() / 1000) - clientStart;
                const remaining = endTs - (serverNow + elapsed);
                node.textContent = formatDiff(remaining);
            };
            tick();
            setInterval(tick, 1000);
        });
    }

    // 4. Kalkulator Estimasi Harga Setelah Bergabung di Halaman Detail Grup
    const estimatorRoot = document.getElementById('groupEstimator');
    if (estimatorRoot) {
        const qtyInput = document.getElementById('orderQuantityInput');
        const basePrice = parseInt(estimatorRoot.dataset.basePrice || '0', 10);
        const basis = estimatorRoot.dataset.basis || 'unit';
        const currentUnits = parseInt(estimatorRoot.dataset.currentUnits || '0', 10);
        const currentParticipants = parseInt(estimatorRoot.dataset.currentParticipants || '0', 10);
        const viewerQty = parseInt(estimatorRoot.dataset.viewerQty || '0', 10);
        const viewerActive = estimatorRoot.dataset.viewerActive === '1';
        const tiers = JSON.parse(estimatorRoot.dataset.tiers || '[]');

        const rupiah = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');

        const updateEstimate = () => {
            if (!qtyInput) return;
            const qty = Math.max(1, parseInt(qtyInput.value || '1', 10) || 1);
            const unitsAfter = currentUnits - (viewerActive ? viewerQty : 0) + qty;
            const participantsAfter = currentParticipants - (viewerActive ? 1 : 0) + 1;
            const metric = basis === 'participant' ? participantsAfter : unitsAfter;

            let bestDisc = 0;
            tiers.forEach((t) => {
                if (metric >= t.min && t.percent > bestDisc) {
                    bestDisc = t.percent;
                }
            });

            const unitPrice = Math.round((basePrice * (100 - bestDisc)) / 100);
            const total = unitPrice * qty;
            const savings = Math.max(0, (basePrice - unitPrice) * qty);

            const elUnit = document.getElementById('estAfterUnit');
            const elDisc = document.getElementById('estAfterDisc');
            const elTotal = document.getElementById('estAfterTotal');
            const elSave = document.getElementById('estAfterSavings');

            if (elUnit) elUnit.textContent = rupiah(unitPrice) + ' / unit';
            if (elDisc) elDisc.textContent = bestDisc > 0 ? `Hemat ${bestDisc}%` : 'Harga Normal';
            if (elTotal) elTotal.textContent = rupiah(total);
            if (elSave) elSave.textContent = rupiah(savings);
        };

        if (qtyInput) {
            qtyInput.addEventListener('input', updateEstimate);
            qtyInput.addEventListener('change', updateEstimate);
            updateEstimate();
        }
    }

    // 5. Pratinjau Harga Tiap Tingkat Diskon saat Penjual Membuat/Mengubah Grup (F09)
    const groupForm = document.getElementById('sellerGroupForm');
    if (groupForm) {
        const productSelect = document.getElementById('groupProductSelect');
        const refreshTierPreviews = () => {
            let base = parseInt(groupForm.dataset.fixedBasePrice || '0', 10);
            if (!base && productSelect) {
                const opt = productSelect.options[productSelect.selectedIndex];
                base = parseInt(opt?.dataset.price || '0', 10);
            }
            const baseDisplay = document.getElementById('selectedBasePriceLabel');
            if (baseDisplay) {
                baseDisplay.textContent = base > 0 ? 'Rp' + base.toLocaleString('id-ID') : '-';
            }

            document.querySelectorAll('[data-tier-row]').forEach((row) => {
                const pctInput = row.querySelector('[data-tier-percent]');
                const out = row.querySelector('[data-tier-preview]');
                if (!pctInput || !out) return;
                const pct = parseInt(pctInput.value || '0', 10);
                if (base > 0 && pct > 0 && pct < 100) {
                    const price = Math.round((base * (100 - pct)) / 100);
                    out.textContent = 'Rp' + price.toLocaleString('id-ID') + ' / unit';
                } else {
                    out.textContent = '-';
                }
            });
        };

        groupForm.addEventListener('input', refreshTierPreviews);
        groupForm.addEventListener('change', refreshTierPreviews);
        refreshTierPreviews();
    }

    // 6. Pratinjau Berkas Foto Sebelum Diunggah
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const targetId = input.getAttribute('data-preview-target');
            const img = targetId ? document.getElementById(targetId) : null;
            if (!img || !input.files || !input.files[0]) return;
            const file = input.files[0];
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                img.src = ev.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    });

    // 7. Nonaktifkan Tombol Simpan Saat Form Dikirim (Cegah Klik Ganda)
    document.querySelectorAll('form:not([method="GET"]):not([method="get"])').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const confirmMsg = form.getAttribute('data-confirm');
            if (confirmMsg && !window.confirm(confirmMsg)) {
                e.preventDefault();
                return;
            }
            const submitBtns = form.querySelectorAll('button[type="submit"]');
            submitBtns.forEach((btn) => {
                if (btn.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                btn.dataset.submitting = '1';
                btn.disabled = true;
            });
        });
    });
});
