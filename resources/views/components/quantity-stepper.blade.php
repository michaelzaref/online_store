@props(['item', 'formAction'])

<form action="{{ $formAction }}" method="POST" class="qty-stepper" data-qty-form>
    @csrf @method('PATCH')
    <button type="button" class="qty-btn" aria-label="Decrease quantity for {{ $item->product->name }}" data-qty-minus>&minus;</button>
    <span class="qty-value tabular-nums" aria-live="polite">{{ $item->quantity }}</span>
    <input type="hidden" name="quantity" value="{{ $item->quantity }}" data-qty-input min="1" max="{{ $item->product->stock_quantity }}">
    <button type="button" class="qty-btn" aria-label="Increase quantity for {{ $item->product->name }}" data-qty-plus>&plus;</button>
</form>
