{{-- Meta-style verified badge: solid blue circle with white checkmark --}}
@props(['class' => 'w-4 h-4'])
<svg {{ $attributes->merge(['class' => $class . ' flex-shrink-0']) }} viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="11" cy="11" r="11" fill="#1877F2"/>
    <path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
