<div class="sticky top-24">
    <div class="ipi-glass rounded-2xl p-4">
        <div class="flex items-center justify-between">
            <div class="text-xs font-semibold text-ipi-text/90">Navigation</div>
            <span class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2 py-1 text-[11px] text-ipi-muted/80">
                <i data-lucide="activity" class="h-3.5 w-3.5"></i>
                Live (Demo)
            </span>
        </div>

        <div class="mt-4 space-y-1">
            <x-app.side-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="layout-dashboard">Dashboard</x-app.side-link>
            <x-app.side-link href="{{ route('map') }}" :active="request()->routeIs('map')" icon="map">Interactive Map</x-app.side-link>
            <x-app.side-link href="{{ route('reports') }}" :active="request()->routeIs('reports*')" icon="file-text">Public Reports</x-app.side-link>
            <x-app.side-link href="{{ route('regional-analytics') }}" :active="request()->routeIs('regional-analytics')" icon="scan">Regional Analytics</x-app.side-link>
            <x-app.side-link href="{{ route('issues') }}" :active="request()->routeIs('issues*')" icon="search">Issue Explorer</x-app.side-link>
        </div>

        <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-3">
            <div class="text-[11px] font-semibold text-ipi-text/90">Prototype mode</div>
            <div class="mt-1 text-[11px] leading-relaxed text-ipi-muted/70">
                Semua data & insight di UI ini adalah dummy untuk demo presentasi.
            </div>
        </div>
    </div>
</div>

