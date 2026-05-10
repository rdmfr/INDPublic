@php
    $variant = 'app';
@endphp

@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Issue Explorer" subtitle="Premium AI search experience (dummy)">
        <x-slot:actions>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-text/90 transition hover:bg-white/8">
                <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                Dashboard
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="p-4">
        <form method="GET" action="{{ route('issues') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="text-[11px] font-semibold text-ipi-muted/70">Search</div>
                <div class="mt-2 flex items-center gap-2 rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3">
                    <i data-lucide="search" class="h-4 w-4 text-ipi-muted/70"></i>
                    <input name="q" value="{{ $q }}" placeholder="Cari isu: banjir, jalan rusak, BPJS, sembako…" class="w-full bg-transparent text-sm text-ipi-text placeholder:text-ipi-muted/50 focus:outline-none">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-ipi-primary px-3 py-2 text-xs font-semibold text-white shadow-glow transition hover:brightness-110">
                        <i data-lucide="sparkles" class="h-4 w-4"></i>
                        Search
                    </button>
                </div>
            </div>
            <div class="lg:col-span-4">
                <div class="text-[11px] font-semibold text-ipi-muted/70">Trending tags</div>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach (collect($tags)->take(10) as $t)
                        <a href="{{ route('issues', ['tag' => $t, 'q' => $q]) }}" class="inline-flex items-center rounded-full border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-text/85 transition hover:bg-white/8 {{ $tag === $t ? 'ring-1 ring-ipi-primary/40 shadow-glow' : '' }}">
                            {{ $t }}
                        </a>
                    @endforeach
                    @if ($tag)
                        <a href="{{ route('issues', ['q' => $q]) }}" class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-3 py-2 text-xs font-semibold text-ipi-muted/80 transition hover:bg-white/8">
                            reset
                            <i data-lucide="x" class="h-3.5 w-3.5"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <x-ui.badge tone="muted">
                <i data-lucide="shield" class="h-3.5 w-3.5"></i>
                dummy insights
            </x-ui.badge>
            <x-ui.badge tone="muted">
                <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                premium search UI
            </x-ui.badge>
        </div>
    </x-ui.card>

    @if (count($issues) === 0)
        <div class="mt-6">
            <x-ui.empty-state title="Tidak ada isu" subtitle="Coba kata kunci lain atau reset filter." icon="search-x">
                <a href="{{ route('issues') }}" class="inline-flex items-center gap-2 rounded-2xl bg-ipi-primary px-4 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">
                    Reset
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                </a>
            </x-ui.empty-state>
        </div>
    @else
        <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            @foreach ($issues as $i)
                <a href="{{ route('issues.show', ['issueId' => $i['id']]) }}" class="group">
                    <x-ui.card class="h-full">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-ipi-text group-hover:text-white">{{ $i['title'] }}</div>
                                <div class="mt-2 text-sm text-ipi-muted/70">{{ $i['summary'] }}</div>
                            </div>
                            <i data-lucide="arrow-right" class="h-4 w-4 text-ipi-muted/70 transition group-hover:translate-x-0.5 group-hover:text-ipi-text"></i>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            @foreach ($i['tags'] as $t)
                                <x-ui.badge tone="muted">{{ $t }}</x-ui.badge>
                            @endforeach
                        </div>

                        <div class="mt-4 h-24 rounded-2xl border border-white/10 bg-white/[0.02]">
                            <div class="h-full w-full" data-apex data-variant="area" data-categories='["", "", "", "", "", "", ""]' data-series='[{"name":"Signal","data":[24,28,33,29,37,42,39]}]'></div>
                        </div>
                    </x-ui.card>
                </a>
            @endforeach
        </div>
    @endif
@endsection

