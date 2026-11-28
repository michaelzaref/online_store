@extends('layouts.store')

@section('title', 'Shop')

@section('content')
@php
    $brandName = collect($filterOptions['brands'] ?? [])->firstWhere('slug', $filters['brand'] ?? '')?->name;
    $hasFilters = collect($filters)->filter()->isNotEmpty();
@endphp

{{-- Catalog header — Azzam-style --}}
<div class="catalog-hero">
    <div class="max-w-7xl mx-auto">
        <p class="font-display text-xs uppercase tracking-heading text-white/50 mb-3">Timepieces</p>
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <h1 class="font-display text-3xl md:text-4xl lg:text-5xl font-normal uppercase tracking-heading">All Watches</h1>
            <p class="text-white/60 text-sm tracking-body">{{ $products->total() }} {{ Str::plural('timepiece', $products->total()) }}</p>
        </div>
    </div>
</div>

{{-- Horizontal filter bar --}}
<div class="catalog-filter-bar">
    <div class="max-w-7xl mx-auto px-5 py-4">
        <form method="GET" class="flex flex-col lg:flex-row lg:items-center gap-3">
            <div class="flex flex-wrap items-center gap-2 flex-1">
                <label class="filter-pill cursor-text">
                    <svg class="w-4 h-4 text-brand-text/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search watches..." class="bg-transparent border-0 p-0 text-sm focus:ring-0 w-32 md:w-44">
                </label>

                <label class="filter-pill">
                    <span class="text-brand-text/40 text-xs hidden sm:inline">Brand</span>
                    <select name="brand" class="bg-transparent border-0 p-0 text-sm focus:ring-0 cursor-pointer">
                        <option value="">All Brands</option>
                        @foreach($filterOptions['brands'] as $brand)
                            <option value="{{ $brand->slug }}" @selected(($filters['brand'] ?? '') === $brand->slug)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="filter-pill">
                    <span class="text-brand-text/40 text-xs hidden sm:inline">Sort</span>
                    <select name="sort" class="bg-transparent border-0 p-0 text-sm focus:ring-0 cursor-pointer">
                        @foreach(['newest' => 'Newest', 'price_asc' => 'Price ↑', 'price_desc' => 'Price ↓', 'best_selling' => 'Best Selling'] as $val => $label)
                            <option value="{{ $val }}" @selected($sort === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="btn-primary text-sm py-2.5 px-6">Apply</button>
            </div>
        </form>

        @if($hasFilters)
            <div class="flex flex-wrap items-center gap-2 mt-3 pt-3 border-t border-brand-text/5">
                <span class="text-xs text-brand-text/40 uppercase tracking-widest mr-1">Active:</span>
                @if(!empty($filters['search']))
                    <a href="{{ route('products.index', collect($filters)->except('search')->merge(['sort' => $sort])->filter()->all()) }}" class="filter-chip">
                        Search: {{ $filters['search'] }} <span aria-hidden="true">&times;</span>
                    </a>
                @endif
                @if($brandName)
                    <a href="{{ route('products.index', collect($filters)->except('brand')->merge(['sort' => $sort])->filter()->all()) }}" class="filter-chip">
                        {{ $brandName }} <span aria-hidden="true">&times;</span>
                    </a>
                @endif
                <a href="{{ route('products.index') }}" class="text-xs text-brand-text/50 hover:text-brand-text ml-2 underline-offset-2 hover:underline">Clear all</a>
            </div>
        @endif
    </div>
</div>

<div class="max-w-7xl mx-auto px-5 py-10 md:py-14">
    @if($products->isEmpty())
        <div class="card-luxury p-16 text-center max-w-lg mx-auto">
            <svg class="w-16 h-16 mx-auto text-brand-text/20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-brand-text/60 mb-6">No watches match your filters.</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Clear Filters</a>
        </div>
    @else
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="mt-12">{{ $products->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
@if(config('analytics.measurement_id') && !empty($filters['search']))
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof gaEvent !== 'function') return;
    gaEvent('search', { search_term: @json($filters['search']) });
});
</script>
@endif
@endpush
