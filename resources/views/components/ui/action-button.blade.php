@props(['href' => '#', 'color' => 'indigo', 'title' => '', 'method' => 'GET', 'confirm' => false, 'confirmMessage' => '¿Está seguro?', 'flex' => false])

@php
    $colorClasses = [
        'indigo' => 'text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100',
        'emerald' => 'text-emerald-600 hover:text-emerald-900 bg-emerald-50 hover:bg-emerald-100',
        'amber' => 'text-amber-600 hover:text-amber-900 bg-amber-50 hover:bg-amber-100',
        'red' => 'text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100',
    ][$color] ?? 'text-gray-600 hover:text-gray-900 bg-gray-50 hover:bg-gray-100';

    $baseClasses = $flex ? "px-3 py-1.5 rounded-md transition-all duration-200 flex items-center $colorClasses" : "p-2 rounded-lg transition-all duration-200 $colorClasses";
@endphp

@if($method === 'GET')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClasses]) }} title="{{ $title }}">
        {{ $slot }}
    </a>
@else
    <form action="{{ $href }}" method="POST" class="inline">
        @csrf
        @method($method)
        <button type="submit" {{ $attributes->merge(['class' => $baseClasses]) }} title="{{ $title }}" @if($confirm) onclick="return confirm('{{ $confirmMessage }}')" @endif>
            {{ $slot }}
        </button>
    </form>
@endif
