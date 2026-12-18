<x-guest-layout>
    <h2 class="text-[20px] font-semibold mb-5" style="color: var(--label-primary);">
        Buat akun baru
    </h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                Nama lengkap
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Nama kamu" class="hig-input">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <label for="email" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="nama@email.com" class="hig-input">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                Kata sandi
            </label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter" class="hig-input">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-[14px] font-medium mb-1.5" style="color: var(--label-secondary);">
                Konfirmasi kata sandi
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ulangi kata sandi" class="hig-input">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <button type="submit" class="hig-btn-primary hig-press w-full">
                Daftar
            </button>
        </div>
    </form>

    <div class="hig-hairline my-5"></div>

    <p class="text-center text-[14px]" style="color: var(--label-secondary);">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold" style="color: var(--sys-blue);">
            Masuk
        </a>
    </p>
</x-guest-layout>