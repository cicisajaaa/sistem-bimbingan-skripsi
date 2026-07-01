@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block rounded-xl bg-violet-50 px-4 py-3 text-base font-semibold text-violet-700 transition'
    : 'block rounded-xl px-4 py-3 text-base font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>