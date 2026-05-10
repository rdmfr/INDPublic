@props(['title' => 'Tidak ada data', 'subtitle' => 'Coba ubah filter atau kata kunci pencarian.', 'icon' => 'inbox'])

<div {{ $attributes->merge(['class' => 'ipi-glass rounded-2xl p-8 text-center']) }}>
    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl border border-white/10 bg-white/5">
        <i data-lucide="{{ $icon }}" class="h-5 w-5 text-ipi-text/80"></i>
    </div>
    <div class="mt-4 text-sm font-semibold text-ipi-text">{{ $title }}</div>
    <div class="mt-1 text-sm text-ipi-muted/70">{{ $subtitle }}</div>
    @if (trim($slot) !== '')
        <div class="mt-5 flex justify-center">
            {{ $slot }}
        </div>
    @endif
</div>

