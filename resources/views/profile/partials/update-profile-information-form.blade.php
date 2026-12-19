<section>
    <header>
        <h2 class="text-lg font-semibold" style="color: var(--label-primary);">
            Informasi Akun
        </h2>
        <p class="mt-1 text-sm" style="color: var(--label-secondary);">
            Perbarui nama, alamat email, dan nomor WhatsApp Dompi AI.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm font-medium mb-1.5" style="color: var(--label-secondary);">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" class="dompi-input w-full rounded-2xl px-4 py-3 text-sm">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium mb-1.5" style="color: var(--label-secondary);">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="dompi-input w-full rounded-2xl px-4 py-3 text-sm">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2" style="color: var(--label-secondary);">
                        Alamat email kamu belum terverifikasi.

                        <button form="send-verification" class="underline text-sm" style="color: var(--sys-blue);">
                            Kirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>

            @endif
        </div>

        <div>
            <label for="whatsapp_number" class="block text-sm font-medium mb-1.5" style="color: var(--label-secondary);">
                Nomor WhatsApp (Dompi AI)
            </label>
            <input
                id="whatsapp_number"
                name="whatsapp_number"
                type="text"
                inputmode="numeric"
                placeholder="628xxxxxxxxxx"
                value="{{ old('whatsapp_number', $user->whatsapp_number) }}"
                class="dompi-input w-full rounded-2xl px-4 py-3 text-sm"
            >
            <p class="mt-1 text-xs" style="color: var(--label-tertiary);">
                Gunakan format 628xxx (atau 08xxx, akan otomatis dikonversi ke 628xxx).
            </p>
            @if (filled($user->whatsapp_number))
                <div class="mt-2 flex items-center gap-2 text-xs">
                    <span class="inline-flex items-center rounded-full px-2.5 py-1 font-medium bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                        Terhubung
                    </span>
                    <a href="{{ route('upcoming.whatsapp') }}" class="font-medium" style="color: var(--sys-blue);">
                        Buka halaman Dompi AI ›
                    </a>
                </div>
            @endif
            <x-input-error class="mt-2" :messages="$errors->get('whatsapp_number')" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-sky-500 hover:bg-sky-400 text-white font-semibold px-5 py-2.5 rounded-2xl transition-colors">
                Simpan
            </button>

            @if (session('status') === 'profile-updated')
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
</section>
