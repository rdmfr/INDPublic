@php
    $variant = 'app';
    $activeMetric = $filters['metric'] ?? 'heat_score';
    $activeRegion = $filters['region'] ?? 'IDN';
    $activePeriod = $filters['period'] ?? '90d';
@endphp

@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Interactive Map" subtitle="Dark themed map + heat visualization • clickable regions (demo)" />

    <form method="GET" action="{{ route('map') }}" class="mb-6">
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
                    <x-ui.region-filter label="Focus region" name="region" :regions="$regions" :value="$activeRegion" />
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

            <div class="mt-4 flex items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge tone="muted">
                        <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                        choropleth (lite)
                    </x-ui.badge>
                    <x-ui.badge tone="muted">
                        <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                        dummy geojson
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
        <div class="lg:col-span-8">
            <x-ui.card class="p-0 overflow-hidden">
                <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Indonesia Heatmap</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Klik region untuk membuka panel analitik</div>
                    </div>
                    <x-ui.badge tone="muted">
                        <i data-lucide="map" class="h-3.5 w-3.5"></i>
                        dark tiles
                    </x-ui.badge>
                </div>

                <div class="relative">
                    <div class="h-[460px]" data-leaflet-map data-geojson="/data/indonesia-provinces-lite.geojson" data-scores='@json($regionScores)'></div>
                    <div class="absolute left-4 bottom-4 rounded-2xl border border-white/10 bg-ipi-surface/80 px-3 py-2 text-[11px] text-ipi-muted/70 backdrop-blur-xl">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-ipi-success"></span> Low
                            <span class="h-2 w-2 rounded-full bg-ipi-primary"></span> Medium
                            <span class="h-2 w-2 rounded-full bg-ipi-warning"></span> High
                            <span class="h-2 w-2 rounded-full bg-ipi-danger"></span> Critical
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <div class="lg:col-span-4 space-y-4" data-map-panel x-data="{ selected: { id: @js($activeRegion), name: @js($regions[$activeRegion]['name'] ?? 'Indonesia'), value: 55 } }" @region-selected.window="selected = $event.detail">
            <x-ui.card>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Region Analytics</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Panel berubah saat region diklik</div>
                    </div>
                    <x-ui.badge tone="muted">
                        <i data-lucide="crosshair" class="h-3.5 w-3.5"></i>
                        selected
                    </x-ui.badge>
                </div>

                <div class="mt-4 rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                    <div class="text-sm font-semibold text-ipi-text" x-text="selected.name"></div>
                    <div class="mt-1 text-[11px] text-ipi-muted/70">Heat Score (demo)</div>
                    <div class="mt-3 flex items-end justify-between">
                        <div class="text-3xl font-semibold tabular-nums text-ipi-text" x-text="selected.value"></div>
                        <div class="text-[11px] text-ipi-muted/70">Updated just now</div>
                    </div>
                </div>

                <div class="mt-4 h-40 rounded-2xl border border-white/10 bg-white/[0.02]">
                    <div class="h-full w-full" data-apex data-live data-variant="area" data-categories='["", "", "", "", "", "", ""]' data-series='[{"name":"Heat","data":[42,48,52,58,55,63,61]}]'></div>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <a x-bind:href="'{{ route('regional-analytics') }}?region=' + selected.id" class="inline-flex flex-1 items-center justify-center gap-2 rounded-2xl bg-ipi-primary px-4 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                        <i data-lucide="scan" class="h-4 w-4"></i>
                        Open Regional Analytics
                    </a>
                </div>
            </x-ui.card>

            <x-ui.ai-insight-card :insight="$aiInsight" />
            <x-ui.activity-feed :items="$activity" />
        </div>
    </div>
@endsection
