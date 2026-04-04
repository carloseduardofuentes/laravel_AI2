@props(['label'])

<div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 hover:bg-gray-50 transition duration-150 border-b border-gray-100 last:border-0 {{ $attributes->get('class') }}">
    <dt class="text-sm font-medium text-gray-500 flex items-center md:items-start mt-1">
        @if(isset($icon))
            <span class="mr-2 text-indigo-400">
                {{ $icon }}
            </span>
        @endif
        {{ $label }}
    </dt>
    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
        {{ $slot }}
    </dd>
</div>
