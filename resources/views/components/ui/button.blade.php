@props(['tone' => 'primary', 'size' => 'md'])

@php
    $toneClass = match($tone) {
        'primary' => 'bg-ipi-primary text-white hover:brightness-110',
        'ghost' => 'border border-white/10 bg-white/5 text-ipi-text hover:bg-white/8',
        'danger' => 'bg-ipi-danger text-white hover:brightness-110',
        default => 'border border-white/10 bg-white/5 text-ipi-text hover:bg-white/8',
    };

    $sizeClass = match($size) {
        'sm' => 'px-3 py-2 text-xs rounded-xl',
        'lg' => 'px-4 py-3 text-sm rounded-2xl',
        default => 'px-3.5 py-2.5 text-xs rounded-xl',
    };
@endphp

<button {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 font-semibold shadow-glow transition ' . $toneClass . ' ' . $sizeClass]) }}>
    {{ $slot }}
</button>

