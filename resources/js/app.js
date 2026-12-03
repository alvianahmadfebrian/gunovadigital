import { initHeroFluidBackground } from './hero-fluid-background.js';

function formatRupiah(amount) {
    return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
}

function initMobileMenu() {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const panel = document.getElementById('mobile-menu-panel');
    const iconOpen = document.getElementById('mobile-menu-icon-open');
    const iconClose = document.getElementById('mobile-menu-icon-close');

    if (!toggleBtn || !panel) {
        return;
    }

    toggleBtn.addEventListener('click', () => {
        const isHidden = panel.classList.contains('hidden');
        panel.classList.toggle('hidden', !isHidden);
        toggleBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        iconOpen?.classList.toggle('hidden', isHidden);
        iconClose?.classList.toggle('hidden', !isHidden);
    });
}

function initTabGroup(tabSelector, tabAttr, panelAttr, activeClasses, inactiveClasses) {
    const tabs = document.querySelectorAll(tabSelector);
    if (!tabs.length) {
        return;
    }

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const targetKey = tab.getAttribute(tabAttr);
            const panels = document.querySelectorAll(`[${panelAttr}]`);

            tabs.forEach((t) => {
                t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
                activeClasses.forEach((cls) => t.classList.toggle(cls, t === tab));
                inactiveClasses.forEach((cls) => t.classList.toggle(cls, t !== tab));
            });

            panels.forEach((panel) => {
                const matches = panel.getAttribute(panelAttr) === targetKey;
                panel.classList.toggle('hidden', !matches);
                panel.classList.toggle('block', matches);
            });
        });
    });
}

function initLicenseSelector() {
    const options = document.querySelectorAll('.license-option');
    const priceTarget = document.getElementById('selected-license-price');

    if (!options.length || !priceTarget) {
        return;
    }

    options.forEach((option) => {
        const radio = option.querySelector('input[type="radio"]');
        if (!radio) {
            return;
        }

        radio.addEventListener('change', () => {
            options.forEach((opt) => {
                const isSelected = opt === option;
                opt.classList.toggle('border-blue-electric', isSelected);
                opt.classList.toggle('bg-blue-electric/5', isSelected);
                opt.classList.toggle('border-border-hairline', !isSelected);
                opt.classList.toggle('bg-white', !isSelected);
            });

            const formattedPrice = option.getAttribute('data-price');
            if (formattedPrice) {
                priceTarget.textContent = formattedPrice;
            }
        });
    });
}

function initCatalogFilters() {
    const form = document.getElementById('catalog-filter-form');
    const loadingIndicator = document.getElementById('catalog-loading-indicator');

    if (!form) {
        return;
    }

    const showLoading = () => {
        loadingIndicator?.classList.remove('hidden');
    };

    form.addEventListener('submit', showLoading);

    ['catalog-category', 'catalog-price', 'catalog-sort'].forEach((id) => {
        const select = document.getElementById(id);
        select?.addEventListener('change', () => {
            showLoading();
            form.submit();
        });
    });
}

function initFormLoadingStates() {
    const forms = document.querySelectorAll('[data-loading-form]');
    forms.forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('[data-submit-btn]');
            if (btn) {
                btn.setAttribute('disabled', 'disabled');
                btn.classList.add('opacity-75', 'cursor-wait');
                btn.textContent = 'Memproses...';
            }
        });
    });
}

