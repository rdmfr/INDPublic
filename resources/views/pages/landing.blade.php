@php
    $variant = 'marketing';
@endphp

@extends('layouts.app')

@section('content')
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-hero-grid [background-size:26px_26px] opacity-40"></div>
        <div class="relative">
            <div class="mx-auto max-w-5xl">
                <div class="flex flex-col items-start gap-6">
                    <x-ui.badge tone="muted" class="border-white/10 bg-white/5">
                        <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                        AI-powered civic intelligence (demo)
                    </x-ui.badge>

                    <h1 class="text-3xl font-semibold tracking-tight text-ipi-text sm:text-5xl">
                        Memahami suara masyarakat Indonesia lewat data.
                    </h1>

                    <p class="max-w-3xl text-base leading-relaxed text-ipi-muted/75 sm:text-lg">
                        AI-powered public insight platform untuk memahami keresahan, tren, dan kondisi masyarakat Indonesia secara modern dan transparan.
                    </p>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-2xl bg-ipi-primary px-5 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                            Open Dashboard
                        </a>
                        <a href="{{ route('map') }}" class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-ipi-text/90 transition hover:bg-white/8 hover:shadow-glow">
                            <i data-lucide="map" class="h-4 w-4"></i>
                            Explore Map
                        </a>
                        <div class="ml-1 text-[11px] text-ipi-muted/70">
                            Demo only • dummy data • no government affiliation
                        </div>
                    </div>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <x-ui.card tone="primary" class="relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-ipi-primary/15 via-transparent to-ipi-success/10"></div>
                            <div class="relative">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="text-xs font-semibold text-ipi-text/90">Realtime Analytics Preview</div>
                                        <div class="mt-1 text-sm text-ipi-muted/70">Live signal stream (simulasi)</div>
                                    </div>
                                    <x-ui.badge tone="muted">
                                        <i data-lucide="radio" class="h-3.5 w-3.5"></i>
                                        streaming
                                    </x-ui.badge>
                                </div>

                                @php
                                    $cats = collect($metrics)->keys()->take(12)->map(fn () => '');
                                    $series = [
                                        ['name' => 'Heat Score', 'data' => [48,52,55,51,58,60,63,59,66,61,68,64]],
                                        ['name' => 'Sentiment', 'data' => [62,60,57,58,56,54,52,51,49,50,47,48]],
                                    ];
                                @endphp

                                <div class="mt-5 h-56 rounded-2xl border border-white/10 bg-white/[0.02]">
                                    <div class="h-full w-full" data-apex data-live data-variant="area" data-categories='@json($cats)' data-series='@json($series)'></div>
                                </div>

                                <div class="mt-4 grid grid-cols-3 gap-3">
                                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                                        <div class="text-[11px] text-ipi-muted/70">Active regions</div>
                                        <div class="mt-2 text-lg font-semibold tabular-nums text-ipi-text" data-counter data-from="19" data-to="26">26</div>
                                    </div>
                                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                                        <div class="text-[11px] text-ipi-muted/70">Signals/min</div>
                                        <div class="mt-2 text-lg font-semibold tabular-nums text-ipi-text" data-counter data-from="840" data-to="912">912</div>
                                    </div>
                                    <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                                        <div class="text-[11px] text-ipi-muted/70">Anomaly alerts</div>
                                        <div class="mt-2 text-lg font-semibold tabular-nums text-ipi-text" data-counter data-from="2" data-to="4">4</div>
                                    </div>
                                </div>
                            </div>
                        </x-ui.card>
                    </div>

                    <div class="lg:col-span-5">
                        <x-ui.card>
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="text-xs font-semibold text-ipi-text/90">Live Activity Ticker</div>
                                    <div class="mt-1 text-sm text-ipi-muted/70">Sampel laporan publik (simulasi)</div>
                                </div>
                                <x-ui.badge tone="muted">
                                    <i data-lucide="zap" class="h-3.5 w-3.5"></i>
                                    realtime
                                </x-ui.badge>
                            </div>

                            <div class="mt-5 overflow-hidden rounded-2xl border border-white/10 bg-white/[0.02]">
                                <div data-ticker class="w-full">
                                    <div data-ticker-inner class="flex items-stretch">
                                        @foreach ($ticker as $t)
                                            <div class="flex w-[320px] shrink-0 items-start gap-3 border-r border-white/10 p-4">
                                                <div class="mt-0.5 grid h-9 w-9 place-items-center rounded-xl border border-white/10 bg-white/5">
                                                    <i data-lucide="pulse" class="h-4 w-4"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="truncate text-sm font-semibold text-ipi-text">{{ $t['title'] }}</div>
                                                    <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-ipi-muted/70">
                                                        <span class="inline-flex items-center gap-1">
                                                            <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                                                            {{ $t['region'] }}
                                                        </span>
                                                        <span class="h-1 w-1 rounded-full bg-white/20"></span>
                                                        <x-ui.badge tone="muted">{{ $t['tag'] }}</x-ui.badge>
                                                        <span class="h-1 w-1 rounded-full bg-white/20"></span>
                                                        <span>{{ $t['time'] }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <a href="{{ route('issues') }}" class="rounded-2xl border border-white/10 bg-white/[0.03] p-4 transition hover:bg-white/[0.06]">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="search" class="h-4 w-4 text-ipi-text/80"></i>
                                        <div class="text-sm font-semibold text-ipi-text">Issue Explorer</div>
                                    </div>
                                    <div class="mt-2 text-sm text-ipi-muted/70">Cari isu trending & insight terkait</div>
                                </a>
                                <a href="{{ route('reports') }}" class="rounded-2xl border border-white/10 bg-white/[0.03] p-4 transition hover:bg-white/[0.06]">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="file-text" class="h-4 w-4 text-ipi-text/80"></i>
                                        <div class="text-sm font-semibold text-ipi-text">Public Reports</div>
                                    </div>
                                    <div class="mt-2 text-sm text-ipi-muted/70">Feed laporan modern untuk demo investor</div>
                                </a>
                            </div>
                        </x-ui.card>
                    </div>
                </div>

                <div class="mt-10">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <div class="text-xs font-semibold text-ipi-text/90">Featured Insights</div>
                            <div class="mt-1 text-sm text-ipi-muted/70">Dummy data realistis agar UI terasa hidup</div>
                        </div>
                        <x-ui.badge tone="muted">
                            <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                            prototype safe
                        </x-ui.badge>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($kpis as $kpi)
                            <x-ui.kpi-card :kpi="$kpi" />
                        @endforeach
                    </div>
                </div>

                <div class="mt-12">
                    <x-ui.card>
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <div class="text-xs font-semibold text-ipi-text/90">Trusted by modern teams (demo)</div>
                                <div class="mt-1 text-sm text-ipi-muted/70">Visual cue untuk branding startup premium</div>
                            </div>
                            <div class="grid grid-cols-3 gap-3 sm:grid-cols-6">
                                @foreach (['Vercel', 'Linear', 'Stripe', 'Notion', 'Palantir', 'Atlas'] as $brand)
                                    <div class="grid h-10 place-items-center rounded-2xl border border-white/10 bg-white/[0.03] text-xs font-semibold text-ipi-muted/80">
                                        {{ $brand }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </x-ui.card>
                </div>

                <div class="mt-12">
                    <x-ui.card tone="primary">
                        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="text-lg font-semibold text-ipi-text">Ready for a cinematic demo?</div>
                                <div class="mt-1 text-sm text-ipi-muted/70">Jalankan dashboard, map, issue explorer, dan reports tanpa backend kompleks.</div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-2xl bg-ipi-primary px-5 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                                    Launch
                                </a>
                                <a href="{{ route('map') }}" class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-ipi-text/90 transition hover:bg-white/8">
                                    <i data-lucide="map" class="h-4 w-4"></i>
                                    Map
                                </a>
                            </div>
                        </div>
                    </x-ui.card>
                </div>
            </div>
        </div>
    </div>
@endsection

