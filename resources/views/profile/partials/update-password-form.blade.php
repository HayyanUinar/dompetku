<section>
    <header>
        <h2 class="text-lg font-semibold" style="color: var(--label-primary);">
            Keamanan & Kata Sandi
        </h2>
        <p class="mt-1 text-sm" style="color: var(--label-secondary);">
            Gunakan kata sandi yang panjang dan unik untuk menjaga akunmu.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-medium mb-1.5" style="color: var(--label-secondary);">Kata Sandi Saat Ini</label>
            <div class="relative">
                <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" class="dompi-input w-full rounded-2xl px-4 py-3 pr-12 text-sm">
                <button type="button" data-toggle-password aria-controls="update_password_current_password" class="absolute inset-y-0 right-0 px-4 flex items-center" style="color: var(--label-secondary);">
                    <svg class="icon-eye w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg class="icon-eye-off w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c1.763 0 3.424-.467 4.873-1.296M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.774 3.162 10.066 7.5a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m4.244 4.244l3.65 3.65m-7.894-7.894a3 3 0 104.244 4.244"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-medium mb-1.5" style="color: var(--label-secondary);">Kata Sandi Baru</label>
            <div class="relative">
                <input id="update_password_password" name="password" type="password" autocomplete="new-password" class="dompi-input w-full rounded-2xl px-4 py-3 pr-12 text-sm">
                <button type="button" data-toggle-password aria-controls="update_password_password" class="absolute inset-y-0 right-0 px-4 flex items-center" style="color: var(--label-secondary);">
                    <svg class="icon-eye w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg class="icon-eye-off w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c1.763 0 3.424-.467 4.873-1.296M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.774 3.162 10.066 7.5a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m4.244 4.244l3.65 3.65m-7.894-7.894a3 3 0 104.244 4.244"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-medium mb-1.5" style="color: var(--label-secondary);">Konfirmasi Kata Sandi Baru</label>
            <div class="relative">
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="dompi-input w-full rounded-2xl px-4 py-3 pr-12 text-sm">
                <button type="button" data-toggle-password aria-controls="update_password_password_confirmation" class="absolute inset-y-0 right-0 px-4 flex items-center" style="color: var(--label-secondary);">
                    <svg class="icon-eye w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg class="icon-eye-off w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c1.763 0 3.424-.467 4.873-1.296M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.774 3.162 10.066 7.5a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m4.244 4.244l3.65 3.65m-7.894-7.894a3 3 0 104.244 4.244"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-sky-500 hover:bg-sky-400 text-white font-semibold px-5 py-2.5 rounded-2xl transition-colors">
                Simpan
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.getAttribute('aria-controls'));
                if (!input) return;
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                button.querySelector('.icon-eye')?.classList.toggle('hidden', isHidden);
                button.querySelector('.icon-eye-off')?.classList.toggle('hidden', !isHidden);
            });
        });
    </script>
</section>
