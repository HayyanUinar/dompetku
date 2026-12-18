<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('transactions.index') }}" aria-label="Kembali ke ringkasan"
               class="w-11 h-11 rounded-full flex items-center justify-center hig-press"
               style="background: var(--bg-card); color: var(--label-primary); box-shadow: var(--card-shadow);">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </a>
            <div>
                <h1 class="text-[26px] sm:text-[28px] font-bold tracking-[-0.02em] leading-tight"
                    style="color: var(--label-primary);">
                    Transaksi baru
                </h1>
                <p class="text-[14px]" style="color: var(--label-secondary);">
                    Tambahkan catatan pemasukan atau pengeluaran.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6" x-data="{ type: '{{ old('type', 'expense') }}' }">
        <div class="dompi-modal bg-[#121721]/95 backdrop-blur-2xl border border-white/15 shadow-[0_24px_60px_rgba(0,0,0,0.85)] hig-card p-6 sm:p-7">
            <form method="POST" action="{{ route('transactions.store') }}" class="space-y-5">
                @csrf

                {{-- Jenis Transaksi via Apple Segmented Control --}}
                <div>
                    <label class="block text-[14px] font-medium mb-2" style="color: var(--label-secondary);">
                        Jenis transaksi
                    </label>
                    <input type="hidden" name="type" :value="type">
                    <div class="hig-segmented w-full">
                        <button type="button" @click="type = 'expense'" class="hig-segment-item"
                                :data-active="type === 'expense' ? 'true' : 'false'">
                            Pengeluaran
                        </button>
                        <button type="button" @click="type = 'income'" class="hig-segment-item"
                                :data-active="type === 'income' ? 'true' : 'false'">
                            Pemasukan
                        </button>
                    </div>
                    @error('type') <p class="text-[13px] mt-1.5" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="title" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                        Judul transaksi
                    </label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Kopi susu atau Gaji bulanan"
                           class="dompi-input hig-input">
                    @error('title') <p class="text-[13px] mt-1.5" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="amount" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                            Nominal (Rp)
                        </label>
                        <input id="amount" type="text" name="amount" inputmode="numeric"
                               pattern="[0-9.]*" autocomplete="off" data-rupiah-input
                               value="{{ old('amount') }}" required placeholder="0"
                               class="dompi-input hig-input tabular-nums">
                        @error('amount') <p class="text-[13px] mt-1.5" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="transaction_date" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                            Tanggal
                        </label>
                        <input id="transaction_date" type="date" name="transaction_date"
                               value="{{ old('transaction_date', date('Y-m-d')) }}" required
                               class="dompi-input hig-input">
                        @error('transaction_date') <p class="text-[13px] mt-1.5" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="category" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                        Kategori
                    </label>
                    <input id="category" type="text" name="category" list="category-list" value="{{ old('category') }}" required
                           placeholder="Pilih atau ketik kategori"
                           class="dompi-input hig-input">
                    <datalist id="category-list">
                        <option value="Makanan & Minuman">
                        <option value="Transportasi">
                        <option value="Tagihan & Listrik">
                        <option value="Belanja">
                        <option value="Gaji / Freelance">
                        <option value="Uang Saku">
                        <option value="Lainnya">
                    </datalist>
                    @error('category') <p class="text-[13px] mt-1.5" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="notes" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                        Catatan (opsional)
                    </label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Keterangan tambahan..."
                              class="dompi-input hig-input py-3">{{ old('notes') }}</textarea>
                    @error('notes') <p class="text-[13px] mt-1.5" style="color: var(--sys-red);">{{ $message }}</p> @enderror
                </div>

                <div class="hig-hairline"></div>

                <div class="flex items-center justify-end gap-3 pt-1">
                    <a href="{{ route('transactions.index') }}" class="hig-btn-secondary hig-press">
                        Batal
                    </a>
                    <button type="submit" class="hig-btn-primary hig-press">
                        Simpan transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>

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
            const allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'Home', 'End'];
            if (allowedKeys.includes(event.key) || event.ctrlKey || event.metaKey) return;
            if (!/^[0-9]$/.test(event.key)) event.preventDefault();
        });

        document.addEventListener('input', (event) => {
            if (!isRupiahInput(event.target)) return;
            event.target.value = formatRupiah(event.target.value);
        });

        document.querySelectorAll('input[data-rupiah-input], input[name="amount"][type="text"]').forEach((input) => {
            if (input.value) input.value = formatRupiah(input.value);
        });

        window.formatRupiah = formatRupiah;
    })();
    </script>
</x-app-layout>