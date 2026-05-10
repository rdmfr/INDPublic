@props(['class' => 'h-4 w-full'])

<div {{ $attributes->merge(['class' => $class . ' animate-pulse rounded-lg bg-white/5']) }}></div>

