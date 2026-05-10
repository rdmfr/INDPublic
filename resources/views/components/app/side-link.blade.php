@props(['active' => false, 'icon' => 'chevron-right'])

<a {{ $attributes->merge(['class' => ($active ? 'bg-white/8 text-ipi-text shadow-glow' : 'text-ipi-muted/80 hover:text-ipi-text hover:bg-white/6') . ' group flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition']) }}>
    <span class="grid h-8 w-8 place-items-center rounded-xl border border-white/10 bg-white/5">
        <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>
    </span>
    <span class="flex-1">{{ $slot }}</span>
    <i data-lucide="chevron-right" class="h-4 w-4 opacity-50 transition group-hover:translate-x-0.5"></i>
</a>

