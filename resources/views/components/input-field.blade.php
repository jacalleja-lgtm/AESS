@props(['name', 'label', 'value' => '', 'type' => 'text', 'required' => false])

<div class="w-full">
    <label for="{{ $name }}" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    <input 
        id="{{ $name }}"
        type="{{ $type }}" 
        name="{{ $name }}" 
        value="{{ old($name, $value) }}" 
        @if($required) required @endif
        {{ $attributes->merge([
            'class' => 'mt-2 block w-full rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 p-3 focus:ring-2 focus:ring-blue-400 focus:border-blue-500 placeholder-gray-400 transition-colors'
        ]) }}
        placeholder="Enter {{ strtolower($label) }}"
        aria-invalid="@error($name) true @else false @enderror"
        aria-describedby="{{ $name }}-error"
    >

    @error($name)
        <span id="{{ $name }}-error" class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
    @enderror
</div>
