@extends('layouts.store')

@section('title', 'Home')

@section('content')
    @php
        $banner = $banners->first();
        $heroPool = $featured->merge($newArrivals)->merge($bestSellers)->merge($heroPool)->unique('id');
        $heroProduct = $heroPool->first(fn ($p) => $p->images->first()) ?? $heroPool->first();
        $heroCollage = $heroPool->filter(fn ($p) => $p->images->first())->take(4);
        $useCollage = $heroCollage->count() >= 2;
        $lcpPath = ! $useCollage ? $heroProduct?->images->first()?->path : null;
    @endphp

    @if($lcpPath && ($lcpPreload = \App\Support\ImageUrl::preloadUrl($lcpPath)))
        @push('meta')
            <link rel="preload" as="image" href="{{ $lcpPreload }}" type="image/webp" fetchpriority="high">
        @endpush
    @endif

    {{-- Hero --}}
    <section class="hero-full">
        <div class="hero-full-copy order-2 md:order-1 text-center md:text-left xl:-mr-10">
            <p class="eyebrow-rule mb-4 mx-auto md:mx-0">{{ config('store.name') }}</p>
            <h1 class="font-display text-3xl sm:text-4xl md:text-5xl xl:text-7xl 2xl:text-8xl font-semibold text-brand-text uppercase tracking-wide leading-[0.95]">
                {{ $banner?->title ?? 'Precision Meets Elegance' }}
            </h1>
            <p class="mt-4 md:mt-6 text-sm md:text-base xl:text-lg text-brand-text/60 leading-relaxed max-w-lg mx-auto md:mx-0">
                {{ $banner?->subtitle ?? 'Tradition shaped through master craftsmanship, precision and timeless elegance.' }}
            </p>
            <div class="mt-8 md:mt-10 flex flex-col sm:flex-row items-center md:items-start gap-4">
                <a href="{{ $banner?->link ?? route('products.index') }}" class="btn-primary">
                    {{ $banner?->button_text ?? 'Shop Collection' }}
                </a>
                @if($heroProduct && $heroProduct->images->first())
                    <a href="{{ route('products.show', $heroProduct->slug) }}" class="featured-chip">
                        <x-optimized-image :path="$heroProduct->images->first()->path" alt="" sizes="40px" class="w-10 h-10 rounded-full" fit="cover" loading="lazy" />
                        <span class="text-left">
                            <span class="block text-[10px] uppercase tracking-widest text-brand-text/50">Featured</span>
                            <span class="block text-xs font-medium text-brand-text truncate max-w-[140px]">{{ $heroProduct->name }}</span>
                        </span>
                        <span class="text-xs font-semibold tabular-nums ml-1">{{ number_format($heroProduct->effective_price) }} {{ config('store.currency_symbol') }}</span>
                    </a>
                @endif
            </div>
            <div class="hidden md:flex flex-wrap gap-x-6 gap-y-2 mt-8 text-[10px] uppercase tracking-[0.2em] text-brand-text/40">
                <span>Certified Authentic</span>
                <span>Insured Shipping</span>
                <span>Cash on Delivery</span>
            </div>
        </div>

        <div class="hero-full-media order-1 md:order-2">
            @if($useCollage)
                <div class="hero-collage">
                    @foreach($heroCollage as $collageProduct)
                        <a href="{{ route('products.show', $collageProduct->slug) }}" class="overflow-hidden rounded-2xl">
                            <x-optimized-image
                                :path="$collageProduct->images->first()->path"
                                :alt="$collageProduct->name"
                                loading="eager"
                                sizes="50vw"
                                fit="cover"
                                class="relative w-full h-full"
                            />
                        </a>
                    @endforeach
                </div>
            @elseif($heroProduct?->images->first())
                <x-optimized-image
                    :path="$heroProduct->images->first()->path"
                    :alt="$heroProduct->name"
                    loading="eager"
                    fetchpriority="high"
                    sizes="(min-width: 768px) 65vw, 100vw"
                    fit="cover"
                    class="absolute inset-0 w-full h-full"
                />
            @else
                <div class="hero-brand-fallback">
                    <svg class="w-48 h-48 md:w-72 text-brand-primary/10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 5.8 6.3.5-4.8 4.1 1.5 6.2L12 15.9 6.6 18.6l1.5-6.2L3.3 8.3l6.3-.5L12 2z"/></svg>
                </div>
            @endif
        </div>
    </section>

    {{-- Trust marquee --}}
    <div class="trust-marquee">
        <div class="trust-marquee-inner">
            <span>Luxury Timepieces</span>
            <span class="hidden sm:inline text-white/30">·</span>
            <span>Authenticity Guaranteed</span>
            <span class="hidden sm:inline text-white/30">·</span>
            <span>Free Insured Delivery</span>
            <span class="hidden md:inline text-white/30">·</span>
            <span class="hidden md:inline">Cash on Delivery</span>
        </div>
    </div>

    {{-- New Watches — asymmetric grid --}}
    @if($newArrivals->isNotEmpty())
        <section class="max-w-7xl mx-auto px-5 py-14 md:py-20">
            <div class="flex items-end justify-between mb-8 gap-4">
                <div>
                    <p class="section-label mb-2">Curated Selection</p>
                    <h2 class="section-title">New Watches</h2>
                </div>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="section-link shrink-0">See all</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 auto-rows-fr">
                @foreach($newArrivals->take(4) as $index => $product)
                    <x-product-card :product="$product" :featured="$index === 0" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Full-bleed collection --}}
    @if($featured->isNotEmpty())
        @php $collectionProduct = $featured->first(); @endphp
        <section class="w-full overflow-hidden">
            <a href="{{ route('products.show', $collectionProduct->slug) }}" class="grid md:grid-cols-2 group">
                <div class="relative min-h-[320px] md:min-h-[520px] bg-brand-primary flex items-center justify-center p-10 md:p-16">
                    @if($collectionProduct->images->first())
                        <x-optimized-image
                            :path="$collectionProduct->images->first()->path"
                            :alt="$collectionProduct->name"
                            sizes="(min-width: 768px) 50vw, 100vw"
                            class="max-h-72 md:max-h-96 drop-shadow-2xl group-hover:scale-105 motion-safe:transition-transform motion-safe:duration-700 ease-luxe"
                        />
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-primary/40 to-transparent md:hidden"></div>
                </div>
                <div class="bg-brand-card flex flex-col justify-center px-8 md:px-16 lg:px-24 py-12 md:py-20">
                    <p class="eyebrow-rule mb-4">Signature Collection</p>
                    <p class="section-label mb-2">{{ $collectionProduct->brand?->name }}</p>
                    <h3 class="font-display text-3xl md:text-4xl lg:text-5xl font-semibold uppercase tracking-wide text-brand-text leading-tight">{{ $collectionProduct->name }}</h3>
                    @if($collectionProduct->case_diameter)
                        <p class="text-brand-text/50 mt-3 text-sm">{{ (int) $collectionProduct->case_diameter }} MM Case</p>
                    @endif
                    @if($collectionProduct->short_description)
                        <p class="mt-4 text-brand-text/60 text-sm leading-relaxed max-w-md">{{ $collectionProduct->short_description }}</p>
                    @endif
                    <div class="mt-8 flex items-center gap-4">
                        <span class="price-badge text-base">{{ number_format($collectionProduct->effective_price) }} {{ config('store.currency_symbol') }}</span>
                        <span class="text-sm uppercase tracking-widest text-brand-text/50 group-hover:text-brand-text transition">Discover →</span>
                    </div>
                </div>
            </a>
        </section>
    @endif

    {{-- Best Sellers --}}
    @if($bestSellers->isNotEmpty())
        <section class="section-band">
            <div class="max-w-7xl mx-auto px-5">
                <div class="flex items-end justify-between mb-8 gap-4">
                    <div>
                        <p class="section-label mb-2">Most Loved</p>
                        <h2 class="section-title">Best Sellers</h2>
                    </div>
                    <a href="{{ route('products.index', ['sort' => 'best_selling']) }}" class="section-link shrink-0">See all</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                    @foreach($bestSellers->take(4) as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($brands->isNotEmpty())
        <section class="max-w-7xl mx-auto px-5 py-14 md:py-16">
            <p class="section-label text-center mb-6">House of</p>
            <div class="brand-strip">
                @foreach($brands as $brand)
                    <a href="{{ route('products.index', ['brand' => $brand->slug]) }}" class="brand-strip-item">{{ $brand->name }}</a>
                @endforeach
            </div>
        </section>
    @endif

    @if($testimonials->isNotEmpty())
        @php $lead = $testimonials->first(); $rest = $testimonials->skip(1); @endphp
        <section class="bg-brand-primary text-white px-5 py-14 md:py-20">
            <div class="max-w-4xl mx-auto text-center">
                <div class="flex justify-center text-brand-secondary text-sm mb-6">@for($i = 0; $i < $lead->rating; $i++)★@endfor</div>
                <blockquote class="pull-quote text-white/90">"{{ $lead->content }}"</blockquote>
                <p class="mt-6 text-sm text-white/70 uppercase tracking-widest">{{ $lead->customer_name }}</p>
            </div>
            @if($rest->isNotEmpty())
                <div class="max-w-5xl mx-auto mt-12 grid md:grid-cols-2 gap-5">
                    @foreach($rest->take(2) as $testimonial)
                        <div class="border border-white/10 rounded-3xl p-6 bg-white/5">
                            <div class="flex text-brand-secondary text-xs mb-3">@for($i = 0; $i < $testimonial->rating; $i++)★@endfor</div>
                            <p class="text-sm text-white/70 leading-relaxed">"{{ $testimonial->content }}"</p>
                            <p class="mt-4 text-xs text-white/65 uppercase tracking-widest">{{ $testimonial->customer_name }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
@endsection
