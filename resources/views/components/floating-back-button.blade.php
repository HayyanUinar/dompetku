@props([
    'href' => route('dashboard'),
    'label' => 'Kembali ke Ringkasan',
])

<a
    href="{{ $href }}"
    data-refract
    aria-label="{{ $label }}"
    title="{{ $label }}"
    class="floating-back-btn liquid-glass liquid-glass-rim"
>
    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
    </svg>
</a>
