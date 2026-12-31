// Shared UX helpers: form loading, dismissable alerts, confirmations,
// Caps Lock hint, and client-side table filtering. No jQuery/framework needed.

document.addEventListener('DOMContentLoaded', () => {
    // 1) Prevent double-submit & show progress on primary forms.
    document.querySelectorAll('form[data-loading]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const button = form.querySelector('[type="submit"], button[type="submit"]');
            if (button && button.dataset.loading === 'done') {
                event.preventDefault();
                return;
            }
            if (button) {
                button.dataset.loading = 'done';
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                const label = button.querySelector('[data-loading-label]') || button;
                if (!label.dataset.originalText) label.dataset.originalText = label.textContent.trim();
                label.textContent = button.dataset.loadingText || 'Memproses…';
            }
            form.querySelectorAll('input, select, textarea').forEach((el) => {
                if (el.type !== 'submit') el.readOnly = true;
            });
        });
    });

    // 2) Dismissable alerts (partials/alerts) + auto fade for success after 6s.
    document.querySelectorAll('[data-alert-dismiss]').forEach((btn) => {
        btn.addEventListener('click', () => btn.closest('[role="alert"]')?.remove());
    });
    document.querySelectorAll('[data-alert-auto]').forEach((alert) => {
        window.setTimeout(() => alert.classList.add('opacity-0', 'transition-opacity', 'duration-500'), 6000);
        window.setTimeout(() => alert.remove(), 6600);
    });

    // 3) Lightweight confirmation for destructive / exit actions.
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    // 4) Caps Lock warning next to a password field: <p data-caps-hint="password-id">
    document.querySelectorAll('[data-caps-hint]').forEach((hint) => {
        const input = document.getElementById(hint.dataset.capsHint);
        if (!input) return;
        const update = (event) => {
            const on = typeof event.getModifierState === 'function' && event.getModifierState('CapsLock');
            hint.classList.toggle('hidden', !on);
        };
        input.addEventListener('keyup', update);
        input.addEventListener('keydown', update);
        input.addEventListener('blur', () => hint.classList.add('hidden'));
    });

    // 5) Generic live filter: input[data-filter-for="tableId"] filters rows in that table/list.
    document.querySelectorAll('[data-filter-for]').forEach((input) => {
        const target = document.getElementById(input.dataset.filterFor);
        if (!target) return;
        const emptyRow = target.querySelector('[data-filter-empty]');
        const apply = () => {
            const query = input.value.trim().toLowerCase();
            const statusSelect = document.querySelector(`[data-filter-status-for="${input.dataset.filterFor}"]`);
            const status = statusSelect ? statusSelect.value.toLowerCase() : '';
            let visible = 0;
            target.querySelectorAll('[data-filter-row]').forEach((row) => {
                const matchesText = !query || row.textContent.toLowerCase().includes(query);
                const matchesStatus = !status || (row.dataset.status || '').toLowerCase().includes(status);
                const show = matchesText && matchesStatus;
                row.classList.toggle('hidden', !show);
                if (show) visible += 1;
            });
            if (emptyRow) emptyRow.classList.toggle('hidden', visible !== 0);
            const count = document.querySelector(`[data-filter-count-for="${input.dataset.filterFor}"]`);
            if (count) count.textContent = visible ? `${visible} data ditampilkan` : '';
        };
        input.addEventListener('input', apply);
        const statusSelect = document.querySelector(`[data-filter-status-for="${input.dataset.filterFor}"]`);
        statusSelect?.addEventListener('change', apply);
    });

    // 6) Back-to-top button if present.
    const toTop = document.querySelector('[data-back-to-top]');
    if (toTop) {
        window.addEventListener('scroll', () => toTop.classList.toggle('hidden', window.scrollY < 600), { passive: true });
        toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
});
