<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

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
    </body>
</html>