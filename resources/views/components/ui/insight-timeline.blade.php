@props(['items' => []])

<x-ui.card>
    <div class="flex items-center justify-between">
        <div class="text-xs font-semibold text-ipi-text/90">Insight Timeline</div>
        <x-ui.badge tone="muted">
            <i data-lucide="clock" class="h-3.5 w-3.5"></i>
            today
        </x-ui.badge>
    </div>

    <div class="mt-4 space-y-3">
        @foreach ($items as $it)
            <div class="flex items-start gap-3">
                <div class="mt-0.5 w-12 shrink-0 text-[11px] font-semibold text-ipi-muted/70">{{ $it['time'] ?? '' }}</div>
                <div class="relative flex-1 rounded-2xl border border-white/10 bg-white/[0.03] p-3">
                    <div class="text-sm font-semibold text-ipi-text">{{ $it['title'] ?? '' }}</div>
                    <div class="mt-1 text-sm text-ipi-muted/70">{{ $it['detail'] ?? '' }}</div>
                </div>
            </div>
        @endforeach
    </div>
</x-ui.card>

