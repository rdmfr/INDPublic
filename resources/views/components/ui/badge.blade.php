@props(['tone' => 'muted'])

@php
    $cls = match($tone) {
        'primary' => 'border-ipi-primary/25 bg-ipi-primary/10 text-ipi-text',
        'success' => 'border-ipi-success/25 bg-ipi-success/10 text-ipi-text',
        'warning' => 'border-ipi-warning/25 bg-ipi-warning/10 text-ipi-text',
        'danger' => 'border-ipi-danger/25 bg-ipi-danger/10 text-ipi-text',
        default => 'border-white/10 bg-white/5 text-ipi-muted/80',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full border px-2.5 py-1 text-[11px] font-medium ' . $cls]) }}>
    {{ $slot }}
</span>

