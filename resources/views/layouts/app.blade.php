<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50 text-slate-900 antialiased">
<head>
    <!-- Standard & SEO Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Soket Plus — Premium Electrical & Electronics Store | Bangladesh')</title>
    <meta name="description" content="@yield('meta_description', 'Soket Plus is the leading electrical brand in Bangladesh manufacturing authentic architectural piano switches, frameless modular gang switches, universal batten holders, extension sockets, and emergency LED lighting.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Soket Plus, electrical switches, piano switch Bangladesh, modular gang switch, batten holder, extension socket, emergency LED bulb, electrical accessories Dhaka')">
    <meta name="author" content="Soket Plus">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Soket Plus — Premium Electrical & Electronics Store')">
    <meta property="og:description" content="@yield('meta_description', 'Official Soket Plus factory-certified electrical products: Spirit Piano switches, Harmony Modular gang plates, holders, extension strips, and LED lighting.')">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">
    <meta property="og:site_name" content="Soket Plus">
    <meta property="og:locale" content="en_US">
    <meta property="og:locale:alternate" content="bn_BD">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', 'Soket Plus — Premium Electrical & Electronics Store')">
    <meta name="twitter:description" content="@yield('meta_description', 'Official Soket Plus factory-certified electrical products: Spirit Piano switches, Harmony Modular gang plates, holders, extension strips, and LED lighting.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/logo.png'))">

    <!-- GEO / Regional Location Tags for Bangladesh -->
    <meta name="geo.region" content="BD-13">
    <meta name="geo.placename" content="Dhaka, Bangladesh">
    <meta name="geo.position" content="23.777176;90.399452">
    <meta name="ICBM" content="23.777176, 90.399452">
    <meta name="coverage" content="Bangladesh">
    <meta name="distribution" content="Global">
    <meta name="rating" content="General">

    <!-- Favicon & PWA -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#0047ba">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Structured Data (JSON-LD) for ElectricalStore & WebSite -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@graph": [
        {
          "@type": ["ElectricalStore", "LocalBusiness", "Organization"],
          "@id": "https://soketplus.com/#organization",
          "name": "Soket Plus",
          "url": "https://soketplus.com",
          "logo": {
            "@type": "ImageObject",
            "url": "{{ asset('images/logo.png') }}",
            "width": 1283,
            "height": 345
          },
          "image": "{{ asset('images/logo.png') }}",
          "description": "Premium manufacturer of architectural switches, modular gang switches, ceiling roses, extension sockets, and emergency LED lighting in Bangladesh.",
          "priceRange": "৳28 - ৳2,350",
          "currenciesAccepted": "BDT",
          "paymentAccepted": "Cash, Bank Wire, bKash, Nagad",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Plot 42, Electric Avenue, Commercial Hub",
            "addressLocality": "Dhaka",
            "postalCode": "1212",
            "addressCountry": "BD"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": 23.777176,
            "longitude": 90.399452
          },
          "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Saturday", "Sunday"],
              "opens": "09:00",
              "closes": "20:00"
            }
          ]
        },
        {
          "@type": "WebSite",
          "@id": "https://soketplus.com/#website",
          "url": "https://soketplus.com",
          "name": "Soket Plus",
          "publisher": {
            "@id": "https://soketplus.com/#organization"
          },
          "potentialAction": {
            "@type": "SearchAction",
            "target": "https://soketplus.com/shop?q={search_term_string}",
            "query-input": "required name=search_term_string"
          }
        }
      ]
    }
    </script>
    @yield('structured_data')

    <!-- Vite Assets -->
    <script>window.initialCompareCount = {{ count(Session::get('compare', [])) }};</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-full flex flex-col pb-16 md:pb-0 selection:bg-electric-600 selection:text-white" x-data>

    <!-- 1. Top Announcement Bar -->
    <div class="bg-slate-900 text-slate-200 text-xs py-2 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-2 text-center sm:text-left">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-flare-600 text-white animate-pulse">
                    ⚡ OFFICIAL PRICE LIST
                </span>
                <span class="hidden sm:inline">Official 2026 Catalog Available | Genuine Soket Plus Wholesale & Retail</span>
                <span class="sm:hidden">Official 2026 Catalog Available</span>
            </div>
            <div class="flex items-center gap-3 sm:gap-4 text-slate-400 text-[11px] sm:text-xs">
                <a href="{{ route('orders.track') }}" class="hover:text-white transition flex items-center gap-1">
                    <i data-lucide="truck" class="w-3.5 h-3.5 text-flare-500"></i> Track Order
                </a>
                <span class="hidden md:inline">|</span>
                <a href="{{ route('shop.index') }}" class="hidden md:flex items-center gap-1 text-flare-400 hover:text-white transition font-medium">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Factory Products
                </a>
                <span>|</span>
                <!-- Anti-scraping obfuscated phone number -->
                <a href="javascript:void(0)" data-antiscrape="tel" data-payload="Kzg4MCAxNDA4LTk5Mi00NDk=" data-replace-text="true" class="hover:text-white transition flex items-center gap-1 text-emerald-400 font-medium">
                    <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                    <span class="antiscrape-placeholder">Contact Support</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Main Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs" x-data="{ mobileSearchOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-2 sm:gap-4">
                
                <!-- Left: Brand Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <img loading="lazy" src="{{ asset('images/logo.png') }}" alt="Soket Plus" class="h-9 sm:h-12 w-auto max-w-[155px] sm:max-w-[220px] object-contain transition-transform duration-200 hover:scale-102">
                    </a>
                </div>

                <!-- Center: Live Search Bar ("Search products...") -->
                <div class="hidden md:flex flex-1 max-w-xl mx-4 lg:mx-6" x-data="{
                    query: '',
                    results: { products: [], categories: [], brands: [] },
                    open: false,
                    loading: false,
                    recentSearches: [],
                    popularSearches: ['Piano Switch', 'Extension Socket', 'Batten Holder', 'Ceiling Rose', 'Contactor'],
                    init() {
                        try {
                            const stored = localStorage.getItem('soketplus_recent_searches');
                            if (stored) {
                                this.recentSearches = JSON.parse(stored);
                            }
                        } catch (e) {}
                    },
                    saveSearch(term) {
                        if(!term || term.trim() === '') return;
                        let searches = this.recentSearches.filter(s => s.toLowerCase() !== term.toLowerCase());
                        searches.unshift(term.trim());
                        if (searches.length > 5) searches.pop();
                        this.recentSearches = searches;
                        localStorage.setItem('soketplus_recent_searches', JSON.stringify(searches));
                    },
                    removeSearch(term) {
                        this.recentSearches = this.recentSearches.filter(s => s !== term);
                        localStorage.setItem('soketplus_recent_searches', JSON.stringify(this.recentSearches));
                    },
                    submitSearch() {
                        this.saveSearch(this.query);
                        return true;
                    },
                    async search() {
                        if (this.query.trim().length < 2) {
                            this.results = { products: [], categories: [], brands: [] };
                            return;
                        }
                        this.loading = true;
                        try {
                            const res = await fetch(`/api/search/live?q=${encodeURIComponent(this.query)}`);
                            if (res.ok) {
                                this.results = await res.json();
                                this.open = true;
                            }
                        } catch (e) {
                            console.error(e);
                        } finally {
                            this.loading = false;
                        }
                    }
                }" @click.outside="open = false">
                    <div class="relative w-full">
                        <form action="{{ route('shop.index') }}" method="GET" class="relative" @submit="submitSearch()">
                            <input 
                                type="text" 
                                name="q"
                                x-model="query"
                                @input.debounce.300ms="search()"
                                @focus="open = true"
                                placeholder="Search products..."
                                class="w-full bg-slate-50 border border-slate-300 focus:border-electric-600 focus:bg-white focus:ring-2 focus:ring-electric-100 rounded-full py-2.5 pl-12 pr-28 text-sm placeholder-slate-400 transition"
                                autocomplete="off"
                            >
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="search" class="w-5 h-5"></i>
                            </div>
                            <button type="submit" class="absolute inset-y-1 right-1 px-5 bg-electric-600 hover:bg-electric-700 text-white rounded-full text-xs font-semibold tracking-wide transition flex items-center gap-1.5 shadow-xs">
                                <span>Search</span>
                            </button>
                        </form>

                        <!-- Live Search Results Dropdown -->
                        <div 
                            x-show="open" 
                            x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-200 z-50 overflow-hidden divide-y divide-slate-100"
                        >
                            <!-- Default State: Recent & Popular Searches -->
                            <div class="p-4" x-show="query.length < 2">
                                <!-- Recent Searches -->
                                <div class="mb-4" x-show="recentSearches.length > 0">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Recent Searches</div>
                                        <button type="button" @click.stop="recentSearches = []; localStorage.removeItem('soketplus_recent_searches')" class="text-[10px] text-slate-400 hover:text-rose-500 font-medium">Clear All</button>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="recent in recentSearches" :key="recent">
                                            <div class="group inline-flex items-center gap-1 bg-slate-50 border border-slate-200 rounded-lg pl-3 pr-1 py-1">
                                                <a :href="'{{ route('shop.index') }}?q=' + encodeURIComponent(recent)" class="text-xs text-slate-700 hover:text-electric-600 transition" x-text="recent" @click="saveSearch(recent)"></a>
                                                <button type="button" @click.stop="removeSearch(recent)" class="p-1 text-slate-400 hover:text-rose-500 transition rounded-md">
                                                    <i data-lucide="x" class="w-3 h-3"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                
                                <!-- Popular Searches -->
                                <div>
                                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2 flex items-center gap-1">
                                        <i data-lucide="trending-up" class="w-3.5 h-3.5"></i> Popular Right Now
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="popular in popularSearches" :key="popular">
                                            <a :href="'{{ route('shop.index') }}?q=' + encodeURIComponent(popular)" @click="saveSearch(popular)" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-electric-50 text-electric-700 hover:bg-electric-100 hover:text-electric-800 text-xs font-medium transition" x-text="popular"></a>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- Products Match -->
                            <div class="p-3" x-show="results.products && results.products.length > 0">
                                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Products</div>
                                <div class="space-y-1">
                                    <template x-for="item in results.products" :key="item.id">
                                        <a :href="item.url" class="flex items-center gap-3 p-2 hover:bg-slate-50 rounded-xl transition group">
                                            <img :src="item.image" :alt="item.name" class="w-10 h-10 object-contain rounded-lg border border-slate-100 bg-slate-50 p-1">
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-semibold text-slate-800 group-hover:text-electric-600 truncate" x-text="item.name"></div>
                                                <div class="text-xs text-slate-400 flex items-center gap-2">
                                                    <span x-text="item.sku"></span>
                                                    <span>•</span>
                                                    <span class="text-slate-600 font-medium" x-text="item.brand"></span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-sm font-bold text-electric-600" x-text="'৳' + item.price"></div>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <!-- Categories Match -->
                            <div class="p-3 bg-slate-50" x-show="results.categories && results.categories.length > 0">
                                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Categories</div>
                                <div class="flex flex-wrap gap-2 px-3">
                                    <template x-for="cat in results.categories" :key="cat.name">
                                        <a :href="cat.url" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-medium text-slate-700 hover:border-electric-500 hover:text-electric-600 transition" x-text="cat.name"></a>
                                    </template>
                                </div>
                            </div>

                            <div x-show="results.products.length === 0 && results.categories.length === 0 && !loading" class="p-6 text-center text-sm text-slate-500">
                                No electrical products matched your search.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Header Actions (Categories | Deals | Cart | Wishlist | Account) + Mobile Controls -->
                <div class="flex items-center gap-1.5 sm:gap-3">
                    
                    <!-- 1. Categories (Desktop Quick Action) -->
                    <a href="{{ route('categories.index') }}" class="hidden lg:flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-electric-600 px-3 py-2 rounded-full hover:bg-slate-100 transition">
                        <i data-lucide="layers" class="w-4 h-4 text-electric-600"></i>
                        <span>Categories</span>
                    </a>

                    <!-- 2. Deals (Desktop Quick Action) -->
                    <a href="{{ route('shop.deals') }}" class="hidden md:flex items-center gap-1.5 text-xs font-bold text-flare-600 bg-flare-50 hover:bg-flare-100 px-3.5 py-2 rounded-full transition border border-flare-200">
                        <i data-lucide="flame" class="w-4 h-4 text-flare-600"></i>
                        <span>Deals</span>
                    </a>

                    <!-- Mobile: Search Trigger Button -->
                    <button 
                        type="button" 
                        @click="mobileSearchOpen = !mobileSearchOpen"
                        class="md:hidden p-2 text-slate-600 hover:text-electric-600 hover:bg-slate-100 rounded-full transition"
                        aria-label="Search"
                    >
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </button>

                    <!-- 3. Cart Trigger Button (Desktop & Mobile) -->
                    <button 
                        type="button" 
                        @click="$store.cart.openDrawer()"
                        class="flex items-center gap-2 p-2 sm:px-4 sm:py-2.5 bg-electric-50 hover:bg-electric-100 text-electric-700 border border-electric-200 rounded-full transition relative font-semibold text-xs sm:text-sm group"
                        title="Shopping Cart"
                    >
                        <div class="relative">
                            <i data-lucide="shopping-bag" class="w-5 h-5 text-electric-600 group-hover:scale-110 transition-transform"></i>
                            <span 
                                x-show="$store.cart.count > 0" 
                                x-text="$store.cart.count" 
                                class="absolute -top-2 -right-2 bg-flare-600 text-white font-black text-[10px] w-5 h-5 rounded-full flex items-center justify-center ring-2 ring-white"
                            >0</span>
                        </div>
                        <span class="hidden sm:inline font-bold">Cart</span>
                    </button>

                    <!-- 4. Wishlist Icon (Desktop) -->
                    <a href="{{ route('wishlist.index') }}" class="hidden sm:flex items-center gap-1.5 p-2 text-slate-600 hover:text-electric-600 hover:bg-slate-100 rounded-full transition relative text-xs font-bold" title="Saved Wishlist">
                        <i data-lucide="heart" class="w-5 h-5 text-rose-500"></i>
                        <span class="hidden xl:inline">Wishlist</span>
                    </a>

                    <!-- Compare Icon (Desktop) -->
                    <a href="{{ route('compare.index') }}" class="hidden sm:flex items-center gap-1.5 p-2 text-slate-600 hover:text-electric-600 hover:bg-slate-100 rounded-full transition relative text-xs font-bold" title="Compare Products">
                        <div class="relative">
                            <i data-lucide="arrow-left-right" class="w-5 h-5 text-indigo-500"></i>
                            <span 
                                x-show="$store.compare && $store.compare.count > 0" 
                                x-text="$store.compare.count" 
                                class="absolute -top-1.5 -right-2 bg-indigo-600 text-white font-black text-[9px] w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white"
                            >0</span>
                        </div>
                        <span class="hidden xl:inline">Compare</span>
                    </a>

                    <!-- 5. Account Dropdown / Login (Desktop) -->
                    @auth
                        <div class="hidden sm:block relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" class="flex items-center gap-2 p-1.5 pl-3 border border-slate-200 rounded-full hover:bg-slate-50 transition">
                                <span class="text-xs font-bold text-slate-700 hidden lg:inline">{{ Auth::user()->name }}</span>
                                <div class="w-8 h-8 rounded-full bg-electric-600 text-white flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            </button>
                            <div 
                                x-show="open" 
                                x-cloak
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-200 py-1.5 z-50"
                            >
                                <a href="{{ route('account.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-electric-600"></i> My Dashboard
                                </a>
                                <a href="{{ route('account.orders') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    <i data-lucide="package" class="w-4 h-4 text-electric-600"></i> Order History
                                </a>
                                <div class="border-t border-slate-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                        <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-electric-600 px-3.5 py-2 rounded-full hover:bg-slate-100 transition border border-slate-200">
                            <i data-lucide="user" class="w-4 h-4 text-slate-600"></i>
                            <span>Account</span>
                        </a>
                    @endauth

                    <!-- 6. WhatsApp Direct Contact Button -->
                    <a href="https://wa.me/8801408992449?text=Hello%20Soket%20Plus,%20I%20have%20an%20inquiry%20regarding%20electrical%20products" target="_blank" rel="noopener noreferrer" class="hidden xl:flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3.5 py-2 rounded-full transition border border-emerald-200 shadow-2xs" title="Chat on WhatsApp (+880 1408-992449)">
                        <i data-lucide="message-circle" class="w-4 h-4 text-emerald-600"></i>
                        <span>WhatsApp</span>
                    </a>

                    <!-- Mobile: Menu (Hamburger) Button -->
                    <button 
                        type="button" 
                        @click="$dispatch('open-mobile-menu')"
                        class="md:hidden p-2 text-slate-700 hover:text-electric-600 hover:bg-slate-100 rounded-xl transition"
                        aria-label="Menu"
                    >
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                </div>
            </div>
        </div>

        <!-- Mobile Expandable Search Bar Strip -->
        <div 
            x-show="mobileSearchOpen" 
            x-cloak
            x-transition
            class="md:hidden border-t border-slate-200 p-3 bg-slate-50"
            x-data="{
                mQuery: '',
                mResults: { products: [], categories: [] },
                mLoading: false,
                async mSearch() {
                    if (this.mQuery.trim().length < 2) {
                        this.mResults = { products: [], categories: [] };
                        return;
                    }
                    this.mLoading = true;
                    try {
                        const res = await fetch(`/api/search/live?q=${encodeURIComponent(this.mQuery)}`);
                        if (res.ok) this.mResults = await res.json();
                    } catch(e){} finally { this.mLoading = false; }
                }
            }"
            @open-mobile-search.window="mobileSearchOpen = true"
        >
            <form action="{{ route('shop.index') }}" method="GET" class="relative">
                <input 
                    type="text" 
                    name="q" 
                    x-model="mQuery"
                    @input.debounce.300ms="mSearch()"
                    placeholder="Search products..." 
                    class="w-full bg-white border border-slate-300 focus:border-electric-600 focus:ring-2 focus:ring-electric-100 rounded-full py-2.5 pl-10 pr-20 text-xs placeholder-slate-400"
                    autocomplete="off"
                >
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <button type="submit" class="absolute inset-y-1 right-1 px-4 bg-electric-600 hover:bg-electric-700 text-white rounded-full text-xs font-bold transition">
                    Search
                </button>
            </form>
            <!-- Mobile Search Results Preview -->
            <div x-show="mResults.products && mResults.products.length > 0" class="mt-2 bg-white rounded-2xl p-2 border border-slate-200 shadow-xl max-h-60 overflow-y-auto divide-y divide-slate-100">
                <template x-for="item in mResults.products" :key="item.id">
                    <a :href="item.url" class="flex items-center gap-2.5 py-2 px-1 hover:bg-slate-50 rounded-lg">
                        <img :src="item.image" :alt="item.name" class="w-8 h-8 object-contain rounded bg-slate-50 p-0.5">
                        <div class="flex-1 min-w-0 text-xs">
                            <div class="font-semibold text-slate-800 truncate" x-text="item.name"></div>
                            <div class="text-[10px] text-slate-400" x-text="item.sku"></div>
                        </div>
                        <div class="text-xs font-bold text-electric-600" x-text="'৳' + item.price"></div>
                    </a>
                </template>
            </div>
        </div>

        <!-- 3. Desktop Main Navigation Menu -->
        <nav class="hidden md:block bg-slate-900 text-white border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-12">
                    
                    <!-- Main Navigation: Home | Shop | Categories | Brands | Deals | New Arrivals | Electrical Guide | About | Contact -->
                    <div class="flex items-center gap-1 lg:gap-3 text-xs font-bold tracking-wide">
                        <a href="{{ route('home') }}" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition {{ request()->routeIs('home') ? 'text-flare-400 font-black' : 'text-slate-200' }}">Home</a>
                        
                        <a href="{{ route('shop.index') }}" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition {{ request()->routeIs('shop.index') && !request()->filled('sort') && !request()->filled('category') && !request()->filled('brand') ? 'text-flare-400 font-black' : 'text-slate-200' }}">Shop</a>
                        
                        <!-- Categories with Dropdown -->
                        <div class="relative" x-data="{ catOpen: false }" @click.outside="catOpen = false">
                            <button @click="catOpen = !catOpen" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition flex items-center gap-1 text-slate-200 cursor-pointer">
                                <span>Categories</span>
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180 text-flare-400': catOpen}"></i>
                            </button>
                            <div x-show="catOpen" x-cloak class="absolute left-0 top-full w-72 bg-white text-slate-900 shadow-2xl rounded-2xl border border-slate-200 z-50 py-2 divide-y divide-slate-100">
                                @php
                                    $menuCats = \App\Models\Category::parentsOnly()->featured()->with('children')->orderBy('display_order')->get();
                                @endphp
                                @foreach($menuCats as $cat)
                                    <div class="group relative px-2 py-1">
                                        <a href="{{ route('shop.category', $cat->slug) }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-electric-50 hover:text-electric-600 rounded-lg transition">
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="{{ $cat->icon ?: 'zap' }}" class="w-3.5 h-3.5 text-electric-600"></i>
                                                <span>{{ $cat->name }}</span>
                                            </div>
                                            @if($cat->children->isNotEmpty())
                                                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
                                            @endif
                                        </a>
                                        @if($cat->children->isNotEmpty())
                                            <div class="hidden group-hover:block absolute left-full top-0 w-60 bg-white shadow-2xl rounded-2xl border border-slate-200 p-2.5 ml-1 z-50">
                                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5 px-2">{{ $cat->name }} Series</div>
                                                <div class="space-y-0.5">
                                                    @foreach($cat->children as $child)
                                                        <a href="{{ route('shop.category', $child->slug) }}" class="block px-2.5 py-1.5 text-xs text-slate-600 hover:bg-slate-50 hover:text-electric-600 rounded-lg transition">
                                                            {{ $child->name }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                                <div class="p-2 pt-2 border-t border-slate-100">
                                    <a href="{{ route('categories.index') }}" class="block text-center py-1.5 px-3 bg-slate-50 hover:bg-electric-50 text-electric-600 text-xs font-bold rounded-lg transition">
                                        View Full Categories Directory &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Brands with Dropdown -->
                        <div class="relative" x-data="{ brandOpen: false }" @click.outside="brandOpen = false">
                            <button @click="brandOpen = !brandOpen" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition flex items-center gap-1 text-slate-200 cursor-pointer">
                                <span>Brands</span>
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180 text-flare-400': brandOpen}"></i>
                            </button>
                            <div x-show="brandOpen" x-cloak class="absolute left-0 top-full w-56 bg-white text-slate-900 shadow-2xl rounded-2xl border border-slate-200 z-50 p-2 space-y-1">
                                @php
                                    $menuBrands = \App\Models\Brand::all();
                                @endphp
                                @foreach($menuBrands as $b)
                                    <a href="{{ route('shop.brand', $b->slug) }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-electric-50 hover:text-electric-600 rounded-lg transition">
                                        <i data-lucide="shield" class="w-3.5 h-3.5 text-electric-600"></i>
                                        <span>{{ $b->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Deals -->
                        <a href="{{ route('shop.deals') }}" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition flex items-center gap-1 {{ request()->routeIs('shop.deals') ? 'text-flare-400 font-black' : 'text-slate-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-flare-500 animate-ping"></span>
                            <span>Deals</span>
                        </a>

                        <!-- New Arrivals -->
                        <a href="{{ route('shop.new-arrivals') }}" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition {{ request()->get('sort') === 'latest' ? 'text-flare-400 font-black' : 'text-slate-200' }}">
                            <span>New Arrivals</span>
                        </a>

                        <!-- Electrical Guide -->
                        <a href="{{ route('guides.index') }}" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition {{ request()->routeIs('guides*') ? 'text-flare-400 font-black' : 'text-slate-200' }}">
                            <span>Electrical Guide</span>
                        </a>

                        <!-- About -->
                        <a href="{{ route('about') }}" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition {{ request()->is('page/about-us') || request()->routeIs('about') ? 'text-flare-400 font-black' : 'text-slate-200' }}">
                            <span>About</span>
                        </a>

                        <!-- Contact -->
                        <a href="{{ route('contact') }}" class="px-2.5 py-2 rounded-md hover:text-flare-400 transition {{ request()->is('page/contact-us') || request()->routeIs('contact') ? 'text-flare-400 font-black' : 'text-slate-200' }}">
                            <span>Contact</span>
                        </a>
                    </div>

                    <!-- Contractor B2B Quote Button -->
                    <div>
                        <button 
                            type="button" 
                            @click="$dispatch('open-quote-modal')"
                            class="inline-flex items-center gap-1.5 bg-slate-800 hover:bg-slate-700 text-flare-400 border border-slate-700 px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wider transition"
                        >
                            <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                            <span>Contractor Bulk Quote</span>
                        </button>
                    </div>

                </div>
            </div>
        </nav>
    </header>

    <!-- 4. Flash Messages & Notification Alerts -->
    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 text-xs py-2.5 px-4 text-center font-semibold flex items-center justify-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border-b border-rose-200 text-rose-800 text-xs py-2.5 px-4 text-center font-semibold flex items-center justify-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- 5. Main Body Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- 6. Slide-Over Mini-Cart Drawer -->
    <div 
        x-show="$store.cart.drawerOpen" 
        x-cloak
        class="fixed inset-0 z-50 overflow-hidden" 
        @keydown.window.escape="$store.cart.closeDrawer()"
    >
        <!-- Backdrop -->
        <div 
            x-show="$store.cart.drawerOpen"
            x-transition:enter="ease-in-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in-out duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
            @click="$store.cart.closeDrawer()"
        ></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
            <div 
                x-show="$store.cart.drawerOpen"
                x-transition:enter="transform transition ease-in-out duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in-out duration-300"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="w-screen max-w-md bg-white shadow-2xl flex flex-col"
                x-data="{
                    cartData: null,
                    loading: false,
                    async loadDrawer() {
                        this.loading = true;
                        try {
                            const res = await fetch('/api/cart/drawer');
                            if (res.ok) {
                                document.getElementById('drawer-cart-body').innerHTML = await res.text();
                                refreshIcons();
                            }
                        } catch (e) {
                            console.error(e);
                        } finally {
                            this.loading = false;
                        }
                    }
                }"
                @load-cart-drawer.window="loadDrawer()"
            >
                <!-- Drawer Header -->
                <div class="p-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-2">
                        <i data-lucide="shopping-cart" class="w-5 h-5 text-electric-600"></i>
                        <h2 class="text-base font-bold text-slate-900">Your Electrical Basket</h2>
                        <span class="text-xs font-bold bg-electric-100 text-electric-800 px-2 py-0.5 rounded-full" x-text="$store.cart.count + ' Items'"></span>
                    </div>
                    <button @click="$store.cart.closeDrawer()" class="p-2 text-slate-400 hover:text-slate-600 rounded-full hover:bg-slate-200 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Free Shipping Progress Tracker -->
                <div class="p-3 bg-electric-50/50 border-b border-electric-100">
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-electric-900" x-text="$store.cart.subtotal >= 2500 ? '🎉 You qualified for FREE Delivery!' : 'Add ৳' + Math.max(0, 2500 - $store.cart.subtotal).toLocaleString() + ' more for FREE Delivery'"></span>
                        <span class="text-electric-700 font-bold" x-text="Math.min(100, Math.round(($store.cart.subtotal / 2500) * 100)) + '%'"></span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                        <div class="bg-electric-600 h-2 rounded-full transition-all duration-500" :style="'width: ' + Math.min(100, ($store.cart.subtotal / 2500) * 100) + '%'"></div>
                    </div>
                </div>

                <!-- Drawer Content Loaded via AJAX -->
                <div id="drawer-cart-body" class="flex-1 overflow-y-auto p-4 divide-y divide-slate-100">
                    <div class="flex items-center justify-center h-48 text-slate-400 text-sm">
                        Loading items...
                    </div>
                </div>

                <!-- Drawer Footer & Checkout CTA -->
                <div class="p-4 bg-slate-50 border-t border-slate-200 space-y-3">
                    <div class="flex justify-between items-center text-sm font-bold text-slate-700">
                        <span>Cart Subtotal</span>
                        <span class="text-lg text-electric-600" x-text="'৳' + Number($store.cart.subtotal).toLocaleString()">৳0.00</span>
                    </div>
                    <p class="text-[11px] text-slate-400">Taxes and delivery charges calculated at final checkout.</p>
                    
                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <a href="{{ route('cart.index') }}" class="w-full py-2.5 px-4 text-center rounded-xl font-bold text-xs bg-white text-slate-700 border border-slate-300 hover:bg-slate-100 transition">
                            View Full Cart
                        </a>
                        <a href="{{ route('checkout.index') }}" class="w-full py-2.5 px-4 text-center rounded-xl font-bold text-xs bg-flare-600 hover:bg-flare-700 text-white shadow-md transition flex items-center justify-center gap-1">
                            <span>Checkout</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 7. Contractor Wholesale Quote Request Modal -->
    <div 
        x-data="{ 
            open: false, 
            productId: null, 
            productName: '', 
            quantity: 50, 
            submitting: false, 
            successMessage: '' 
        }"
        @open-quote-modal.window="open = true; productId = $event.detail?.productId || null; productName = $event.detail?.productName || ''"
        x-show="open" 
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs"
        @keydown.window.escape="open = false"
    >
        <div 
            @click.outside="open = false"
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-200"
        >
            <div class="p-6 bg-slate-900 text-white relative">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-flare-600 text-white">B2B Trade Pricing</span>
                    <span class="text-xs text-slate-400">Commercial & Industrial</span>
                </div>
                <h3 class="text-lg font-black tracking-tight">Contractor Wholesale Inquiry</h3>
                <p class="text-xs text-slate-300 mt-1">Get special project tier discounts for residential developments, factories, and commercial switchboard installations.</p>
                <button @click="open = false" class="absolute top-5 right-5 text-slate-400 hover:text-white transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form 
                action="{{ route('quote.request') }}" 
                method="POST" 
                class="p-6 space-y-4"
                @submit.prevent="
                    submitting = true;
                    const form = $event.target;
                    const formData = new FormData(form);
                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        submitting = false;
                        if (data.success) {
                            successMessage = data.message;
                            form.reset();
                            setTimeout(() => { open = false; successMessage = ''; }, 3000);
                        }
                    })
                    .catch(err => { submitting = false; alert('Error submitting quote inquiry.'); });
                "
            >
                @csrf
                <input type="hidden" name="product_id" :value="productId">

                <div x-show="successMessage" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl font-semibold flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 flex-shrink-0"></i>
                    <span x-text="successMessage"></span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Your Name *</label>
                        <input type="text" name="customer_name" required class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500 focus:border-electric-500" placeholder="e.g. Engr. Tanvir">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Company / Project Name</label>
                        <input type="text" name="company_name" class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500 focus:border-electric-500" placeholder="e.g. Apex Builders Ltd">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Phone / WhatsApp *</label>
                        <input type="tel" name="phone" required class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500 focus:border-electric-500" placeholder="+880 1408-992449">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500 focus:border-electric-500" placeholder="contractor@company.com">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Quantity *</label>
                        <input type="number" name="estimated_quantity" x-model="quantity" min="1" required class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Project Category</label>
                        <select name="project_type" class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500 focus:border-electric-500">
                            <option value="Residential Building">Residential High-Rise</option>
                            <option value="Commercial Office">Commercial Complex</option>
                            <option value="Industrial Factory">Industrial Plant / Substation</option>
                            <option value="Retail Distribution">Retail Reseller</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Specification & Requirements *</label>
                    <textarea name="project_details" rows="3" required class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-electric-500 focus:border-electric-500" placeholder="Mention item specifications, amperage ratings, target delivery schedule, and billing preferences..."></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" :disabled="submitting" class="w-full py-3 bg-electric-600 hover:bg-electric-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2 shadow-md">
                        <span x-show="!submitting">Submit Quotation Request</span>
                        <span x-show="submitting">Processing...</span>
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 8. Reactive Toast Notifications Container (Left Side) -->
    <div class="fixed bottom-20 left-4 z-50 flex flex-col gap-2 pointer-events-none sm:bottom-6 items-start">
        <template x-for="toast in $store.toast.messages" :key="toast.id">
            <div 
                x-transition:enter="transform ease-out duration-300"
                x-transition:enter-start="-translate-x-6 opacity-0"
                x-transition:enter-end="translate-x-0 opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-x-0"
                x-transition:leave-end="opacity-0 -translate-x-6"
                class="pointer-events-auto flex items-center gap-3 p-4 rounded-2xl shadow-2xl text-xs font-bold text-white max-w-sm border border-slate-700/60 backdrop-blur-md"
                :class="{
                    'bg-slate-900/95 text-white': toast.type === 'success',
                    'bg-rose-600/95': toast.type === 'error',
                    'bg-electric-600/95': toast.type === 'info'
                }"
            >
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-400" x-show="toast.type === 'success'"></i>
                <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-300" x-show="toast.type === 'error'"></i>
                <i data-lucide="info" class="w-5 h-5 text-sky-300" x-show="toast.type === 'info'"></i>
                <span x-text="toast.message" class="flex-1"></span>
                <button @click="$store.toast.remove(toast.id)" class="text-white/60 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </template>
    </div>

    <!-- 9. Comprehensive Professional Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-20 md:pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
                
                <!-- Col 1 & 2: Brand Identity & Certifications -->
                <div class="lg:col-span-2 space-y-4">
                    <img loading="lazy" src="{{ asset('images/logo.png') }}" alt="Soket Plus" class="h-14 w-auto max-w-[200px] bg-white px-3 py-2 rounded-xl object-contain shadow-xs">
                    <p class="text-xs leading-relaxed text-slate-400">
                        Soket Plus is your trusted electrical manufacturing brand in Bangladesh. Producing high-grade architectural piano switches, frameless modular gang switches, heavy multi-bit extension sockets, universal batten holders, and rechargeable inverter emergency LED lighting.
                    </p>
                    
                    <div class="pt-2">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Direct Contact & Orders</div>
                        <div class="space-y-2 text-xs">
                            <div class="flex flex-col gap-2 text-white">
                                <a href="tel:+8801408992449" class="flex items-center gap-2 hover:text-emerald-400 transition font-medium">
                                    <i data-lucide="phone-call" class="w-4 h-4 text-emerald-400 flex-shrink-0"></i>
                                    <span>+880 1408-992449 (Primary)</span>
                                </a>
                                <a href="tel:+8809638268150" class="flex items-center gap-2 hover:text-emerald-400 transition font-medium">
                                    <i data-lucide="phone" class="w-4 h-4 text-emerald-400 flex-shrink-0"></i>
                                    <span>+880 9638-268150 (Wholesale)</span>
                                </a>
                            </div>
                            <div class="flex items-center gap-2 text-white mt-2">
                                <i data-lucide="mail" class="w-4 h-4 text-electric-400 flex-shrink-0"></i>
                                <a href="mailto:sales@soketplus.com" class="hover:text-electric-400 transition font-medium">
                                    <span>sales@soketplus.com</span>
                                </a>
                            </div>
                            <div class="flex items-center gap-2 text-slate-400 mt-2">
                                <i data-lucide="map-pin" class="w-4 h-4 text-flare-500 flex-shrink-0"></i>
                                <span>Soket Plus</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Col 3: Categories -->
                <div>
                    <h4 class="text-xs font-black uppercase tracking-wider text-white mb-4">Official Product Series</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('shop.category', 'spirit-piano-series') }}" class="hover:text-flare-400 transition">Spirit Piano Series</a></li>
                        <li><a href="{{ route('shop.category', 'harmony-modular-series') }}" class="hover:text-flare-400 transition">Harmony Modular Series</a></li>
                        <li><a href="{{ route('shop.category', 'holders-ceiling-roses') }}" class="hover:text-flare-400 transition">Holders & Ceiling Roses</a></li>
                        <li><a href="{{ route('shop.category', 'extension-sockets') }}" class="hover:text-flare-400 transition">Multi-Bit Extension Sockets</a></li>
                        <li><a href="{{ route('shop.category', 'combination-sockets') }}" class="hover:text-flare-400 transition">Combination Sockets</a></li>
                        <li><a href="{{ route('shop.category', 'mounting-boxes') }}" class="hover:text-flare-400 transition">Mounting Boxes & Enclosures</a></li>
                        <li><a href="{{ route('shop.category', 'power-plugs') }}" class="hover:text-flare-400 transition">Plugs & Connectors</a></li>
                        <li><a href="{{ route('shop.category', 'led-lighting') }}" class="hover:text-flare-400 transition">LED Bulbs & Emergency Lighting</a></li>
                    </ul>
                </div>

                <!-- Col 4: Engineering & Tools -->
                <div>
                    <h4 class="text-xs font-black uppercase tracking-wider text-white mb-4">Customer & Contractor</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('shop.index') }}" class="text-flare-400 hover:text-white transition font-bold flex items-center gap-1.5"><i data-lucide="package" class="w-3.5 h-3.5"></i> All Catalog Products</a></li>
                        <li><a href="{{ route('shop.deals') }}" class="hover:text-flare-400 transition">Contractor Flash Deals</a></li>
                        <li><a href="{{ route('orders.track') }}" class="hover:text-flare-400 transition">Track Your Shipment</a></li>
                        <li><a href="{{ route('guides.index') }}" class="hover:text-flare-400 transition">Electrical Installation Guides</a></li>
                        <li><a href="#" @click.prevent="$dispatch('open-quote-modal')" class="hover:text-flare-400 transition">Request Bulk Trade Quote</a></li>
                    </ul>
                </div>

                <!-- Col 5: Trust & Assurance -->
                <div>
                    <h4 class="text-xs font-black uppercase tracking-wider text-white mb-4">Safety & Guarantee</h4>
                    <div class="space-y-3 text-xs text-slate-400">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="shield-check" class="w-5 h-5 text-emerald-400 flex-shrink-0"></i>
                            <div>
                                <strong class="text-white block">100% Genuine Certified</strong>
                                Direct factory manufacturer of Soket Plus Spirit Piano, Harmony Series & accessories.
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="refresh-cw" class="w-5 h-5 text-electric-400 flex-shrink-0"></i>
                            <div>
                                <strong class="text-white block">Replacement Warranty</strong>
                                Official factory warranty claims and support.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & CMS Legal Bar -->
            <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4 text-center sm:text-left">
                    <span>&copy; {{ date('Y') }} <strong>Soket Plus</strong>. All Rights Reserved.</span>
                    <span class="hidden sm:inline">&bull;</span>
                    <div class="flex flex-wrap justify-center gap-3 text-[11px] text-slate-400">
                        <a href="{{ route('page.show', 'about-us') }}" class="hover:text-white transition">About Us</a>
                        <a href="{{ route('page.show', 'warranty-policy') }}" class="hover:text-white transition">Warranty Policy</a>
                        <a href="{{ route('page.show', 'terms-and-conditions') }}" class="hover:text-white transition">Terms of Service</a>
                        <a href="{{ route('page.show', 'privacy-policy') }}" class="hover:text-white transition">Privacy Policy</a>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-[11px] uppercase tracking-wider text-slate-400">Accepted:</span>
                    <span class="px-2 py-0.5 bg-slate-800 rounded font-semibold text-slate-300 text-[10px]">Cash on Delivery</span>
                    <span class="px-2 py-0.5 bg-slate-800 rounded font-semibold text-slate-300 text-[10px]">Bank Wire</span>
                    <span class="px-2 py-0.5 bg-slate-800 rounded font-semibold text-slate-300 text-[10px]">bKash</span>
                    <span class="px-2 py-0.5 bg-slate-800 rounded font-semibold text-slate-300 text-[10px]">Nagad</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- 11. Mobile Navigation Slide-Over Drawer -->
    <div 
        x-data="{ 
            mobileMenuOpen: false,
            expandedCat: null 
        }"
        @open-mobile-menu.window="mobileMenuOpen = true"
        x-show="mobileMenuOpen" 
        x-cloak
        class="fixed inset-0 z-50 overflow-hidden md:hidden"
        @keydown.window.escape="mobileMenuOpen = false"
    >
        <!-- Backdrop -->
        <div 
            x-show="mobileMenuOpen"
            x-transition:enter="ease-in-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in-out duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity"
            @click="mobileMenuOpen = false"
        ></div>

        <div class="fixed inset-y-0 left-0 max-w-full flex pr-10">
            <div 
                x-show="mobileMenuOpen"
                x-transition:enter="transform transition ease-in-out duration-300"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in-out duration-300"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="w-screen max-w-xs sm:max-w-sm bg-white shadow-2xl flex flex-col justify-between"
            >
                <div class="overflow-y-auto flex-1">
                    <!-- Drawer Header -->
                    <div class="p-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                        <img loading="lazy" src="{{ asset('images/logo.png') }}" alt="Soket Plus" class="h-8 w-auto object-contain">
                        <button @click="mobileMenuOpen = false" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-200 transition" aria-label="Close menu">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <!-- Mobile Navigation Links matching structure -->
                    <div class="p-4 border-b border-slate-100 space-y-1 text-xs font-bold">
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('home') ? 'bg-electric-50 text-electric-600 font-black' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i data-lucide="home" class="w-4 h-4 text-electric-600"></i> Home
                        </a>
                        <a href="{{ route('shop.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('shop.index') && !request()->filled('sort') ? 'bg-electric-50 text-electric-600 font-black' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i data-lucide="shopping-bag" class="w-4 h-4 text-electric-600"></i> Shop
                        </a>
                        <a href="{{ route('brands.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('brands*') ? 'bg-electric-50 text-electric-600 font-black' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i data-lucide="shield" class="w-4 h-4 text-electric-600"></i> Brands
                        </a>
                        <a href="{{ route('shop.deals') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->routeIs('shop.deals') ? 'bg-electric-50 text-electric-600 font-black' : 'text-slate-700 hover:bg-slate-50' }}">
                            <div class="flex items-center gap-2.5">
                                <i data-lucide="flame" class="w-4 h-4 text-flare-600"></i> Deals
                            </div>
                            <span class="px-2 py-0.5 rounded-full bg-flare-600 text-white text-[9px] font-black uppercase">Hot</span>
                        </a>
                        <a href="{{ route('shop.new-arrivals') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->get('sort') === 'latest' ? 'bg-electric-50 text-electric-600 font-black' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i data-lucide="sparkles" class="w-4 h-4 text-flare-500"></i> New Arrivals
                        </a>
                        <a href="{{ route('guides.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->routeIs('guides*') ? 'bg-electric-50 text-electric-600 font-black' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i data-lucide="book-open" class="w-4 h-4 text-cyan-600"></i> Electrical Guide
                        </a>
                        <a href="{{ route('about') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->is('page/about-us') || request()->routeIs('about') ? 'bg-electric-50 text-electric-600 font-black' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i data-lucide="info" class="w-4 h-4 text-slate-500"></i> About
                        </a>
                        <a href="{{ route('contact') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ request()->is('page/contact-us') || request()->routeIs('contact') ? 'bg-electric-50 text-electric-600 font-black' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i data-lucide="phone" class="w-4 h-4 text-emerald-600"></i> Contact
                        </a>
                        <a href="{{ route('orders.track') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50">
                            <i data-lucide="truck" class="w-4 h-4 text-slate-500"></i> Track Order
                        </a>
                        @auth
                            <a href="{{ route('account.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50">
                                <i data-lucide="user-check" class="w-4 h-4 text-electric-600"></i> My Account ({{ Auth::user()->name }})
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50">
                                <i data-lucide="user" class="w-4 h-4 text-slate-500"></i> Account / Sign In
                            </a>
                        @endauth
                    </div>

                    <!-- Product Series Accordion (8 Categories) -->
                    <div class="p-4">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2 px-3">
                            Official Product Series
                        </div>
                        <div class="space-y-1.5">
                            @php
                                $mobileCats = \App\Models\Category::parentsOnly()->featured()->with('children')->orderBy('display_order')->get();
                            @endphp
                            @foreach($mobileCats as $mCat)
                                <div class="rounded-xl border border-slate-100 overflow-hidden">
                                    <div class="flex items-center justify-between p-2.5 bg-slate-50/70 hover:bg-slate-100 transition">
                                        <a href="{{ route('shop.category', $mCat->slug) }}" class="flex items-center gap-2 text-xs font-semibold text-slate-800 hover:text-electric-600 flex-1">
                                            <i data-lucide="{{ $mCat->icon ?: 'zap' }}" class="w-4 h-4 text-electric-600"></i>
                                            <span>{{ $mCat->name }}</span>
                                        </a>
                                        @if($mCat->children->isNotEmpty())
                                            <button 
                                                type="button" 
                                                @click="expandedCat = expandedCat === {{ $mCat->id }} ? null : {{ $mCat->id }}" 
                                                class="p-1 text-slate-400 hover:text-slate-700 transition"
                                                aria-label="Toggle subcategories"
                                            >
                                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="{'rotate-180': expandedCat === {{ $mCat->id }}}"></i>
                                            </button>
                                        @endif
                                    </div>
                                    @if($mCat->children->isNotEmpty())
                                        <div x-show="expandedCat === {{ $mCat->id }}" x-cloak class="p-2 bg-white space-y-1 border-t border-slate-100">
                                            @foreach($mCat->children as $mChild)
                                                <a href="{{ route('shop.category', $mChild->slug) }}" class="block px-3 py-1.5 text-xs text-slate-600 hover:text-electric-600 hover:bg-slate-50 rounded-lg">
                                                    {{ $mChild->name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Drawer Footer Contact Details with Anti-Scraping Protection -->
                <div class="p-4 bg-slate-50 border-t border-slate-200 space-y-3">
                    <button 
                        type="button" 
                        @click="mobileMenuOpen = false; $dispatch('open-quote-modal')"
                        class="w-full py-2.5 px-4 bg-flare-600 hover:bg-flare-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs"
                    >
                        <i data-lucide="briefcase" class="w-4 h-4"></i>
                        <span>Contractor Bulk Quote</span>
                    </button>
                    
                    <div class="pt-1 flex flex-col gap-2 text-xs text-slate-600">
                        <a href="tel:+8801408992449" class="flex items-center gap-1.5 hover:text-electric-600 font-semibold text-emerald-600">
                            <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                            <span>+880 1408-992449</span>
                        </a>
                        <a href="mailto:sales@soketplus.com" class="flex items-center gap-1.5 hover:text-electric-600 font-semibold text-electric-600">
                            <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                            <span>Email Us</span>
                        </a>
                    </div>
                </div>
            </div>
    <!-- Floating WhatsApp Support Button -->
    <a 
        href="https://wa.me/8801408992449?text=Hello%20Soket%20Plus,%20I%20have%20an%20inquiry%20regarding%20electrical%20products" 
        target="_blank" 
        rel="noopener noreferrer" 
        class="fixed bottom-20 md:bottom-6 right-5 z-40 flex items-center gap-2.5 bg-[#25D366] hover:bg-[#20ba59] text-white px-4 py-3 rounded-full shadow-2xl transition-all duration-300 hover:scale-105 group font-bold text-xs" 
        aria-label="Direct WhatsApp Factory Line"
    >
        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
        </svg>
        <span class="hidden sm:inline">WhatsApp Help</span>
    </a>

    <!-- Quick View Modal Component -->
    <div 
        x-data
        x-show="$store.quickView.open" 
        x-cloak
        class="fixed inset-0 z-[100] overflow-y-auto"
        @keydown.window.escape="$store.quickView.close()"
    >
        <!-- Backdrop -->
        <div 
            x-show="$store.quickView.open"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
            @click="$store.quickView.close()"
        ></div>

        <div class="min-h-full flex items-center justify-center p-4">
            <div 
                x-show="$store.quickView.open"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-200 overflow-hidden z-10"
                @click.stop
            >
                <!-- Close Button -->
                <button 
                    @click="$store.quickView.close()" 
                    class="absolute top-4 right-4 p-2 text-slate-400 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-full transition"
                    aria-label="Close modal"
                >
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>

                <!-- Loading Spinner -->
                <div x-show="$store.quickView.loading" class="py-16 text-center">
                    <div class="inline-block w-8 h-8 border-4 border-electric-600 border-t-transparent rounded-full animate-spin"></div>
                    <p class="text-xs text-slate-500 mt-3 font-semibold">Loading product specifications...</p>
                </div>

                <!-- Product Details View -->
                <div x-show="!$store.quickView.loading && $store.quickView.product" class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                    <!-- Image -->
                    <div class="aspect-square bg-slate-50 rounded-2xl p-4 border border-slate-100 flex items-center justify-center">
                        <img :src="$store.quickView.product?.image || '{{ asset('images/products/switch.svg') }}'" :alt="$store.quickView.product?.name" class="max-h-full max-w-full object-contain">
                    </div>

                    <!-- Info -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-electric-50 text-electric-700" x-text="$store.quickView.product?.category"></span>
                            <span class="text-xs font-mono text-slate-400" x-text="$store.quickView.product?.sku"></span>
                        </div>

                        <h2 class="text-lg font-black text-slate-900" x-text="$store.quickView.product?.name"></h2>

                        <div class="flex items-baseline gap-3">
                            <span class="text-2xl font-black text-electric-600" x-text="'৳' + ($store.quickView.product?.price || 0)"></span>
                            <template x-if="$store.quickView.product?.compare_at_price && $store.quickView.product.compare_at_price > $store.quickView.product.price">
                                <span class="text-sm text-slate-400 line-through" x-text="'৳' + $store.quickView.product.compare_at_price"></span>
                            </template>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed" x-text="$store.quickView.product?.short_description"></p>

                        <!-- Technical Spec Chips -->
                        <div class="flex flex-wrap gap-1.5 py-1" x-show="$store.quickView.product?.voltage || $store.quickView.product?.current || $store.quickView.product?.material || $store.quickView.product?.warranty_period || $store.quickView.product?.model_number">
                            <template x-if="$store.quickView.product?.model_number">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-semibold">
                                    <span class="text-slate-400 font-normal">Model:</span>
                                    <span x-text="$store.quickView.product.model_number"></span>
                                </span>
                            </template>
                            <template x-if="$store.quickView.product?.voltage">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 text-[10px] font-semibold border border-amber-200">
                                    <span x-text="$store.quickView.product.voltage"></span>
                                </span>
                            </template>
                            <template x-if="$store.quickView.product?.current">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 text-blue-800 text-[10px] font-semibold border border-blue-200">
                                    <span x-text="$store.quickView.product.current"></span>
                                </span>
                            </template>
                            <template x-if="$store.quickView.product?.power">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-purple-50 text-purple-800 text-[10px] font-semibold border border-purple-200">
                                    <span x-text="$store.quickView.product.power"></span>
                                </span>
                            </template>
                            <template x-if="$store.quickView.product?.material">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-semibold">
                                    <span x-text="$store.quickView.product.material"></span>
                                </span>
                            </template>
                            <template x-if="$store.quickView.product?.warranty_period">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-semibold border border-emerald-200">
                                    <span x-text="$store.quickView.product.warranty_period"></span>
                                </span>
                            </template>
                        </div>

                        <!-- Stock Status -->
                        <div class="flex items-center gap-2 text-xs font-semibold">
                            <template x-if="$store.quickView.product?.is_in_stock">
                                <span class="text-emerald-600 flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    In Stock (Official Factory Guarantee)
                                </span>
                            </template>
                            <template x-if="!$store.quickView.product?.is_in_stock">
                                <span class="text-rose-500">Out of Stock</span>
                            </template>
                        </div>

                        <!-- Quantity & Add to Cart -->
                        <div class="pt-2 space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                    <button @click="if($store.quickView.quantity > 1) $store.quickView.quantity--" class="px-3 py-2 text-slate-600 hover:bg-slate-200 transition font-bold text-sm">-</button>
                                    <span class="px-3 py-2 text-xs font-black text-slate-800" x-text="$store.quickView.quantity"></span>
                                    <button @click="$store.quickView.quantity++" class="px-3 py-2 text-slate-600 hover:bg-slate-200 transition font-bold text-sm">+</button>
                                </div>
                                <button 
                                    @click="$store.quickView.addToCart()" 
                                    class="flex-1 py-2.5 px-4 bg-electric-600 hover:bg-electric-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center justify-center gap-2"
                                >
                                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                                    <span>Add to Basket</span>
                                </button>
                            </div>

                            <a :href="'/shop/product/' + $store.quickView.product?.slug" class="block text-center text-xs font-bold text-electric-600 hover:underline pt-1">
                                View Full Technical Specifications &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 12. Mobile App-Style Fixed Bottom Navigation Bar -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 px-3 py-1.5 flex items-center justify-around shadow-lg">
        <a href="{{ route('home') }}" class="flex flex-col items-center gap-0.5 py-1 px-2.5 rounded-lg {{ request()->routeIs('home') ? 'text-electric-600 font-bold' : 'text-slate-500 hover:text-slate-900' }}">
            <i data-lucide="home" class="w-5 h-5"></i>
            <span class="text-[10px]">Home</span>
        </a>

        <a href="{{ route('shop.index') }}" class="flex flex-col items-center gap-0.5 py-1 px-2.5 rounded-lg {{ request()->routeIs('shop.index') || request()->routeIs('shop.category') ? 'text-electric-600 font-bold' : 'text-slate-500 hover:text-slate-900' }}">
            <i data-lucide="grid" class="w-5 h-5"></i>
            <span class="text-[10px]">Catalog</span>
        </a>

        <button type="button" @click="$dispatch('open-mobile-search')" class="flex flex-col items-center gap-0.5 py-1 px-2.5 rounded-lg text-slate-500 hover:text-slate-900">
            <i data-lucide="search" class="w-5 h-5"></i>
            <span class="text-[10px]">Search</span>
        </button>

        <a href="{{ route('wishlist.index') }}" class="flex flex-col items-center gap-0.5 py-1 px-1.5 rounded-lg relative {{ request()->routeIs('wishlist.index') ? 'text-electric-600 font-bold' : 'text-slate-500 hover:text-slate-900' }}">
            <div class="relative">
                <i data-lucide="heart" class="w-5 h-5"></i>
                <span x-show="$store.wishlist && $store.wishlist.count > 0" x-text="$store.wishlist.count" class="absolute -top-1.5 -right-2 bg-rose-600 text-white font-black text-[9px] w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white">0</span>
            </div>
            <span class="text-[10px]">Wishlist</span>
        </a>

        <a href="{{ route('compare.index') }}" class="flex flex-col items-center gap-0.5 py-1 px-1.5 rounded-lg relative {{ request()->routeIs('compare.index') ? 'text-electric-600 font-bold' : 'text-slate-500 hover:text-slate-900' }}">
            <div class="relative">
                <i data-lucide="arrow-left-right" class="w-5 h-5"></i>
                <span x-show="$store.compare && $store.compare.count > 0" x-text="$store.compare.count" class="absolute -top-1.5 -right-2 bg-indigo-600 text-white font-black text-[9px] w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white">0</span>
            </div>
            <span class="text-[10px]">Compare</span>
        </a>

        <button type="button" @click="$store.cart.openDrawer()" class="flex flex-col items-center gap-0.5 py-1 px-1.5 rounded-lg relative text-slate-500 hover:text-slate-900">
            <div class="relative">
                <i data-lucide="shopping-bag" class="w-5 h-5 text-electric-600"></i>
                <span x-show="$store.cart.count > 0" x-text="$store.cart.count" class="absolute -top-1.5 -right-2 bg-flare-600 text-white font-black text-[9px] w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white">0</span>
            </div>
            <span class="text-[10px]">Cart</span>
        </button>
    </div>

    <script>
        // Anti-scraping decoding & dynamic link generator
        (function() {
            function revealProtectedContacts() {
                document.querySelectorAll('[data-antiscrape]').forEach(function(el) {
                    var type = el.getAttribute('data-antiscrape');
                    var payload = el.getAttribute('data-payload');
                    if (!payload) return;
                    try {
                        var decoded = atob(payload);
                        if (type === 'tel') {
                            var cleanNumber = decoded.replace(/[^0-9+]/g, '');
                            el.setAttribute('href', 'tel:' + cleanNumber);
                            var placeholder = el.querySelector('.antiscrape-placeholder');
                            if (placeholder) {
                                placeholder.textContent = decoded;
                            }
                        } else if (type === 'email') {
                            el.setAttribute('href', 'mailto:' + decoded);
                            var placeholder = el.querySelector('.antiscrape-placeholder');
                            if (placeholder) {
                                placeholder.textContent = decoded;
                            }
                        } else if (type === 'link') {
                            el.setAttribute('href', decoded);
                            el.setAttribute('rel', 'nofollow noopener noreferrer');
                        }
                    } catch (e) {
                        console.error('Safe decode error', e);
                    }
                });
                if (window.lucide && window.lucide.createIcons) {
                    window.lucide.createIcons();
                }
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', revealProtectedContacts);
            } else {
                revealProtectedContacts();
            }
        })();

        window.updateCartItemQty = function(itemId, qty) {
            if (window.Alpine && Alpine.store('cart') && Alpine.store('cart').updateItem) {
                Alpine.store('cart').updateItem(itemId, qty);
                return;
            }
            if (qty <= 0) {
                window.removeCartItem(itemId);
                return;
            }
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            fetch('/api/cart/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ item_id: itemId, quantity: qty })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (window.Alpine && Alpine.store('cart')) {
                        Alpine.store('cart').count = data.cart_count;
                        Alpine.store('cart').subtotal = data.cart_subtotal;
                    }
                    window.dispatchEvent(new CustomEvent('load-cart-drawer'));
                    if (window.Alpine && Alpine.store('toast')) {
                        Alpine.store('toast').show('Quantity updated', 'success');
                    }
                }
            })
            .catch(err => console.error(err));
        };

        window.removeCartItem = function(itemId) {
            if (window.Alpine && Alpine.store('cart') && Alpine.store('cart').removeItem) {
                Alpine.store('cart').removeItem(itemId);
                return;
            }
            fetch('/cart/remove/' + itemId, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (window.Alpine && Alpine.store('cart')) {
                        Alpine.store('cart').count = data.cart_count;
                        Alpine.store('cart').subtotal = data.cart_subtotal;
                    }
                    window.dispatchEvent(new CustomEvent('load-cart-drawer'));
                    if (window.Alpine && Alpine.store('toast')) {
                        Alpine.store('toast').show('Item removed from basket', 'info');
                    }
                }
            })
            .catch(err => console.error(err));
        };
    </script>

    @include('partials.whatsapp-button')
    @stack('scripts')
</body>
</html>
