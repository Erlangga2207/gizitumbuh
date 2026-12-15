@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'loading' => false])
@php
    $classes = 'btn btn-'.$variant.($size === 'lg' ? ' btn-lg' : '');
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $classes]) }}
        @if ($loading) x-bind:disabled="busy" @endif>
        @if ($loading)
            <x-icon name="loader-circle" class="animate-spin" x-show="busy" x-cloak />
        @endif
        {{ $slot }}
    </button>
@endif
