@php
    $size = $size ?? 'h-9 w-9';
@endphp
<img src="{{ asset('images/surma-logo.svg') }}"
     alt="Logo Surma"
     class="{{ $size }} shrink-0 select-none rounded-full object-contain drop-shadow-xs">
