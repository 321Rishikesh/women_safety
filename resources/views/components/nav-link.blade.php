@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-teal-400 px-1 pt-1 text-sm font-medium leading-5 text-white focus:border-teal-300 focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-white/55 transition duration-150 ease-in-out hover:border-white/20 hover:text-white focus:border-white/20 focus:text-white focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
