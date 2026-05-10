<?php

namespace App\Support;

use Illuminate\Http\Request;

final class PrototypeData
{
    public static function landing(): array
    {
        $metrics = self::metrics();
        $kpis = [
            self::kpi('Keresahan: Jalan Rusak', '78', 'Heat Score', '+6', '7d', 'danger'),
            self::kpi('Banjir Perkotaan', '64', 'Heat Score', '+9', '7d', 'warning'),
            self::kpi('Harga Sembako', '58', 'Pressure Index', '+3', '7d', 'primary'),
            self::kpi('BPJS & Layanan', '52', 'Sentiment', '-4', '7d', 'muted'),
            self::kpi('Transportasi Publik', '47', 'Mentions', '+12', '7d', 'primary'),
            self::kpi('Pengangguran', '41', 'Risk', '+2', '30d', 'warning'),
        ];

        $ticker = [
            self::activity('Bandung', 'Jalan rusak di Dago makin parah', 'Infrastructure', '2m'),
            self::activity('Jakarta', 'Genangan di Kemang meningkat', 'Flood', '6m'),
            self::activity('Surabaya', 'Keluhan tarif parkir liar', 'Public Order', '9m'),
            self::activity('Makassar', 'Harga beras naik di pasar tradisional', 'Economy', '13m'),
            self::activity('Medan', 'Antrian BPJS panjang di puskesmas', 'Health', '17m'),
        ];

        return [
            'meta' => self::meta('Landing', 'Memahami suara masyarakat Indonesia lewat data.'),
            'kpis' => $kpis,
            'ticker' => $ticker,
            'metrics' => $metrics,
            'reports' => array_slice(self::reportsData(), 0, 2),
            'issues' => array_slice(self::issuesData(), 0, 5),
        ];
    }

    public static function dashboard(array $filters): array
    {
        $metrics = self::metrics();
        $regions = self::regions();
        $metric = $metrics[$filters['metric']] ?? reset($metrics);
        $series = self::series($filters['metric'], $filters['region']);

        $ranking = self::ranking($filters['metric']);
        $selectedRegion = $regions[$filters['region']] ?? reset($regions);

        $kpis = [
            self::kpi('Heat Score', (string) self::clampInt(self::lastValue($series) ?? 61), 'Score', '+4', '7d', 'danger'),
            self::kpi('Sentiment', (string) self::clampInt(100 - (self::lastValue($series) ?? 61)), 'Index', '-2', '7d', 'muted'),
            self::kpi('Mentions', (string) self::clampInt(1200 + (self::lastValue($series) ?? 61) * 10), 'Daily', '+8', '24h', 'primary'),
            self::kpi('Anomaly', 'Detected', 'Signal', '2', '30d', 'warning'),
        ];

        return [
            'meta' => self::meta('Dashboard', 'Dashboard civic intelligence premium (dummy).'),
            'metrics' => $metrics,
            'regions' => $regions,
            'metric' => $metric,
            'selectedRegion' => $selectedRegion,
            'series' => $series,
            'ranking' => $ranking,
            'kpis' => $kpis,
            'activity' => self::activityFeed(),
            'timeline' => self::timeline(),
            'aiInsight' => self::aiInsight($filters['metric'], $filters['region']),
        ];
    }

    public static function map(array $filters): array
    {
        $regions = self::regions();
        $metrics = self::metrics();
        $metric = $metrics[$filters['metric']] ?? reset($metrics);

        $regionScores = [];
        foreach ($regions as $r) {
            $regionScores[$r['id']] = self::seededScore($filters['metric'] . ':' . $r['id']);
        }

        return [
            'meta' => self::meta('Map', 'Eksplorasi spasial untuk isu publik (dummy).'),
            'metrics' => $metrics,
            'regions' => $regions,
            'metric' => $metric,
            'regionScores' => $regionScores,
            'aiInsight' => self::aiInsight($filters['metric'], $filters['region']),
            'activity' => self::activityFeed(),
        ];
    }

