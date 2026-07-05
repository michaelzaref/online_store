@props(['product', 'compact' => false])

@php $image = $product->images->first(); @endphp

<div class="card-luxury-interactive group {{ $compact ? 'max-w-[180px]' : '' }}">
    <a href="{{ route('products.show', $product->slug) }}" class="block relative aspect-[3/4] bg-gradient-to-b from-brand-bg to-brand-tan p-6 flex items-center justify-center overflow-hidden">
        @if($image)
            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $product->name }}" loading="lazy" class="max-h-full max-w-full object-contain group-hover:scale-105 motion-safe:transition-transform motion-safe:duration-500 drop-shadow-lg">
        @else
            <svg class="w-20 h-20 text-brand-text/20" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        @endif
        @if($product->is_limited_edition)
            <span class="absolute top-3 right-3 text-[10px] tracking-widest uppercase border border-brand-secondary text-brand-secondary px-2 py-0.5 rounded-full">Limited</span>
        @endif
        @unless($product->isInStock())
            <span class="absolute bottom-3 left-3 text-[10px] tracking-widest uppercase bg-brand-text/80 text-white px-2 py-0.5 rounded-full">Sold Out</span>
        @endunless
    </a>
    <div class="px-5 pb-5 pt-3 text-center">
        <p class="section-label mb-1">{{ $product->brand?->name ?? 'Watch' }}</p>
        <a href="{{ route('products.show', $product->slug) }}" class="block">
            <h3 class="font-display text-sm font-semibold uppercase tracking-wide text-brand-text group-hover:text-brand-secondary transition line-clamp-2">{{ $product->name }}</h3>
        </a>
        <div class="mt-2 flex items-center justify-center gap-2 flex-wrap">
            @if($product->sale_price)
                <span class="text-xs text-brand-text/40 line-through">{{ number_format($product->price) }}</span>
                <span class="text-brand-accent font-semibold">{{ number_format($product->effective_price) }} {{ config('store.currency_symbol') }}</span>
            @else
                <span class="text-brand-text/80 font-semibold">{{ number_format($product->effective_price) }} {{ config('store.currency_symbol') }}</span>
            @endif
        </div>
    </div>
</div>
