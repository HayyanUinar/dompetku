<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div>
                <span
                    class="inline-flex items-center rounded-full px-3 py-1 text-[13px] font-semibold"
                    style="background: {{ Auth::user()->whatsapp_number ? 'var(--sys-green-tint)' : 'var(--bg-input)' }}; color: {{ Auth::user()->whatsapp_number ? 'var(--sys-green)' : 'var(--label-secondary)' }};"
                >
                    {{ Auth::user()->whatsapp_number ? 'Terhubung' : 'Belum terhubung' }}
                </span>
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

                <div class="px-5 py-3 text-center text-[12px]" style="color: var(--label-secondary);">
                    Integrasi API WhatsApp & AI dijadwalkan pada rilis berikutnya.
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