    public static function reports(string $q, string $category): array
    {
        $reports = self::reportsData();

        if ($category !== '') {
            $reports = array_values(array_filter($reports, fn ($r) => mb_strtolower($r['category']) === mb_strtolower($category)));
        }

        if ($q !== '') {
            $qq = mb_strtolower($q);
            $reports = array_values(array_filter($reports, function ($r) use ($qq) {
                return str_contains(mb_strtolower($r['title']), $qq) || str_contains(mb_strtolower($r['summary']), $qq);
            }));
        }

        $categories = array_values(array_unique(array_map(fn ($r) => $r['category'], self::reportsData())));
        sort($categories);

        return [
            'meta' => self::meta('Reports', 'Library laporan publik (dummy).'),
            'q' => $q,
            'category' => $category,
            'categories' => $categories,
            'reports' => $reports,
        ];
    }

    public static function reportShow(string $reportId): array
    {
        $reports = self::reportsData();
        $report = collect($reports)->firstWhere('id', $reportId);

        if (!is_array($report)) {
            $report = $reports[0];
        }

        $statusTimeline = [
            ['time' => 'T-2d', 'title' => 'Reported', 'detail' => 'Laporan dibuat oleh warga (demo).'],
            ['time' => 'T-1d', 'title' => 'Triaged', 'detail' => 'Dikategorikan otomatis + diberi severity (demo).'],
            ['time' => 'T-12h', 'title' => 'Investigating', 'detail' => 'Panel analitik menunjukkan klaster dan outlier (demo).'],
            ['time' => 'Now', 'title' => 'Status updated', 'detail' => 'Status saat ini: ' . ($report['status'] ?? 'Demo')],
        ];

        $sections = [
            ['id' => 'context', 'title' => 'Konteks', 'content' => 'Ini adalah laporan publik (prototype UI/UX). Semua data bersifat dummy untuk kebutuhan presentasi dan visualisasi yang meyakinkan.'],
            ['id' => 'impact', 'title' => 'Dampak & Indikasi', 'content' => 'Indikasi dampak muncul dari volume mention, perubahan sentimen, dan cluster wilayah terdampak.'],
            ['id' => 'signals', 'title' => 'Sinyal Utama', 'content' => 'Terlihat pola lonjakan pada jam komuter dan setelah hujan/kejadian tertentu.'],
            ['id' => 'actions', 'title' => 'Tindak Lanjut (Demo)', 'content' => 'Rekomendasi UI-only: mitigasi cepat 72 jam, pemantauan harian, dan pembaruan status transparan.'],
        ];

        return [
            'meta' => self::meta($report['title'], $report['summary']),
            'report' => $report,
            'sections' => $sections,
            'statusTimeline' => $statusTimeline,
            'chart' => self::series('heat_score', 'IDN'),
        ];
    }

    public static function regionalAnalytics(array $filters): array
    {
        $regions = self::regions();
        $metrics = self::metrics();

        $region = $regions[$filters['region']] ?? reset($regions);
        $peerIds = array_values(array_filter($filters['peers'], fn ($id) => $id !== $region['id']));
        $peers = array_values(array_filter($regions, fn ($r) => in_array($r['id'], $peerIds, true)));

        $trend = self::series('heat_score', $region['id']);
        $sentiment = self::series('sentiment', $region['id']);
        $driver = [
            ['name' => 'Infrastructure', 'value' => self::seededScore('driver:infra:' . $region['id'])],
            ['name' => 'Flood', 'value' => self::seededScore('driver:flood:' . $region['id'])],
            ['name' => 'Economy', 'value' => self::seededScore('driver:econ:' . $region['id'])],
            ['name' => 'Health', 'value' => self::seededScore('driver:health:' . $region['id'])],
        ];

        $peerSeries = [];
        $peerSeries[] = ['name' => $region['name'], 'points' => $trend];
        foreach ($peers as $peer) {
            $peerSeries[] = ['name' => $peer['name'], 'points' => self::series('heat_score', $peer['id'])];
        }

        return [
            'meta' => self::meta('Regional Analytics', 'Profil wilayah dan perbandingan (dummy).'),
            'metrics' => $metrics,
            'regions' => $regions,
            'region' => $region,
            'peers' => $peers,
            'trend' => $trend,
            'sentiment' => $sentiment,
            'drivers' => $driver,
            'peerSeries' => $peerSeries,
            'ranking' => self::ranking('heat_score'),
            'aiInsight' => self::aiInsight('heat_score', $region['id']),
        ];
    }

