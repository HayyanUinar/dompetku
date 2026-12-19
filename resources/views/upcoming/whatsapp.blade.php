<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-[13px] font-semibold bg-sky-500/15 text-sky-400 border border-sky-500/30">
                        Aktif · Versi 2.0
                    </span>
                    <span
                        class="inline-flex items-center rounded-full px-3 py-1 text-[13px] font-semibold {{ Auth::user()->whatsapp_number ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border border-amber-500/30' }}"
                    >
                        {{ Auth::user()->whatsapp_number ? 'Terhubung' : 'Belum terhubung' }}
                    </span>
                </div>
                <h1 class="text-[32px] sm:text-[34px] font-bold tracking-[-0.022em] leading-[1.15]"
                    style="color: var(--label-primary);">
                    AI WhatsApp
                </h1>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- Kolom Kiri: Detail Fitur & Penautan Akun (Opaque Card) --}}
            <div class="lg:col-span-6 hig-card p-6 sm:p-7 space-y-6">
                <div class="space-y-2.5">
                    <h2 class="text-[22px] font-bold tracking-[-0.015em]" style="color: var(--label-primary);">
                        Catat keuangan semudah mengirim chat
                    </h2>
                    <p class="text-[15px] leading-relaxed" style="color: var(--label-secondary);">
                        Tautkan nomor WhatsApp ke akun
                        <span class="font-semibold" style="color: var(--label-primary);">{{ Auth::user()->email }}</span>.
                        Cukup kirim pesan singkat atau foto struk, AI akan mengenali nominal dan menyimpannya langsung ke riwayat pribadimu.
                    </p>
                </div>

                {{-- Inset Grouped Feature List --}}
                <div class="rounded-2xl overflow-hidden" style="background: var(--bg-input);">
                    <div class="p-4 flex items-start gap-3.5">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                              style="background: var(--sys-blue-tint); color: var(--sys-blue);">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[15px] font-semibold" style="color: var(--label-primary);">Bahasa sehari-hari</p>
                            <p class="text-[13px]" style="color: var(--label-secondary);">Ketik "Bayar listrik 150rb" atau "Masuk honor 1jt".</p>
                        </div>
                    </div>

                    <div class="hig-hairline mx-4"></div>

                    <div class="p-4 flex items-start gap-3.5">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                              style="background: var(--sys-green-tint); color: var(--sys-green);">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[15px] font-semibold" style="color: var(--label-primary);">Sinkronisasi akun privat</p>
                            <p class="text-[13px]" style="color: var(--label-secondary);">Satu nomor WhatsApp terhubung aman khusus ke akun loginmu.</p>
                        </div>
                    </div>

                    <div class="hig-hairline mx-4"></div>

                    <div class="p-4 flex items-start gap-3.5">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                              style="background: rgba(88, 86, 214, 0.14); color: var(--sys-indigo);">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[15px] font-semibold" style="color: var(--label-primary);">Rekap harian otomatis</p>
                            <p class="text-[13px]" style="color: var(--label-secondary);">Ringkasan pengeluaran harian dikirim otomatis setiap malam.</p>
                        </div>
                    </div>
                </div>

                {{-- Form Tautkan Nomor WA --}}
                <div class="space-y-2.5">
                    <form method="POST" action="{{ route('profile.whatsapp.update') }}" class="space-y-2.5">
                        @csrf
                        @method('PATCH')
                        <label for="wa-phone" class="block text-[14px] font-medium" style="color: var(--label-secondary);">
                            Tautkan nomor WhatsApp
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <input
                                id="wa-phone"
                                name="whatsapp_number"
                                type="text"
                                inputmode="numeric"
                                autocomplete="tel"
                                value="{{ old('whatsapp_number', Auth::user()->whatsapp_number) }}"
                                placeholder="628xxxxxxxxxx"
                                class="hig-input w-full"
                            >
                            <button type="submit" class="hig-btn-primary hig-press shrink-0">
                                Simpan Nomor WhatsApp
                            </button>
                        </div>
                        @error('whatsapp_number')
                            <p class="text-[13px] font-medium text-rose-400">{{ $message }}</p>
                        @enderror
                    </form>
                    @if (session('whatsapp-number-updated'))
                        <p class="text-[13px] font-medium" style="color: var(--sys-green);">
                            Nomor WhatsApp berhasil disimpan.
                        </p>
                    @endif
                </div>

                @php
                    $botNumber = config('services.dompi.bot_number', '6289527250532');
                    $botDisplay = '+62 895-2725-0532';
                    $waLink = 'https://wa.me/' . $botNumber . '?text=' . urlencode('Halo Dompi');
                    $hasWa = filled(Auth::user()->whatsapp_number);
                @endphp

                <div class="liquid-glass rounded-3xl p-6 space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-semibold" style="color: var(--label-primary);">Mulai Chat dengan Dompi AI</h3>
                            <p class="text-xs mt-0.5" style="color: var(--label-secondary);">Nomor bot resmi DompetKu</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $hasWa ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border border-amber-500/30' }}">
                            {{ $hasWa ? 'Siap dipakai' : 'Tautkan nomor dulu' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-2xl px-4 py-3 bg-white/5 border border-white/10">
                        <div>
                            <div class="text-[11px]" style="color: var(--label-secondary);">Nomor WhatsApp Bot</div>
                            <div class="text-sm font-semibold tabular-nums" style="color: var(--label-primary);">{{ $botDisplay }}</div>
                        </div>
                        <button
                            type="button"
                            onclick="navigator.clipboard.writeText('{{ $botNumber }}'); this.innerText='Tersalin!'; setTimeout(() => this.innerText='Salin', 1800);"
                            class="px-3 py-1.5 rounded-xl text-xs font-medium bg-white/10 hover:bg-white/20 transition-colors cursor-pointer"
                            style="color: var(--label-primary);"
                        >
                            Salin
                        </button>
                    </div>

                    <ol class="text-xs space-y-1.5 list-decimal list-inside" style="color: var(--label-secondary);">
                        <li>Pastikan nomor WhatsApp pribadimu sudah disimpan pada form di atas.</li>
                        <li>Klik tombol di bawah lalu kirim pesan santai seperti <em>"beli kopi 18rb"</em> atau <em>"cek saldo"</em>.</li>
                    </ol>

                    <a
                        href="{{ $waLink }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-white font-semibold text-sm shadow-[0_10px_25px_-8px_rgba(16,185,129,0.55)] transition-all active:scale-[0.98]"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12.031 2C6.506 2 2.01 6.495 2.01 12.02c0 1.766.462 3.489 1.339 5.008L2 22l5.106-1.339a9.97 9.97 0 0 0 4.925 1.298h.004c5.524 0 10.02-4.496 10.02-10.02C22.055 6.495 17.556 2 12.031 2zm5.822 14.236c-.245.69-1.43 1.32-1.978 1.402-.507.076-1.164.108-1.88-.119-.435-.138-.994-.322-1.711-.631-3.012-1.3-4.978-4.337-5.128-4.537-.15-.2-1.224-1.629-1.224-3.108 0-1.479.774-2.206 1.049-2.506.275-.3.6-.375.8-.375.2 0 .4.002.575.011.184.009.431-.07.674.514.25.6.85 2.075.925 2.225.075.15.125.325.025.525-.1.2-.15.325-.3.5-.15.175-.315.39-.45.525-.15.15-.306.312-.131.612.175.3.778 1.284 1.67 2.08 1.148 1.024 2.116 1.341 2.416 1.491.3.15.475.125.65-.075.175-.2.75-.875.95-1.175.2-.3.4-.25.675-.15.275.1 1.75.825 2.05.975.3.15.5.225.575.35.075.125.075.725-.17 1.415z"/>
                        </svg>
                        Chat Dompi di WhatsApp
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Simulasi Chat iOS-Style dengan Floating Glass Header --}}
            <div class="lg:col-span-6 hig-card overflow-hidden relative">
                {{-- Header Chat (Liquid Glass Bar di atas percakapan) --}}
                <div class="liquid-glass liquid-glass-rim sticky top-0 z-10 px-5 py-3.5 flex items-center justify-between"
                     style="border-radius: 20px 20px 0 0;">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold text-[14px]"
                             style="background: linear-gradient(145deg, #34C759, #1F9D55);">
                            AI
                        </div>
                        <div>
                            <p class="text-[15px] font-semibold leading-tight" style="color: var(--label-primary);">
                                DompetKu AI Bot
                            </p>
                            <p class="text-[12px]" style="color: var(--sys-green);">
                                Pratinjau interaksi
                            </p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[12px] font-medium"
                          style="background: var(--bg-input); color: var(--label-secondary);">
                        Simulasi
                    </span>
                </div>

                {{-- Area Percakapan --}}
                <div class="p-5 space-y-3.5 text-[14px]" style="background: var(--bg-grouped);">
                    <div class="flex justify-end">
                        <div class="px-4 py-2.5 rounded-[18px] rounded-br-[6px] max-w-[82%] text-white"
                             style="background: var(--sys-blue);">
                            <p>Beli kopi susu sama ayam geprek 32rb</p>
                            <p class="text-[11px] text-white/75 text-right mt-1 tabular-nums">12:14</p>
                        </div>
                    </div>

                    <div class="flex justify-start">
                        <div class="hig-card px-4 py-3 rounded-[18px] rounded-bl-[6px] max-w-[86%] space-y-1.5">
                            <p class="font-semibold" style="color: var(--sys-green);">Pengeluaran tercatat</p>
                            <p class="text-[13px] leading-relaxed" style="color: var(--label-secondary);">
                                Judul: Kopi susu & ayam geprek<br>
                                Kategori: Makanan & Minuman<br>
                                Nominal: <strong class="tabular-nums" style="color: var(--label-primary);">- Rp 32.000</strong>
                            </p>
                            <p class="text-[11px] text-right tabular-nums" style="color: var(--label-tertiary);">12:14</p>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <div class="px-4 py-2.5 rounded-[18px] rounded-br-[6px] max-w-[82%] text-white"
                             style="background: var(--sys-blue);">
                            <p>Terima transfer proyek web 500rb</p>
                            <p class="text-[11px] text-white/75 text-right mt-1 tabular-nums">15:30</p>
                        </div>
                    </div>

                    <div class="flex justify-start">
                        <div class="hig-card px-4 py-3 rounded-[18px] rounded-bl-[6px] max-w-[86%] space-y-1.5">
                            <p class="font-semibold" style="color: var(--sys-green);">Pemasukan tercatat</p>
                            <p class="text-[13px] leading-relaxed" style="color: var(--label-secondary);">
                                Kategori: Gaji / Freelance<br>
                                Nominal: <strong class="tabular-nums" style="color: var(--sys-green);">+ Rp 500.000</strong><br>
                                Sisa saldo di dashboard otomatis diperbarui.
                            </p>
                            <p class="text-[11px] text-right tabular-nums" style="color: var(--label-tertiary);">15:30</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    {{-- Floating Back Button (Posisi & Proporsi Seimbang dengan Dompi) --}}
    <a href="{{ route('transactions.index') }}"
       data-refract
       aria-label="Kembali ke Ringkasan"
       title="Kembali ke Ringkasan"
       class="floating-back-btn liquid-glass liquid-glass-rim">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
    </a>
</x-app-layout>