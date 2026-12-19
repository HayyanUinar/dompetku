<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 pt-6 pb-20 space-y-5">
        <div class="space-y-2">
            <div class="flex items-center justify-between gap-3">
                <div class="space-y-0.5">
                    <h1 class="text-2xl font-bold tracking-tight" style="color: var(--label-primary);">Rekap Keuangan</h1>
                    <p class="text-xs" style="color: var(--label-secondary);">Pantau arus kas mingguan dan bulananmu</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-medium bg-white/10 border border-white/15 tabular-nums" style="color: var(--label-primary);">
                    {{ $totalCount }} transaksi
                </span>
            </div>
        </div>

        <div class="liquid-glass p-1.5 rounded-2xl flex items-center gap-1">
            <a
                href="{{ route('recap.index', ['period' => 'weekly', 'offset' => 0]) }}"
                class="flex-1 text-center py-2 px-3 rounded-xl text-sm transition-all {{ $period === 'weekly' ? 'dompi-active-solid' : 'text-zinc-400 hover:text-white' }}"
            >
                Mingguan
            </a>
            <a
                href="{{ route('recap.index', ['period' => 'monthly', 'offset' => 0]) }}"
                class="flex-1 text-center py-2 px-3 rounded-xl text-sm transition-all {{ $period === 'monthly' ? 'dompi-active-solid' : 'text-zinc-400 hover:text-white' }}"
            >
                Bulanan
            </a>
        </div>

        <div class="liquid-glass rounded-2xl px-4 py-3 flex items-center justify-between">
            <a
                href="{{ route('recap.index', ['period' => $period, 'offset' => $offset - 1]) }}"
                class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition-colors"
                style="color: var(--label-primary);"
                title="Periode sebelumnya"
                aria-label="Periode sebelumnya"
            >
                &lsaquo;
            </a>
            <div class="text-center">
                <div class="text-sm font-semibold" style="color: var(--label-primary);">{{ $periodLabel }}</div>
                <div class="text-[11px]" style="color: var(--label-tertiary);">
                    {{ $offset === 0 ? ($period === 'weekly' ? 'Minggu ini' : 'Bulan ini') : abs($offset).' '.($period === 'weekly' ? 'minggu lalu' : 'bulan lalu') }}
                </div>
            </div>
            @if ($offset < 0)
                <a
                    href="{{ route('recap.index', ['period' => $period, 'offset' => $offset + 1]) }}"
                    class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition-colors"
                    style="color: var(--label-primary);"
                    title="Periode berikutnya"
                    aria-label="Periode berikutnya"
                >
                    &rsaquo;
                </a>
            @else
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5 opacity-40 cursor-not-allowed" style="color: var(--label-tertiary);">
                    &rsaquo;
                </span>
            @endif
        </div>

        <div class="liquid-glass-hero rounded-3xl p-6 space-y-5">
            <div class="space-y-1">
                <div class="text-xs font-medium" style="color: var(--label-tertiary);">Selisih Arus Kas (Net)</div>
                <div class="text-3xl font-bold tracking-tight tabular-nums {{ $netBalance >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                    {{ $netBalance >= 0 ? '+' : '-' }} Rp {{ number_format(abs($netBalance), 0, ',', '.') }}
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-white/10">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 text-xs" style="color: var(--label-secondary);">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        Pemasukan
                    </div>
                    <div class="text-base font-bold text-emerald-400 tabular-nums">
                        + Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </div>
                </div>
                <div class="border-l border-white/10 pl-4 space-y-1">
                    <div class="flex items-center gap-2 text-xs" style="color: var(--label-secondary);">
                        <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                        Pengeluaran
                    </div>
                    <div class="text-base font-bold text-rose-400 tabular-nums">
                        - Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="liquid-glass rounded-3xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold" style="color: var(--label-primary);">
                    Grafik {{ $period === 'weekly' ? 'Harian' : 'Per Minggu' }}
                </h2>
                <div class="flex items-center gap-3 text-[11px]" style="color: var(--label-tertiary);">
                    <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Masuk</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-rose-500"></span>Keluar</span>
                </div>
            </div>

            <div class="grid gap-2 items-end h-36 pt-4" style="grid-template-columns: repeat({{ count($chartItems) }}, minmax(0, 1fr));">
                @foreach ($chartItems as $item)
                    @php
                        $incomeHeight = $item['income'] > 0 ? max(8, round(($item['income'] / $maxChartValue) * 100)) : 2;
                        $expenseHeight = $item['expense'] > 0 ? max(8, round(($item['expense'] / $maxChartValue) * 100)) : 2;
                    @endphp
                    <div class="flex flex-col items-center gap-2 h-full justify-end">
                        <div class="flex items-end justify-center gap-1 w-full h-full">
                            <div class="w-2.5 rounded-t-full bg-emerald-500 transition-all" style="height: {{ $incomeHeight }}%" title="Pemasukan: Rp {{ number_format($item['income'], 0, ',', '.') }}"></div>
                            <div class="w-2.5 rounded-t-full bg-rose-500 transition-all" style="height: {{ $expenseHeight }}%" title="Pengeluaran: Rp {{ number_format($item['expense'], 0, ',', '.') }}"></div>
                        </div>
                        <span class="text-[11px]" style="color: var(--label-tertiary);">{{ $item['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="liquid-glass rounded-3xl p-6 space-y-4">
            <h2 class="text-sm font-semibold" style="color: var(--label-primary);">Pengeluaran per Kategori</h2>
            @forelse ($expenseByCategory as $row)
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium" style="color: var(--label-primary);">
                            {{ $row['category'] }}
                            <span class="font-normal" style="color: var(--label-tertiary);">({{ $row['count'] }}x)</span>
                        </span>
                        <span class="font-semibold text-rose-400 tabular-nums">
                            Rp {{ number_format($row['total'], 0, ',', '.') }} · {{ $row['percent'] }}%
                        </span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-white/10 overflow-hidden">
                        <div class="h-full rounded-full bg-rose-500" style="width: {{ $row['percent'] }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs" style="color: var(--label-tertiary);">Belum ada pengeluaran pada periode ini.</p>
            @endforelse
        </div>

        <div class="liquid-glass rounded-3xl p-6 space-y-4">
            <h2 class="text-sm font-semibold" style="color: var(--label-primary);">Pemasukan per Kategori</h2>
            @forelse ($incomeByCategory as $row)
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium" style="color: var(--label-primary);">
                            {{ $row['category'] }}
                            <span class="font-normal" style="color: var(--label-tertiary);">({{ $row['count'] }}x)</span>
                        </span>
                        <span class="font-semibold text-emerald-400 tabular-nums">
                            Rp {{ number_format($row['total'], 0, ',', '.') }} · {{ $row['percent'] }}%
                        </span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-white/10 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-500" style="width: {{ $row['percent'] }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs" style="color: var(--label-tertiary);">Belum ada pemasukan pada periode ini.</p>
            @endforelse
        </div>

        <x-floating-back-button />
    </div>
</x-app-layout>
