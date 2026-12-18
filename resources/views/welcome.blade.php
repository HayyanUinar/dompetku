<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>DompetKu — Catat Keuangan Tanpa Ribet</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/dompi.svg') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="apple-body min-h-[100dvh] flex items-center justify-center px-6 py-10 antialiased">

        <main role="main" class="w-full max-w-5xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-16">

                {{-- Kolom Maskot Dompi + Speech Bubble (Mobile di atas, Desktop di kanan) --}}
                <div class="order-1 lg:order-2 lg:col-span-6 flex flex-col items-center">

                    {{-- Speech Bubble (Ukuran otomatis menyesuaikan besar maskot di Desktop) --}}
                    <div role="note" aria-label="Sapaan Dompi"
                         class="relative w-full max-w-[300px] lg:max-w-[390px] px-5 py-4 lg:px-7 lg:py-6 rounded-[24px] lg:rounded-[28px] mb-5 lg:mb-7"
                         style="background: var(--bubble-bg); border: 1px solid var(--bubble-border); box-shadow: var(--bubble-shadow);">
                        <p class="text-[13px] lg:text-[14px] font-semibold mb-1" style="color: var(--sys-blue);">
                            Dompi
                        </p>
                        <p class="text-[15px] lg:text-[18px] leading-relaxed" style="color: var(--label-primary);">
                            Hai! Aku <strong class="font-semibold">Dompi</strong>. Yuk catat pemasukan dan pengeluaranmu bareng aku—biar saldo selalu terkendali.
                        </p>

                        {{-- Ekor Gelembung mengarah tepat ke Dompi --}}
                        <span aria-hidden="true"
                              class="absolute left-1/2 -translate-x-1/2 -bottom-[9px] w-0 h-0"
                              style="border-left: 9px solid transparent; border-right: 9px solid transparent; border-top: 9px solid var(--bubble-border);"></span>
                        <span aria-hidden="true"
                              class="absolute left-1/2 -translate-x-1/2 -bottom-[8px] w-0 h-0"
                              style="border-left: 8px solid transparent; border-right: 8px solid transparent; border-top: 8px solid var(--bubble-bg);"></span>
                    </div>

                    {{-- Karakter Maskot Dompi (Statis, tanpa animasi gerak; diperbesar di Desktop) --}}
                    <div class="flex flex-col items-center">
                        <img src="{{ asset('images/dompi.svg') }}"
                             alt="Maskot Dompi"
                             class="w-28 h-28 lg:w-48 lg:h-48 object-contain drop-shadow-[0_18px_28px_rgba(37,99,235,0.22)] select-none">
                    </div>
                </div>

                {{-- Kolom Teks Besar + Tombol Mulai (Mobile di bawah, Desktop di kiri) --}}
                <div class="order-2 lg:order-1 lg:col-span-6 flex flex-col items-center lg:items-start text-center lg:text-left space-y-7 lg:space-y-8">
                    <h1 class="text-[36px] sm:text-[44px] lg:text-[58px] font-bold tracking-[-0.03em] leading-[1.08]"
                        style="color: var(--label-primary);">
                        Catat keuangan,<br>tanpa ribet.
                    </h1>

                    <a href="{{ route('dashboard') }}"
                       class="hig-btn-primary hig-press w-full max-w-[280px] lg:w-auto lg:min-w-[200px] min-h-[52px] px-8 text-[17px]">
                        Mulai
                    </a>
                </div>

            </div>
        </main>

    </body>
</html>