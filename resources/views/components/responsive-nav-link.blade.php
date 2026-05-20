@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-teal-400 bg-white/5 py-2 ps-3 pe-4 text-start text-base font-medium text-white focus:border-teal-300 focus:bg-white/5 focus:text-white focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-white/65 transition duration-150 ease-in-out hover:border-white/15 hover:bg-white/5 hover:text-white focus:border-white/15 focus:bg-white/5 focus:text-white focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
