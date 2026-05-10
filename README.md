# Indonesia Public Insight (Prototype)

Prototype frontend UI/UX untuk "Indonesia Public Insight" — sebuah platform civic intelligence bergaya AI analytics untuk memahami keresahan, tren, dan kondisi publik Indonesia melalui visualisasi data modern.

Fokus repo ini: kualitas UI/UX (premium, dark, cinematic, data-rich) dengan dummy/mock data realistis. Tidak ada integrasi data produksi, scraping, ML pipeline, atau backend kompleks.

## Highlights
- Landing page cinematic dengan preview analytics, ticker aktivitas, dan CTA.
- Dashboard analytics: KPI cards, trend charts, ranking, insight timeline, dan panel "AI Insight" (dummy).
- Interactive map (Leaflet): dark map + choropleth + panel detail wilayah.
- Public reports: feed kartu laporan + reader (UI-only export modal).
- Regional analytics: profil wilayah, tren, breakdown, peer compare (dummy).
- Issue explorer: pencarian isu, trending keywords, detail isu, dan deep-link antar modul.

## Tech Stack
- Laravel 10 (Blade templates)
- Vite
- Alpine.js
- TailwindCSS (via CDN untuk styling cepat)
- ApexCharts (chart)
- Leaflet (map)
- Lucide (icons)

## Pages
- `/` Landing
- `/dashboard` Dashboard
- `/map` Map
- `/reports` Reports (library)
- `/reports/{id}` Report detail (dummy)
- `/regional-analytics` Regional analytics
- `/issues` Issue explorer
- `/issues/{id}` Issue detail (dummy)

## Local Setup
### Requirements
- PHP 8.1+
- Composer
- Node.js 18+ (disarankan) + npm

### Run (dev)
```bash
composer install
npm install

php artisan key:generate

php artisan serve
npm run dev
```

Buka:
- `http://127.0.0.1:8000`

### Build (production-like)
```bash
npm run build
php artisan serve
```

## Project Notes
- Data bersifat dummy dan hanya untuk demo UI/UX.
- Aset build Vite tidak disimpan di repo (`public/build` di-ignore). Jalankan `npm run dev` atau `npm run build` setelah clone.
- GeoJSON demo untuk choropleth: `public/data/indonesia-provinces-lite.geojson`.

## Structure (ringkas)
- `routes/web.php` — routing halaman prototype
- `app/Http/Controllers/PrototypeController.php` — controller halaman
- `app/Support/PrototypeData.php` — generator dummy data
- `resources/views/layouts/` — layout utama
- `resources/views/pages/` — halaman
- `resources/views/components/` — komponen reusable
- `resources/js/prototype/` — interaksi (charts, map, ticker, theme)

## License
MIT
