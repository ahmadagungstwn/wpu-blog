@props([
    'href',
    'active' => false,
])

@php
    $classes = $active
        ? 'bg-black text-white'
        : 'bg-white text-black hover:bg-gray-200 hover:text-black';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => "font-medium rounded-md px-2 py-1 transition-colors $classes"]) }}
>
    {{ $slot }}
</a>
