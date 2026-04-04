@props(['id', 'name', 'type' => 'text', 'value' => '', 'required' => false, 'placeholder' => '', 'hasError' => false])

<div class="relative rounded-md shadow-sm">
    @if(isset($icon))
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
            {{ $icon }}
        </div>
    @endif
    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" {{ $required ? 'required' : '' }} {{ $attributes->merge([
        'class' => 'focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm rounded-lg shadow-sm transition-all duration-200 ' . 
                    (isset($icon) ? 'pl-10 ' : '') . 
                    ($hasError ? 'border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 hover:border-gray-400')
    ]) }} placeholder="{{ $placeholder }}">
</div>
