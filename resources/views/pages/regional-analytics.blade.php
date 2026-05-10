@php
    $variant = 'app';
    $activeRegion = $filters['region'] ?? ($region['id'] ?? 'JKT');
    $peerIds = $filters['peers'] ?? [];

    $trendSlice = collect($trend ?? [])->take(-42)->values();
    $trendCats = $trendSlice->map(fn ($p) => substr($p['date'], 5));
    $trendValues = $trendSlice->map(fn ($p) => $p['value']);

    $sentSlice = collect($sentiment ?? [])->take(-42)->values();
    $sentValues = $sentSlice->map(fn ($p) => $p['value']);

    $driversLabels = collect($drivers)->map(fn ($d) => $d['name']);
    $driversValues = collect($drivers)->map(fn ($d) => $d['value']);

    $peerChartSeries = collect($peerSeries)->map(function ($s) {
        $vals = collect($s['points'])->take(-24)->map(fn ($p) => $p['value']);
        return ['name' => $s['name'], 'data' => $vals];
    })->values();
    $peerCats = collect($trend)->take(-24)->map(fn ($p) => substr($p['date'], 5));
@endphp

@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Regional Analytics" subtitle="Profil wilayah, drivers, dan peer comparison (dummy)">
        <x-slot:actions>
            <a href="{{ route('map', ['region' => $activeRegion]) }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-text/90 transition hover:bg-white/8">
                <i data-lucide="map" class="h-4 w-4"></i>
                Open Map
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="GET" action="{{ route('regional-analytics') }}" class="mb-6">
        <x-ui.card class="p-4">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <x-ui.region-filter label="Region" name="region" :regions="$regions" :value="$activeRegion" />
                </div>
                <div class="lg:col-span-5">
                    <div class="text-[11px] font-semibold text-ipi-muted/70">Peers (compare)</div>
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        @foreach (collect($regions)->filter(fn ($r) => $r['level'] !== 'national')->take(6) as $r)
                            <label class="flex items-center gap-2 rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-2 text-sm text-ipi-text/90 transition hover:bg-white/[0.06]">
                                <input type="checkbox" name="peers[]" value="{{ $r['id'] }}" class="h-4 w-4 rounded border-white/20 bg-transparent" @checked(in_array($r['id'], $peerIds, true))>
                                <span class="truncate">{{ $r['name'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge tone="muted">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                        {{ $region['name'] ?? '' }}
                    </x-ui.badge>
                    <x-ui.badge tone="muted">
                        <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                        {{ strtoupper($region['level'] ?? '') }}
                    </x-ui.badge>
                    <x-ui.badge tone="muted">
                        <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                        dummy
                    </x-ui.badge>
                </div>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-ipi-primary px-3 py-2 text-xs font-semibold text-white shadow-glow transition hover:brightness-110">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                    Apply
                </button>
            </div>
        </x-ui.card>
    </form>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-ui.card>
                    <div class="text-xs font-semibold text-ipi-text/90">Heat Score</div>
                    <div class="mt-3 text-3xl font-semibold tabular-nums text-ipi-text">{{ number_format((float) ($trendValues->last() ?? 0), 1) }}</div>
                    <div class="mt-2 text-sm text-ipi-muted/70">Intensitas sinyal keresahan (simulasi)</div>
                </x-ui.card>
                <x-ui.card>
                    <div class="text-xs font-semibold text-ipi-text/90">Sentiment Index</div>
                    <div class="mt-3 text-3xl font-semibold tabular-nums text-ipi-text">{{ number_format((float) ($sentValues->last() ?? 0), 1) }}</div>
                    <div class="mt-2 text-sm text-ipi-muted/70">Arah sentimen percakapan (simulasi)</div>
                </x-ui.card>
            </div>

            <x-ui.card>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Regional Trend</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Heat score trend 90d (dummy)</div>
                    </div>
                    <x-ui.badge tone="muted">
                        <i data-lucide="line-chart" class="h-3.5 w-3.5"></i>
                        trend
                    </x-ui.badge>
                </div>
                <div class="mt-5 h-72 rounded-2xl border border-white/10 bg-white/[0.02]">
                    <div class="h-full w-full" data-apex data-variant="area" data-categories='@json($trendCats)' data-series='@json([['name' => 'Heat Score', 'data' => $trendValues]])'></div>
                </div>
            </x-ui.card>

            <x-ui.card>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Peer Comparison</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Bandingkan heat score dengan 1–3 peer</div>
                    </div>
                    <x-ui.badge tone="muted">
                        <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                        multi-series
                    </x-ui.badge>
                </div>
                <div class="mt-5 h-72 rounded-2xl border border-white/10 bg-white/[0.02]">
                    <div class="h-full w-full" data-apex data-variant="area" data-categories='@json($peerCats)' data-series='@json($peerChartSeries)'></div>
                </div>
            </x-ui.card>

            <x-ui.card>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Issue Ranking (by Heat)</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Top wilayah berdasarkan intensitas sinyal (dummy)</div>
                    </div>
                </div>

                <div class="mt-4 space-y-2">
                    @foreach (collect($ranking)->take(6) as $row)
                        <a href="{{ route('regional-analytics', ['region' => $row['region']['id']]) }}" class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm transition hover:bg-white/[0.06]">
                            <div class="flex items-center gap-3">
                                <div class="grid h-9 w-9 place-items-center rounded-xl border border-white/10 bg-white/5 text-sm font-semibold text-ipi-text">#{{ $row['rank'] }}</div>
                                <div>
                                    <div class="font-semibold text-ipi-text">{{ $row['region']['name'] }}</div>
                                    <div class="mt-0.5 text-[11px] text-ipi-muted/70">Delta {{ $row['delta'] }}</div>
                                </div>
                            </div>
                            <div class="text-lg font-semibold tabular-nums text-ipi-text">{{ $row['value'] }}</div>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <x-ui.ai-insight-card :insight="$aiInsight" />

            <x-ui.card>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Drivers / Composition</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Kontributor sinyal (simulasi)</div>
                    </div>
                    <x-ui.badge tone="muted">
                        <i data-lucide="pie-chart" class="h-3.5 w-3.5"></i>
                        composition
                    </x-ui.badge>
                </div>

                <div class="mt-5 h-64 rounded-2xl border border-white/10 bg-white/[0.02]">
                    <div class="h-full w-full" data-apex data-variant="bar" data-categories='@json($driversLabels)' data-series='@json([['name' => 'Contribution', 'data' => $driversValues]])'></div>
                </div>

                <div class="mt-4 space-y-2">
                    @foreach ($drivers as $d)
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-2.5 text-sm">
                            <div class="font-semibold text-ipi-text">{{ $d['name'] }}</div>
                            <div class="tabular-nums text-ipi-muted/80">{{ $d['value'] }}</div>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>
@endsection
