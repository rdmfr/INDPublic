@props(['variant' => 'app'])

<header class="sticky top-0 z-50 border-b border-white/5 bg-ipi-bg/70 backdrop-blur-xl">
    <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="group flex items-center gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-ipi-primary/35 to-ipi-success/10 ring-1 ring-white/10 shadow-glow">
                        <i data-lucide="radar" class="h-5 w-5 text-ipi-text/90"></i>
                    </span>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold tracking-tight text-ipi-text">Indonesia Public Insight</div>
                        <div class="text-[11px] text-ipi-muted/70">Civic intelligence • Demo</div>
                    </div>
                </a>
            </div>

            <nav class="hidden items-center gap-1 lg:flex">
                <x-app.nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">Dashboard</x-app.nav-link>
                <x-app.nav-link href="{{ route('map') }}" :active="request()->routeIs('map')">Map</x-app.nav-link>
                <x-app.nav-link href="{{ route('reports') }}" :active="request()->routeIs('reports*')">Reports</x-app.nav-link>
                <x-app.nav-link href="{{ route('regional-analytics') }}" :active="request()->routeIs('regional-analytics')">Regional</x-app.nav-link>
                <x-app.nav-link href="{{ route('issues') }}" :active="request()->routeIs('issues*')">Issue Explorer</x-app.nav-link>
            </nav>

            <div class="flex items-center gap-2">
                <button type="button" data-theme-toggle class="group inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-ipi-text/90 transition hover:bg-white/8 hover:shadow-glow">
                    <span class="hidden dark:inline-flex items-center gap-2">
                        <i data-lucide="moon" class="h-4 w-4"></i>
                        Dark
                    </span>
                    <span class="inline-flex dark:hidden items-center gap-2">
                        <i data-lucide="sun" class="h-4 w-4"></i>
                        Light
                    </span>
                </button>

                @if ($variant !== 'app')
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-ipi-primary px-3 py-2 text-xs font-semibold text-white shadow-glow transition hover:brightness-110">
                        <i data-lucide="sparkles" class="h-4 w-4"></i>
                        Open Dashboard
                    </a>
                @endif
            </div>
        </div>
    </div>
</header>

