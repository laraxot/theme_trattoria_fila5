@props([
    'type' => 'primary',
    'size' => 'md',
    'tag' => 'button',
    'href' => '/',
    'submit' => false,
    'rounded' => 'full',
])

@php
    // Static Tailwind classes (v4): do not assemble rounded-* dynamically.
    $sizeClasses = match ($size) {
        'sm' => 'px-2.5 py-1.5 text-xs',
        'lg' => 'px-5 py-3 text-sm',
        'xl' => 'px-6 py-3.5 text-base',
        '2xl' => 'px-7 py-4 text-base',
        default => 'px-4 py-2 text-sm',
    };

    $radiusClass = match ($rounded) {
        'none' => 'rounded-none',
        'sm' => 'rounded-sm',
        'md' => 'rounded-md',
        'lg' => 'rounded-lg',
        default => 'rounded-full',
    };

    $typeClasses = match ($type) {
        'secondary' => 'bg-white border text-gray-700 border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-700',
        'success' => 'bg-green-700 text-white hover:bg-green-800',
        'info' => 'bg-blue-700 text-white hover:bg-blue-800',
        'warning' => 'bg-amber-700 text-white hover:bg-amber-800',
        'danger' => 'bg-red-700 text-white hover:bg-red-800',
        default => 'bg-gray-800 text-white hover:bg-gray-900 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-white',
    };

    $classes = $sizeClasses.' '.$radiusClass.' '.$typeClasses
        .' inline-flex min-h-11 w-full items-center justify-center font-semibold'
        .' cursor-pointer disabled:cursor-not-allowed disabled:opacity-50'
        .' focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700';
@endphp

{{-- Render an actual element instead of concatenating an unescaped HTML tag/URL. --}}
@if ($tag === 'a')
    <a href="{{ $href }}" {{ $attributes->class([$classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $submit ? 'submit' : 'button' }}" {{ $attributes->class([$classes]) }}>{{ $slot }}</button>
@endif
