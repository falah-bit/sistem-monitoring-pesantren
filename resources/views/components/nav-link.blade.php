@props(['active'])

@php
$classes = ($active ?? false)
            ? 'group flex items-center gap-3 w-full rounded-xl border-l-4 border-emerald-400 bg-emerald-800/80 text-white font-semibold px-3.5 py-3 text-start text-xs shadow-md shadow-emerald-950/25 focus:outline-none transition-all duration-150 ease-in-out'
            : 'group flex items-center gap-3 w-full rounded-xl border-l-4 border-transparent text-emerald-100/75 hover:bg-white/10 hover:text-white px-3.5 py-3 text-start text-xs font-medium focus:outline-none transition-all duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
