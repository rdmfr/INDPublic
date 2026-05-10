@props(['active' => false])

<a {{ $attributes->merge(['class' => ($active ? 'bg-white/8 text-ipi-text shadow-glow' : 'text-ipi-muted/80 hover:text-ipi-text hover:bg-white/6') . ' inline-flex items-center rounded-xl px-3 py-2 text-xs font-medium transition']) }}>
    {{ $slot }}
</a>

