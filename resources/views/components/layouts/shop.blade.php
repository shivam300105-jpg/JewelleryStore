<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Jewellery Store' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FFFDF9; color: #2b2620; }
        .font-royal { font-family: 'Playfair Display', serif; }
        .text-brand { color: #8a1538; }
        .bg-brand { background-color: #8a1538; }
        .border-brand { border-color: #8a1538; }
        .text-gold { color: #b8860b; }
        .btn-gold { background: linear-gradient(135deg, #d4af37, #b8860b); color: #fff; }
        .bg-dark-luxe { background: linear-gradient(135deg, #3d0a1c, #5c1029); }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#FFFDF9]">

    <header x-data="{ scrolled: false, megaOpen: false }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 40)" class="bg-white z-50 shadow-sm" :class="megaOpen ? 'relative' : 'sticky top-0'">

    {{-- ROW 1: Logo + Search + Icons --}}
    <div class="max-w-7xl mx-auto px-8">
        <div class="flex items-center justify-between h-20 gap-6">

            <a href="{{ route('shop.home') }}" class="flex-shrink-0">
                <img src="{{ asset('images/A.S Jewellers Logo.png') }}" alt="A.S Jewellers" class="h-14 w-auto">
            </a>

            <form action="{{ route('shop.search') }}" method="GET" class="flex-1 mx-6" style="max-width: 480px;">
                <div class="relative">
                    <input type="text" name="q" id="headerSearchInput" autocomplete="off"
                           class="w-full h-11 border border-gray-200 rounded-full pl-5 pr-11 text-sm text-gray-700 shadow-sm hover:shadow-md transition duration-300 focus:outline-none focus:border-brand">

                    <div id="searchOverlay" class="absolute left-5 top-0 h-11 flex items-center gap-1 text-sm text-gray-400 pointer-events-none overflow-hidden">
                        <span>Search for</span>
                        <span class="relative inline-block overflow-hidden" style="height: 18px; width: 150px;">
                            <span id="animatedWord" class="absolute left-0 top-0 inline-block whitespace-nowrap" style="transition: transform 0.45s cubic-bezier(0.65,0,0.35,1), opacity 0.35s ease;">Gold Necklace</span>
                        </span>
                    </div>

                    <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-brand hover:text-[#b8860b] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
                    </button>
                </div>
            </form>

            <div class="flex items-center gap-5 flex-shrink-0">

                <a href="{{ route('shop.products') }}" class="text-brand hover:text-[#b8860b] transition" title="Special Offers">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12l3 5-9 13L3 8l3-5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8h18M9 3l3 5 3-5"/>
                    </svg>
                </a>

                <a href="#" class="text-brand hover:text-[#b8860b] transition" title="Find a Store">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </a>

                {{-- Wishlist — Hamesha visible, guest ko login pe redirect kar dega --}}
                <a href="{{ auth()->check() ? route('shop.wishlist') : route('login') }}" class="text-brand hover:text-[#b8860b] transition" title="Wishlist">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </a>

                {{-- Account --}}
                @auth
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.outside="open = false" class="text-brand hover:text-[#b8860b] transition" title="My Account">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </button>
                        <div x-show="open" x-transition style="display: none;" class="absolute right-0 mt-3 w-44 bg-white rounded-lg shadow-xl border border-gray-100 py-2 z-50">
                            <a href="{{ route('shop.orders') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">My Orders</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-brand hover:text-[#b8860b] transition" title="Login / Register">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                @endauth

                {{-- Cart — Hamesha visible, guest ko login pe redirect kar dega --}}
                <a href="{{ auth()->check() ? route('shop.cart') : route('login') }}" class="relative text-brand hover:text-[#b8860b] transition" title="Cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- ROW 2: Navigation Menu (collapses on scroll, stays if a mega menu is open) --}}
    <div x-show="!scrolled || megaOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="bg-white">
        <div class="max-w-7xl mx-auto px-8">
            <nav class="flex items-center justify-center gap-9 h-11 text-[13px] text-gray-600 whitespace-nowrap relative">

                <a href="{{ route('shop.home') }}" class="group relative py-3 hover:text-brand hover:font-semibold transition-all duration-200">
                    Home
                    <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand w-0 group-hover:w-full transition-all duration-300"></span>
                </a>

                {{-- ALL JEWELLERY (Mega Menu) --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true; megaOpen = true" @mouseleave="open = false; megaOpen = false">
                    <a href="{{ route('shop.products') }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="open ? 'text-brand font-semibold' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                            <path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/>
                            <path d="M12 9v4" stroke-linecap="round"/>
                            <path d="M12 13a2.5 2.5 0 100 5 2.5 2.5 0 000-5z"/>
                        </svg>
                        <span>All Jewellery</span>
                        <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="open ? 'w-full' : 'w-0'"></span>
                    </a>

                    {{-- Dropdown scrolls with the page (absolute, not fixed); JS aligns it to the viewport's left edge --}}
                    <div x-show="open" x-transition x-ref="panel"
                         x-effect="if (open) $refs.panel.style.left = (-$root.getBoundingClientRect().left) + 'px'"
                         class="absolute top-full pt-2 z-50" style="width: 100vw; display: none;">
                        <div class="bg-white shadow-2xl border-t border-gray-100">
                            <div class="max-w-7xl mx-auto px-8 flex">
                                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Occasion</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Gender</p>
                                </div>

                                <div class="grid grid-cols-3 gap-8 px-8 py-16 flex-1">
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Necklaces']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Necklaces</a>
                                        <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Earrings</a>
                                        <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Rings</a>
                                    </div>
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Bangles']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Bangles</a>
                                        <a href="{{ route('shop.products', ['category_name' => 'Bracelets']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Bracelets</a>
                                        <a href="{{ route('shop.products', ['category_name' => 'Chains']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Chains</a>
                                    </div>
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Mangalsutra</a>
                                        <a href="{{ route('shop.products') }}" class="block text-sm font-medium text-brand hover:underline">View All →</a>
                                    </div>
                                </div>

                                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                                    <img src="{{ asset('images/menu-all-jewellery.jpg') }}" alt="All Jewellery" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                                        <p class="text-white text-sm font-semibold leading-snug">Jewellery For Every Moment</p>
                                        <a href="{{ route('shop.products') }}" class="text-white text-xs underline mt-1">Explore Now →</a>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-[#FBF3E9] px-8 py-4">
                                <div class="max-w-7xl mx-auto flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Jewellery For Every Moment</p>
                                        <p class="text-xs text-gray-500">Explore our complete collection</p>
                                    </div>
                                    <a href="{{ route('shop.products') }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- GOLD (Mega Menu) --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true; megaOpen = true" @mouseleave="open = false; megaOpen = false">
                    <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="open ? 'text-brand font-semibold' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="7.5"/>
                            <circle cx="12" cy="12" r="4"/>
                        </svg>
                        <span>Gold</span>
                        <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="open ? 'w-full' : 'w-0'"></span>
                    </a>

                    <div x-show="open" x-transition x-ref="panel"
                         x-effect="if (open) $refs.panel.style.left = (-$root.getBoundingClientRect().left) + 'px'"
                         class="absolute top-full pt-2 z-50" style="width: 100vw; display: none;">
                        <div class="bg-white shadow-2xl border-t border-gray-100">
                            <div class="max-w-7xl mx-auto px-8 flex">
                                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Gold Coin</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Metal</p>
                                </div>

                                <div class="grid grid-cols-3 gap-8 px-8 py-16 flex-1">
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Necklaces', 'metal_type' => 'Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Gold Necklaces</a>
                                        <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Gold Rings</a>
                                    </div>
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Bangles', 'metal_type' => 'Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Gold Bangles</a>
                                        <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Gold Earrings</a>
                                    </div>
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra', 'metal_type' => 'Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Gold Mangalsutra</a>
                                        <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="block text-sm font-medium text-brand hover:underline">View All →</a>
                                    </div>
                                </div>

                                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                                    <img src="{{ asset('images/menu-gold.jpg') }}" alt="Gold Jewellery" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                                        <p class="text-white text-sm font-semibold leading-snug">From Classic to Contemporary</p>
                                        <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="text-white text-xs underline mt-1">Explore Now →</a>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-[#FBF3E9] px-8 py-4">
                                <div class="max-w-7xl mx-auto flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">From Classic to Contemporary</p>
                                        <p class="text-xs text-gray-500">Explore our gold collection</p>
                                    </div>
                                    <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DIAMOND (Mega Menu) --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true; megaOpen = true" @mouseleave="open = false; megaOpen = false">
                    <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="open ? 'text-brand font-semibold' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                            <path d="M7 4h10l4 5-9 11L3 9l4-5z"/>
                            <path d="M3 9h18M9 4l1.5 5L12 20l1.5-11L15 4"/>
                        </svg>
                        <span>Diamond</span>
                        <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="open ? 'w-full' : 'w-0'"></span>
                    </a>

                    <div x-show="open" x-transition x-ref="panel"
                         x-effect="if (open) $refs.panel.style.left = (-$root.getBoundingClientRect().left) + 'px'"
                         class="absolute top-full pt-2 z-50" style="width: 100vw; display: none;">
                        <div class="bg-white shadow-2xl border-t border-gray-100">
                            <div class="max-w-7xl mx-auto px-8 flex">
                                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Occasion</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Gender</p>
                                </div>

                                <div class="grid grid-cols-3 gap-8 px-8 py-16 flex-1">
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Necklaces', 'metal_type' => 'White Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Diamond Necklaces</a>
                                        <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Platinum']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Diamond Rings</a>
                                    </div>
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'White Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Diamond Earrings</a>
                                        <a href="{{ route('shop.products', ['category_name' => 'Bracelets', 'metal_type' => 'White Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Diamond Bracelets</a>
                                    </div>
                                    <div class="space-y-4">
                                        <a href="{{ route('shop.products', ['category_name' => 'Bangles', 'metal_type' => 'White Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Diamond Bangles</a>
                                        <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="block text-sm font-medium text-brand hover:underline">View All →</a>
                                    </div>
                                </div>

                                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                                    <img src="{{ asset('images/menu-diamond.jpg') }}" alt="Diamond Jewellery" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                                        <p class="text-white text-sm font-semibold leading-snug">Diamonds for Every Sparkle</p>
                                        <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="text-white text-xs underline mt-1">Explore Now →</a>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-[#FBF3E9] px-8 py-4">
                                <div class="max-w-7xl mx-auto flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Diamonds for Every Sparkle</p>
                                        <p class="text-xs text-gray-500">Exquisite designs await</p>
                                    </div>
                                    <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- EARRINGS (Mega Menu) --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true; megaOpen = true" @mouseleave="open = false; megaOpen = false">
                    <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="open ? 'text-brand font-semibold' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                            <circle cx="12" cy="4.5" r="1.6"/>
                            <path d="M12 6.2v3" stroke-linecap="round"/>
                            <path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/>
                        </svg>
                        <span>Earrings</span>
                        <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="open ? 'w-full' : 'w-0'"></span>
                    </a>

                    <div x-show="open" x-transition x-ref="panel"
                         x-effect="if (open) $refs.panel.style.left = (-$root.getBoundingClientRect().left) + 'px'"
                         class="absolute top-full pt-2 z-50" style="width: 100vw; display: none;">
                        <div class="bg-white shadow-2xl border-t border-gray-100">
                            <div class="max-w-7xl mx-auto px-8 flex">
                                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Occasion</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Metal &amp; Stones</p>
                                </div>

                                <div class="grid grid-cols-2 gap-8 px-8 py-16 flex-1">
                                    <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="block text-sm text-gray-700 hover:text-brand transition">All Earrings</a>
                                    <a href="{{ route('shop.search', ['q' => 'Jhumka']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Jhumkas</a>
                                    <a href="{{ route('shop.search', ['q' => 'Drop Earrings']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Drop &amp; Danglers</a>
                                    <a href="{{ route('shop.search', ['q' => 'Stud']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Studs &amp; Tops</a>
                                </div>

                                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                                    <img src="{{ asset('images/menu-earrings.jpg') }}" alt="Earrings" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                                        <p class="text-white text-sm font-semibold leading-snug">Singular brilliance, infinite charm</p>
                                        <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="text-white text-xs underline mt-1">Shop Now →</a>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-[#FBF3E9] px-8 py-4">
                                <div class="max-w-7xl mx-auto flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-800">Earrings for Every Elegance</p>
                                    <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RINGS (Mega Menu) --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true; megaOpen = true" @mouseleave="open = false; megaOpen = false">
                    <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="open ? 'text-brand font-semibold' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                            <path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/>
                            <circle cx="12" cy="14" r="6.5"/>
                        </svg>
                        <span>Rings</span>
                        <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="open ? 'w-full' : 'w-0'"></span>
                    </a>

                    <div x-show="open" x-transition x-ref="panel"
                         x-effect="if (open) $refs.panel.style.left = (-$root.getBoundingClientRect().left) + 'px'"
                         class="absolute top-full pt-2 z-50" style="width: 100vw; display: none;">
                        <div class="bg-white shadow-2xl border-t border-gray-100">
                            <div class="max-w-7xl mx-auto px-8 flex">
                                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Occasion</p>
                                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Metal &amp; Stones</p>
                                </div>

                                <div class="grid grid-cols-2 gap-8 px-8 py-16 flex-1">
                                    <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="block text-sm text-gray-700 hover:text-brand transition">All Rings</a>
                                    <a href="{{ route('shop.search', ['q' => 'Engagement Ring']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Engagement Rings</a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Platinum']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Platinum Rings</a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Gold Rings</a>
                                </div>

                                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                                    <img src="{{ asset('images/menu-rings.jpg') }}" alt="Rings" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                                        <p class="text-white text-sm font-semibold leading-snug">A Ring That Speaks Your Heart</p>
                                        <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="text-white text-xs underline mt-1">Shop Now →</a>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-[#FBF3E9] px-8 py-4">
                                <div class="max-w-7xl mx-auto flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-800">A Ring That Speaks Your Heart</p>
                                    <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('shop.search', ['q' => 'Bridal']) }}" class="group relative flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                        <path d="M12 2v2.5" stroke-linecap="round"/>
                        <path d="M7 6.5h10l1.5 3H5.5L7 6.5z"/>
                        <path d="M5.5 9.5c0 6 2.8 9.5 6.5 12.5 3.7-3 6.5-6.5 6.5-12.5" stroke-linecap="round"/>
                    </svg>
                    <span>Bridal</span>
                    <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand w-0 group-hover:w-full transition-all duration-300"></span>
                </a>
            </nav>
        </div>
    </div>
</header>

    <script>
        (function () {
            const words = ['Gold Necklace', 'Diamond Ring', 'Earrings', 'Mangalsutra', 'Bangles', 'Chains', 'Bracelets', 'Daily Wear Jewellery'];
            const wordEl = document.getElementById('animatedWord');
            const overlay = document.getElementById('searchOverlay');
            const input = document.getElementById('headerSearchInput');
            let i = 0;

            function rotate() {
                // Slide current word up and fade out (shutter exit)
                wordEl.style.transform = 'translateY(-20px)';
                wordEl.style.opacity = '0';

                setTimeout(() => {
                    // Jump to next word, positioned below, invisible
                    i = (i + 1) % words.length;
                    wordEl.textContent = words[i];
                    wordEl.style.transition = 'none';
                    wordEl.style.transform = 'translateY(20px)';
                    wordEl.style.opacity = '0';

                    // Force reflow so the next transition applies
                    void wordEl.offsetWidth;

                    // Slide new word up into place (shutter entry)
                    requestAnimationFrame(() => {
                        wordEl.style.transition = 'transform 0.45s cubic-bezier(0.65,0,0.35,1), opacity 0.35s ease';
                        wordEl.style.transform = 'translateY(0)';
                        wordEl.style.opacity = '1';
                    });
                }, 450);
            }

            setInterval(rotate, 2600);

            if (input && overlay) {
                function toggleOverlay() {
                    overlay.style.display = (input.value.length > 0) ? 'none' : 'flex';
                }
                input.addEventListener('input', toggleOverlay);
                input.addEventListener('focus', () => overlay.style.opacity = '0.5');
                input.addEventListener('blur', () => overlay.style.opacity = '1');
            }
        })();
    </script>

    @if (session('success'))
        <div class="max-w-7xl mx-auto px-6 mt-4">
            <div class="p-3 bg-green-50 border border-green-200 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        </div>
    @endif

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-[#3d0a1c] text-gray-300 mt-24">
        <div class="max-w-7xl mx-auto px-6 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <a href="{{ route('shop.home') }}">
                    <img
                        src="{{ asset('images/A.S_Jewellers_Logo-removebg-preview.png') }}"
                        alt="A.S Jewellers"
                        class="h-14 w-auto">
                </a>
                <p class="text-sm text-gray-400 leading-relaxed">Traditional craftsmanship, modern elegance — timeless jewellery for every occasion.</p>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3 text-sm tracking-wider uppercase">Quick Links</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-white">About Us</a></li>
                    <li><a href="#" class="hover:text-white">Contact</a></li>
                    <li><a href="{{ route('shop.orders') }}" class="hover:text-white">Track Order</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3 text-sm tracking-wider uppercase">Categories</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="{{ route('shop.products') }}" class="hover:text-white">Gold Jewellery</a></li>
                    <li><a href="{{ route('shop.products') }}" class="hover:text-white">Diamond Jewellery</a></li>
                    <li><a href="{{ route('shop.products') }}" class="hover:text-white">Bridal Collection</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3 text-sm tracking-wider uppercase">Newsletter</h4>
                <p class="text-sm text-gray-400 mb-3">Latest collections seedha inbox mein.</p>
                <div class="flex">
                    <input type="email" placeholder="Email address" class="bg-white/10 border border-white/20 rounded-l px-3 py-2 text-sm w-full text-white placeholder-gray-400 focus:outline-none">
                    <button class="btn-gold px-4 rounded-r text-sm font-medium">Join</button>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} Jewellery Store. All rights reserved.
        </div>
    </footer>
    
</body>
</html>