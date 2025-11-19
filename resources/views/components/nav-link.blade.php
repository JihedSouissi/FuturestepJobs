@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#fbbf24] text-sm font-medium leading-5 text-[#fbbf24] focus:outline-none focus:border-[#fbbf24] transition duration-150 ease-in-out no-underline'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-white hover:text-[#fbbf24] hover:border-transparent focus:outline-none focus:text-[#fbbf24] focus:border-transparent transition duration-150 ease-in-out no-underline';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
