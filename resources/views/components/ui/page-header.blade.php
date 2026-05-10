@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'mb-6']) }}>
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-lg font-semibold tracking-tight text-ipi-text sm:text-xl">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-1 max-w-2xl text-sm text-ipi-muted/70">{{ $subtitle }}</p>
            @endif
        </div>
        <div class="flex items-center gap-2">
            {{ $actions ?? '' }}
        </div>
    </div>
</div>

