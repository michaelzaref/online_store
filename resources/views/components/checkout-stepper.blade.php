@props(['step' => 1])

@php
    $steps = [
        1 => ['label' => 'Bag', 'route' => route('cart.index')],
        2 => ['label' => 'Details', 'route' => route('checkout.index')],
        3 => ['label' => 'Payment', 'route' => null],
    ];
@endphp

<nav aria-label="Checkout progress" class="flex items-center justify-center gap-2 md:gap-6 mb-8">
    @foreach($steps as $num => $data)
        @if($num > 1)
            <span class="w-6 md:w-10 h-px {{ $num <= $step ? 'bg-brand-secondary' : 'bg-brand-text/15' }}" aria-hidden="true"></span>
        @endif
        <div class="flex flex-col items-center gap-1">
            @if($data['route'] && $num < $step)
                <a href="{{ $data['route'] }}" class="text-[10px] md:text-xs tracking-[0.15em] uppercase text-brand-secondary hover:underline">{{ $data['label'] }}</a>
            @else
                <span @class([
                    'text-[10px] md:text-xs tracking-[0.15em] uppercase',
                    'text-brand-text font-semibold border-b-2 border-brand-secondary pb-0.5' => $num === $step,
                    'text-brand-secondary' => $num < $step,
                    'text-brand-text/40' => $num > $step,
                ])>{{ $data['label'] }}</span>
            @endif
        </div>
    @endforeach
</nav>
