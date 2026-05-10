@props(['items' => []])

<x-ui.card>
    <div class="flex items-center justify-between">
        <div class="text-xs font-semibold text-ipi-text/90">Realtime Activity</div>
        <x-ui.badge tone="muted">
            <i data-lucide="radio" class="h-3.5 w-3.5"></i>
            stream
        </x-ui.badge>
    </div>

    <div class="mt-4 space-y-3">
        @foreach ($items as $it)
            <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-3 transition hover:bg-white/[0.06]">
                <div class="mt-0.5 grid h-9 w-9 place-items-center rounded-xl border border-white/10 bg-white/5">
                    <i data-lucide="pulse" class="h-4 w-4 text-ipi-text/80"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-3">
                        <div class="truncate text-sm font-semibold text-ipi-text">{{ $it['title'] ?? '' }}</div>
                        <div class="shrink-0 text-[11px] text-ipi-muted/70">{{ $it['time'] ?? '' }}</div>
                    </div>
                    <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-ipi-muted/70">
                        <span class="inline-flex items-center gap-1">
                            <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                            {{ $it['region'] ?? '' }}
                        </span>
                        <span class="h-1 w-1 rounded-full bg-white/20"></span>
                        <x-ui.badge tone="muted">{{ $it['tag'] ?? '' }}</x-ui.badge>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-ui.card>

