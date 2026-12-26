@props([
    'label' => null,
    'name' => null,
    'id' => null,
])

{{-- A visually hidden checkbox must remain keyboard-focusable. A wrapping label
     associates its text even when the caller provides no explicit id. --}}
<label class="inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm font-medium text-gray-800 dark:text-gray-100">
    <input
        type="checkbox"
        @if ($id !== null) id="{{ $id }}" @endif
        @if ($name !== null) name="{{ $name }}" @endif
        {{ $attributes->class(['peer sr-only']) }}
    />
    <span aria-hidden="true"
        class="grid h-5 w-5 shrink-0 place-items-center rounded border border-gray-600 bg-white
               text-white peer-checked:border-gray-800 peer-checked:bg-gray-800
               peer-focus-visible:outline peer-focus-visible:outline-2
               peer-focus-visible:outline-offset-2 peer-focus-visible:outline-blue-700
               peer-disabled:opacity-50 dark:border-gray-400 dark:bg-gray-900
               dark:peer-checked:border-gray-100 dark:peer-checked:bg-gray-100
               dark:peer-checked:text-gray-900 peer-checked:[&>svg]:scale-100">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="3" stroke="currentColor"
             class="h-3 w-3 scale-0 transition-transform motion-reduce:transition-none">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
        </svg>
    </span>
    @if ($label !== null)<span>{{ $label }}</span>@endif
    {{ $slot }}
</label>
