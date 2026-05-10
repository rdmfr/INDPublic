@props(['insight'])

@php
    $score = (int) ($insight['score'] ?? 0);
    $tone = $score >= 70 ? 'danger' : ($score >= 55 ? 'primary' : 'success');
@endphp

<x-ui.card :tone="$tone">
    <div class="flex items-start justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <div class="grid h-9 w-9 place-items-center rounded-xl border border-white/10 bg-white/5">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                </div>
                <div>
                    <div class="text-xs font-semibold text-ipi-text/90">{{ $insight['title'] ?? 'AI Insight (Demo)' }}</div>
                    <div class="text-[11px] text-ipi-muted/70">{{ $insight['region'] ?? '' }}</div>
                </div>
            </div>
            <div class="mt-3 text-sm font-semibold text-ipi-text">{{ $insight['headline'] ?? '' }}</div>
        </div>
        <div class="text-right">
            <div class="text-[11px] text-ipi-muted/70">Confidence</div>
            <div class="mt-1 text-2xl font-semibold tabular-nums text-ipi-text">
                <span data-counter data-from="{{ max(0, $score - 12) }}" data-to="{{ $score }}" data-duration="900">{{ $score }}</span>
            </div>
        </div>
    </div>

    <div class="mt-4 space-y-2">
        @foreach (($insight['bullets'] ?? []) as $b)
            <div class="flex items-start gap-2 text-sm text-ipi-muted/75">
                <i data-lucide="dot" class="mt-1 h-4 w-4 text-ipi-text/60"></i>
                <div class="flex-1">{{ $b }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 rounded-2xl border border-white/10 bg-white/[0.03] p-3 text-[11px] text-ipi-muted/70">
        {{ $insight['disclaimer'] ?? '' }}
    </div>
</x-ui.card>

