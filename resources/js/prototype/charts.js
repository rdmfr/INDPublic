import ApexCharts from 'apexcharts';

export function bootApexCharts() {
    const nodes = Array.from(document.querySelectorAll('[data-apex]'));
    if (nodes.length === 0) return;

    for (const node of nodes) {
        if (!(node instanceof HTMLElement)) continue;
        if (node.dataset.apexBooted === '1') continue;

        const raw = node.getAttribute('data-series') || '[]';
        const rawCategories = node.getAttribute('data-categories') || '[]';
        const variant = node.getAttribute('data-variant') || 'area';

        let series = [];
        let categories = [];
        try {
            series = JSON.parse(raw);
            categories = JSON.parse(rawCategories);
        } catch {
            series = [];
            categories = [];
        }

        const chart = new ApexCharts(node, buildOptions({ variant, series, categories }));
        chart.render();
        node.dataset.apexBooted = '1';

        if (node.hasAttribute('data-live')) {
            startLive(chart, variant);
        }
    }
}

function buildOptions({ variant, series, categories }) {
    const isDark = document.documentElement.classList.contains('dark');
    const baseText = isDark ? '#EAF0FF' : '#0B1220';
    const muted = isDark ? 'rgba(233,240,255,0.55)' : 'rgba(11,18,32,0.55)';
    const grid = isDark ? 'rgba(35,49,79,0.7)' : 'rgba(11,18,32,0.12)';

    return {
        chart: {
            type: variant,
            height: '100%',
            toolbar: { show: false },
            animations: { enabled: true, easing: 'easeinout', speed: 900 },
            foreColor: muted,
            fontFamily: 'Inter, ui-sans-serif, system-ui',
            background: 'transparent',
        },
        series,
        stroke: {
            width: 2,
            curve: 'smooth',
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 0.9,
                opacityFrom: 0.35,
                opacityTo: 0,
                stops: [0, 70, 100],
            },
        },
        dataLabels: { enabled: false },
        grid: {
            borderColor: grid,
            strokeDashArray: 4,
            padding: { left: 12, right: 12, top: 0, bottom: 0 },
        },
        xaxis: {
            categories,
            labels: { show: false },
            axisBorder: { show: false },
            axisTicks: { show: false },
        },
        yaxis: {
            labels: {
                style: { colors: muted },
                formatter: (v) => new Intl.NumberFormat('id-ID').format(Math.round(v)),
            },
        },
        tooltip: {
            theme: isDark ? 'dark' : 'light',
        },
        legend: {
            show: true,
            labels: { colors: baseText },
            fontSize: '12px',
        },
        colors: ['#4F8CFF', '#2ED3B7', '#FFB020', '#FF5C7A'],
    };
}

function startLive(chart, variant) {
    let t = 0;

    const tick = () => {
        t += 1;
        const next = chart.w.globals.series.map((s) => s.slice());
        for (let i = 0; i < next.length; i += 1) {
            if (next[i].length === 0) continue;
            const last = next[i][next[i].length - 1];
            const drift = Math.sin(t / 6) * 0.7;
            const noise = (Math.random() - 0.5) * 2.2;
            next[i].push(Math.max(0, Math.min(100, last + drift + noise)));
            if (next[i].length > 42) next[i].shift();
        }

        chart.updateSeries(
            next.map((arr, idx) => ({ name: chart.w.config.series[idx]?.name || `Series ${idx + 1}`, data: arr })),
            true
        );

        setTimeout(tick, variant === 'bar' ? 1800 : 1400);
    };

    setTimeout(tick, 1200);
}

