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
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Masukkan kata sandi" class="hig-input">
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