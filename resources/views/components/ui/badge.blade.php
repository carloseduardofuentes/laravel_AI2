@props(['color' => 'emerald'])

@php
    $colorClasses = [
        'emerald' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'gray' => 'bg-gray-100 text-gray-800 border-gray-200',
        'indigo' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
    ][$color] ?? 'bg-gray-100 text-gray-600 border-gray-200';
@endphp

<span {{ $attributes->merge(['class' => "px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border $colorClasses"]) }}>
    {{ $slot }}
</span>
