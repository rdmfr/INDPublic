@props(['tone' => 'default'])

@php
    $toneClass = match($tone) {
        'primary' => 'ring-1 ring-ipi-primary/30 shadow-glow',
        'danger' => 'ring-1 ring-ipi-danger/25 shadow-glow',
        'success' => 'ring-1 ring-ipi-success/25 shadow-glow',
        'warning' => 'ring-1 ring-ipi-warning/25 shadow-glow',
        default => 'ring-1 ring-white/10',
    };
@endphp

<div {{ $attributes->merge(['class' => 'ipi-glass rounded-2xl p-5 transition hover:bg-white/[0.07] ' . $toneClass]) }}>
    {{ $slot }}
</div>

