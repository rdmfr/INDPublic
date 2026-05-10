@php
    $variant = 'app';
@endphp

@extends('layouts.app')

@section('content')
    <div x-data="{ exportOpen: false }">
        <x-ui.page-header :title="$report['title']" :subtitle="$report['summary']">
            <x-slot:actions>
                <a href="{{ route('reports') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-text/90 transition hover:bg-white/8">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    Back
                </a>
                <button type="button" @click="exportOpen = true" class="inline-flex items-center gap-2 rounded-xl bg-ipi-primary px-3 py-2 text-xs font-semibold text-white shadow-glow transition hover:brightness-110">
                    <i data-lucide="download" class="h-4 w-4"></i>
                    Export
                </button>
            </x-slot:actions>
        </x-ui.page-header>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <x-ui.card>
                    <div class="flex flex-wrap items-center gap-2">
                        @php
                            $sev = $report['severity'] ?? 'Medium';
                            $sevTone = match($sev) {
                                'Critical' => 'danger',
                                'High' => 'warning',
                                'Medium' => 'primary',
                                default => 'muted',
                            };
                        @endphp
                        <x-ui.badge tone="primary">{{ $report['status'] }}</x-ui.badge>
                        <x-ui.badge tone="muted">{{ $report['category'] }}</x-ui.badge>
                        <x-ui.badge :tone="$sevTone">Severity: {{ $sev }}</x-ui.badge>
                        <x-ui.badge tone="muted">
                            <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                            {{ $report['location'] ?? '' }}
                        </x-ui.badge>
                        <x-ui.badge tone="muted">
                            <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                            {{ \Illuminate\Support\Carbon::parse($report['publishedAt'])->format('d M Y') }}
                        </x-ui.badge>
                        <x-ui.badge tone="muted">
                            <i data-lucide="arrow-up" class="h-3.5 w-3.5"></i>
                            {{ number_format((int) ($report['upvotes'] ?? 0)) }} upvotes
                        </x-ui.badge>
                        <x-ui.badge tone="muted">
                            <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                            dummy narrative
                        </x-ui.badge>
                    </div>

                    @php
                        $slice = collect($chart)->take(-42)->values();
                        $cats = $slice->map(fn ($p) => substr($p['date'], 5));
                        $values = $slice->map(fn ($p) => $p['value']);
                        $chartSeries = [['name' => 'Heat Score', 'data' => $values]];
                    @endphp

                    <div class="mt-5 h-72 rounded-2xl border border-white/10 bg-white/[0.02]">
                        <div class="h-full w-full" data-apex data-variant="area" data-categories='@json($cats)' data-series='@json($chartSeries)'></div>
                    </div>

                    <div class="mt-6 space-y-6">
                        @foreach ($sections as $s)
                            <section id="{{ $s['id'] }}" class="scroll-mt-28">
                                <div class="text-sm font-semibold text-ipi-text">{{ $s['title'] }}</div>
                                <div class="mt-2 text-sm leading-relaxed text-ipi-muted/75">{{ $s['content'] }}</div>
                            </section>
                        @endforeach
                    </div>
                </x-ui.card>
            </div>

            <div class="lg:col-span-4">
                <div class="sticky top-24 space-y-4">
                    <x-ui.insight-timeline :items="$statusTimeline" />

                    <x-ui.card>
                        <div class="text-xs font-semibold text-ipi-text/90">Outline</div>
                        <div class="mt-3 space-y-1">
                            @foreach ($sections as $s)
                                <a href="#{{ $s['id'] }}" class="flex items-center justify-between rounded-xl px-3 py-2 text-sm text-ipi-muted/80 transition hover:bg-white/5 hover:text-ipi-text">
                                    <span>{{ $s['title'] }}</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4 opacity-50"></i>
                                </a>
                            @endforeach
                        </div>
                    </x-ui.card>

                    <x-ui.card>
                        <div class="text-xs font-semibold text-ipi-text/90">Quick Actions</div>
                        <div class="mt-4 space-y-2">
                            <a href="{{ route('dashboard', ['metric' => 'heat_score', 'region' => 'JKT']) }}" class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm font-semibold text-ipi-text transition hover:bg-white/[0.06]">
                                Open Dashboard (prefilled)
                                <i data-lucide="sparkles" class="h-4 w-4"></i>
                            </a>
                            <a href="{{ route('map', ['metric' => 'heat_score']) }}" class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm font-semibold text-ipi-text transition hover:bg-white/[0.06]">
                                Open Map
                                <i data-lucide="map" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </x-ui.card>
                </div>
            </div>
        </div>

        <div
            x-show="exportOpen"
            x-transition.opacity.duration.150ms
            class="fixed inset-0 z-[60] grid place-items-center bg-black/60 p-4"
            style="display:none"
        >
            <div @click.outside="exportOpen=false" class="w-full max-w-lg rounded-3xl border border-white/10 bg-ipi-surface/90 p-6 shadow-glow backdrop-blur-xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-ipi-text">Export (UI-only)</div>
                        <div class="mt-1 text-sm text-ipi-muted/70">Tombol ini hanya demo untuk kebutuhan presentasi.</div>
                    </div>
                    <button type="button" @click="exportOpen=false" class="grid h-10 w-10 place-items-center rounded-2xl border border-white/10 bg-white/5 text-ipi-text/80 transition hover:bg-white/8">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <button type="button" class="rounded-2xl border border-white/10 bg-white/[0.03] p-4 text-left transition hover:bg-white/[0.06]">
                        <div class="flex items-center gap-2">
                            <i data-lucide="file-down" class="h-4 w-4 text-ipi-text/80"></i>
                            <div class="text-sm font-semibold text-ipi-text">Export PDF</div>
                        </div>
                        <div class="mt-2 text-sm text-ipi-muted/70">Simulasi ekspor untuk investor deck</div>
                    </button>
                    <button type="button" class="rounded-2xl border border-white/10 bg-white/[0.03] p-4 text-left transition hover:bg-white/[0.06]">
                        <div class="flex items-center gap-2">
                            <i data-lucide="share-2" class="h-4 w-4 text-ipi-text/80"></i>
                            <div class="text-sm font-semibold text-ipi-text">Share Link</div>
                        </div>
                        <div class="mt-2 text-sm text-ipi-muted/70">Simulasi link shareable</div>
                    </button>
                </div>

                <div class="mt-5 rounded-2xl border border-white/10 bg-white/[0.03] p-4 text-[11px] text-ipi-muted/70">
                    Catatan: Export asli tidak diimplementasikan karena fokus project saat ini hanya UI/UX frontend.
                </div>
            </div>
        </div>
    </div>
@endsection
