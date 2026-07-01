@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center rounded-xl bg-violet-50 px-4 py-2 text-sm font-semibold text-violet-700 transition'
    : 'inline-flex items-center rounded-xl px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>