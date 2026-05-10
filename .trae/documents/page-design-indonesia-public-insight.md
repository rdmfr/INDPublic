# Page Design — Indonesia Public Insight (Desktop-first, Premium Frontend)

## Global Styles
- Layout system: CSS Grid (12 kolom) + Flexbox untuk toolbar/row; container max-width 1320px; spacing scale 4/8/12/16/24/32.
- Warna: gaya “data room” gelap premium (surface bertingkat + border halus) dengan aksen biru.
  - Background: #0B1220, Surface: #0F1A2B / #111E33, Border: #23314F
  - Text: #EAF0FF, Muted: #A9B6D3, Primary: #4F8CFF, Success: #2ED3B7, Warning: #FFB020, Danger: #FF5C7A
- Typography: Inter / Plus Jakarta Sans; H1 32/40, H2 24/32, H3 18/28, Body 14–16; angka KPI gunakan `tabular-nums`.
- Komponen global: TopNav, SideNav (desktop), PageHeader, FilterBar, KpiCard, ChartCard, DataTable, SearchInput, MultiSelect, Tooltip, Legend, EmptyState, Skeleton.
- States: hover elevasi + shadow halus; focus ring kontras; skeleton shimmer; empty state + CTA; error state + retry.

## Responsiveness
- Desktop-first: SideNav sticky 240px untuk halaman non-landing.
- Tablet (<1024px): SideNav jadi drawer; FilterBar wrap 2 baris.
- Mobile (<640px): grid jadi 1 kolom; tabel jadi card list; peta full-bleed.

---

## 1) Landing
- Layout: stacked sections (marketing + preview), CSS Grid untuk preview cards.
- Meta:
  - Title: “Indonesia Public Insight”
  - Description: “Prototype premium untuk menjelajah insight publik Indonesia (dummy data).”
- Struktur:
  1. TopNav: logo + menu (Dashboard/Map/Reports/Regional Analytics/Issue Explorer) + tombol “Open Dashboard”.
  2. Hero: headline, subcopy, 2 CTA (Dashboard & Map).
  3. Preview Strip: 3–6 KpiCard + 1 ChartCard mini (dummy).
  4. Report Teaser: 2 kartu laporan terbaru (dummy) + link “View all reports”.
  5. Disclaimer: badge “Demo / Dummy Data” + teks singkat.
- Interaksi: CTA mengarah ke halaman terkait; preview KPI/Report bisa diklik menuju konteksnya.

## 2) Dashboard
- Layout: SideNav + content; FilterBar sticky di atas konten.
- Meta:
  - Title: “Dashboard”
  - OG Title: “Indonesia Public Insight — Dashboard”
- Struktur:
  1. PageHeader: judul + ringkasan filter aktif (chip).
  2. FilterBar: MetricPicker, RegionScope, DateRange, tombol Reset; semua state tercermin di URL query.
  3. KPI Row: 3–6 KpiCard (nilai terkini, delta, mini sparkline).
  4. Main Trend: ChartCard time-series + tooltip kaya (tanggal, nilai, delta).
  5. Ranking: DataTable wilayah (sort/search, sticky header).
- Interaksi: perubahan filter merender ulang seluruh modul; klik baris wilayah → buka Map atau Regional Analytics dengan parameter terisi.

## 3) Map
- Layout: split view; MapCanvas kiri (7/12) + Region Panel kanan (5/12).
- Meta:
  - Title: “Map”
  - Description: “Eksplorasi spasial indikator per wilayah (dummy).”
- Struktur:
  1. FilterBar ringkas: indikator + periode + toggle skema warna.
  2. MapCanvas: choropleth 5 kelas (quantile) + Legend + zoom controls.
  3. Region Panel: nama wilayah, KPI, mini-tren, daftar sub-wilayah (dummy) dan tombol “Open Regional Analytics”.
- Interaksi: hover tooltip; click lock selection; tombol “Compare/Analyze” membawa parameter wilayah.

## 4) Reports
- Layout: 2 kolom (library) atau 1 kolom (reader) dengan TOC sticky.
- Meta:
  - Title: “Reports”
  - OG Title: “Indonesia Public Insight — Reports”
- Struktur (Library):
  1. PageHeader + Search + filter kategori.
  2. ReportList: kartu laporan (judul, ringkasan, tanggal, tag).
- Struktur (Reader):
  1. ReportHeader: judul, status “Demo”, tombol Export (UI-only).
  2. TOC: anchor link.
  3. Section blocks: paragraf narasi + ChartCard embed (dummy).
  4. Export Modal: pilihan PDF/Share (tanpa proses backend).

## 5) Regional Analytics
- Layout: dashboard analitik; grid 2 kolom (utama + panel) dengan beberapa section.
- Meta:
  - Title: “Regional Analytics”
  - Description: “Profil dan analitik wilayah terpilih (dummy).”
- Struktur:
  1. Region Selector: pilih wilayah (searchable).
  2. Region Summary: KPI utama + badge level (nasional/provinsi/kota).
  3. Trends: 1–2 ChartCard tren historis.
  4. Composition/Drivers: chart komposisi/kontributor (dummy) + catatan interpretasi.
  5. Peer Compare: pilih 1–3 peer wilayah; chart + tabel ringkas.
- Interaksi: peer compare toggle series; klik kartu/seri dapat deep-link ke Dashboard/Map.

## 6) Issue Explorer
- Layout: Library (grid kartu) + Detail (dua kolom: narasi + metrik terkait).
- Meta:
  - Title: “Issue Explorer”
  - Description: “Jelajahi isu/tema dan metrik terkait (dummy).”
- Struktur (Library):
  1. Search + filter tag + sort (impact/recency dummy).
  2. IssueCards: judul, ringkasan, tags, wilayah teratas.
- Struktur (Detail):
  1. IssueHeader: judul, tags, ringkasan.
  2. Related Metrics: daftar metrik + ChartCard timeline.
  3. Affected Regions: mini ranking + CTA “Open Map” (prefilled).
  4. Links: tombol ke Dashboard/Reports dengan query terisi.
- Interaksi: klik tag memfilter; CTA mengarahkan lintas halaman dengan parameter konsisten.