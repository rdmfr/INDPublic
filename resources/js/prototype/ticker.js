export function bootTicker() {
    const tickers = Array.from(document.querySelectorAll('[data-ticker]'));
    if (tickers.length === 0) return;

    for (const ticker of tickers) {
        const speed = Number(ticker.getAttribute('data-speed') || '26');
        const inner = ticker.querySelector('[data-ticker-inner]');
        if (!(inner instanceof HTMLElement)) continue;

        const children = Array.from(inner.children);
        if (children.length < 4) {
            for (const c of children) {
                inner.appendChild(c.cloneNode(true));
            }
        }

        const run = () => {
            const first = inner.firstElementChild;
            if (!first) return;
            const w = first.getBoundingClientRect().width;
            inner.animate(
                [{ transform: 'translateX(0px)' }, { transform: `translateX(-${w}px)` }],
                {
                    duration: Math.max(1400, (w / speed) * 1000),
                    iterations: 1,
                    easing: 'linear',
                }
            ).onfinish = () => {
                inner.appendChild(first);
                inner.style.transform = 'translateX(0px)';
                run();
            };
        };

        run();
    }
}

