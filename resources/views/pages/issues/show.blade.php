@php
    $variant = 'app';
    $slice = collect($timeline ?? [])->take(-42)->values();
    $cats = $slice->map(fn ($p) => substr($p['date'], 5));
    $values = $slice->map(fn ($p) => $p['value']);
    $chartSeries = [['name' => 'Signal', 'data' => $values]];
@endphp

@extends('layouts.app')

@section('content')
    <x-ui.page-header :title="$issue['title']" :subtitle="$issue['summary']">
        <x-slot:actions>
            <a href="{{ route('issues', request()->only(['q','tag'])) }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-text/90 transition hover:bg-white/8">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back
            </a>
            <a href="{{ route('reports') }}" class="inline-flex items-center gap-2 rounded-xl bg-ipi-primary px-3 py-2 text-xs font-semibold text-white shadow-glow transition hover:brightness-110">
                <i data-lucide="file-text" class="h-4 w-4"></i>
                Related Reports
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-4">
            <x-ui.card>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($issue['tags'] as $t)
                        <x-ui.badge tone="muted">{{ $t }}</x-ui.badge>
                    @endforeach
                    <x-ui.badge tone="muted">
                        <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                        demo narrative
                    </x-ui.badge>
                </div>

                <div class="mt-5 h-72 rounded-2xl border border-white/10 bg-white/[0.02]">
                    <div class="h-full w-full" data-apex data-variant="area" data-categories='@json($cats)' data-series='@json($chartSeries)'></div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                        <div class="text-xs font-semibold text-ipi-text/90">AI Summary (demo)</div>
                        <div class="mt-2 text-sm leading-relaxed text-ipi-muted/75">
                            Sinyal isu ini membentuk klaster pada wilayah padat, dengan pola lonjakan di jam komuter. Intervensi cepat berpotensi menurunkan heat score dalam 7 hari.
                        </div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                        <div class="text-xs font-semibold text-ipi-text/90">Related Metrics</div>
                        <div class="mt-3 space-y-2">
                            @foreach ($relatedMetrics as $m)
                                <a href="{{ route('dashboard', ['metric' => $m['id']]) }}" class="flex items-center justify-between rounded-xl px-3 py-2 text-sm text-ipi-text/90 transition hover:bg-white/5">
                                    <span class="font-semibold">{{ $m['name'] }}</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4 text-ipi-muted/70"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold text-ipi-text/90">Affected Regions</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Klik untuk membuka Map dengan fokus wilayah</div>
                    </div>
                    <x-ui.badge tone="muted">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                        top signals
                    </x-ui.badge>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ($topRegions as $r)
                        <a href="{{ route('map', ['region' => $r['id'], 'metric' => 'heat_score']) }}" class="rounded-2xl border border-white/10 bg-white/[0.03] p-4 transition hover:bg-white/[0.06]">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-semibold text-ipi-text">{{ $r['name'] }}</div>
                                    <div class="mt-1 text-[11px] text-ipi-muted/70">{{ strtoupper($r['level']) }}</div>
                                </div>
                                <i data-lucide="arrow-right" class="h-4 w-4 text-ipi-muted/70"></i>
                            </div>
                            <div class="mt-3 h-20 rounded-2xl border border-white/10 bg-white/[0.02]">
                                <div class="h-full w-full" data-apex data-variant="area" data-categories='["", "", "", "", "", "", ""]' data-series='[{"name":"Heat","data":[38,42,45,51,54,57,60]}]'></div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <x-ui.ai-insight-card :insight="$aiInsight" />
            <x-ui.card>
                <div class="text-xs font-semibold text-ipi-text/90">Next Actions (demo)</div>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('dashboard', ['metric' => 'heat_score']) }}" class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm font-semibold text-ipi-text transition hover:bg-white/[0.06]">
                        Open Dashboard with this issue
                        <i data-lucide="sparkles" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('reports') }}" class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm font-semibold text-ipi-text transition hover:bg-white/[0.06]">
                        Generate report (UI-only)
                        <i data-lucide="file-text" class="h-4 w-4"></i>
                    </a>
                </div>
            </x-ui.card>
        </div>
    </div>
@endsection

