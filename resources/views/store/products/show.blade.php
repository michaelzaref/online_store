@extends('layouts.store')

@section('title', $product->name)
@section('meta_description', $product->meta_description ?? Str::limit($product->description, 160))

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Breadcrumbs --}}
    <nav aria-label="Breadcrumb" class="hidden md:block px-5 md:px-8 pt-6">
        <ol class="flex flex-wrap items-center gap-2 text-xs text-brand-text/40 uppercase tracking-widest">
            <li><a href="{{ route('home') }}" class="hover:text-brand-text transition">Home</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('products.index') }}" class="hover:text-brand-text transition">Watches</a></li>
            @if($product->brand)
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('products.index', ['brand' => $product->brand->slug]) }}" class="hover:text-brand-text transition">{{ $product->brand->name }}</a></li>
            @endif
            <li aria-hidden="true">/</li>
            <li class="text-brand-text/70 truncate max-w-xs" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="px-5 md:px-8 py-6 md:grid md:grid-cols-2 md:gap-12 lg:gap-16">
        {{-- Gallery --}}
        <div class="relative">
            <div class="flex flex-col md:flex-row md:gap-4">
                @if($product->images->count() > 1)
                    <div class="hidden md:flex flex-col gap-2 order-2 md:order-1 md:w-20 shrink-0" role="tablist" aria-label="Product images">
                        @foreach($product->images as $index => $image)
                            <button type="button" onclick="document.getElementById('zoom-img').src='{{ asset('storage/'.$image->path) }}'" class="w-16 h-16 rounded-xl border-2 border-transparent hover:border-brand-text/20 overflow-hidden shadow-luxury focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-secondary {{ $loop->first ? '!border-brand-text/30' : '' }}" aria-label="View image {{ $index + 1 }}">
                                <img src="{{ asset('storage/'.$image->path) }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="relative bg-gradient-to-b from-brand-bg to-brand-tan rounded-4xl aspect-square flex items-center justify-center p-8 md:flex-1 order-1">
                    @if($product->images->first())
                        <x-optimized-image
                            :path="$product->images->first()->path"
                            :alt="$product->name"
                            loading="eager"
                            fetchpriority="high"
                            sizes="(min-width: 768px) 45vw, 100vw"
                            class="max-h-full max-w-full drop-shadow-2xl"
                            id="zoom-img"
                        />
                    @else
                        <svg class="w-32 h-32 text-brand-text/20" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                </div>
            </div>

            @if($product->images->count() > 1)
                <div class="flex md:hidden justify-center gap-2 mt-4 overflow-x-auto" role="tablist" aria-label="Product images">
                    @foreach($product->images as $index => $image)
                        <button type="button" onclick="document.getElementById('zoom-img').src='{{ asset('storage/'.$image->path) }}'" class="w-14 h-14 rounded-2xl border-2 border-white overflow-hidden flex-shrink-0 shadow-luxury focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-secondary" aria-label="View image {{ $index + 1 }}">
                            <img src="{{ asset('storage/'.$image->path) }}" alt="" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Product info + sticky buy --}}
        <div class="mt-8 md:mt-0">
            <div class="md:sticky md:top-24 space-y-6">
                @if($product->brand)
                    <p class="eyebrow-rule">{{ $product->brand->name }}</p>
                @endif
                <h1 class="font-display text-2xl md:text-4xl lg:text-5xl font-semibold uppercase tracking-wide text-brand-text leading-tight">{{ $product->name }}</h1>
                @if($product->short_description)
                    <p class="text-brand-text/60 text-sm md:text-base leading-relaxed">{{ $product->short_description }}</p>
                @endif

                <div class="flex items-center gap-3 flex-wrap">
                    <span class="price-badge text-base md:text-lg">{{ number_format($product->effective_price) }} {{ config('store.currency_symbol') }}</span>
                    @if($product->sale_price)
                        <span class="text-brand-text/40 line-through text-sm tabular-nums">{{ number_format($product->price) }}</span>
                    @endif
                    @if($product->isInStock())
                        <span class="text-brand-accent text-sm font-medium">● In Stock</span>
                    @else
                        <span class="text-red-600 text-sm font-medium">Out of Stock</span>
                    @endif
                </div>

                @if($product->case_diameter || $product->color)
                    <div class="flex flex-wrap gap-3">
                        @if($product->case_diameter)
                            <span class="inline-flex items-center px-4 py-2 rounded-full bg-brand-primary text-white text-sm font-medium">{{ (int) $product->case_diameter }} MM</span>
                        @endif
                        @if($product->color)
                            <span class="inline-flex items-center px-4 py-2 rounded-full bg-white border border-brand-text/15 text-sm">{{ $product->color }}</span>
                        @endif
                    </div>
                @endif

                @if($product->isInStock())
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="buy-bar-sticky hidden md:flex">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn-pill-white flex-1 text-center">Add to Bag</button>
                        <a href="{{ route('cart.index') }}" class="btn-icon-circle bg-white/10 text-white border-0 shrink-0" aria-label="View shopping bag">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </a>
                    </form>
                    <div class="hidden md:flex flex-wrap gap-x-5 gap-y-1 text-xs text-brand-text/50">
                        <span>✓ Authenticity Guaranteed</span>
                        <span>✓ Insured Shipping</span>
                        <span>✓ Cash on Delivery</span>
                    </div>
                @endif

                {{-- Specs --}}
                @php
                    $specs = array_filter([
                        'Movement' => $product->movement_type,
                        'Type' => $product->watch_type ? ucfirst($product->watch_type) : null,
                        'Case Material' => $product->case_material,
                        'Strap' => $product->strap_material,
                        'Water Resistance' => $product->water_resistance,
                        'Glass' => $product->glass_type,
                    ]);
                @endphp
                @if($specs)
                    <div class="pt-6 border-t border-brand-text/10">
                        <h3 class="section-label mb-4">Specifications</h3>
                        <dl class="spec-list">
                            @foreach($specs as $label => $value)
                                <div class="grid grid-cols-2 gap-4">
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif

                @if($product->description)
                    <div class="pt-6 border-t border-brand-text/10">
                        <h3 class="section-label mb-3">About This Watch</h3>
                        <div class="product-description text-sm text-brand-text/70 leading-relaxed">
                            {!! $product->description !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Mobile buy bar --}}
    @if($product->isInStock())
        <form action="{{ route('cart.add', $product) }}" method="POST" class="buy-bar-mobile md:hidden">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <div class="text-white">
                <p class="text-[10px] uppercase tracking-widest text-white/50">Price</p>
                <p class="font-semibold tabular-nums">{{ number_format($product->effective_price) }} {{ config('store.currency_symbol') }}</p>
            </div>
            <button type="submit" class="btn-pill-white flex-1 text-center py-3">Add to Bag</button>
            <a href="{{ route('cart.index') }}" class="btn-icon-circle bg-white/10 text-white border-0" aria-label="View shopping bag">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </a>
        </form>
    @endif

    @if($related->isNotEmpty())
        <section class="max-w-7xl mx-auto px-5 py-14 md:py-20 pb-36 md:pb-20">
            <div class="flex items-end justify-between mb-8 gap-4">
                <h2 class="section-title">You May Also Like</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                @foreach($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
@if(config('analytics.measurement_id'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof gaEvent !== 'function') return;
    gaEvent('view_item', {
        currency: @json(config('store.currency')),
        value: {{ (float) $product->effective_price }},
        items: [{
            item_id: @json((string) $product->id),
            item_name: @json($product->name),
            @if($product->brand)item_brand: @json($product->brand->name),@endif
            @if($product->category)item_category: @json($product->category->name),@endif
            price: {{ (float) $product->effective_price }},
            quantity: 1,
        }],
    });
});
</script>
@endif
@endpush