function initDemoPosApp() {
    const app = document.getElementById('demo-pos-app');
    if (!app) {
        return;
    }

    const linesEl = document.getElementById('pos-cart-lines');
    const subtotalEl = document.getElementById('pos-subtotal');
    const taxEl = document.getElementById('pos-tax');
    const totalEl = document.getElementById('pos-total');
    const resetBtn = document.getElementById('pos-reset-btn');
    const payBtn = document.getElementById('pos-pay-btn');
    const statusMsg = document.getElementById('pos-status-msg');

    const cart = new Map();

    function render() {
        if (!linesEl || !subtotalEl || !taxEl || !totalEl) {
            return;
        }

        if (cart.size === 0) {
            linesEl.innerHTML = '<p class="text-xs text-white/60">Belum ada item dipilih.</p>';
            subtotalEl.textContent = 'Rp 0';
            taxEl.textContent = 'Rp 0';
            totalEl.textContent = 'Rp 0';
            return;
        }

        let subtotal = 0;
        const rows = [];
        cart.forEach((item) => {
            const lineTotal = item.qty * item.price;
            subtotal += lineTotal;
            rows.push(
                `<div class="flex items-center justify-between gap-2 text-xs">
                    <span class="text-white/90">${item.qty}x ${item.name}</span>
                    <span class="font-mono text-white">${formatRupiah(lineTotal)}</span>
                </div>`
            );
        });

        const tax = Math.round(subtotal * 0.11);
        const total = subtotal + tax;

        linesEl.innerHTML = rows.join('');
        subtotalEl.textContent = formatRupiah(subtotal);
        taxEl.textContent = formatRupiah(tax);
        totalEl.textContent = formatRupiah(total);
    }

    app.querySelectorAll('[data-pos-item]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const sku = btn.getAttribute('data-sku');
            const name = btn.getAttribute('data-name');
            const price = Number(btn.getAttribute('data-price'));
            if (!sku || !name) {
                return;
            }
            const existing = cart.get(sku) || { sku, name, price, qty: 0 };
            existing.qty += 1;
            cart.set(sku, existing);
            statusMsg?.classList.add('hidden');
            render();
        });
    });

    resetBtn?.addEventListener('click', () => {
        cart.clear();
        statusMsg?.classList.add('hidden');
        render();
    });

    payBtn?.addEventListener('click', () => {
        if (!statusMsg) {
            return;
        }
        statusMsg.classList.remove('hidden');
        if (cart.size === 0) {
            statusMsg.textContent = 'Pilih minimal satu item sebelum memproses simulasi pembayaran.';
            return;
        }
        statusMsg.textContent = 'Transaksi simulasi tercatat. Struk siap dicetak (mode demo).';
        cart.clear();
        render();
    });
}

function initDemoInventoryApp() {
    const app = document.getElementById('demo-inventory-app');
    if (!app) {
        return;
    }

    const filterBtns = app.querySelectorAll('.inv-filter-btn');
    const rows = app.querySelectorAll('#inv-table-body tr');

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-inv-filter');
            filterBtns.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('bg-navy', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('bg-surface-soft', !active);
                b.classList.toggle('text-navy', !active);
            });

            rows.forEach((row) => {
                const isLow = row.getAttribute('data-low') === 'true';
                row.classList.toggle('hidden', mode === 'low' && !isLow);
            });
        });
    });

    app.querySelectorAll('.inv-adj').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('tr');
            const valEl = row?.querySelector('.inv-stock-val');
            if (!row || !valEl) {
                return;
            }
            const delta = Number(btn.getAttribute('data-delta') || 0);
            const current = Number(valEl.textContent || 0);
            const next = Math.max(0, current + delta);
            valEl.textContent = String(next);
            const isLow = next < 20;
            row.setAttribute('data-low', isLow ? 'true' : 'false');
            row.classList.toggle('bg-blue-electric/5', isLow);
            valEl.classList.toggle('text-blue-electric', isLow);
            valEl.classList.toggle('text-navy', !isLow);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const heroFluid = initHeroFluidBackground();
    if (heroFluid) {
        window.addEventListener('pagehide', () => heroFluid.destroy(), { once: true });
    }
    initMobileMenu();
    initTabGroup(
        '.hero-preview-tab',
        'data-hero-tab',
        'data-hero-panel',
        ['bg-navy', 'text-white', 'border-navy', 'shadow-[0_2px_8px_rgba(6,17,45,0.18)]'],
        ['bg-white/90', 'text-slate-dark', 'border-navy/12']
    );
    initTabGroup(
        '.gallery-thumb-btn',
        'data-gallery-tab',
        'data-gallery-panel',
        ['border-blue-electric', 'bg-blue-electric/5', 'text-navy'],
        ['border-border-hairline', 'bg-surface-soft/50', 'text-slate-dark']
    );
    initLicenseSelector();
    initCatalogFilters();
    initFormLoadingStates();
    initDemoPosApp();
    initDemoInventoryApp();
});
