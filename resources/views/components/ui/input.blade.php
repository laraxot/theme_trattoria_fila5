@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'type' => 'text',
])

@php
    // Preserve all caller attributes (including required, autofocus, autocomplete,
    // placeholder, disabled and Livewire modifiers). The previous component
    // silently discarded everything except wire:model and forced required/autofocus.
    $wireModel = $attributes->get('wire:model')
        ?? $attributes->get('wire:model.live')
        ?? $attributes->get('wire:model.blur')
        ?? $attributes->get('wire:model.defer');
    $fieldId = $id ?: ($name ?: ($wireModel ? 'field-'.str_replace(['.', '_'], '-', (string) $wireModel) : null));
    $errorKey = $wireModel ?? $name;
@endphp

<div>
    @if ($label !== null)
        @if ($fieldId !== null)
            <label for="{{ $fieldId }}" class="block text-sm font-medium leading-5 text-gray-700 dark:text-gray-300">{{ $label }}</label>
        @else
            <span class="block text-sm font-medium leading-5 text-gray-700 dark:text-gray-300">{{ $label }}</span>
        @endif
    @endif

    <div class="mt-1.5 rounded-md shadow-sm">
        <input
            @if ($fieldId !== null) id="{{ $fieldId }}" @endif
            @if ($name !== null) name="{{ $name }}" @endif
            type="{{ $type }}"
            {{ $attributes->class([
                'appearance-none flex w-full min-h-11 px-3 py-2 text-base',
                'rounded-md border border-gray-300 bg-white text-gray-900',
                'dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100',
                'placeholder:text-gray-500 focus-visible:outline focus-visible:outline-2',
                'focus-visible:outline-offset-2 focus-visible:outline-blue-700',
                'disabled:cursor-not-allowed disabled:opacity-60',
            ]) }}
            @error($errorKey)
                aria-invalid="true"
                @if ($fieldId !== null) aria-describedby="{{ $fieldId }}-error" @endif
            @enderror
        />
    </div>

    @error($errorKey)
        <p @if ($fieldId !== null) id="{{ $fieldId }}-error" @endif class="mt-2 text-sm text-red-700 dark:text-red-300">{{ $message }}</p>
    @enderror
</div>
