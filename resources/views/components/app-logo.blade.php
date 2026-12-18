@props(['size' => 'md'])

@php
    $dimensions = match ($size) {
        'sm' => 'w-9 h-9 rounded-[11px]',
        'lg' => 'w-16 h-16 rounded-[18px]',
        default => 'w-11 h-11 rounded-[13px]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center justify-center shrink-0 shadow-sm overflow-hidden {$dimensions}"]) }}
      style="background: linear-gradient(145deg, #0A84FF 0%, #4E64F6 55%, #5856D6 100%); box-shadow: inset 0 1px 1px rgba(255,255,255,0.45), 0 4px 12px rgba(10, 132, 255, 0.28);">
    <svg class="w-[64%] h-[64%]" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <rect x="6" y="5.5" width="18" height="10" rx="3" fill="rgba(255,255,255,0.38)" transform="rotate(-5 6 5.5)"/>
        <rect x="4" y="9" width="23" height="17" rx="5.5" fill="#FFFFFF"/>
        <path d="M20 14.5H27.5C28.3284 14.5 29 15.1716 29 16V19C29 19.8284 28.3284 20.5 27.5 20.5H20C18.3431 20.5 17 19.1569 17 17.5C17 15.8431 18.3431 14.5 20 14.5Z" fill="#0A84FF"/>
        <circle cx="20.2" cy="17.5" r="1.4" fill="#FFFFFF"/>
    </svg>
</span>
