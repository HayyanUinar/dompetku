<x-guest-layout>
    <h2 class="text-[20px] font-semibold mb-5" style="color: var(--label-primary);">
        Masuk ke akun
    </h2>

    <p class="text-[14px] -mt-3 mb-5" style="color: var(--label-secondary);">
        Masuk atau buat akun dulu ya, baru kita mulai catat keuanganmu bersama Dompi.
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com" class="hig-input">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                Kata sandi
            </label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="Masukkan kata sandi" class="hig-input pr-11">
                <button type="button" data-toggle-password="password"
                        aria-label="Tampilkan atau sembunyikan password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-200 transition-colors cursor-pointer">
                    <svg class="icon-eye h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg class="icon-eye-off h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.829M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-1.563 3.029m-5.858.908a3 3 0 01-4.243-4.243M6.228 6.228A10.45 10.45 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.61 0 3.133-.38 4.472-1.055" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 min-h-[44px] cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <span class="text-[14px]" style="color: var(--label-secondary);">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[14px] font-medium" style="color: var(--sys-blue);">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <button type="submit" class="hig-btn-primary hig-press w-full">
            Masuk
        </button>
    </form>

    <div class="hig-hairline my-5"></div>

    <p class="text-center text-[14px]" style="color: var(--label-secondary);">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold" style="color: var(--sys-blue);">
            Daftar sekarang
        </a>
    </p>
</x-guest-layout>

<script>
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.togglePassword);
        if (!input) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        button.querySelector('.icon-eye').classList.toggle('hidden', isHidden);
        button.querySelector('.icon-eye-off').classList.toggle('hidden', !isHidden);
    });
});
</script>