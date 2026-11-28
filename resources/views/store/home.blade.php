@extends('layouts.store')

@section('title', 'Home')

@section('content')
    @php
        $banner = $banners->first();
        $heroPool = $featured->merge($newArrivals)->merge($bestSellers)->merge($heroPool)->unique('id');
        $heroProduct = $heroPool->first(fn ($p) => $p->images->first()) ?? $heroPool->first();
        $bannerImage = filled($banner?->image ?? null) ? $banner->image : null;
        $lcpPath = $bannerImage ?: $heroProduct?->images->first()?->path;
        $railNewest = $newArrivals->take(8);
        $railBest = $bestSellers->take(8);
        if ($railBest->isEmpty()) {
            $railBest = $featured->take(8);
        }
    @endphp

    @if($lcpPath && ($lcpPreload = \App\Support\ImageUrl::preloadUrl($lcpPath)))
        @push('meta')
            <link rel="preload" as="image" href="{{ $lcpPreload }}" type="image/webp" fetchpriority="high">
        @endpush
    @endif

    {{-- Full-bleed hero — Azzam-style vault entrance --}}
    <section class="hero-full">
        <div class="hero-full-media">
            @if($bannerImage)
                <x-optimized-image
                    :path="$bannerImage"
                    :alt="$banner?->title ?? config('store.name')"
                    loading="eager"
                    fetchpriority="high"
                    sizes="100vw"
                    fit="cover"
                    class="absolute inset-0 w-full h-full"
                />
            @elseif($heroProduct?->images->first())
                <x-optimized-image
                    :path="$heroProduct->images->first()->path"
                    :alt="$heroProduct->name"
                    loading="eager"
                    fetchpriority="high"
                    sizes="100vw"
                    fit="cover"
                    class="absolute inset-0 w-full h-full"
                />
            @else
                <div class="hero-brand-fallback">
                    <p class="relative z-10 text-brand-secondary font-display text-xs uppercase tracking-heading">Luxury timepieces</p>
                </div>
            @endif
        </div>

        <div class="hero-full-copy">
            <p class="font-display text-xs uppercase tracking-heading text-white/70 mb-3">
                {{ config('store.name') }}
            </p>
            <h1 class="font-display text-3xl sm:text-4xl md:text-5xl font-normal uppercase tracking-heading leading-tight">
                {{ $banner?->title ?? 'Explore the vaults' }}
            </h1>
            <p class="mt-4 text-sm md:text-base text-white/80 tracking-body leading-relaxed max-w-md">
                {{ $banner?->subtitle ?? 'Original luxury watches. Fast delivery, secure payments, and authenticity guaranteed.' }}
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('products.index') }}" class="btn-pill-white">
                    {{ $banner?->button_text ?? 'Shop timepieces' }}
                </a>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="inline-flex items-center justify-center px-6 py-3.5 font-display text-xs uppercase tracking-heading text-white border border-white/40 rounded-lg hover:bg-white/10 transition">
                    New arrivals
                </a>
            </div>
        </div>
    </section>

    {{-- Newest / Best Sellers product rails --}}
    <section
        class="max-w-7xl mx-auto px-5 py-12 md:py-16"
        x-data="{ tab: 'newest' }"
    >
        <div class="flex items-end justify-between gap-4 mb-2">
            <div class="section-tabs !mb-0 border-0" role="tablist" aria-label="Product collections">
                <button
                    type="button"
                    role="tab"
                    class="section-tab"
                    :class="{ 'is-active': tab === 'newest' }"
                    :aria-selected="tab === 'newest'"
                    @click="tab = 'newest'"
                >Newest</button>
                <button
                    type="button"
                    role="tab"
                    class="section-tab"
                    :class="{ 'is-active': tab === 'best' }"
                    :aria-selected="tab === 'best'"
                    @click="tab = 'best'"
                >Best Sellers</button>
            </div>
            <a href="{{ route('products.index') }}" class="section-link shrink-0 mb-3">View all</a>
        </div>
        <div class="border-b border-brand-border mb-8"></div>

        <div x-show="tab === 'newest'" x-cloak>
            @if($railNewest->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4 gap-y-8 md:gap-x-6">
                    @foreach($railNewest as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <p class="text-sm text-brand-secondary tracking-body">No new arrivals yet.</p>
            @endif
        </div>

        <div x-show="tab === 'best'" x-cloak>
            @if($railBest->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4 gap-y-8 md:gap-x-6">
                    @foreach($railBest as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <p class="text-sm text-brand-secondary tracking-body">No best sellers yet.</p>
            @endif
        </div>
    </section>

    {{-- Featured listing spotlight --}}
    @if($featured->isNotEmpty())
        @php $collectionProduct = $featured->first(); @endphp
        <section class="w-full overflow-hidden border-y border-brand-border">
            <a href="{{ route('products.show', $collectionProduct->slug) }}" class="grid md:grid-cols-2 group">
                <div class="relative min-h-[280px] md:min-h-[480px] bg-brand-tan flex items-center justify-center p-10 md:p-16">
                    @if($collectionProduct->images->first())
                        <x-optimized-image
                            :path="$collectionProduct->images->first()->path"
                            :alt="$collectionProduct->name"
                            sizes="(min-width: 768px) 50vw, 100vw"
                            class="max-h-72 md:max-h-96 group-hover:scale-[1.03] motion-safe:transition-transform motion-safe:duration-500 ease-luxe"
                        />
                    @endif
                </div>
                <div class="bg-white flex flex-col justify-center px-8 md:px-14 lg:px-20 py-10 md:py-16">
                    <p class="section-label mb-3">Featured</p>
                    <p class="font-display text-xs uppercase tracking-heading text-brand-secondary mb-2">{{ $collectionProduct->brand?->name }}</p>
                    <h3 class="font-display text-2xl md:text-3xl font-normal uppercase tracking-heading text-brand-text leading-tight">{{ $collectionProduct->name }}</h3>
                    @if($collectionProduct->short_description)
                        <p class="mt-4 text-brand-secondary text-sm tracking-body leading-relaxed max-w-md">{{ $collectionProduct->short_description }}</p>
                    @endif
                    <div class="mt-8 flex items-center gap-4 flex-wrap">
                        <span class="text-base font-semibold tabular-nums tracking-body">{{ number_format($collectionProduct->effective_price) }} {{ config('store.currency_symbol') }}</span>
                        <span class="section-link">View product →</span>
                    </div>
                </div>
            </a>
        </section>
    @endif

    {{-- Visit / trust features — Azzam-style --}}
    <section class="border-b border-brand-border">
        <div class="trust-features">
            <div class="trust-feature">
                <div class="trust-feature-icon" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10m10 0H3m10 0a2 2 0 104 0m-4 0a2 2 0 114 0m0 0h2a1 1 0 001-1v-4.5a1.5 1.5 0 00-1.5-1.5H14"/></svg>
                </div>
                <p class="trust-feature-title">Fast delivery</p>
                <p class="trust-feature-text">Same-day delivery possible</p>
            </div>
            <div class="trust-feature">
                <div class="trust-feature-icon" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <p class="trust-feature-title">Refund &amp; replacement</p>
                <p class="trust-feature-text">Within 14 days</p>
            </div>
            <div class="trust-feature">
                <div class="trust-feature-icon" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <p class="trust-feature-title">Secure payments</p>
                <p class="trust-feature-text">COD &amp; installments</p>
            </div>
            <div class="trust-feature">
                <div class="trust-feature-icon" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="trust-feature-title">Best prices</p>
                <p class="trust-feature-text">Unbelievable discounts</p>
            </div>
            <div class="trust-feature col-span-2 md:col-span-1">
                <div class="trust-feature-icon" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <p class="trust-feature-title">Original products</p>
                <p class="trust-feature-text">Guaranteed authenticity</p>
            </div>
        </div>
    </section>

    @if($brands->isNotEmpty())
        <section class="max-w-7xl mx-auto px-5 py-12 md:py-14">
            <p class="section-label text-center mb-6">Trade marks</p>
            <div class="brand-strip">
                @foreach($brands as $brand)
                    <a href="{{ route('products.index', ['brand' => $brand->slug]) }}" class="brand-strip-item">{{ $brand->name }}</a>
                @endforeach
            </div>
        </section>
    @endif

    @if($recentlyViewed->isNotEmpty())
        <section class="section-band">
            <div class="max-w-7xl mx-auto px-5">
                <div class="flex items-end justify-between mb-8 gap-4">
                    <h2 class="section-title">Recently viewed</h2>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach($recentlyViewed as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($testimonials->isNotEmpty())
        @php $lead = $testimonials->first(); $rest = $testimonials->skip(1); @endphp
        <section class="bg-white border-t border-brand-border px-5 py-14 md:py-20">
            <div class="max-w-4xl mx-auto text-center">
                <p class="section-label mb-4">Trusted by buyers</p>
                <div class="flex justify-center text-brand-text text-sm mb-5 tracking-widest" aria-label="{{ $lead->rating }} out of 5 stars">@for($i = 0; $i < $lead->rating; $i++)★@endfor</div>
                <blockquote class="pull-quote">"{{ $lead->content }}"</blockquote>
                <p class="mt-6 font-display text-xs uppercase tracking-heading text-brand-secondary">{{ $lead->customer_name }}</p>
            </div>
            @if($rest->isNotEmpty())
                <div class="max-w-5xl mx-auto mt-12 grid md:grid-cols-2 gap-6">
                    @foreach($rest->take(2) as $testimonial)
                        <div class="border border-brand-border rounded-lg p-6 bg-brand-tan/40">
                            <div class="flex text-brand-text text-xs mb-3 tracking-widest" aria-label="{{ $testimonial->rating }} out of 5 stars">@for($i = 0; $i < $testimonial->rating; $i++)★@endfor</div>
                            <p class="text-sm text-brand-secondary tracking-body leading-relaxed">"{{ $testimonial->content }}"</p>
                            <p class="mt-4 font-display text-xs uppercase tracking-heading text-brand-text">{{ $testimonial->customer_name }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
@endsection
