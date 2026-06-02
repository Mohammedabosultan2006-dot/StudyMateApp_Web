@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-r-4 border-cyan-500 text-start text-base font-bold text-slate-950 bg-cyan-50 focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-r-4 border-transparent text-start text-base font-bold text-slate-600 hover:text-slate-950 hover:bg-slate-50 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
