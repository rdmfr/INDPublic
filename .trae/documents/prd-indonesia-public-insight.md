## 1. Product Overview
Indonesia Public Insight adalah prototype UI/UX (Laravel) untuk mengeksplorasi insight publik Indonesia lewat dashboard, peta, laporan, dan eksplorasi isu.
Fokus utama: tampilan premium, interaksi cepat, dan narasi data yang jelas dengan dummy data realistis (tanpa integrasi data produksi).

## 2. Core Features

### 2.2 Feature Module
Indonesia Public Insight terdiri dari 6 halaman utama berikut:
1. **Landing**: value proposition, preview konten, CTA ke modul inti.
2. **Dashboard**: filter global, ringkasan KPI, tren, ranking ringkas.
3. **Map**: peta choropleth, kontrol layer/indikator, panel detail wilayah.
4. **Reports**: daftar laporan (template), halaman baca laporan, ekspor (UI-only).
5. **Regional Analytics**: analitik per wilayah (profil wilayah), perbandingan internal wilayah, kontribusi/komposisi.
6. **Issue Explorer**: jelajah isu/tema, daftar isu, detail isu (narasi + metrik terkait).

### 2.3 Page Details
| Page Name | Module Name | Feature description |
|---|---|---|
| Landing | Header & navigasi | Menampilkan brand, menu ke 6 halaman, dan CTA utama ke Dashboard/Map. |
| Landing | Preview konten | Menampilkan highlight KPI, contoh kartu laporan, dan cuplikan peta (dummy) untuk membangun konteks. |
| Landing | Trust & disclaimer | Menampilkan catatan bahwa data adalah dummy untuk demo UI/UX (tanpa klaim resmi). |
| Dashboard | Filter global | Mengubah indikator, periode waktu, dan cakupan wilayah; menyimpan keadaan filter di URL query. |
| Dashboard | KPI & tren | Menampilkan 3–6 kartu KPI dan grafik tren utama yang responsif terhadap filter. |
| Dashboard | Ranking ringkas | Menampilkan tabel/daftar peringkat wilayah untuk indikator terpilih dengan sort dan search. |
| Map | Kontrol peta | Memilih indikator + periode + skema warna; menampilkan legenda dan state loading/empty. |
| Map | Interaksi wilayah | Memilih/hover wilayah untuk melihat tooltip dan mengunci pilihan. |
| Map | Panel detail | Menampilkan ringkasan nilai, perubahan, mini-tren, serta CTA menuju Regional Analytics untuk wilayah terpilih. |
| Reports | Library laporan | Menampilkan daftar laporan (dummy) dengan filter (kategori, tanggal) dan pencarian. |
| Reports | Reader laporan | Menampilkan halaman baca laporan (outline/TOC, konten, chart embed) dengan status “Draft/Demo”. |
| Reports | Ekspor (UI-only) | Menampilkan aksi ekspor PDF/Share sebagai tombol dan modal (tanpa proses backend). |
| Regional Analytics | Profil wilayah | Menampilkan ringkasan wilayah, KPI utama, dan tren historis untuk wilayah pilihan. |
| Regional Analytics | Breakdown & komposisi | Menampilkan grafik komposisi/kontributor (dummy) yang membantu interpretasi. |
| Regional Analytics | Perbandingan wilayah | Membandingkan wilayah dengan 1–3 peer (dummy) dalam chart + tabel. |
| Issue Explorer | Katalog isu | Menampilkan daftar isu/tema dengan tag, pencarian, dan sortir prioritas/impact (dummy). |
| Issue Explorer | Detail isu | Menampilkan narasi isu, metrik terkait, wilayah terdampak, dan timeline indikator (dummy). |
| Issue Explorer | Tautan lintas-modul | Mengarahkan dari isu ke Dashboard/Map/Reports dengan filter terisi otomatis (via query). |

## 3. Core Process
Alur utama pengguna:
1. Kamu membuka **Landing** untuk memahami tujuan produk dan melihat preview insight.
2. Kamu masuk ke **Dashboard** untuk memilih indikator, periode, dan cakupan wilayah, lalu membaca tren + ranking.
3. Kamu pindah ke **Map** untuk memahami pola spasial, lalu memilih wilayah untuk melihat panel detail.
4. Dari panel wilayah, kamu masuk ke **Regional Analytics** untuk melihat profil dan analitik wilayah secara lebih mendalam.
5. Kamu membuka **Issue Explorer** untuk memahami isu/tema, lalu menelusuri metrik terkait dan wilayah terdampak.
6. Kamu membuka **Reports** untuk membaca laporan berbasis template dan mengekspor (UI-only) untuk kebutuhan presentasi.

```mermaid
graph TD
  A["Landing"] --> B["Dashboard"]
  A --> C["Map"]
  A --> D["Reports"]
  A --> E["Regional Analytics"]
  A --> F["Issue Explorer"]

  B --> C
  C --> E
  B --> E
  F --> B
  F --> C
  F --> D
  E --> D
  D --> B
```