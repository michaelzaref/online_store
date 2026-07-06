@props([
    'path',
    'alt' => '',
    'loading' => 'lazy',
    'fetchpriority' => null,
    'sizes' => '100vw',
    'maxWidth' => null,
    'thumb' => false,
    'class' => '',
    'fit' => 'contain',
])

@php
    $max = $thumb ? 96 : $maxWidth;
    $variants = \App\Support\ImageUrl::variants($path, $max);
    $objectClass = $fit === 'cover' ? 'object-cover' : 'object-contain';
    $imgWidth = $thumb ? 40 : $variants['width'];
    $imgHeight = $thumb ? 40 : $variants['height'];
    $src = $thumb && ($thumbUrl = \App\Support\ImageUrl::thumbUrl($path))
        ? $thumbUrl
        : ($variants['fallback'] ?? \App\Support\ImageUrl::asset($path));
@endphp

@if($thumb && $thumbUrl)
    <img
        src="{{ $thumbUrl }}"
        alt="{{ $alt }}"
        @if($loading) loading="{{ $loading }}" @endif
        width="40"
        height="40"
        decoding="async"
        {{ $attributes->merge(['class' => trim($class.' '.$objectClass)]) }}
    >
@elseif($variants['srcset'] !== '')
    <picture>
        <source type="image/webp" srcset="{{ $variants['srcset'] }}" sizes="{{ $sizes }}">
        <img
            src="{{ $variants['fallback'] }}"
            alt="{{ $alt }}"
            @if($loading) loading="{{ $loading }}" @endif
            @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
            @if($imgWidth) width="{{ $imgWidth }}" @endif
            @if($imgHeight) height="{{ $imgHeight }}" @endif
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
        @if($imgWidth) width="{{ $imgWidth }}" @endif
        @if($imgHeight) height="{{ $imgHeight }}" @endif
        decoding="async"
        {{ $attributes->merge(['class' => trim($class.' '.$objectClass)]) }}
    >
@endif
