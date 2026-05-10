<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $meta['title'] ?? 'Indonesia Public Insight' }}</title>
        <meta name="description" content="{{ $meta['description'] ?? 'Prototype UI/UX premium (dummy data).' }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            ipi: {
                                bg: '#0B1220',
                                surface: '#0F1A2B',
                                surface2: '#111E33',
                                border: '#23314F',
                                text: '#EAF0FF',
                                muted: '#A9B6D3',
                                primary: '#4F8CFF',
                                success: '#2ED3B7',
                                warning: '#FFB020',
                                danger: '#FF5C7A',
                            },
                        },
                        boxShadow: {
                            glow: '0 0 0 1px rgba(233,240,255,0.08), 0 22px 80px rgba(0,0,0,0.45)',
                        },
                        backgroundImage: {
                            'hero-grid': 'radial-gradient(circle at 1px 1px, rgba(233,240,255,0.08) 1px, transparent 0)',
                        },
                    },
                },
            }
        </script>

        <script src="https://cdn.tailwindcss.com"></script>

        @if (!app()->environment('testing'))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-ipi-bg text-ipi-text antialiased ipi-noise">
        <div class="ipi-gradient-orbit"></div>
        <div class="ipi-gradient-orbit-2"></div>

        <div x-data="appShell" class="relative min-h-screen">
            <x-app.top-nav :variant="$variant ?? 'app'" />

            <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
                @if (($variant ?? 'app') === 'app')
                    <div class="grid grid-cols-12 gap-6 py-8">
                        <aside class="hidden lg:block lg:col-span-3">
                            <x-app.side-nav />
                        </aside>
                        <main class="col-span-12 lg:col-span-9">
                            @yield('content')
                        </main>
                    </div>
                @else
                    <main class="py-10">
                        @yield('content')
                    </main>
                @endif
            </div>

            <x-app.footer />
        </div>
    </body>
</html>
