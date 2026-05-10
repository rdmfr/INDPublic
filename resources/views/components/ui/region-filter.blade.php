@props([
    'regions' => [],
    'name' => 'region',
    'value' => null,
    'label' => 'Region',
])

<div x-data="regionFilter" class="relative">
    <input type="hidden" name="{{ $name }}" value="{{ $value }}" x-ref="input">

    <div class="text-[11px] font-semibold text-ipi-muted/70">{{ $label }}</div>
    <button type="button" @click="open = !open" class="mt-2 flex w-full items-center justify-between gap-2 rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-2.5 text-left text-sm text-ipi-text transition hover:bg-white/[0.06]">
        <div class="min-w-0">
            <div class="truncate font-semibold">
                {{ $regions[$value]['name'] ?? ($value ?: 'Pilih wilayah') }}
            </div>
            <div class="mt-0.5 text-[11px] text-ipi-muted/70">Searchable • Cascading (demo)</div>
        </div>
        <i data-lucide="chevrons-up-down" class="h-4 w-4 text-ipi-muted/70"></i>
    </button>

    <div x-show="open" x-transition.opacity.duration.150ms @click.outside="open=false" class="absolute left-0 right-0 z-40 mt-2 overflow-hidden rounded-2xl border border-white/10 bg-ipi-surface/95 shadow-glow backdrop-blur-xl">
        <div class="p-3">
            <div class="flex items-center gap-2 rounded-2xl border border-white/10 bg-white/[0.03] px-3 py-2">
                <i data-lucide="search" class="h-4 w-4 text-ipi-muted/70"></i>
                <input x-model="q" type="text" placeholder="Cari provinsi/kota…" class="w-full bg-transparent text-sm text-ipi-text placeholder:text-ipi-muted/50 focus:outline-none">
            </div>
        </div>

        <div class="max-h-72 overflow-auto p-2 ipi-scrollbar">
            @foreach ($regions as $r)
                <button
                    type="button"
                    x-show="matches(@js($r['name']))"
                    @click="setSelected(@js($r['id']))"
                    class="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-2 text-left text-sm text-ipi-text/90 transition hover:bg-white/5"
                >
                    <div>
                        <div class="font-semibold">{{ $r['name'] }}</div>
                        <div class="text-[11px] text-ipi-muted/70">{{ strtoupper($r['level']) }}</div>
                    </div>
                    <i data-lucide="check" class="h-4 w-4 text-ipi-success" x-show="selected === @js($r['id'])"></i>
                </button>
            @endforeach
        </div>
    </div>
</div>

