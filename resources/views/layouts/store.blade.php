<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('store.name')) — Luxury Watches</title>
    <meta name="description" content="@yield('meta_description', 'Precision meets elegance. Premium luxury watches.')">
    @stack('meta')
    <x-critical-css />
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preload" href="https://fonts.bunny.net/inter/files/inter-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="https://fonts.bunny.net/playfair-display/files/playfair-display-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
    @php $viteCss = Vite::asset('resources/css/app.css'); @endphp
    <link rel="preload" href="{{ $viteCss }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ $viteCss }}"></noscript>
    <link href="https://fonts.bunny.net/css?family=inter:400,500|playfair-display:400,600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.bunny.net/css?family=inter:400,500|playfair-display:400,600&display=swap" rel="stylesheet"></noscript>
    @vite(['resources/js/app.js'])
    @stack('styles')
</head>
<body @class([
    'md:pb-0',
    request()->routeIs('products.show') ? 'pb-36' : 'pb-24',
])>
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[100] focus:bg-brand-primary focus:text-white focus:px-4 focus:py-2 focus:rounded-full">Skip to content</a>

    <header class="sticky top-0 z-50 bg-brand-bg/90 backdrop-blur-md border-b border-brand-text/5">
        <div class="max-w-7xl mx-auto px-5 h-16 flex items-center justify-between relative">
            <a href="{{ route('home') }}" class="flex items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-secondary rounded-lg shrink-0" aria-label="{{ config('store.name') }} home">
                <svg class="w-5 h-5 text-brand-secondary" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 5.8 6.3.5-4.8 4.1 1.5 6.2L12 15.9 6.6 18.6l1.5-6.2L3.3 8.3l6.3-.5L12 2z"/></svg>
                <span class="font-display text-lg font-semibold tracking-[0.15em] uppercase text-brand-text">{{ config('store.name') }}</span>
            </a>

            <nav class="hidden lg:flex items-center gap-8 absolute left-1/2 -translate-x-1/2" aria-label="Primary">
                <a href="{{ route('home') }}" class="nav-desktop-link {{ request()->routeIs('home') ? '!text-brand-text' : '' }}">Home</a>
                <a href="{{ route('products.index') }}" class="nav-desktop-link {{ request()->routeIs('products.*') ? '!text-brand-text' : '' }}">Shop</a>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="nav-desktop-link">New Arrivals</a>
                <a href="{{ route('contact') }}" class="nav-desktop-link">Contact</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}" class="btn-icon-circle hidden sm:flex" aria-label="Shop all watches">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 4h18M3 8h18M7 12h10"/></svg>
                </a>
                <a href="{{ route('cart.index') }}" class="btn-icon-circle relative" aria-label="Shopping bag{{ ($cartCount ?? 0) ? ', '.$cartCount.' items' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    @if($cartCount ?? 0)
                        <span class="absolute -top-1 -right-1 min-w-[1rem] h-4 px-1 bg-brand-secondary text-brand-primary text-[10px] rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                    @endif
                </a>
                @auth
                    <a href="{{ route('account.dashboard') }}" class="btn-icon-circle-dark hidden sm:flex" aria-label="My account">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-icon-circle-dark hidden sm:flex" aria-label="Sign in">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="toast-container" aria-live="polite">
            @if(session('success'))
                <div role="alert" class="toast toast-success">
                    <svg class="w-5 h-5 text-brand-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <p class="flex-1 text-brand-text">{{ session('success') }}</p>
                    <button type="button" data-toast-dismiss class="text-brand-text/40 hover:text-brand-text text-lg leading-none" aria-label="Dismiss notification">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="toast toast-error">
                    <p class="flex-1 text-brand-text">{{ session('error') }}</p>
                    <button type="button" data-toast-dismiss class="text-brand-text/40 hover:text-brand-text text-lg leading-none" aria-label="Dismiss notification">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main id="main-content">@yield('content')</main>

    @unless(request()->routeIs('checkout.*'))
        <nav class="bottom-nav" aria-label="Mobile navigation">
            <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}" aria-label="Home" @if(request()->routeIs('home')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="bottom-nav-label">Home</span>
            </a>
            <a href="{{ route('products.index') }}" class="bottom-nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}" aria-label="Shop" @if(request()->routeIs('products.*')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 4h18M3 8h18M7 12h10"/></svg>
                <span class="bottom-nav-label">Shop</span>
            </a>
            <a href="{{ route('cart.index') }}" class="bottom-nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }} relative" aria-label="Bag{{ ($cartCount ?? 0) ? ', '.$cartCount.' items' : '' }}" @if(request()->routeIs('cart.*')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                @if($cartCount ?? 0)
                    <span class="absolute top-1 right-2 min-w-[0.875rem] h-3.5 px-0.5 bg-brand-secondary text-brand-primary text-[9px] rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                @endif
                <span class="bottom-nav-label">Bag</span>
            </a>
            <a href="{{ auth()->check() ? route('account.dashboard') : route('login') }}" class="bottom-nav-item {{ request()->routeIs('account.*', 'login', 'register') ? 'active' : '' }}" aria-label="Account" @if(request()->routeIs('account.*')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="bottom-nav-label">Account</span>
            </a>
        </nav>
    @endunless

    <footer class="hidden md:block bg-brand-primary text-white/70 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-14 grid grid-cols-4 gap-8">
            <div>
                <p class="font-display text-xl text-brand-secondary tracking-widest uppercase mb-3">{{ config('store.name') }}</p>
                <p class="text-sm leading-relaxed">Tradition shaped through master craftsmanship, precision and timeless elegance.</p>
            </div>
            <div>
                <h4 class="text-white text-xs tracking-widest uppercase mb-4">Shop</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('products.index') }}" class="hover:text-brand-secondary transition">All Watches</a></li>
                    <li><a href="{{ route('products.index', ['sort' => 'newest']) }}" class="hover:text-brand-secondary transition">New Arrivals</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white text-xs tracking-widest uppercase mb-4">Support</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-secondary transition">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white text-xs tracking-widest uppercase mb-4">Newsletter</h4>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                    @csrf
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input id="newsletter-email" type="email" name="email" required placeholder="Email" class="flex-1 bg-white/10 border border-white/10 rounded-full px-4 py-2 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-brand-secondary">
                    <button type="submit" class="bg-brand-secondary text-brand-primary px-5 py-2 rounded-full text-sm font-semibold hover:opacity-90 transition">Join</button>
                </form>
            </div>
        </div>
        <div class="border-t border-white/10 text-center py-5 text-xs">&copy; {{ date('Y') }} {{ config('store.name') }}</div>
    </footer>

    @stack('scripts')
</body>
</html>
