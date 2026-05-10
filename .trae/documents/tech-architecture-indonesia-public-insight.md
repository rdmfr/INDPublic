## 1.Architecture design

```mermaid
graph TD
  A["User Browser"] --> B["Laravel Application (Web Routes + Inertia Views)"]
  B --> C["React Frontend (SPA-like via Inertia)"]
  C --> D["Dummy Data (Local JSON/TS Modules)"]
  C --> E["Charts & Map Rendering Libraries"]

  subgraph "Frontend Layer"
    C
    D
    E
  end

  subgraph "App Layer (Laravel)"
    B
  end
```

## 2.Technology Description
- Frontend (dalam Laravel): Laravel + Inertia.js + React@18 + TypeScript + vite
- UI: tailwindcss@3 (design tokens via CSS variables), headless UI primitives (opsional)
- State & URL: Zustand (atau Context sederhana) + querystring untuk persist filter
- Charts: Apache ECharts (line/bar/area, tooltip kaya)
- Maps: MapLibre GL JS + GeoJSON batas wilayah (file lokal)
- Backend: Laravel (tanpa layanan API eksternal; halaman dirender via web routes + dummy props)
- Database: None (dummy data lokal; tidak ada DDL)

## 3.Route definitions
| Route | Purpose |
|---|---|
| / | Landing: value proposition, preview, CTA ke modul inti |
| /dashboard | Dashboard: filter, KPI, tren, ranking |
| /map | Map: choropleth, pilih wilayah, panel detail |
| /reports | Reports: library laporan + reader (UI-only ekspor) |
| /regional-analytics | Regional Analytics: profil wilayah + breakdown + peer compare |
| /issues | Issue Explorer: katalog isu + detail isu |

## 6.Data model(if applicable)

### 6.1 Data model definition
Untuk prototype ini, dummy data disimpan sebagai JSON/TS lokal (mis. `resources/data/*.json` atau `resources/ts/data/*.ts`) dan dikirim ke halaman sebagai props Inertia.

Contoh tipe data yang dipakai lintas halaman:
```ts
export type RegionLevel = "national" | "province" | "city";

export type Region = {
  id: string;        // contoh: "IDN", "JBR", "BDG"
  name: string;
  level: RegionLevel;
  parentId?: string; // logical FK
};

export type Metric = {
  id: string;        // contoh: "inflation_yoy"
  name: string;
  unit: string;      // contoh: "%"
  description: string;
};

export type TimePoint = { date: string; value: number };

export type Series = {
  metricId: string;
  regionId: string;
  points: TimePoint[];
};

export type Report = {
  id: string;
  title: string;
  category: string;
  publishedAt: string;
  summary: string;
};

export type Issue = {
  id: string;
  title: string;
  tags: string[];
  summary: string;
  relatedMetricIds: string[];
  topRegionIds: string[];
};
```

### 6.2 Data Definition Language
Tidak ada DDL (prototype UI/UX memakai dummy data lokal).