    public static function issues(string $q, string $tag): array
    {
        $issues = self::issuesData();

        if ($tag !== '') {
            $issues = array_values(array_filter($issues, fn ($i) => in_array($tag, $i['tags'], true)));
        }

        if ($q !== '') {
            $qq = mb_strtolower($q);
            $issues = array_values(array_filter($issues, function ($i) use ($qq) {
                return str_contains(mb_strtolower($i['title']), $qq) || str_contains(mb_strtolower($i['summary']), $qq);
            }));
        }

        $tags = [];
        foreach (self::issuesData() as $i) {
            foreach ($i['tags'] as $t) {
                $tags[$t] = true;
            }
        }
        $tags = array_keys($tags);
        sort($tags);

        return [
            'meta' => self::meta('Issue Explorer', 'Jelajahi isu publik dan sinyal terkait (dummy).'),
            'q' => $q,
            'tag' => $tag,
            'tags' => $tags,
            'issues' => $issues,
        ];
    }

    public static function issueShow(string $issueId): array
    {
        $issues = self::issuesData();
        $issue = collect($issues)->firstWhere('id', $issueId);

        if (!is_array($issue)) {
            $issue = $issues[0];
        }

        $metrics = self::metrics();
        $related = [];
        foreach ($issue['relatedMetricIds'] as $mid) {
            if (isset($metrics[$mid])) {
                $related[] = $metrics[$mid];
            }
        }

        $topRegions = [];
        foreach ($issue['topRegionIds'] as $rid) {
            $r = self::regions()[$rid] ?? null;
            if (is_array($r)) {
                $topRegions[] = $r;
            }
        }

        return [
            'meta' => self::meta($issue['title'], $issue['summary']),
            'issue' => $issue,
            'relatedMetrics' => $related,
            'topRegions' => $topRegions,
            'timeline' => self::series($issue['relatedMetricIds'][0] ?? 'heat_score', $issue['topRegionIds'][0] ?? 'IDN'),
            'aiInsight' => self::aiInsight($issue['relatedMetricIds'][0] ?? 'heat_score', $issue['topRegionIds'][0] ?? 'IDN'),
        ];
    }

    public static function parseFilters(Request $request): array
    {
        $metric = $request->string('metric')->toString();
        $region = $request->string('region')->toString();
        $period = $request->string('period')->toString();

        if ($metric === '') {
            $metric = 'heat_score';
        }

        if ($region === '') {
            $region = 'IDN';
        }

        if ($period === '') {
            $period = '90d';
        }

        return ['metric' => $metric, 'region' => $region, 'period' => $period];
    }

    public static function parseRegionFilters(Request $request): array
    {
        $region = $request->string('region')->toString();
        if ($region === '') {
            $region = 'JKT';
        }

        $peers = $request->input('peers', []);
        if (!is_array($peers)) {
            $peers = [];
        }

        $peers = array_values(array_filter(array_map(fn ($v) => (string) $v, $peers), fn ($v) => $v !== ''));
        if (count($peers) === 0) {
            $peers = ['BDG', 'SBY'];
        }

        return ['region' => $region, 'peers' => $peers];
    }

    public static function metrics(): array
    {
        return [
            'heat_score' => ['id' => 'heat_score', 'name' => 'Heat Score', 'unit' => 'score', 'description' => 'Intensitas sinyal keresahan publik (simulasi).'],
            'sentiment' => ['id' => 'sentiment', 'name' => 'Sentiment', 'unit' => 'index', 'description' => 'Indeks sentimen percakapan (simulasi).'],
            'mentions' => ['id' => 'mentions', 'name' => 'Mentions', 'unit' => 'count', 'description' => 'Volume percakapan harian (simulasi).'],
            'flood_risk' => ['id' => 'flood_risk', 'name' => 'Flood Risk', 'unit' => 'score', 'description' => 'Skor risiko banjir berbasis sinyal (simulasi).'],
            'price_pressure' => ['id' => 'price_pressure', 'name' => 'Price Pressure', 'unit' => 'index', 'description' => 'Tekanan harga kebutuhan pokok (simulasi).'],
        ];
    }

