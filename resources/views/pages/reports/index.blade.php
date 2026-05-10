@php
    $variant = 'app';
@endphp

@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Public Reports" subtitle="Feed laporan publik modern (UI-only, dummy data)">
        <x-slot:actions>
            <a href="{{ route('issues') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-text/90 transition hover:bg-white/8">
                <i data-lucide="search" class="h-4 w-4"></i>
                Explore Issues
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="p-4">
        <form method="GET" action="{{ route('reports') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="text-[11px] font-semibold text-ipi-muted/70">Search</div>
                <div class="mt-2 flex items-center gap-2 rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-2.5">
                    <i data-lucide="search" class="h-4 w-4 text-ipi-muted/70"></i>
                    <input name="q" value="{{ $q }}" placeholder="Cari laporan: banjir, jalan rusak, BPJS…" class="w-full bg-transparent text-sm text-ipi-text placeholder:text-ipi-muted/50 focus:outline-none">
                </div>
            </div>
            <div class="lg:col-span-3">
                <div class="text-[11px] font-semibold text-ipi-muted/70">Category</div>
                <div class="mt-2">
                    <select name="category" class="w-full rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-2.5 text-sm text-ipi-text focus:outline-none focus:ring-2 focus:ring-ipi-primary/40">
                        <option value="">All</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c }}" @selected($category === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="lg:col-span-2 flex items-end gap-2">
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-ipi-primary px-4 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                    Filter
                </button>
            </div>
        </form>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <x-ui.badge tone="muted">
                <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                export UI-only
            </x-ui.badge>
            <x-ui.badge tone="muted">
                <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                investor-ready feed
            </x-ui.badge>
        </div>
    </x-ui.card>

    @if (count($reports) === 0)
        <div class="mt-6">
            <x-ui.empty-state title="Tidak ada laporan" subtitle="Ubah filter atau coba kata kunci lain." icon="file-search">
                <a href="{{ route('reports') }}" class="inline-flex items-center gap-2 rounded-2xl bg-ipi-primary px-4 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                    Reset
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                </a>
            </x-ui.empty-state>
        </div>
    @else
        <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            @foreach ($reports as $r)
                @php
                    $sev = $r['severity'] ?? 'Medium';
                    $sevTone = match($sev) {
                        'Critical' => 'danger',
                        'High' => 'warning',
                        'Medium' => 'primary',
                        default => 'muted',
                    };
                @endphp

                <x-ui.card class="h-full" x-data="{ votes: {{ (int) ($r['upvotes'] ?? 0) }}, voted: false }">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <a href="{{ route('reports.show', ['reportId' => $r['id']]) }}" class="group inline-flex items-start gap-2">
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-ipi-text group-hover:text-white">{{ $r['title'] }}</div>
                                    <div class="mt-2 text-sm text-ipi-muted/70">{{ $r['summary'] }}</div>
                                </div>
                                <i data-lucide="arrow-right" class="mt-0.5 h-4 w-4 shrink-0 text-ipi-muted/70 transition group-hover:translate-x-0.5 group-hover:text-ipi-text"></i>
                            </a>
                        </div>

                        <button
                            type="button"
                            @click="voted = !voted; votes = voted ? votes + 1 : votes - 1"
                            class="shrink-0 rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-2 text-left transition hover:bg-white/[0.06]"
                        >
                            <div class="flex items-center gap-2">
                                <i data-lucide="arrow-up" class="h-4 w-4" :class="voted ? 'text-ipi-success' : 'text-ipi-muted/80'"></i>
                                <div class="text-sm font-semibold tabular-nums text-ipi-text" x-text="votes"></div>
                            </div>
                            <div class="mt-0.5 text-[11px] text-ipi-muted/70">Upvotes</div>
                        </button>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <x-ui.badge tone="muted">{{ $r['category'] }}</x-ui.badge>
                        <x-ui.badge :tone="$sevTone">Severity: {{ $sev }}</x-ui.badge>
                        <x-ui.badge tone="muted">
                            <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                            {{ $r['location'] }}
                        </x-ui.badge>
                        <x-ui.badge tone="muted">
                            <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                            {{ \Illuminate\Support\Carbon::parse($r['publishedAt'])->format('d M Y') }}
                        </x-ui.badge>
                        <x-ui.badge tone="primary">{{ $r['status'] }}</x-ui.badge>
                    </div>

                    <div class="mt-4 h-24 rounded-2xl border border-white/10 bg-white/[0.02]">
                        <div class="h-full w-full" data-apex data-variant="area" data-categories='["", "", "", "", "", "", ""]' data-series='[{"name":"Signal","data":[32,38,41,36,44,49,53]}]'></div>
                    </div>
                </x-ui.card>
            @endforeach
        </div>
    @endif
@endsection
