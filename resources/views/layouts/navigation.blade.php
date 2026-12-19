{{-- Uniform Minimalist Liquid Glass Top Toolbar --}}
<nav aria-label="Navigasi utama" class="sticky top-3 z-40 px-3 sm:px-6 pt-3 mb-6">
    <div data-refract
         class="liquid-glass liquid-glass-rim max-w-5xl mx-auto h-16 px-4 sm:px-5 rounded-2xl border border-sky-200/10 flex items-center justify-between gap-3">

        {{-- Leading: Brand dengan Ikon Maskot Dompi --}}
        <a href="{{ route('transactions.index') }}" class="flex items-center gap-2.5 min-h-[44px] pr-2 hig-press">
            <img src="{{ asset('images/dompi.svg') }}"
                 alt="Ikon DompetKu"
                 class="w-9 h-9 object-contain select-none">
            <span class="font-semibold text-[17px] tracking-tight" style="color: var(--label-primary);">
                DompetKu
            </span>
        </a>

        {{-- Trailing: Theme Toggle & Account Popover --}}
        <div class="flex items-center gap-2">
            <button type="button" id="theme-toggle" aria-label="Ganti tema tampilan"
                    title="Ganti tema terang / gelap"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-white/10 text-zinc-200 hover:bg-white/20 transition-all duration-200 active:scale-95 cursor-pointer">
                <svg id="icon-sun" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg id="icon-moon" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = !open" aria-label="Menu akun"
                        class="w-11 h-11 rounded-full flex items-center justify-center font-semibold text-[14px] hig-press"
                        style="background: var(--bg-input); color: var(--label-primary); border: 1px solid var(--card-border);">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>

            <div x-show="open" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="dompi-popover bg-[#141923]/95 backdrop-blur-2xl border border-white/15 shadow-[0_20px_50px_rgba(0,0,0,0.75)] absolute right-0 mt-3 w-64 rounded-2xl p-2 z-50">

                <div class="px-3 py-2.5">
                    <p class="text-[15px] font-semibold truncate" style="color: var(--label-primary);">
                        {{ ucwords(Auth::user()->name) }}
                    </p>
                    <p class="text-[13px] truncate" style="color: var(--label-secondary);">
                        {{ Auth::user()->email }}
                    </p>
                </div>

                <div class="hig-hairline my-1.5"></div>

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-[14px] font-medium transition hover:bg-black/5 dark:hover:bg-white/10"
                   style="color: var(--label-primary);">
                    <svg class="w-4 h-4" style="color: var(--label-secondary);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                    <span>Pengaturan profil</span>
                </a>

                <a href="{{ route('recap.index') }}"
                   class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-[14px] font-medium transition hover:bg-black/5 dark:hover:bg-white/10"
                   style="color: var(--label-primary);">
                    <svg class="w-4 h-4" style="color: var(--sys-blue);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                    </svg>
                    <span>Rekap</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-[14px] font-medium transition hover:bg-rose-500/10"
                            style="color: var(--sys-red);">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                        </svg>
                        <span>Keluar akun</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