    public static function regions(): array
    {
        return [
            'IDN' => ['id' => 'IDN', 'name' => 'Indonesia', 'level' => 'national'],
            'JKT' => ['id' => 'JKT', 'name' => 'DKI Jakarta', 'level' => 'province', 'parentId' => 'IDN'],
            'JBR' => ['id' => 'JBR', 'name' => 'Jawa Barat', 'level' => 'province', 'parentId' => 'IDN'],
            'JTM' => ['id' => 'JTM', 'name' => 'Jawa Timur', 'level' => 'province', 'parentId' => 'IDN'],
            'BTM' => ['id' => 'BTM', 'name' => 'Banten', 'level' => 'province', 'parentId' => 'IDN'],
            'SMU' => ['id' => 'SMU', 'name' => 'Sumatera Utara', 'level' => 'province', 'parentId' => 'IDN'],
            'KTI' => ['id' => 'KTI', 'name' => 'Kalimantan Timur', 'level' => 'province', 'parentId' => 'IDN'],
            'SLS' => ['id' => 'SLS', 'name' => 'Sulawesi Selatan', 'level' => 'province', 'parentId' => 'IDN'],
            'BDG' => ['id' => 'BDG', 'name' => 'Bandung', 'level' => 'city', 'parentId' => 'JBR'],
            'SBY' => ['id' => 'SBY', 'name' => 'Surabaya', 'level' => 'city', 'parentId' => 'JTM'],
            'MDN' => ['id' => 'MDN', 'name' => 'Medan', 'level' => 'city', 'parentId' => 'SMU'],
            'MKS' => ['id' => 'MKS', 'name' => 'Makassar', 'level' => 'city', 'parentId' => 'SLS'],
        ];
    }

    public static function reportsData(): array
    {
        return [
            [
                'id' => 'rep-urban-flood-001',
                'title' => 'Genangan berulang di koridor Kemang–Mampang',
                'category' => 'Flood',
                'publishedAt' => '2026-05-05',
                'status' => 'In Review',
                'severity' => 'High',
                'upvotes' => 312,
                'location' => 'Jakarta Selatan, DKI Jakarta',
                'summary' => 'Laporan warga tentang genangan cepat naik saat hujan ringan; indikasi drainase tersumbat dan kemacetan meningkat.'
            ],
            [
                'id' => 'rep-infra-road-002',
                'title' => 'Jalan berlubang dekat sekolah (Dago) membahayakan',
                'category' => 'Infrastructure',
                'publishedAt' => '2026-05-02',
                'status' => 'Investigating',
                'severity' => 'Critical',
                'upvotes' => 487,
                'location' => 'Coblong, Kota Bandung',
                'summary' => 'Banyak pengendara melaporkan lubang besar; risiko kecelakaan tinggi pada jam masuk sekolah dan jam pulang kerja.'
            ],
            [
                'id' => 'rep-price-003',
                'title' => 'Harga beras naik di pasar tradisional minggu ini',
                'category' => 'Economy',
                'publishedAt' => '2026-04-28',
                'status' => 'Monitoring',
                'severity' => 'Medium',
                'upvotes' => 221,
                'location' => 'Wonokromo, Surabaya',
                'summary' => 'Kenaikan harga beras dan telur dilaporkan berulang. Warga meminta informasi stok dan stabilisasi harga.'
            ],
            [
                'id' => 'rep-health-004',
                'title' => 'Antrian BPJS panjang di puskesmas, rujukan lambat',
                'category' => 'Health',
                'publishedAt' => '2026-04-19',
                'status' => 'Resolved (Demo)',
                'severity' => 'Low',
                'upvotes' => 156,
                'location' => 'Medan Barat, Medan',
                'summary' => 'Keluhan terkait antrean dan informasi rujukan. Status diset “resolved” untuk demo timeline progress.'
            ],
        ];
    }

