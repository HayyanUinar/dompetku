<section class="space-y-6">
    <header>
        <h2 class="text-lg font-semibold" style="color: var(--label-primary);">
            Hapus Akun
        </h2>
        <p class="mt-1 text-sm" style="color: var(--label-secondary);">
            Penghapusan akun bersifat permanen dan semua riwayat transaksi akan dihapus. Pastikan data penting sudah disimpan sebelum melanjutkan.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        <span class="bg-rose-500 hover:bg-rose-400 text-white rounded-2xl px-5 py-2.5 font-semibold inline-flex">Hapus Akun</span>
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 dompi-modal">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold" style="color: var(--label-primary);">
                Yakin ingin menghapus akun?
            </h2>
            <p class="mt-1 text-sm" style="color: var(--label-secondary);">
                Semua data akun dan transaksi akan dihapus permanen. Masukkan kata sandi untuk konfirmasi.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="dompi-input mt-1 block w-full rounded-2xl px-4 py-3"
                    placeholder="Kata Sandi"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="hig-btn-secondary rounded-2xl px-5 py-2.5 font-semibold">
                    Batal
                </button>
                <button type="submit" class="ms-3 bg-rose-500 hover:bg-rose-400 text-white rounded-2xl px-5 py-2.5 font-semibold">
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
