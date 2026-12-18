<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script>
        (() => {
            const saved = localStorage.getItem('dompetku-theme');
            if (saved === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
        </script>

        <title>{{ config('app.name', 'DompetKu') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('images/dompi.svg') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="apple-body dompi-ambient-bg text-zinc-50 min-h-screen antialiased">
        {{-- Scroll edge dissolve di balik toolbar --}}
        <div class="scroll-edge-top" aria-hidden="true"></div>

        {{-- Uniform Liquid Glass Top Toolbar + Mobile Floating Tab Bar --}}
        @include('layouts.navigation')

        {{-- Content Layer (mulai di bawah toolbar, konten scroll melewati balik kaca) --}}
        <main role="main" class="pt-6 pb-28 sm:pb-16">
            @isset($header)
                <header class="max-w-5xl mx-auto px-4 sm:px-6 mb-6">
                    {{ $header }}
                </header>
            @endisset

            {{ $slot }}
        </main>
        <script>
        (() => {
            const html = document.documentElement;
            const btn = document.getElementById('theme-toggle');
            const iconSun = document.getElementById('icon-sun');
            const iconMoon = document.getElementById('icon-moon');
            if (!btn) return;

            const syncIcons = () => {
                const isLight = html.getAttribute('data-theme') === 'light';
                iconSun?.classList.toggle('hidden', isLight);
                iconMoon?.classList.toggle('hidden', !isLight);
            };

            syncIcons();

            btn.addEventListener('click', () => {
                const isLight = html.getAttribute('data-theme') === 'light';
                if (isLight) {
                    html.removeAttribute('data-theme');
                    localStorage.setItem('dompetku-theme', 'dark');
                } else {
                    html.setAttribute('data-theme', 'light');
                    localStorage.setItem('dompetku-theme', 'light');
                }
                syncIcons();
            });
        })();
        </script>
    </body>
</html>