    public static function issuesData(): array
    {
        return [
            [
                'id' => 'iss-road-001',
                'title' => 'Jalan Rusak & Keselamatan Komuter',
                'tags' => ['Infrastructure', 'Safety'],
                'summary' => 'Lonjakan laporan jalan berlubang dan risiko kecelakaan di koridor komuter.',
                'relatedMetricIds' => ['heat_score', 'mentions', 'sentiment'],
                'topRegionIds' => ['BDG', 'JKT', 'SBY'],
            ],
            [
                'id' => 'iss-flood-002',
                'title' => 'Banjir Perkotaan & Drainase',
                'tags' => ['Flood', 'Infrastructure'],
                'summary' => 'Sinyal genangan berulang pada area rawan dan gangguan mobilitas.',
                'relatedMetricIds' => ['flood_risk', 'heat_score', 'mentions'],
                'topRegionIds' => ['JKT', 'BTM', 'MDN'],
            ],
            [
                'id' => 'iss-price-003',
                'title' => 'Harga Sembako & Tekanan Biaya Hidup',
                'tags' => ['Economy'],
                'summary' => 'Percakapan kebutuhan pokok meningkat dan membentuk pola musiman.',
                'relatedMetricIds' => ['price_pressure', 'mentions', 'sentiment'],
                'topRegionIds' => ['MDN', 'MKS', 'SBY'],
            ],
            [
                'id' => 'iss-bpjs-004',
                'title' => 'BPJS & Akses Layanan Kesehatan',
                'tags' => ['Health'],
                'summary' => 'Keluhan antrian dan rujukan mempengaruhi sentimen layanan.',
                'relatedMetricIds' => ['sentiment', 'mentions', 'heat_score'],
                'topRegionIds' => ['JKT', 'MDN', 'MKS'],
            ],
            [
                'id' => 'iss-transport-005',
                'title' => 'Transportasi Publik & Konektivitas',
                'tags' => ['Transport', 'Public Service'],
                'summary' => 'Permintaan akses transit dan isu ketepatan waktu membentuk tren harian.',
                'relatedMetricIds' => ['mentions', 'sentiment', 'heat_score'],
                'topRegionIds' => ['JKT', 'SBY', 'BDG'],
            ],
        ];
    }

    public static function activityFeed(): array
    {
        return [
            self::activity('Bandung', 'Warga melaporkan jalan berlubang dekat sekolah', 'Infrastructure', '1m'),
            self::activity('Jakarta', 'Anomali percakapan banjir meningkat 18%', 'Flood', '4m'),
            self::activity('Surabaya', 'Sentimen transportasi publik turun tajam', 'Transport', '11m'),
            self::activity('Medan', 'Keluhan harga cabai melonjak di pasar', 'Economy', '19m'),
            self::activity('Makassar', 'Peningkatan laporan listrik padam lokal', 'Public Service', '26m'),
        ];
    }

    public static function timeline(): array
    {
        return [
            ['time' => '08:14', 'title' => 'Anomaly spike detected', 'detail' => 'Mentions meningkat tidak wajar di cluster Jakarta Selatan.'],
            ['time' => '09:02', 'title' => 'Regional drift', 'detail' => 'Heat Score berpindah ke koridor komuter Bandung.'],
            ['time' => '10:20', 'title' => 'Sentiment swing', 'detail' => 'Sentimen menurun pada topik BPJS & layanan.'],
            ['time' => '12:45', 'title' => 'Trend acceleration', 'detail' => 'Kata kunci “banjir” naik +22% dibanding 7d average.'],
        ];
    }

