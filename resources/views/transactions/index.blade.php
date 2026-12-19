@php
    $bulanIndo = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $hariIndo  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $todayLabel = $hariIndo[now()->dayOfWeek] . ', ' . now()->day . ' ' . $bulanIndo[now()->month] . ' ' . now()->year;

    $totalFlow = $totalIncome + $totalExpense;
    $incomePct = $totalFlow > 0 ? round(($totalIncome / $totalFlow) * 100, 1) : 50;

    $groupedTransactions = $transactions->groupBy(fn ($t) => $t->transaction_date->format('Y-m-d'));

    $txMeta = $transactions->map(fn ($t) => [
        'id' => $t->id,
        'dateKey' => $t->transaction_date->format('Y-m-d'),
        'type' => $t->type,
        'title' => $t->title,
        'category' => $t->category,
        'amount' => (int) $t->amount,
        'transaction_date' => $t->transaction_date->format('Y-m-d'),
        'notes' => $t->notes ?? '',
        'search' => mb_strtolower($t->title . ' ' . $t->category . ' ' . ($t->notes ?? '')),
    ])->values();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-1.5">
            <div>
                <p class="text-[14px] font-medium" style="color: var(--label-secondary);">
                    Halo, {{ ucwords(Auth::user()->name) }}
                </p>
                <h1 class="text-[32px] sm:text-[34px] font-bold tracking-[-0.025em] leading-[1.12]"
                    style="color: var(--label-primary);">
                    Ringkasan
                </h1>
            </div>
            <p class="text-[13px] font-medium" style="color: var(--label-secondary);">
                {{ $todayLabel }}
            </p>
        </div>
    </x-slot>

    {{-- Metadata Transaksi JSON untuk Instant Filter & Edit Sheet --}}
    <script type="application/json" id="tx-meta-data">@json($txMeta)</script>

    <script>
    (() => {
        function formatRupiah(value) {
            const digits = String(value ?? '').replace(/\D/g, '').replace(/^0+(?=\d)/, '');
            if (!digits) return '';
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        const isRupiahInput = (el) =>
            el && el.matches && el.matches('input[data-rupiah-input], input[name="amount"][type="text"]');

        document.addEventListener('keydown', (event) => {
            if (!isRupiahInput(event.target)) return;

            const allowedKeys = [
                'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                'ArrowLeft', 'ArrowRight', 'Home', 'End'
            ];
            if (allowedKeys.includes(event.key) || event.ctrlKey || event.metaKey) return;

            if (!/^[0-9]$/.test(event.key)) {
                event.preventDefault();
            }
        });

        document.addEventListener('input', (event) => {
            if (!isRupiahInput(event.target)) return;

            const input = event.target;
            const start = input.selectionStart ?? input.value.length;
            const digitsBeforeCursor = input.value.slice(0, start).replace(/\D/g, '').length;
            const formatted = formatRupiah(input.value);
            input.value = formatted;

            if (document.activeElement === input && input.setSelectionRange) {
                let newPosition = 0;
                let counted = 0;
                for (let i = 0; i < formatted.length && counted < digitsBeforeCursor; i++) {
                    newPosition = i + 1;
                    if (/\d/.test(formatted[i])) counted++;
                }
                input.setSelectionRange(newPosition, newPosition);
            }
        });

        const formatInitial = () => {
            document.querySelectorAll('input[data-rupiah-input], input[name="amount"][type="text"]').forEach((input) => {
                if (input.value) input.value = formatRupiah(input.value);
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', formatInitial);
        } else {
            formatInitial();
        }

        window.formatRupiah = formatRupiah;
        window.formatRibuan = formatRupiah;
    })();
    </script>

    <div class="max-w-5xl mx-auto px-4 sm:px-6"
         x-data="{
             type: '',
             search: '',
             items: [],
             addOpen: {{ $errors->any() && old('_form_mode') === 'create' ? 'true' : 'false' }},
             addType: '{{ old('type', 'expense') }}',
             addCategory: '{{ old('category', '') }}',
             editOpen: false,
             editItem: { id: null, title: '', type: 'expense', category: '', amount: '', transaction_date: '', notes: '' },
             expenseChips: ['Makan', 'Kopi', 'Transport', 'Belanja', 'Tagihan', 'Lainnya'],
             incomeChips: ['Gaji', 'Freelance', 'Uang Saku', 'Bonus', 'Lainnya'],
             init() {
                 const el = document.getElementById('tx-meta-data');
                 this.items = el ? JSON.parse(el.textContent) : [];
             },
             openAdd(txType) {
                 this.addType = txType;
                 this.addCategory = '';
                 this.addOpen = true;
                 this.$nextTick(() => {
                     if (this.$refs.addAmount) this.$refs.addAmount.focus();
                 });
             },
             openEdit(id) {
                 const found = this.items.find(i => i.id === id);
                 if (!found) return;
                 this.editItem = { ...found, amount: formatRibuan(found.amount) };
                 this.editOpen = true;
             },
             get visibleItems() {
                 const q = this.search.trim().toLowerCase();
                 return this.items.filter(i =>
                     (!this.type || i.type === this.type) &&
                     (!q || i.search.includes(q))
                 );
             },
             matches(id) {
                 return this.visibleItems.some(i => i.id === id);
             },
             hasVisibleInGroup(dateKey) {
                 return this.visibleItems.some(i => i.dateKey === dateKey);
             },
             isFirstInGroup(dateKey, id) {
                 const first = this.visibleItems.find(i => i.dateKey === dateKey);
                 return first ? first.id === id : false;
             }
         }"
         @keydown.escape.window="addOpen = false; editOpen = false">

        {{-- Responsive Bento Grid: 1 Kolom di Mobile, 2 Kolom (5:7) di Desktop --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-start">

            {{-- KOLOM KIRI (Sticky di Desktop): Quick Action di Atas + Kartu Sisa Saldo --}}
            <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-4">

                {{-- 2 Tombol Aksi Cepat (DI ATAS KARTU SALDO): (-) Pengeluaran & (+) Pemasukan --}}
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" @click="openAdd('expense')" class="qa-btn qa-btn-expense group">
                        <span class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-rose-500 text-white shadow-[0_0_20px_rgba(244,63,94,0.45)] group-hover:bg-rose-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[15px] font-semibold leading-tight truncate" style="color: var(--label-primary);">
                                Pengeluaran
                            </p>
                            <p class="text-[12px] mt-0.5 truncate text-rose-300/90">
                                Catat keluar
                            </p>
                        </div>
                    </button>

                    <button type="button" @click="openAdd('income')" class="qa-btn qa-btn-income group">
                        <span class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-emerald-500 text-white shadow-[0_0_20px_rgba(16,185,129,0.45)] group-hover:bg-emerald-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[15px] font-semibold leading-tight truncate" style="color: var(--label-primary);">
                                Pemasukan
                            </p>
                            <p class="text-[12px] mt-0.5 truncate text-emerald-300/90">
                                Catat masuk
                            </p>
                        </div>
                    </button>
                </div>

                {{-- Unified Balance Card (Pro Fintech Tonal Gradient) --}}
                <section aria-label="Ringkasan saldo" class="hig-balance-card relative overflow-hidden p-6">
                    <div class="pointer-events-none absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-sky-300/70 to-transparent"></div>
                    <div class="pointer-events-none absolute -top-24 -right-16 h-56 w-56 rounded-full bg-sky-500/10 blur-3xl"></div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[14px] font-medium" style="color: var(--label-secondary);">
                            Sisa saldo
                        </span>
                        <span class="px-3 py-1 rounded-full text-[12px] font-medium tabular-nums bg-white/10 border border-white/15 text-zinc-200">
                            {{ $transactions->count() }} transaksi
                        </span>
                    </div>

                    <p class="mt-2.5 text-[34px] sm:text-[36px] font-bold tracking-[-0.03em] leading-none tabular-nums"
                       style="color: {{ $balance >= 0 ? 'var(--label-primary)' : 'var(--sys-red)' }};">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </p>

                    {{-- Garis Rasio Arus Kas Tipis --}}
                    <div class="mt-5 h-1.5 w-full rounded-full overflow-hidden flex gap-1"
                         style="background: var(--bg-input);" aria-hidden="true">
                        @if ($totalFlow > 0)
                            @if ($totalIncome > 0)
                                <div class="h-full rounded-full transition-all duration-300"
                                     style="width: {{ $incomePct }}%; background: var(--sys-green-vibrant);"></div>
                            @endif
                            @if ($totalExpense > 0)
                                <div class="h-full rounded-full transition-all duration-300"
                                     style="width: {{ 100 - $incomePct }}%; background: var(--sys-red-vibrant);"></div>
                            @endif
                        @endif
                    </div>

                    <div class="hig-hairline my-5"></div>

                    {{-- Pemasukan vs Pengeluaran --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full" style="background: var(--sys-green-vibrant);"></span>
                                <span class="text-[13px] font-medium" style="color: var(--label-secondary);">Pemasukan</span>
                            </div>
                            <p class="mt-1.5 text-[17px] font-semibold tabular-nums" style="color: var(--sys-green);">
                                + Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="pl-4" style="border-left: 0.5px solid var(--hairline);">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full" style="background: var(--sys-red-vibrant);"></span>
                                <span class="text-[13px] font-medium" style="color: var(--label-secondary);">Pengeluaran</span>
                            </div>
                            <p class="mt-1.5 text-[17px] font-semibold tabular-nums" style="color: var(--sys-red);">
                                - Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- KOLOM KANAN: Filter, Live Search & Riwayat Transaksi --}}
            <section aria-label="Riwayat transaksi" class="lg:col-span-7 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="liquid-glass hig-segmented w-full sm:w-auto p-1.5 rounded-2xl flex items-center gap-1" role="tablist" aria-label="Filter jenis transaksi">
                        <button type="button" role="tab" @click="type = ''"
                                :aria-selected="type === ''"
                                :data-active="type === '' ? 'true' : 'false'"
                                :class="type === '' ? 'dompi-active-solid' : ''"
                                class="hig-segment-item">
                            Semua
                        </button>
                        <button type="button" role="tab" @click="type = 'income'"
                                :aria-selected="type === 'income'"
                                :data-active="type === 'income' ? 'true' : 'false'"
                                :class="type === 'income' ? 'dompi-active-solid' : ''"
                                class="hig-segment-item">
                            Pemasukan
                        </button>
                        <button type="button" role="tab" @click="type = 'expense'"
                                :aria-selected="type === 'expense'"
                                :data-active="type === 'expense' ? 'true' : 'false'"
                                :class="type === 'expense' ? 'dompi-active-solid' : ''"
                                class="hig-segment-item">
                            Pengeluaran
                        </button>
                    </div>

                    <div class="relative flex items-center w-full sm:w-52">
                        <svg class="w-4 h-4 absolute left-3.5 pointer-events-none" style="color: var(--label-tertiary);"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                        <input type="text" x-model="search"
                               placeholder="Cari transaksi..."
                               aria-label="Cari transaksi"
                               class="hig-input liquid-glass rounded-2xl pl-11 pr-9 py-3 text-sm text-white placeholder:text-zinc-400 focus:border-sky-400/60 focus:ring-2 focus:ring-sky-400/20 outline-none transition-all">
                        <button type="button" x-show="search.length > 0" x-cloak @click="search = ''"
                                aria-label="Hapus pencarian"
                                class="absolute right-2 w-7 h-7 rounded-full flex items-center justify-center hig-press"
                                style="color: var(--label-secondary);">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                @forelse ($groupedTransactions as $dateKey => $dayItems)
                    @php
                        $carbonDate = \Carbon\Carbon::parse($dateKey);
                        if ($carbonDate->isToday()) {
                            $dateHeading = 'Hari ini';
                        } elseif ($carbonDate->isYesterday()) {
                            $dateHeading = 'Kemarin';
                        } else {
                            $dateHeading = $carbonDate->day . ' ' . $bulanIndo[$carbonDate->month] . ' ' . $carbonDate->year;
                        }
                    @endphp

                    <div x-show="hasVisibleInGroup('{{ $dateKey }}')" class="space-y-2">
                        <h2 class="px-1 text-[13px] font-semibold" style="color: var(--label-secondary);">
                            {{ $dateHeading }}
                        </h2>

                        <div class="liquid-glass rounded-3xl divide-y divide-white/10 overflow-hidden">
                            @foreach ($dayItems as $item)
                                <button type="button"
                                        x-show="matches({{ $item->id }})"
                                        @click="openEdit({{ $item->id }})"
                                        :class="{ 'has-hairline': !isFirstInGroup('{{ $dateKey }}', {{ $item->id }}) }"
                                        class="hig-list-row w-full px-4 sm:px-5 py-3.5 flex items-center justify-between gap-3 text-left hig-press">

                                    {{-- Ikon Panah Bawah Hijau (Pemasukan) / Panah Atas Merah (Pengeluaran) --}}
                                    <div class="flex items-center gap-3.5 min-w-0 flex-1">
                                        <span class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 text-white {{ $item->type === 'income' ? 'bg-emerald-500 shadow-[0_4px_14px_rgba(16,185,129,0.35)]' : 'bg-rose-500 shadow-[0_4px_14px_rgba(244,63,94,0.35)]' }}">
                                            @if ($item->type === 'income')
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l6-6m-6 6l-6-6"/>
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5v-15m0 0l6 6m-6-6l-6 6"/>
                                                </svg>
                                            @endif
                                        </span>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-1.5">
                                                <p class="text-[15px] sm:text-[16px] font-semibold truncate" style="color: var(--label-primary);">
                                                    {{ $item->title }}
                                                </p>
                                                @if ($item->source === 'whatsapp')
                                                    <span
                                                        title="Dicatat via WhatsApp (Dompi AI)"
                                                        class="inline-flex items-center justify-center text-emerald-500 shrink-0"
                                                    >
                                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-label="WhatsApp">
                                                            <path d="M12.031 2C6.506 2 2.01 6.495 2.01 12.02c0 1.766.462 3.489 1.339 5.008L2 22l5.106-1.339a9.97 9.97 0 0 0 4.925 1.298h.004c5.524 0 10.02-4.496 10.02-10.02C22.055 6.495 17.556 2 12.031 2zm5.822 14.236c-.245.69-1.43 1.32-1.978 1.402-.507.076-1.164.108-1.88-.119-.435-.138-.994-.322-1.711-.631-3.012-1.3-4.978-4.337-5.128-4.537-.15-.2-1.224-1.629-1.224-3.108 0-1.479.774-2.206 1.049-2.506.275-.3.6-.375.8-.375.2 0 .4.002.575.011.184.009.431-.07.674.514.25.6.85 2.075.925 2.225.075.15.125.325.025.525-.1.2-.15.325-.3.5-.15.175-.315.39-.45.525-.15.15-.306.312-.131.612.175.3.778 1.284 1.67 2.08 1.148 1.024 2.116 1.341 2.416 1.491.3.15.475.125.65-.075.175-.2.75-.875.95-1.175.2-.3.4-.25.675-.15.275.1 1.75.825 2.05.975.3.15.5.225.575.35.075.125.075.725-.17 1.415z"/>
                                                        </svg>
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-[13px] truncate mt-0.5" style="color: var(--label-secondary);">
                                                {{ $item->category }}@if ($item->notes) · {{ $item->notes }}@endif
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Nominal + Chevron --}}
                                    <div class="flex items-center gap-2 shrink-0">
                                        <p class="text-sm font-bold tabular-nums text-right {{ $item->type === 'income' ? 'text-emerald-400' : 'text-rose-400' }}">
                                            {{ $item->type === 'income' ? '+' : '-' }} Rp {{ number_format($item->amount, 0, ',', '.') }}
                                        </p>
                                        <svg class="w-4 h-4 shrink-0" style="color: var(--label-tertiary);"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                        </svg>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="hig-card px-6 py-14 text-center space-y-3">
                        <p class="text-[17px] font-semibold" style="color: var(--label-primary);">
                            Belum ada transaksi
                        </p>
                        <p class="text-[14px] max-w-sm mx-auto" style="color: var(--label-secondary);">
                            Ketuk tombol Pengeluaran atau Pemasukan untuk mulai mencatat arus kasmu.
                        </p>
                    </div>
                @endforelse

                {{-- Empty State Hasil Filter/Search --}}
                @if ($transactions->isNotEmpty())
                    <div x-show="visibleItems.length === 0" x-cloak class="hig-card px-6 py-12 text-center space-y-2.5">
                        <p class="text-[16px] font-semibold" style="color: var(--label-primary);">
                            Transaksi tidak ditemukan
                        </p>
                        <p class="text-[14px]" style="color: var(--label-secondary);">
                            Coba ubah filter jenis atau kata kunci pencarianmu.
                        </p>
                        <div class="pt-1">
                            <button type="button" @click="type = ''; search = ''" class="hig-btn-secondary hig-press">
                                Tampilkan semua
                            </button>
                        </div>
                    </div>
                @endif
            </section>
        </div>

        {{-- =====================================================================
             APPLE SHEET 1: QUICK-ADD TRANSAKSI (TAMBAH CEPAT)
             ===================================================================== --}}
        <div x-show="addOpen" x-cloak
             role="dialog" aria-modal="true" aria-label="Tambah transaksi baru"
             class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/75 backdrop-blur-sm">
            <div @click="addOpen = false"
                 x-show="addOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0" style="background: var(--sheet-backdrop);"></div>

            <div x-show="addOpen"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-4 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-4 sm:scale-95"
                 class="dompi-modal bg-[#121721]/95 backdrop-blur-2xl border border-white/15 shadow-[0_24px_60px_rgba(0,0,0,0.85)] relative w-full sm:max-w-lg rounded-b-none sm:rounded-[24px] p-5 sm:p-6 max-h-[90dvh] overflow-y-auto z-10">

                <div class="sm:hidden w-9 h-1 rounded-full mx-auto mb-4" style="background: var(--label-tertiary); opacity: 0.45;"></div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-[19px] font-bold" style="color: var(--label-primary);">
                        <span x-text="addType === 'income' ? 'Catat pemasukan' : 'Catat pengeluaran'"></span>
                    </h2>
                    <button type="button" @click="addOpen = false" aria-label="Tutup"
                            class="w-10 h-10 rounded-full flex items-center justify-center hig-press"
                            style="background: var(--bg-input); color: var(--label-secondary);">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_form_mode" value="create">
                    <input type="hidden" name="type" :value="addType">

                    <div class="hig-segmented w-full">
                        <button type="button" @click="addType = 'expense'" class="hig-segment-item"
                                :class="addType === 'expense' ? 'dompi-active-solid' : ''"
                                :data-active="addType === 'expense' ? 'true' : 'false'">
                            Pengeluaran
                        </button>
                        <button type="button" @click="addType = 'income'" class="hig-segment-item"
                                :class="addType === 'income' ? 'dompi-active-solid' : ''"
                                :data-active="addType === 'income' ? 'true' : 'false'">
                            Pemasukan
                        </button>
                    </div>

                    <div>
                        <label for="qa-amount" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                            Nominal (Rp)
                        </label>
                        <input id="qa-amount" x-ref="addAmount" type="text" name="amount" inputmode="numeric"
                               pattern="[0-9.]*" autocomplete="off" data-rupiah-input value="{{ old('amount') }}"
                               required placeholder="0"
                               class="dompi-input hig-input tabular-nums text-[24px] font-bold min-h-[56px]">
                        @error('amount') <p class="text-[13px] mt-1" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="qa-title" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                            Judul transaksi
                        </label>
                        <input id="qa-title" type="text" name="title" value="{{ old('title') }}" required
                               placeholder="Contoh: Makan siang atau Gaji bulanan"
                               class="dompi-input hig-input">
                        @error('title') <p class="text-[13px] mt-1" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="qa-category" class="block text-[13px] font-medium mb-2" style="color: var(--label-secondary);">
                            Kategori
                        </label>
                        <div class="flex flex-wrap gap-2 mb-2.5">
                            <template x-for="chip in (addType === 'income' ? incomeChips : expenseChips)" :key="chip">
                                <button type="button" @click="addCategory = chip"
                                        :data-active="addCategory === chip ? 'true' : 'false'"
                                        :class="addCategory === chip ? 'dompi-active-solid' : ''"
                                        class="hig-chip hig-press" x-text="chip"></button>
                            </template>
                        </div>
                        <input id="qa-category" type="text" name="category" x-model="addCategory" required
                               placeholder="Atau ketik kategori sendiri..."
                               class="dompi-input hig-input">
                        @error('category') <p class="text-[13px] mt-1" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="qa-date" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                                Tanggal
                            </label>
                            <input id="qa-date" type="date" name="transaction_date"
                                   value="{{ old('transaction_date', date('Y-m-d')) }}" required
                                   class="dompi-input hig-input">
                        </div>

                        <div>
                            <label for="qa-notes" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                                Catatan (opsional)
                            </label>
                            <input id="qa-notes" type="text" name="notes" value="{{ old('notes') }}"
                                   placeholder="Keterangan singkat..."
                                   class="dompi-input hig-input">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="hig-btn-primary hig-press w-full min-h-[48px]">
                            Simpan transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- =====================================================================
             APPLE SHEET 2: EDIT & HAPUS TRANSAKSI (KLIK BARIS)
             ===================================================================== --}}
        <div x-show="editOpen" x-cloak
             role="dialog" aria-modal="true" aria-label="Detail dan edit transaksi"
             class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/75 backdrop-blur-sm">
            <div @click="editOpen = false"
                 x-show="editOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0" style="background: var(--sheet-backdrop);"></div>

            <div x-show="editOpen"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-4 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-4 sm:scale-95"
                 class="dompi-modal bg-[#121721]/95 backdrop-blur-2xl border border-white/15 shadow-[0_24px_60px_rgba(0,0,0,0.85)] relative w-full sm:max-w-lg rounded-b-none sm:rounded-[24px] p-5 sm:p-6 max-h-[90dvh] overflow-y-auto z-10">

                <div class="sm:hidden w-9 h-1 rounded-full mx-auto mb-4" style="background: var(--label-tertiary); opacity: 0.45;"></div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-[19px] font-bold" style="color: var(--label-primary);">
                        Detail transaksi
                    </h2>
                    <button type="button" @click="editOpen = false" aria-label="Tutup"
                            class="w-10 h-10 rounded-full flex items-center justify-center hig-press"
                            style="background: var(--bg-input); color: var(--label-secondary);">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" :action="'{{ url('/transactions') }}/' + editItem.id" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="type" :value="editItem.type">

                    <div class="hig-segmented w-full">
                        <button type="button" @click="editItem.type = 'expense'" class="hig-segment-item"
                                :class="editItem.type === 'expense' ? 'dompi-active-solid' : ''"
                                :data-active="editItem.type === 'expense' ? 'true' : 'false'">
                            Pengeluaran
                        </button>
                        <button type="button" @click="editItem.type = 'income'" class="hig-segment-item"
                                :class="editItem.type === 'income' ? 'dompi-active-solid' : ''"
                                :data-active="editItem.type === 'income' ? 'true' : 'false'">
                            Pemasukan
                        </button>
                    </div>

                    <div>
                        <label for="ed-amount" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                            Nominal (Rp)
                        </label>
                        <input id="ed-amount" type="text" name="amount" inputmode="numeric"
                               pattern="[0-9.]*" autocomplete="off" data-rupiah-input
                               :value="editItem.amount"
                               @input="editItem.amount = formatRibuan($event.target.value)"
                               required
                               class="dompi-input hig-input tabular-nums text-[22px] font-bold min-h-[52px]">
                    </div>

                    <div>
                        <label for="ed-title" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                            Judul transaksi
                        </label>
                        <input id="ed-title" type="text" name="title" x-model="editItem.title" required class="dompi-input hig-input">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="ed-category" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                                Kategori
                            </label>
                            <input id="ed-category" type="text" name="category" x-model="editItem.category" required class="dompi-input hig-input">
                        </div>

                        <div>
                            <label for="ed-date" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                                Tanggal
                            </label>
                            <input id="ed-date" type="date" name="transaction_date" x-model="editItem.transaction_date" required class="dompi-input hig-input">
                        </div>
                    </div>

                    <div>
                        <label for="ed-notes" class="block text-[13px] font-medium mb-1.5" style="color: var(--label-secondary);">
                            Catatan (opsional)
                        </label>
                        <input id="ed-notes" type="text" name="notes" x-model="editItem.notes"
                               placeholder="Keterangan singkat..." class="dompi-input hig-input">
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="hig-btn-primary hig-press w-full min-h-[48px]">
                            Simpan perubahan
                        </button>
                    </div>
                </form>

                <div class="hig-hairline my-4"></div>

                <form method="POST" :action="'{{ url('/transactions') }}/' + editItem.id"
                      onsubmit="return confirm('Hapus transaksi ini secara permanen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="hig-btn-destructive hig-press w-full">
                        Hapus transaksi
                    </button>
                </form>
            </div>
        </div>

    </div>

    {{-- FLOATING MASCOT "DOMPI" (MEMANGGIL FILE SVG TUNGGAL) --}}
    <div class="dompi-anchor"
         x-data="{
             open: sessionStorage.getItem('dompi_bubble_closed') !== '1',
             toggle() {
                 this.open = !this.open;
                 sessionStorage.setItem('dompi_bubble_closed', this.open ? '0' : '1');
             },
             close() {
                 this.open = false;
                 sessionStorage.setItem('dompi_bubble_closed', '1');
             }
         }">

        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-90 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-90 translate-y-2"
             role="dialog" aria-label="Pesan dari Dompi"
             class="dompi-bubble liquid-glass max-w-[280px] rounded-2xl px-4 py-2.5 text-xs">

            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-semibold text-white">
                    Dompi:
                </span>
                <button type="button" @click="close()" aria-label="Tutup pesan Dompi"
                        class="-mt-1.5 -mr-1.5 w-8 h-8 rounded-full flex items-center justify-center hig-press hover:bg-black/5 dark:hover:bg-white/10"
                        style="color: var(--label-secondary);">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <p class="text-xs leading-relaxed max-w-[280px] text-zinc-200">
                Hai! <strong class="text-white font-semibold">Dompi AI</strong> sudah aktif nih—catat pengeluaran cukup lewat <strong class="text-white font-semibold">Chat WhatsApp</strong>, langsung masuk ke dashboard ini!
            </p>

            <div class="mt-2">
                <a href="{{ route('upcoming.whatsapp') }}"
                   class="font-semibold transition-colors" style="color: #3898FF;">
                    Buka Dompi AI &rsaquo;
                </a>
            </div>
        </div>

        <button type="button" @click="toggle()"
                :aria-expanded="open"
                aria-label="Buka atau tutup pesan dari Dompi"
                class="dompi-trigger">
            <span class="dompi-character">
                <img src="{{ asset('images/dompi.svg') }}" alt="Dompi" class="w-[58px] h-[58px] object-contain select-none">
            </span>
            <span class="dompi-ground-shadow" aria-hidden="true"></span>
        </button>
    </div>
    @if (session('success') || session('status') || session('error'))
        @php
            $isError = session()->has('error');
            $toastMessage = session('error') ?? session('success') ?? session('status');
        @endphp

        <div id="dompetku-toast" role="status" aria-live="polite"
             class="fixed top-5 left-1/2 -translate-x-1/2 sm:left-auto sm:right-5 sm:translate-x-0 z-50 flex items-center gap-3 w-[calc(100%-2rem)] sm:w-auto max-w-sm px-4 py-3.5 rounded-2xl backdrop-blur-xl shadow-2xl border transition-all duration-300 ease-out opacity-0 -translate-y-3
             {{ $isError
                 ? 'bg-slate-900/90 border-rose-500/40 text-rose-100'
                 : 'bg-slate-900/90 border-emerald-500/35 text-slate-100' }}">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $isError ? 'bg-rose-500/20 text-rose-400' : 'bg-emerald-500/20 text-emerald-400' }}">
                @if ($isError)
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                @else
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                @endif
            </span>

            <p class="text-sm font-medium leading-snug flex-1">{{ $toastMessage }}</p>

            <button type="button" id="dompetku-toast-close" aria-label="Tutup notifikasi"
                    class="shrink-0 rounded-lg p-1 text-slate-400 hover:bg-white/10 hover:text-white transition-colors cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <script>
        (() => {
            const toast = document.getElementById('dompetku-toast');
            if (!toast) return;

            const dismiss = () => {
                toast.classList.add('opacity-0', '-translate-y-3');
                toast.classList.remove('opacity-100', 'translate-y-0');
                setTimeout(() => toast.remove(), 300);
            };

            requestAnimationFrame(() => {
                toast.classList.remove('opacity-0', '-translate-y-3');
                toast.classList.add('opacity-100', 'translate-y-0');
            });

            let timer = setTimeout(dismiss, 3500);
            toast.addEventListener('mouseenter', () => clearTimeout(timer));
            toast.addEventListener('mouseleave', () => {
                timer = setTimeout(dismiss, 1800);
            });

            document.getElementById('dompetku-toast-close')?.addEventListener('click', () => {
                clearTimeout(timer);
                dismiss();
            });
        })();
        </script>
    @endif
</x-app-layout>
