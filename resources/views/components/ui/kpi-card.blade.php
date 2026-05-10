@props(['kpi'])

@php
    $tone = $kpi['tone'] ?? 'default';
    $delta = (string) ($kpi['delta'] ?? '');
    $deltaTone = str_starts_with($delta, '+') ? 'success' : (str_starts_with($delta, '-') ? 'danger' : 'muted');
@endphp

<x-ui.card :tone="$tone" class="group">
    <div class="flex items-start justify-between gap-4">
        <div>
            <div class="text-xs font-semibold text-ipi-text/85">{{ $kpi['label'] ?? '' }}</div>
            <div class="mt-3 flex items-end gap-2">
                <div class="text-2xl font-semibold tracking-tight tabular-nums text-ipi-text">
                    @if (is_numeric($kpi['value'] ?? null))
                        <span data-counter data-from="{{ max(0, (int) ($kpi['value'] ?? 0) - 9) }}" data-to="{{ (int) ($kpi['value'] ?? 0) }}" data-duration="900">{{ $kpi['value'] }}</span>
                    @else
                        {{ $kpi['value'] ?? '' }}
                    @endif
                </div>
                <div class="pb-1 text-xs text-ipi-muted/70">{{ $kpi['unit'] ?? '' }}</div>
            </div>
        </div>
        <div class="flex flex-col items-end gap-2">
            <x-ui.badge :tone="$deltaTone">
                <i data-lucide="trending-up" class="h-3.5 w-3.5"></i>
                {{ $kpi['delta'] ?? '' }} · {{ $kpi['period'] ?? '' }}
            </x-ui.badge>
            <div class="text-[11px] text-ipi-muted/60">Updated just now</div>
        </div>
    </div>

    <div class="mt-4 h-10 rounded-xl border border-white/10 bg-white/[0.02]">
        <div class="h-full w-full opacity-80" data-apex data-variant="area" data-live data-categories='["", "", "", "", "", "", ""]' data-series='[{"name":"Signal","data":[28,34,31,39,44,41,48]}]'></div>
    </div>
</x-ui.card>