    public static function aiInsight(string $metricId, string $regionId): array
    {
        $regions = self::regions();
        $region = $regions[$regionId]['name'] ?? 'Indonesia';
        $score = self::seededScore('ai:' . $metricId . ':' . $regionId);

        $tone = $score >= 70 ? 'high' : ($score >= 55 ? 'medium' : 'low');
        $headline = match ($tone) {
            'high' => 'Sinyal meningkat cepat. Prioritaskan mitigasi 72 jam.',
            'medium' => 'Sinyal stabil namun rentan spike pada jam komuter.',
            default => 'Sinyal rendah. Fokus pada monitoring dan pencegahan.',
        };

        $bullets = match ($tone) {
            'high' => [
                'Kontributor utama: infrastructure + flood signals meningkat bersamaan.',
                'Outlier muncul pada wilayah padat & jalur transit.',
                'Rekomendasi: rilis update publik & kanal pelaporan terarah.',
            ],
            'medium' => [
                'Pola musiman terlihat, terutama pada weekend/weekday shift.',
                'Perlu observasi keyword baru yang mulai naik.',
                'Rekomendasi: monitoring harian + threshold alert.',
            ],
            default => [
                'Tidak ada anomali signifikan pada periode ini.',
                'Tren kata kunci cenderung tersebar tanpa klaster kuat.',
                'Rekomendasi: maintain baseline dan lakukan sampling insight mingguan.',
            ],
        };

        return [
            'title' => 'AI Insight (Demo)',
            'region' => $region,
            'score' => $score,
            'headline' => $headline,
            'bullets' => $bullets,
            'disclaimer' => 'Insight ini adalah simulasi untuk demo UI/UX. Tidak merepresentasikan data resmi.',
        ];
    }

    public static function series(string $metricId, string $regionId): array
    {
        $days = 90;
        $base = self::seededScore($metricId . ':' . $regionId);
        $points = [];
        $t = time() - ($days * 86400);

        $drift = (self::seededScore('drift:' . $metricId . ':' . $regionId) - 50) / 200;
        $vol = (self::seededScore('vol:' . $metricId . ':' . $regionId) / 100) * 6;

        $v = $base;
        for ($i = 0; $i < $days; $i++) {
            $pulse = sin(($i / 7) * 3.14159) * ($vol / 2);
            $noise = (self::seededNoise($metricId . ':' . $regionId . ':' . $i) - 0.5) * $vol;
            $v = $v + $drift + $pulse * 0.02 + $noise * 0.06;
            $v = max(0, min(100, $v));
            $points[] = ['date' => date('Y-m-d', $t + ($i * 86400)), 'value' => round($v, 1)];
        }

        return $points;
    }

    public static function ranking(string $metricId): array
    {
        $regions = array_values(array_filter(self::regions(), fn ($r) => $r['level'] !== 'national'));
        $rows = [];
        foreach ($regions as $r) {
            $score = self::seededScore('rank:' . $metricId . ':' . $r['id']);
            $delta = self::seededScore('delta:' . $metricId . ':' . $r['id']);
            $rows[] = [
                'region' => $r,
                'value' => $score,
                'delta' => ($delta >= 50 ? '+' : '-') . (string) self::clampInt(abs($delta - 50) / 2),
            ];
        }
        usort($rows, fn ($a, $b) => $b['value'] <=> $a['value']);
        $rank = 1;
        foreach ($rows as &$row) {
            $row['rank'] = $rank;
            $rank++;
        }
        unset($row);

        return $rows;
    }

    private static function meta(string $title, string $description): array
    {
        return [
            'title' => 'Indonesia Public Insight — ' . $title,
            'description' => $description,
        ];
    }

    private static function kpi(string $label, string $value, string $unit, string $delta, string $period, string $tone): array
    {
        return [
            'label' => $label,
            'value' => $value,
            'unit' => $unit,
            'delta' => $delta,
            'period' => $period,
            'tone' => $tone,
        ];
    }

    private static function activity(string $region, string $title, string $tag, string $time): array
    {
        return [
            'region' => $region,
            'title' => $title,
            'tag' => $tag,
            'time' => $time,
        ];
    }

    private static function seededScore(string $seed): int
    {
        $h = crc32($seed);
        $v = (int) ($h % 101);
        return max(0, min(100, $v));
    }

    private static function seededNoise(string $seed): float
    {
        $h = crc32($seed);
        return (($h % 1000) / 1000);
    }

    private static function lastValue(array $series): ?float
    {
        if (count($series) === 0) {
            return null;
        }
        $last = $series[count($series) - 1];
        if (!is_array($last) || !isset($last['value'])) {
            return null;
        }
        return (float) $last['value'];
    }

    private static function clampInt(float $v): int
    {
        return (int) max(0, min(999999, round($v)));
    }
}
