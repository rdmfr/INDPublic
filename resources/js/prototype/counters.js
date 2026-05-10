export function bootCounters() {
    const els = Array.from(document.querySelectorAll('[data-counter]'));
    if (els.length === 0) return;

    for (const el of els) {
        const to = Number(el.getAttribute('data-to') || '0');
        const from = Number(el.getAttribute('data-from') || '0');
        const duration = Number(el.getAttribute('data-duration') || '900');

        animateNumber(el, from, to, duration);
    }
}

function animateNumber(el, from, to, duration) {
    const start = performance.now();
    const diff = to - from;

    const step = (t) => {
        const p = Math.min(1, (t - start) / duration);
        const eased = 1 - Math.pow(1 - p, 3);
        const v = from + diff * eased;
        el.textContent = formatNumber(v);
        if (p < 1) requestAnimationFrame(step);
    };

    requestAnimationFrame(step);
}

function formatNumber(v) {
    const isInt = Math.abs(v - Math.round(v)) < 0.001;
    const n = isInt ? Math.round(v) : Math.round(v * 10) / 10;
    return new Intl.NumberFormat('id-ID').format(n);
}

