@php
    $variant = 'app';
    $activeMetric = $filters['metric'] ?? 'heat_score';
    $activeRegion = $filters['region'] ?? 'IDN';
    $activePeriod = $filters['period'] ?? '90d';
    $slice = collect($series ?? [])->take(-42)->values();
    $cats = $slice->map(fn ($p) => substr($p['date'], 5));
    $values = $slice->map(fn ($p) => $p['value']);
    $chartSeries = [
        ['name' => ($metric['name'] ?? 'Signal'), 'data' => $values],
    ];
@endphp

@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Dashboard" subtitle="AI observatory style analytics • semua data simulasi untuk demo UI/UX">
        <x-slot:actions>
            <x-ui.badge tone="muted">
                <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                dummy data
            </x-ui.badge>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="GET" action="{{ route('dashboard') }}" class="mb-6">
        <x-ui.card class="p-4">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="text-[11px] font-semibold text-ipi-muted/70">Metric</div>
                    <div class="mt-2">
                        <select name="metric" class="w-full rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-2.5 text-sm text-ipi-text focus:outline-none focus:ring-2 focus:ring-ipi-primary/40">
                            @foreach ($metrics as $m)
                                <option value="{{ $m['id'] }}" @selected($activeMetric === $m['id'])>{{ $m['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <x-ui.region-filter label="Region" name="region" :regions="$regions" :value="$activeRegion" />
                </div>
                <div class="lg:col-span-3">
                    <div class="text-[11px] font-semibold text-ipi-muted/70">Period</div>
                    <div class="mt-2">
                        <select name="period" class="w-full rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-2.5 text-sm text-ipi-text focus:outline-none focus:ring-2 focus:ring-ipi-primary/40">
                            @foreach (['24h' => '24 hours', '7d' => '7 days', '30d' => '30 days', '90d' => '90 days'] as $k => $label)
                                <option value="{{ $k }}" @selected($activePeriod === $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge tone="muted">
                        <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
                        {{ $metric['name'] ?? '' }}
                    </x-ui.badge>
                    <x-ui.badge tone="muted">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                        {{ $selectedRegion['name'] ?? '' }}
                    </x-ui.badge>
                    <x-ui.badge tone="muted">
                        <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                        {{ $activePeriod }}
                    </x-ui.badge>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-text/90 transition hover:bg-white/8">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                        Reset
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-ipi-primary px-3 py-2 text-xs font-semibold text-white shadow-glow transition hover:brightness-110">
                        <i data-lucide="sparkles" class="h-4 w-4"></i>
                        Apply
                    </button>
                </div>
            </div>
        </x-ui.card>
    </form>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ($kpis as $kpi)
                    <x-ui.kpi-card :kpi="$kpi" />
                @endforeach
            </div>

            <x-ui.card class="mt-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Trend Visualization</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">{{ $metric['description'] ?? '' }}</div>
                    </div>
                    <x-ui.badge tone="muted">
                        <i data-lucide="line-chart" class="h-3.5 w-3.5"></i>
                        {{ $metric['unit'] ?? '' }}
                    </x-ui.badge>
                </div>

                <div class="mt-5 h-72 rounded-2xl border border-white/10 bg-white/[0.02]">
                    <div class="h-full w-full" data-apex data-variant="area" data-categories='@json($cats)' data-series='@json($chartSeries)'></div>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                        <div class="text-[11px] text-ipi-muted/70">Current</div>
                        <div class="mt-2 text-lg font-semibold tabular-nums text-ipi-text">{{ number_format((float) ($values->last() ?? 0), 1) }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                        <div class="text-[11px] text-ipi-muted/70">7d change</div>
                        @php
                            $v0 = (float) ($values->get(max(0, $values->count() - 8)) ?? 0);
                            $v1 = (float) ($values->last() ?? 0);
                            $d = $v1 - $v0;
                        @endphp
                        <div class="mt-2 text-lg font-semibold tabular-nums {{ $d >= 0 ? 'text-ipi-success' : 'text-ipi-danger' }}">{{ $d >= 0 ? '+' : '' }}{{ number_format($d, 1) }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                        <div class="text-[11px] text-ipi-muted/70">Anomaly</div>
                        <div class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-ipi-text">
                            <span class="h-2 w-2 rounded-full bg-ipi-warning"></span>
                            Moderate
                        </div>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card class="mt-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Issue Ranking</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Peringkat wilayah berdasarkan metric terpilih (simulasi)</div>
                    </div>
                    <a href="{{ route('map', ['metric' => $activeMetric]) }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-text/90 transition hover:bg-white/8">
                        <i data-lucide="map" class="h-4 w-4"></i>
                        View Map
                    </a>
                </div>

                <div class="mt-4 overflow-hidden rounded-2xl border border-white/10">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-white/[0.03] text-[11px] uppercase tracking-wide text-ipi-muted/70">
                            <tr>
                                <th class="px-4 py-3">Rank</th>
                                <th class="px-4 py-3">Region</th>
                                <th class="px-4 py-3">Value</th>
                                <th class="px-4 py-3">Delta</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach (collect($ranking)->take(8) as $row)
                                <tr class="bg-white/[0.01] transition hover:bg-white/[0.03]">
                                    <td class="px-4 py-3 text-ipi-muted/70">#{{ $row['rank'] }}</td>
                                    <td class="px-4 py-3 font-semibold text-ipi-text">{{ $row['region']['name'] }}</td>
                                    <td class="px-4 py-3 tabular-nums text-ipi-text">{{ $row['value'] }}</td>
                                    <td class="px-4 py-3 tabular-nums {{ str_starts_with($row['delta'], '+') ? 'text-ipi-success' : 'text-ipi-danger' }}">{{ $row['delta'] }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('regional-analytics', ['region' => $row['region']['id']]) }}" class="inline-flex items-center gap-1 rounded-xl border border-white/10 bg-white/5 px-2.5 py-1.5 text-xs font-semibold text-ipi-text/90 transition hover:bg-white/8">
                                            Analyze
                                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <x-ui.ai-insight-card :insight="$aiInsight" />
            <x-ui.activity-feed :items="$activity" />
            <x-ui.insight-timeline :items="$timeline" />
        </div>
    </div>
@endsection

