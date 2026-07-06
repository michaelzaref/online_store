@props(['product', 'compact' => false, 'featured' => false])

@php
    $image = $product->images->first();
    $salePercent = $product->sale_price && $product->price > 0
        ? round((1 - $product->effective_price / $product->price) * 100)
        : null;
@endphp

<div @class([
    'card-luxury-interactive group',
    'max-w-[180px]' => $compact,
    'md:col-span-2 md:row-span-2' => $featured,
])>
    <div class="relative aspect-[3/4] bg-gradient-to-b from-brand-bg to-brand-tan overflow-hidden">
        <a href="{{ route('products.show', $product->slug) }}" class="absolute inset-0 p-6 flex items-center justify-center">
        @if($image)
            <x-optimized-image
                :path="$image->path"
                :alt="$product->name"
                sizes="(min-width: 1024px) 25vw, (min-width: 768px) 33vw, 50vw"
                class="max-h-full max-w-full group-hover:scale-105 motion-safe:transition-transform motion-safe:duration-500 ease-luxe drop-shadow-lg"
            />
            @else
                <svg class="w-20 h-20 text-brand-text/20" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @endif
        </a>

        @unless($product->isInStock())
            <span class="badge-sold-out">Sold Out</span>
        @elseif($product->sale_price && $salePercent)
            <span class="badge-sale">-{{ $salePercent }}%</span>
        @elseif($product->is_new_arrival)
            <span class="badge-new">New</span>
        @endif

        @if($product->is_limited_edition)
            <span class="badge-limited">Limited</span>
        @endif

        @if($product->isInStock())
            <form action="{{ route('cart.add', $product) }}" method="POST" class="absolute inset-x-3 bottom-3 z-10 translate-y-2 opacity-100 md:opacity-0 md:group-hover:translate-y-0 md:group-hover:opacity-100 motion-safe:transition-all motion-safe:duration-300 ease-luxe">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="quick-add-btn">Add to Bag</button>
            </form>
        @endif
    </div>

    <div @class(['px-5 pb-5 pt-3 text-center', 'md:px-8 md:pb-8' => $featured])>
        <p class="section-label mb-1">{{ $product->brand?->name ?? 'Watch' }}</p>
        <a href="{{ route('products.show', $product->slug) }}" class="block">
            <h3 @class([
                'font-display font-semibold uppercase tracking-wide text-brand-text group-hover:text-brand-text/70 transition line-clamp-2',
                'text-[13px] md:text-sm' => ! $featured,
                'text-base md:text-xl' => $featured,
            ])>{{ $product->name }}</h3>
        </a>
        <div class="mt-2 flex items-center justify-center gap-2 flex-wrap">
            @if($product->sale_price)
                <span class="text-xs text-brand-text/40 line-through tabular-nums">{{ number_format($product->price) }}</span>
                <span class="text-brand-text font-semibold text-base tabular-nums">{{ number_format($product->effective_price) }} {{ config('store.currency_symbol') }}</span>
            @else
                <span class="text-brand-text font-semibold text-base tabular-nums">{{ number_format($product->effective_price) }} {{ config('store.currency_symbol') }}</span>
            @endif
        </div>
    </div>
</div>
