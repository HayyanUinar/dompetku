<x-app-layout>
    <x-slot name="header">
        <div></div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 pt-6 pb-16 space-y-6">
        <div class="space-y-2">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-medium" style="color: var(--sys-blue);">
                <span aria-hidden="true">←</span>
                Kembali ke Ringkasan
            </a>
            <h1 class="text-[32px] sm:text-[34px] font-bold tracking-[-0.022em]" style="color: var(--label-primary);">
                Pengaturan Profil
            </h1>
            <p class="text-sm" style="color: var(--label-secondary);">
                Kelola informasi akun, nomor WhatsApp Dompi AI, dan keamanan kata sandi.
            </p>
        </div>

        <section class="liquid-glass rounded-3xl p-6">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="liquid-glass rounded-3xl p-6">
            @include('profile.partials.update-password-form')
        </section>

        <section class="liquid-glass rounded-3xl p-6 border border-rose-500/25">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>
