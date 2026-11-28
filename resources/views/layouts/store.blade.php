<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('store.name')) — Luxury Watches</title>
    <meta name="description" content="@yield('meta_description', 'Original luxury watches. Fast delivery, secure payments, and guaranteed authenticity.')">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/elite-store-mark.svg') }}">
    @stack('meta')
    <x-critical-css />
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preload" href="https://fonts.bunny.net/instrument-sans/files/instrument-sans-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="https://fonts.bunny.net/nunito/files/nunito-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    @php $viteCss = Vite::asset('resources/css/app.css'); @endphp
    <link rel="preload" href="{{ $viteCss }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ $viteCss }}"></noscript>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|nunito:400,500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|nunito:400,500,600,700&display=swap" rel="stylesheet"></noscript>
    @vite(['resources/js/app.js'])
    <x-google-analytics />
    @stack('styles')
</head>
<body @class([
    'md:pb-0',
    request()->routeIs('products.show') ? 'pb-36' : 'pb-24',
])>
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[100] focus:bg-brand-primary focus:text-white focus:px-4 focus:py-2 focus:rounded-lg">Skip to content</a>

    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-brand-border">
        <div class="max-w-7xl mx-auto px-5 h-[4.5rem] flex items-center justify-between gap-3 relative">
            <button type="button" class="btn-icon-circle xl:hidden" aria-label="Open menu" data-mobile-nav-toggle>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <a href="{{ route('home') }}" class="store-logo shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded-md" aria-label="{{ config('store.name') }} home">
                <img src="{{ asset('images/elite-store-logo.svg') }}" alt="{{ config('store.name') }}" width="168" height="38" class="h-9 w-auto" decoding="async">
            </a>

            <nav class="hidden xl:flex items-center gap-7 shrink-0 absolute left-1/2 -translate-x-1/2" aria-label="Primary">
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="nav-desktop-link !inline-block">New Arrivals</a>
                <a href="{{ route('products.index') }}" class="nav-desktop-link !inline-block {{ request()->routeIs('products.*') ? '!text-brand-text' : '' }}">Timepieces</a>
                <a href="{{ route('products.index', ['sort' => 'best_selling']) }}" class="nav-desktop-link !inline-block">Best Selling</a>
                <a href="{{ route('contact') }}" class="nav-desktop-link !inline-block">Contact</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <form action="{{ route('products.search') }}" method="GET" class="header-search" role="search">
                    <label for="header-search" class="sr-only">Search watches</label>
                    <input
                        id="header-search"
                        type="search"
                        name="q"
                        value="{{ request('q', request('search')) }}"
                        placeholder="Search…"
                        autocomplete="off"
                    >
                    <button type="submit" aria-label="Search">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/></svg>
                    </button>
                </form>

                <a href="{{ route('products.search') }}" class="btn-icon-circle md:hidden" aria-label="Search watches">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/></svg>
                </a>

                @auth
                    <a href="{{ route('wishlist.index') }}" class="btn-icon-circle hidden sm:flex" aria-label="Favorites">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </a>
                    <a href="{{ route('account.dashboard') }}" class="btn-icon-circle hidden sm:flex" aria-label="My account">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-icon-circle hidden sm:flex" aria-label="Sign in">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>
                @endauth

                <a href="{{ route('cart.index') }}" class="btn-icon-circle relative" aria-label="Shopping bag{{ ($cartCount ?? 0) ? ', '.$cartCount.' items' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    @if($cartCount ?? 0)
                        <span class="absolute -top-1 -right-1 min-w-[1rem] h-4 px-1 bg-brand-primary text-white text-[10px] rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>

        <div id="mobile-nav" class="hidden xl:hidden border-t border-brand-border bg-white px-5 py-4" hidden>
            <nav class="flex flex-col gap-3" aria-label="Mobile">
                <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="font-display text-xs uppercase tracking-heading py-2">New Arrivals</a>
                <a href="{{ route('products.index') }}" class="font-display text-xs uppercase tracking-heading py-2">Timepieces</a>
                <a href="{{ route('products.index', ['sort' => 'best_selling']) }}" class="font-display text-xs uppercase tracking-heading py-2">Best Selling</a>
                <a href="{{ route('contact') }}" class="font-display text-xs uppercase tracking-heading py-2">Contact</a>
                <a href="{{ auth()->check() ? route('account.dashboard') : route('login') }}" class="font-display text-xs uppercase tracking-heading py-2">{{ auth()->check() ? 'Account' : 'Login' }}</a>
            </nav>
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="toast-container" aria-live="polite">
            @if(session('success'))
                <div role="alert" class="toast toast-success">
                    <svg class="w-5 h-5 text-brand-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <p class="flex-1 text-brand-text">{{ session('success') }}</p>
                    <button type="button" data-toast-dismiss class="text-brand-secondary hover:text-brand-text text-lg leading-none" aria-label="Dismiss notification">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="toast toast-error">
                    <p class="flex-1 text-brand-text">{{ session('error') }}</p>
                    <button type="button" data-toast-dismiss class="text-brand-secondary hover:text-brand-text text-lg leading-none" aria-label="Dismiss notification">&times;</button>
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
                    <span class="absolute top-1 right-2 min-w-[0.875rem] h-3.5 px-0.5 bg-brand-primary text-white text-[9px] rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                @endif
                <span class="bottom-nav-label">Bag</span>
            </a>
            <a href="{{ auth()->check() ? route('account.dashboard') : route('login') }}" class="bottom-nav-item {{ request()->routeIs('account.*', 'login', 'register') ? 'active' : '' }}" aria-label="Account" @if(request()->routeIs('account.*')) aria-current="page" @endif>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="bottom-nav-label">Account</span>
            </a>
        </nav>
    @endunless

    <footer class="hidden md:block border-t border-brand-border mt-16 bg-white">
        <div class="newsletter-band">
            <div class="max-w-3xl mx-auto text-center">
                <p class="font-display text-xs uppercase tracking-heading text-white/60 mb-3">Newsletter</p>
                <h2 class="font-display text-xl md:text-2xl uppercase tracking-heading mb-3">Stay informed</h2>
                <p class="text-sm text-white/70 tracking-body mb-8">Get the latest deals and offers.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto">
                    @csrf
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input id="newsletter-email" type="email" name="email" required placeholder="E-mail">
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-4 gap-10">
            <div>
                <p class="mb-4">
                    <img src="{{ asset('images/elite-store-logo.svg') }}" alt="{{ config('store.name') }}" width="168" height="38" class="h-8 w-auto" decoding="async">
                </p>
                <p class="text-sm text-brand-secondary tracking-body leading-relaxed">Original luxury watches with fast delivery, secure payments, and buyer protection.</p>
            </div>
            <div>
                <h4 class="font-display text-xs tracking-heading uppercase text-brand-text mb-4">Shop</h4>
                <ul class="space-y-2.5 text-sm text-brand-secondary tracking-body">
                    <li><a href="{{ route('products.index') }}" class="hover:text-brand-text transition">All Watches</a></li>
                    <li><a href="{{ route('products.index', ['sort' => 'newest']) }}" class="hover:text-brand-text transition">New Arrivals</a></li>
                    <li><a href="{{ route('products.index', ['sort' => 'best_selling']) }}" class="hover:text-brand-text transition">Best Selling</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-display text-xs tracking-heading uppercase text-brand-text mb-4">Policies</h4>
                <ul class="space-y-2.5 text-sm text-brand-secondary tracking-body">
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-text transition">Contact</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-text transition">Refund Policy</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-brand-text transition">Privacy Policy</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-display text-xs tracking-heading uppercase text-brand-text mb-4">A Legacy of Timekeeping</h4>
                <ul class="space-y-2.5 text-sm text-brand-secondary tracking-body">
                    <li>Trusted family-owned retailer</li>
                    <li>Original products guaranteed</li>
                    <li>COD &amp; secure online payments</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-brand-border text-center py-5 text-xs text-brand-secondary tracking-body">
            &copy; {{ date('Y') }} {{ config('store.name') }}
            <span class="mx-3 text-brand-border">|</span>
            Apple Pay · Mastercard · Visa · COD
        </div>
    </footer>

    @stack('scripts')
    <x-analytics-events />
    <script>
        document.querySelector('[data-mobile-nav-toggle]')?.addEventListener('click', () => {
            const nav = document.getElementById('mobile-nav');
            if (!nav) return;
            const open = nav.hasAttribute('hidden');
            nav.toggleAttribute('hidden', !open);
            nav.classList.toggle('hidden', !open);
        });
    </script>
</body>
</html>




























