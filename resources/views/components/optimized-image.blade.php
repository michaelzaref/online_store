@props([
    'path',
    'alt' => '',
    'loading' => 'lazy',
    'fetchpriority' => null,
    'sizes' => '100vw',
    'class' => '',
    'fit' => 'contain',
])

@php
    $variants = \App\Support\ImageUrl::variants($path);
    $objectClass = $fit === 'cover' ? 'object-cover' : 'object-contain';
@endphp

@if($variants['srcset'] !== '')
    <picture>
        <source type="image/webp" srcset="{{ $variants['srcset'] }}" sizes="{{ $sizes }}">
        <img
            src="{{ $variants['fallback'] }}"
            alt="{{ $alt }}"
            @if($loading) loading="{{ $loading }}" @endif
            @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
            @if($variants['width']) width="{{ $variants['width'] }}" @endif
            @if($variants['height']) height="{{ $variants['height'] }}" @endif
            decoding="async"
            {{ $attributes->merge(['class' => trim($class.' '.$objectClass)]) }}
        >
    </picture>
@else
    <img
        src="{{ \App\Support\ImageUrl::asset($path) }}"
        alt="{{ $alt }}"
        @if($loading) loading="{{ $loading }}" @endif
        @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
        @if($variants['width']) width="{{ $variants['width'] }}" @endif
        @if($variants['height']) height="{{ $variants['height'] }}" @endif
        decoding="async"
        {{ $attributes->merge(['class' => trim($class.' '.$objectClass)]) }}
    >
@endif
