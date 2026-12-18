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
    <body class="apple-body min-h-screen flex flex-col justify-center items-center px-4 py-10">
        <div class="w-full max-w-[400px] space-y-6">
            {{-- App Icon & Title --}}
            <div class="text-center space-y-3">
                <a href="{{ route('landing') }}" class="inline-flex items-center justify-center hig-press">
                    <img src="{{ asset('images/dompi.svg') }}" alt="Ikon DompetKu" class="w-16 h-16 object-contain select-none">
                </a>
                <div>
                    <h1 class="text-[24px] font-bold tracking-[-0.02em]" style="color: var(--label-primary);">
                        DompetKu
                    </h1>
                    <p class="text-[14px]" style="color: var(--label-secondary);">
                        Catat pemasukan dan pengeluaranmu dengan rapi.
                    </p>
                </div>
            </div>

            {{-- Opaque Sheet Card --}}
            <div class="hig-card p-6 sm:p-7">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>