@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-5 py-8 pb-28 md:pb-8">
    <p class="section-label">Secure Checkout</p>
    <h1 class="section-title mb-4">Checkout</h1>

    <x-checkout-stepper :step="2" />

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        <div class="lg:col-span-2 space-y-6">
            @guest
                <div class="card-luxury p-6">
                    <h3 class="section-label mb-4">Guest Information</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <label for="guest_name" class="sr-only">Full name</label>
                        <input id="guest_name" type="text" name="guest_name" placeholder="Full Name" required class="input-field col-span-2 rounded-full">
                        <label for="guest_email" class="sr-only">Email</label>
                        <input id="guest_email" type="email" name="guest_email" placeholder="Email" required class="input-field col-span-2 rounded-full">
                    </div>
                </div>
            @endguest

            @foreach(['billing' => 'Billing Address', 'shipping' => 'Shipping Address'] as $type => $label)
                <div class="card-luxury p-6">
                    <h3 class="section-label mb-4">{{ $label }}</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" name="{{ $type }}_address[first_name]" placeholder="First Name" required class="input-field rounded-full" aria-label="{{ $label }} first name">
                        <input type="text" name="{{ $type }}_address[last_name]" placeholder="Last Name" required class="input-field rounded-full" aria-label="{{ $label }} last name">
                        <input type="tel" name="{{ $type }}_address[phone]" placeholder="Phone" required class="input-field col-span-2 rounded-full" aria-label="{{ $label }} phone">
                        <input type="text" name="{{ $type }}_address[address_line_1]" placeholder="Address" required class="input-field col-span-2 rounded-full" aria-label="{{ $label }} street address">
                        <input type="text" name="{{ $type }}_address[city]" placeholder="City" required class="input-field rounded-full" aria-label="{{ $label }} city">
                        <input type="text" name="{{ $type }}_address[postal_code]" placeholder="Postal Code" required class="input-field rounded-full" aria-label="{{ $label }} postal code">
                        <input type="text" name="{{ $type }}_address[country]" value="EG" placeholder="Country (EG)" required class="input-field col-span-2 rounded-full" aria-label="{{ $label }} country">
                    </div>
                </div>
            @endforeach

            <div class="card-luxury p-6">
                <h3 class="section-label mb-2">Delivery Option</h3>
                <p class="text-sm text-brand-text/60 mb-4">Delivery is arranged manually after you place your order.</p>
                @foreach($shippingMethods as $method)
                    <label class="flex items-center gap-3 p-4 rounded-2xl border border-brand-text/10 mb-2 cursor-pointer hover:border-brand-secondary/40 transition has-[:checked]:border-brand-secondary has-[:checked]:bg-brand-secondary/5">
                        <input type="radio" name="shipping_method_id" value="{{ $method->id }}" required {{ $loop->first ? 'checked' : '' }} class="text-brand-primary focus:ring-brand-secondary">
                        <div class="flex-1">
                            <span class="font-medium">{{ $method->name }}</span>
                            @if($method->description)<p class="text-sm text-brand-text/60">{{ $method->description }}</p>@endif
                        </div>
                        <span class="price-badge text-sm">{{ number_format($method->base_rate) }} {{ config('store.currency_symbol') }}</span>
                    </label>
                @endforeach
            </div>

            <div class="card-luxury p-6 border-brand-accent/30 bg-brand-accent/5">
                <h3 class="font-semibold mb-2 text-brand-accent">Cash on Delivery</h3>
                <p class="text-sm text-brand-text/70">Pay in cash when your order arrives. No online payment required.</p>
            </div>

            <div class="card-luxury p-6">
                <label class="flex items-center gap-2 mb-3 cursor-pointer">
                    <input type="checkbox" name="gift_wrap" value="1" class="rounded text-brand-primary focus:ring-brand-secondary">
                    <span class="text-sm">Add gift wrapping</span>
                </label>
                <textarea name="gift_message" rows="2" placeholder="Gift message (optional)" class="input-field w-full text-sm mb-3 rounded-2xl" aria-label="Gift message"></textarea>
                <textarea name="notes" rows="2" placeholder="Order notes (optional)" class="input-field w-full text-sm rounded-2xl" aria-label="Order notes"></textarea>
            </div>
        </div>

        <div class="card-luxury p-6 h-fit lg:sticky lg:top-24">
            <h3 class="section-label mb-4">Order Summary</h3>
            @foreach($cart->items as $item)
                <div class="flex justify-between text-sm mb-2 gap-2">
                    <span class="truncate">{{ $item->product->name }} × {{ $item->quantity }}</span>
                    <span class="flex-shrink-0 tabular-nums">{{ number_format($item->total()) }}</span>
                </div>
            @endforeach
            <div class="border-t border-brand-text/10 pt-3 mt-3 space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-brand-text/60">Subtotal</span><span class="tabular-nums">{{ number_format($totals['subtotal']) }}</span></div>
                @if($totals['discount'] > 0)
                    <div class="flex justify-between text-brand-accent"><span>Discount</span><span class="tabular-nums">-{{ number_format($totals['discount']) }}</span></div>
                @endif
            </div>
            <button type="submit" class="w-full btn-primary mt-6">Place Order — Cash on Delivery</button>
            <p class="text-xs text-brand-text/50 text-center mt-3">Step 3: Payment collected at delivery</p>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@if(config('analytics.measurement_id'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof gaEvent !== 'function') return;
    gaEvent('begin_checkout', {
        currency: @json(config('store.currency')),
        value: {{ (float) $totals['total'] }},
        items: @json($cart->items->map(fn ($item) => [
            'item_id' => (string) $item->product_id,
            'item_name' => $item->product->name,
            'price' => (float) $item->price,
            'quantity' => (int) $item->quantity,
        ])->values()),
    });
});
</script>
@endif
@endpush
