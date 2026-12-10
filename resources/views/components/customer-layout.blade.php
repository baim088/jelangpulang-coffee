<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title ?? 'JelangPulang - Satu gelas sebelum arah pulang' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-cream-100 font-body text-ink antialiased flex flex-col min-h-screen overflow-x-clip">
    @php
        $isCustomerUser = auth()->check() && auth()->user()->role === 'user';
        $brandHomeUrl = $isCustomerUser ? route('customer.profile') : route('home');
        $isHomeLanding = request()->routeIs('home') && !$isCustomerUser;
    @endphp
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2.5 focus:rounded-full focus:bg-coffee-800 focus:text-surface focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    <header @if($isHomeLanding)
                x-data="{ scrolled: false, mobileMenuOpen: false }"
                x-init="scrolled = window.scrollY > 40"
                @scroll.window="scrolled = window.scrollY > 40"
                @keydown.escape.window="mobileMenuOpen = false"
                :class="(scrolled || mobileMenuOpen) ? 'bg-surface border-b border-beige-200 shadow-card' : 'bg-cream-100/60 backdrop-blur-md border-b border-transparent'"
                class="fixed top-0 left-0 right-0 z-50 transition-colors duration-200 motion-reduce:transition-none"
            @else
                x-data="{ mobileMenuOpen: false }"
                @keydown.escape.window="mobileMenuOpen = false"
                class="fixed top-0 left-0 right-0 z-50 bg-surface border-b border-beige-200 shadow-card"
            @endif>
        <div class="h-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 sm:gap-4">
            <a href="{{ $brandHomeUrl }}" class="inline-flex items-center min-h-11 rounded-lg shrink-0">
                <img src="{{ asset('images/logo.webp') }}" alt="JelangPulang" width="888" height="248" class="h-8 sm:h-10 lg:h-11 w-auto object-contain">
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6">
                @if($isCustomerUser)
                    <a href="{{ route('customer.profile') }}"
                       @if(request()->routeIs('customer.profile*')) aria-current="page" @endif
                       class="inline-flex items-center min-h-11 text-sm font-medium border-b-2 transition-colors motion-reduce:transition-none {{ request()->routeIs('customer.profile*') ? 'text-coffee-800 font-semibold border-coffee-800' : 'text-ink-secondary border-transparent hover:text-coffee-800' }}">
                        Beranda Akun
                    </a>
                    <a href="{{ route('catalog.index') }}"
                       @if(request()->routeIs('catalog.*')) aria-current="page" @endif
                       class="inline-flex items-center min-h-11 text-sm font-medium border-b-2 transition-colors motion-reduce:transition-none {{ request()->routeIs('catalog.*') ? 'text-coffee-800 font-semibold border-coffee-800' : 'text-ink-secondary border-transparent hover:text-coffee-800' }}">
                        Katalog Menu
                    </a>
                    <a href="{{ route('order.history') }}"
                       @if(request()->routeIs('order.history')) aria-current="page" @endif
                       class="inline-flex items-center min-h-11 text-sm font-medium border-b-2 transition-colors motion-reduce:transition-none {{ request()->routeIs('order.history') ? 'text-coffee-800 font-semibold border-coffee-800' : 'text-ink-secondary border-transparent hover:text-coffee-800' }}">
                        Riwayat Pesanan
                    </a>
                @else
                    @php
                        $guestLinkBase = $isHomeLanding
                            ? 'text-coffee-950/85 border-transparent hover:text-coffee-950'
                            : 'text-ink-secondary border-transparent hover:text-coffee-800';
                    @endphp
                    <a href="{{ route('home') }}"
                       @if(request()->routeIs('home')) aria-current="page" @endif
                       class="inline-flex items-center min-h-11 text-sm font-medium border-b-2 transition-colors motion-reduce:transition-none {{ request()->routeIs('home') ? 'text-coffee-950 font-semibold border-coffee-800' : $guestLinkBase }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}"
                       @if(request()->routeIs('catalog.*')) aria-current="page" @endif
                       class="inline-flex items-center min-h-11 text-sm font-medium border-b-2 transition-colors motion-reduce:transition-none {{ request()->routeIs('catalog.*') ? 'text-coffee-800 font-semibold border-coffee-800' : $guestLinkBase }}">
                        Katalog Menu
                    </a>
                    <a href="{{ route('about') }}"
                       @if(request()->routeIs('about')) aria-current="page" @endif
                       class="inline-flex items-center min-h-11 text-sm font-medium border-b-2 transition-colors motion-reduce:transition-none {{ request()->routeIs('about') ? 'text-coffee-800 font-semibold border-coffee-800' : $guestLinkBase }}">
                        Tentang Kami
                    </a>
                    <a href="{{ route('contact') }}"
                       @if(request()->routeIs('contact')) aria-current="page" @endif
                       class="inline-flex items-center min-h-11 text-sm font-medium border-b-2 transition-colors motion-reduce:transition-none {{ request()->routeIs('contact') ? 'text-coffee-800 font-semibold border-coffee-800' : $guestLinkBase }}">
                        Kontak
                    </a>
                @endif
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @php $cartCount = app(\App\Services\CartService::class)->count(); @endphp
                <a href="{{ route('cart.index') }}"
                   x-data="{ cartCount: {{ $cartCount }} }"
                   @cart-updated.window="cartCount = $event.detail.count"
                   :aria-label="'Lihat keranjang belanja (' + cartCount + ' item)'"
                   aria-label="Lihat keranjang belanja ({{ $cartCount }} item)"
                   class="relative min-h-11 min-w-11 px-2.5 rounded-full bg-cream-100 hover:bg-beige-200 active:bg-beige-300 transition-colors motion-reduce:transition-none inline-flex items-center justify-center text-coffee-800">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                        <path d="M3 6h18" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                    <span @if($cartCount === 0) x-cloak @endif
                          x-show="cartCount > 0"
                          x-text="cartCount"
                          class="absolute -top-1 -right-1 min-w-5 h-5 px-1.5 rounded-full bg-coffee-800 text-surface text-[11px] font-semibold inline-flex items-center justify-center tabular-nums">
                        {{ $cartCount }}
                    </span>
                </a>

                @auth
                    <div x-data="{ openDropdown: false }" @keydown.escape.window="openDropdown = false" class="relative pl-2 border-l border-beige-200">
                        <button type="button"
                                @click="openDropdown = !openDropdown"
                                :aria-expanded="openDropdown.toString()"
                                aria-haspopup="true"
                                aria-label="Menu akun {{ auth()->user()->name }}"
                                class="min-h-11 min-w-11 flex items-center gap-2 px-1.5 py-1 rounded-full hover:bg-cream-100 active:bg-beige-200 transition-colors motion-reduce:transition-none">
                            <span class="w-8 h-8 rounded-full bg-coffee-800 text-surface flex items-center justify-center font-heading font-semibold text-sm shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden sm:flex flex-col text-left">
                                <span class="text-xs font-semibold text-coffee-950 truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                                @if(!$isCustomerUser)
                                    <span class="text-[11px] text-ink-secondary capitalize leading-tight">{{ auth()->user()->role }}</span>
                                @endif
                            </span>
                            <svg class="w-4 h-4 text-ink-secondary transition-transform motion-reduce:transition-none" :class="openDropdown ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-cloak
                             x-show="openDropdown"
                             @click.away="openDropdown = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                             class="absolute right-0 top-full mt-2 w-64 rounded-card bg-surface shadow-dropdown border border-beige-200 py-2 z-50">

                            <div class="px-4 py-3 border-b border-beige-200 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-coffee-800 text-surface flex items-center justify-center font-heading font-semibold text-base shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-ink-secondary truncate">{{ auth()->user()->email }}</p>
                                    @if(!$isCustomerUser)
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[11px] font-medium capitalize bg-beige-200 text-coffee-950">
                                            {{ auth()->user()->role }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="py-1">
                                @if($isCustomerUser)
                                    <a href="{{ route('customer.profile') }}" class="flex items-center gap-2.5 px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 transition-colors">
                                        <svg class="w-4 h-4 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect width="7" height="9" x="3" y="3" rx="1" />
                                            <rect width="7" height="5" x="14" y="3" rx="1" />
                                            <rect width="7" height="9" x="14" y="12" rx="1" />
                                            <rect width="7" height="5" x="3" y="16" rx="1" />
                                        </svg>
                                        <span>Beranda Akun</span>
                                    </a>

                                    <a href="{{ route('customer.profile') }}?modal=profile" class="flex items-center gap-2.5 px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 transition-colors">
                                        <svg class="w-4 h-4 text-ink-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                            <circle cx="12" cy="7" r="4" />
                                        </svg>
                                        <span>Edit Profil</span>
                                    </a>

                                    <a href="{{ route('customer.profile') }}?modal=password" class="flex items-center gap-2.5 px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 transition-colors">
                                        <svg class="w-4 h-4 text-ink-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                        </svg>
                                        <span>Ganti Kata Sandi</span>
                                    </a>

                                    <a href="{{ route('customer.profile') }}?modal=delete" class="flex items-center gap-2.5 px-4 min-h-11 text-xs font-medium text-danger hover:bg-cream-100 transition-colors">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18" />
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            <line x1="10" x2="10" y1="11" y2="17" />
                                            <line x1="14" x2="14" y1="11" y2="17" />
                                        </svg>
                                        <span>Hapus Akun</span>
                                    </a>
                                @else
                                    <div class="px-4 py-1.5 text-xs font-semibold text-ink-secondary">
                                        Operasional Kedai
                                    </div>
                                    @if(auth()->user()->isKasir())
                                        <a href="{{ route('kasir.antrean') }}" class="flex items-center gap-2.5 px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 transition-colors">
                                            <svg class="w-4 h-4 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                                <path d="M8 7h8" />
                                                <path d="M8 11h8" />
                                                <path d="M8 15h5" />
                                            </svg>
                                            <span>Antrean Pesanan Masuk</span>
                                        </a>
                                        <a href="{{ route('kasir.pos') }}" class="flex items-center gap-2.5 px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 transition-colors">
                                            <svg class="w-4 h-4 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect width="20" height="14" x="2" y="5" rx="2" />
                                                <line x1="2" x2="22" y1="10" y2="10" />
                                            </svg>
                                            <span>POS / Walk-in</span>
                                        </a>
                                        <a href="{{ route('kasir.rekap') }}" class="flex items-center gap-2.5 px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 transition-colors">
                                            <svg class="w-4 h-4 text-ink-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect width="16" height="20" x="4" y="2" rx="2" />
                                                <line x1="8" x2="16" y1="6" y2="6" />
                                                <path d="M8 10h.01" />
                                                <path d="M12 10h.01" />
                                                <path d="M16 10h.01" />
                                                <path d="M8 14h.01" />
                                                <path d="M12 14h.01" />
                                                <path d="M16 14h.01" />
                                                <path d="M8 18h.01" />
                                                <path d="M12 18h.01" />
                                                <path d="M16 18h.01" />
                                            </svg>
                                            <span>Rekap Shift</span>
                                        </a>
                                    @elseif(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 min-h-11 text-xs font-medium text-ink hover:bg-cream-100 transition-colors">
                                            <svg class="w-4 h-4 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect width="7" height="9" x="3" y="3" rx="1" />
                                                <rect width="7" height="5" x="14" y="3" rx="1" />
                                                <rect width="7" height="9" x="14" y="12" rx="1" />
                                                <rect width="7" height="5" x="3" y="16" rx="1" />
                                            </svg>
                                            <span>Panel Admin</span>
                                        </a>
                                    @endif
                                @endif
                            </div>

                            <div class="border-t border-beige-200 pt-1 mt-1">
                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 min-h-11 text-xs text-danger font-semibold hover:bg-cream-100 transition-colors text-left">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                            <polyline points="16 17 21 12 16 7" />
                                            <line x1="21" x2="9" y1="12" y2="12" />
                                        </svg>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-2">
                        <a href="/login" class="inline-flex items-center justify-center min-h-11 font-semibold text-xs px-3.5 sm:px-4 rounded-full border border-coffee-800 text-coffee-800 hover:bg-cream-100 active:bg-beige-200 transition-colors motion-reduce:transition-none">
                            Masuk
                        </a>
                        <a href="/register" class="hidden sm:inline-flex items-center justify-center min-h-11 font-semibold text-xs px-4 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none">
                            Daftar
                        </a>
                    </div>
                @endauth

                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="customer-mobile-drawer"
                        aria-label="Menu navigasi"
                        class="md:hidden min-h-11 min-w-11 rounded-full bg-cream-100 hover:bg-beige-200 active:bg-beige-300 text-coffee-950 inline-flex items-center justify-center transition-colors motion-reduce:transition-none shrink-0">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" x2="20" y1="6" y2="6" />
                        <line x1="4" x2="20" y1="12" y2="12" />
                        <line x1="4" x2="20" y1="18" y2="18" />
                    </svg>
                    <svg x-cloak x-show="mobileMenuOpen" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="customer-mobile-drawer"
             x-cloak
             x-show="mobileMenuOpen"
             @click.away="mobileMenuOpen = false"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="md:hidden border-t border-beige-200 bg-surface shadow-dropdown px-4 py-4 space-y-2">
            <nav aria-label="Menu navigasi seluler" class="flex flex-col gap-1">
                @if($isCustomerUser)
                    <a href="{{ route('customer.profile') }}" @click="mobileMenuOpen = false"
                       class="min-h-11 px-3.5 rounded-input flex items-center text-sm {{ request()->routeIs('customer.profile*') ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                        Beranda Akun
                    </a>
                    <a href="{{ route('catalog.index') }}" @click="mobileMenuOpen = false"
                       class="min-h-11 px-3.5 rounded-input flex items-center text-sm {{ request()->routeIs('catalog.*') ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                        Katalog Menu
                    </a>
                    <a href="{{ route('order.history') }}" @click="mobileMenuOpen = false"
                       class="min-h-11 px-3.5 rounded-input flex items-center text-sm {{ request()->routeIs('order.history') ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                        Riwayat Pesanan
                    </a>
                @else
                    <a href="{{ route('home') }}" @click="mobileMenuOpen = false"
                       class="min-h-11 px-3.5 rounded-input flex items-center text-sm {{ request()->routeIs('home') ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}" @click="mobileMenuOpen = false"
                       class="min-h-11 px-3.5 rounded-input flex items-center text-sm {{ request()->routeIs('catalog.*') ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                        Katalog Menu
                    </a>
                    <a href="{{ route('about') }}" @click="mobileMenuOpen = false"
                       class="min-h-11 px-3.5 rounded-input flex items-center text-sm {{ request()->routeIs('about') ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                        Tentang Kami
                    </a>
                    <a href="{{ route('contact') }}" @click="mobileMenuOpen = false"
                       class="min-h-11 px-3.5 rounded-input flex items-center text-sm {{ request()->routeIs('contact') ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                        Kontak
                    </a>
                @endif
            </nav>

            @guest
                <div class="pt-3 border-t border-beige-200 grid grid-cols-2 gap-2">
                    <a href="/login" class="min-h-11 px-4 rounded-full border border-coffee-800 text-coffee-800 text-xs font-semibold inline-flex items-center justify-center hover:bg-cream-100">
                        Masuk
                    </a>
                    <a href="/register" class="min-h-11 px-4 rounded-full bg-coffee-800 text-surface text-xs font-semibold inline-flex items-center justify-center hover:bg-coffee-950">
                        Daftar Akun
                    </a>
                </div>
            @endguest
        </div>
    </header>

    <div class="fixed top-24 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4 pointer-events-none space-y-2">
        <x-toast-flash />
        <div x-data="{
                show: false,
                type: 'success',
                message: '',
                timer: null,
                delay() { return this.type === 'error' ? 5000 : 4000; },
                schedule() {
                    clearTimeout(this.timer);
                    if (this.show) this.timer = setTimeout(() => this.show = false, this.delay());
                },
                pause() { clearTimeout(this.timer); }
             }"
             @toast-notify.window="
                type = $event.detail?.type || 'success';
                message = $event.detail?.message || '';
                show = Boolean(message);
                schedule();
             "
             @mouseenter="pause()"
             @mouseleave="schedule()"
             x-cloak
             x-show="show"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             :role="type === 'error' ? 'alert' : 'status'"
             aria-live="polite"
             :class="type === 'error' ? 'bg-danger text-surface' : 'bg-success text-surface'"
             class="p-3.5 pl-4 rounded-card shadow-dropdown flex items-center gap-3 pointer-events-auto">
            <svg x-show="type !== 'error'" class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="m9 12 2 2 4-4" />
            </svg>
            <svg x-show="type === 'error'" class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" x2="12" y1="8" y2="12" />
                <line x1="12" x2="12.01" y1="16" y2="16" />
            </svg>
            <span class="text-sm font-medium flex-1" x-text="message"></span>
            <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="min-h-11 min-w-11 -mr-1.5 rounded-full inline-flex items-center justify-center hover:bg-coffee-950/15 transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    </div>

    <main id="main-content" class="flex-1 w-full {{ $isHomeLanding ? 'pt-0' : 'pt-20 pb-20 md:pb-0' }}">
        {{ $slot }}
    </main>

    <nav aria-label="Navigasi seluler" class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-surface border-t border-beige-200 px-2 pt-1 pb-[max(0.25rem,env(safe-area-inset-bottom))] flex items-center justify-around shadow-dropdown">
        @if($isCustomerUser)
            <a href="{{ route('customer.profile') }}"
               @if(request()->routeIs('customer.profile*')) aria-current="page" @endif
               class="min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('customer.profile*') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                </svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('catalog.index') }}"
               @if(request()->routeIs('catalog.*')) aria-current="page" @endif
               class="min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('catalog.*') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 2v2" />
                    <path d="M14 2v2" />
                    <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                    <path d="M6 2v2" />
                </svg>
                <span>Katalog</span>
            </a>
            <a href="{{ route('cart.index') }}"
               x-data="{ cartCount: {{ $cartCount }} }"
               @cart-updated.window="cartCount = $event.detail.count"
               @if(request()->routeIs('cart.*')) aria-current="page" @endif
               :aria-label="'Keranjang belanja (' + cartCount + ' item)'"
               aria-label="Keranjang belanja ({{ $cartCount }} item)"
               class="relative min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('cart.*') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                    <path d="M3 6h18" />
                    <path d="M16 10a4 4 0 0 1-8 0" />
                </svg>
                <span>Keranjang</span>
                <span @if($cartCount === 0) x-cloak @endif
                      x-show="cartCount > 0"
                      x-text="cartCount"
                      class="absolute top-0.5 right-1 min-w-4 h-4 px-1 rounded-full bg-coffee-800 text-surface text-[10px] inline-flex items-center justify-center font-semibold tabular-nums">
                    {{ $cartCount }}
                </span>
            </a>
            <a href="{{ route('order.history') }}"
               @if(request()->routeIs('order.history')) aria-current="page" @endif
               class="min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('order.history') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                    <path d="M8 7h8" />
                    <path d="M8 11h8" />
                    <path d="M8 15h5" />
                </svg>
                <span>Riwayat</span>
            </a>
        @else
            <a href="{{ route('home') }}"
               @if(request()->routeIs('home')) aria-current="page" @endif
               class="min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('home') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                </svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('catalog.index') }}"
               @if(request()->routeIs('catalog.*')) aria-current="page" @endif
               class="min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('catalog.*') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 2v2" />
                    <path d="M14 2v2" />
                    <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                    <path d="M6 2v2" />
                </svg>
                <span>Katalog</span>
            </a>
            <a href="{{ route('cart.index') }}"
               x-data="{ cartCount: {{ $cartCount }} }"
               @cart-updated.window="cartCount = $event.detail.count"
               @if(request()->routeIs('cart.*')) aria-current="page" @endif
               :aria-label="'Keranjang belanja (' + cartCount + ' item)'"
               aria-label="Keranjang belanja ({{ $cartCount }} item)"
               class="relative min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('cart.*') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                    <path d="M3 6h18" />
                    <path d="M16 10a4 4 0 0 1-8 0" />
                </svg>
                <span>Keranjang</span>
                <span @if($cartCount === 0) x-cloak @endif
                      x-show="cartCount > 0"
                      x-text="cartCount"
                      class="absolute top-0.5 right-1 min-w-4 h-4 px-1 rounded-full bg-coffee-800 text-surface text-[10px] inline-flex items-center justify-center font-semibold tabular-nums">
                    {{ $cartCount }}
                </span>
            </a>
            <a href="{{ route('about') }}"
               @if(request()->routeIs('about')) aria-current="page" @endif
               class="min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('about') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 7v14" />
                    <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                </svg>
                <span>Tentang</span>
            </a>
            <a href="{{ route('contact') }}"
               @if(request()->routeIs('contact')) aria-current="page" @endif
               class="min-h-11 min-w-11 px-2 py-1 flex flex-col items-center justify-center gap-0.5 rounded-lg text-[11px] {{ request()->routeIs('contact') ? 'text-coffee-800 font-semibold' : 'text-ink-secondary hover:text-coffee-800' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
                <span>Kontak</span>
            </a>
        @endif
    </nav>

    @php
        $footerTagline = \App\Models\StoreSetting::get('store_tagline', 'Satu gelas sebelum arah pulang.');
        $footerDescription = \App\Models\StoreSetting::get('store_description', 'Kedai kopi artisanal sore hari, jeda transisi antara hiruk-pikuk aktivitas dan kenyamanan rumah.');
        $footerHours = \App\Models\StoreSetting::get('store_hours', '15:00 - 22:00 WIB');
        $footerAddress = \App\Models\StoreSetting::get('store_address', 'Jl. Sultan Hasanuddin Dalam No. 12, Melawai, Kebayoran Baru, Jakarta Selatan 12160');
        $footerPhone = \App\Models\StoreSetting::get('store_phone', '087778417496');
        $footerEmail = \App\Models\StoreSetting::get('store_email', 'halo@jelangpulang.id');
        $footerWaDigits = preg_replace('/\D+/', '', $footerPhone);
        if (str_starts_with($footerWaDigits, '0')) {
            $footerWaDigits = '62' . substr($footerWaDigits, 1);
        }
    @endphp
    <footer class="bg-surface border-t border-beige-200 pt-12 pb-24 md:pb-12 {{ $isHomeLanding ? 'mt-0' : 'mt-16' }} text-ink">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12">
            <div class="md:col-span-5 space-y-3">
                <a href="{{ $brandHomeUrl }}" class="inline-flex items-center min-h-11 rounded-lg">
                    <img src="{{ asset('images/logo.webp') }}" alt="JelangPulang Coffee" width="888" height="248" loading="lazy" decoding="async" class="h-9 w-auto object-contain">
                </a>
                <p class="font-heading text-base font-medium text-coffee-950">{{ $footerTagline }}</p>
                <p class="text-sm text-ink-secondary leading-relaxed max-w-md">
                    {{ $footerDescription }}
                </p>
                <div class="pt-1">
                    <p class="text-xs font-semibold text-coffee-700">Jam Operasional</p>
                    <p class="text-sm text-ink">Senin - Minggu: {{ $footerHours }}</p>
                </div>
            </div>

            <div class="md:col-span-3 space-y-2.5">
                <h2 class="font-heading text-base font-semibold text-coffee-950">Navigasi</h2>
                <ul class="space-y-1 md:space-y-1.5 text-sm">
                    @if($isCustomerUser)
                        <li><a href="{{ route('customer.profile') }}" class="inline-flex items-center py-1.5 md:py-0.5 text-ink-secondary hover:text-coffee-800 transition-colors">Beranda Akun</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="inline-flex items-center py-1.5 md:py-0.5 text-ink-secondary hover:text-coffee-800 transition-colors">Katalog Menu</a></li>
                        <li><a href="{{ route('order.history') }}" class="inline-flex items-center py-1.5 md:py-0.5 text-ink-secondary hover:text-coffee-800 transition-colors">Riwayat Pesanan</a></li>
                    @else
                        <li><a href="{{ route('home') }}" class="inline-flex items-center py-1.5 md:py-0.5 text-ink-secondary hover:text-coffee-800 transition-colors">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="inline-flex items-center py-1.5 md:py-0.5 text-ink-secondary hover:text-coffee-800 transition-colors">Katalog Menu</a></li>
                        <li><a href="{{ route('about') }}" class="inline-flex items-center py-1.5 md:py-0.5 text-ink-secondary hover:text-coffee-800 transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="inline-flex items-center py-1.5 md:py-0.5 text-ink-secondary hover:text-coffee-800 transition-colors">Hubungi Kami</a></li>
                    @endif
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h2 class="font-heading text-base font-semibold text-coffee-950">Kunjungi & Hubungi</h2>
                <p class="text-sm text-ink-secondary leading-relaxed">
                    {{ $footerAddress }}
                </p>
                <div class="space-y-0.5 text-sm text-ink">
                    <p>{{ $footerPhone }}</p>
                    <p>{{ $footerEmail }}</p>
                </div>
                <div class="flex items-center gap-2 pt-1">
                    <a href="https://maps.app.goo.gl/REFfc84S4qQgip799" target="_blank" rel="noopener noreferrer" aria-label="Buka lokasi di Google Maps" class="w-11 h-11 rounded-full bg-cream-100 border border-beige-200 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 text-coffee-800 inline-flex items-center justify-center transition-colors motion-reduce:transition-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </a>
                    <a href="https://wa.me/{{ $footerWaDigits }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp JelangPulang" class="w-11 h-11 rounded-full bg-cream-100 border border-beige-200 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 text-coffee-800 inline-flex items-center justify-center transition-colors motion-reduce:transition-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-6 border-t border-beige-200">
            <p class="text-xs text-ink-secondary">
                &copy; {{ date('Y') }} Kedai Kopi JelangPulang. Hak Cipta Dilindungi.
            </p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
