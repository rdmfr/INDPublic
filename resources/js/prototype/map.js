import L from 'leaflet';

export function bootLeafletMap() {
    const node = document.querySelector('[data-leaflet-map]');
    if (!(node instanceof HTMLElement)) return;
    if (node.dataset.mapBooted === '1') return;

    const geojsonUrl = node.getAttribute('data-geojson') || '/data/indonesia-provinces-lite.geojson';
    const scoresRaw = node.getAttribute('data-scores') || '{}';
    let scores = {};
    try {
        scores = JSON.parse(scoresRaw);
    } catch {
        scores = {};
    }

    const map = L.map(node, {
        zoomControl: false,
        attributionControl: false,
        scrollWheelZoom: true,
        inertia: true,
    }).setView([-2.4, 117.2], 5);

    L.control
        .zoom({ position: 'bottomright' })
        .addTo(map);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        maxZoom: 19,
    }).addTo(map);

    const panel = document.querySelector('[data-map-panel]');

    fetch(geojsonUrl)
        .then((r) => r.json())
        .then((data) => {
            const layer = L.geoJSON(data, {
                style: (feature) => {
                    const id = feature?.properties?.id;
                    const v = Number(scores?.[id] ?? 45);
                    const c = colorFor(v);
                    return {
                        color: 'rgba(233,240,255,0.16)',
                        weight: 1,
                        opacity: 1,
                        fillColor: c,
                        fillOpacity: 0.45,
                    };
                },
                onEachFeature: (feature, lyr) => {
                    const name = String(feature?.properties?.name || 'Unknown');
                    const id = String(feature?.properties?.id || '');
                    const v = Number(scores?.[id] ?? 45);

                    lyr.on('mouseover', () => {
                        lyr.setStyle({ weight: 2, fillOpacity: 0.65 });
                    });
                    lyr.on('mouseout', () => {
                        lyr.setStyle({ weight: 1, fillOpacity: 0.45 });
                    });
                    lyr.on('click', () => {
                        if (panel instanceof HTMLElement) {
                            panel.dispatchEvent(
                                new CustomEvent('region-selected', {
                                    bubbles: true,
                                    detail: { id, name, value: v },
                                })
                            );
                        }
                    });

                    lyr.bindTooltip(
                        `<div style="min-width:160px">
                            <div style="font-weight:600;color:#EAF0FF">${escapeHtml(name)}</div>
                            <div style="margin-top:4px;color:rgba(233,240,255,0.65)">Heat Score</div>
                            <div style="margin-top:2px;font-weight:600;color:#EAF0FF">${v}</div>
                        </div>`,
                        { direction: 'top', sticky: true, opacity: 1, className: 'ipi-leaflet-tooltip' }
                    );
                },
            }).addTo(map);

            map.fitBounds(layer.getBounds(), { padding: [18, 18] });
        })
        .catch(() => {
            if (panel instanceof HTMLElement) {
                panel.dispatchEvent(
                    new CustomEvent('region-selected', {
                        bubbles: true,
                        detail: { id: 'IDN', name: 'Indonesia', value: 55 },
                    })
                );
            }
        });

    node.dataset.mapBooted = '1';
}

function colorFor(v) {
    if (v >= 80) return 'rgba(255,92,122,0.95)';
    if (v >= 65) return 'rgba(255,176,32,0.95)';
    if (v >= 50) return 'rgba(79,140,255,0.95)';
    return 'rgba(46,211,183,0.95)';
}

function escapeHtml(str) {
    return String(str)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

