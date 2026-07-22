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

    <div x-data="{ scrolled: false, activeMenu: null }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 40)">

    <header class="bg-white sticky top-0 z-50 shadow-sm">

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

        {{-- ROW 2: Navigation Menu — triggers only, no dropdown markup inside header anymore --}}
        <div x-show="!scrolled"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="bg-white">
            <div class="max-w-7xl mx-auto px-8">
                <nav class="flex items-center justify-center gap-9 h-11 text-[13px] text-gray-600 whitespace-nowrap relative">

                    <div class="relative" @mouseenter="activeMenu = 'all'" @mouseleave="if (activeMenu === 'all') activeMenu = null">
                        <a href="{{ route('shop.products') }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'all' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/>
                                <path d="M12 9v4" stroke-linecap="round"/>
                                <path d="M12 13a2.5 2.5 0 100 5 2.5 2.5 0 000-5z"/>
                            </svg>
                            <span>All Jewellery</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'all' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'gold'" @mouseleave="if (activeMenu === 'gold') activeMenu = null">
                        <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'gold' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="7.5"/>
                                <circle cx="12" cy="12" r="4"/>
                            </svg>
                            <span>Gold</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'gold' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'diamond'" @mouseleave="if (activeMenu === 'diamond') activeMenu = null">
                        <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'diamond' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <path d="M7 4h10l4 5-9 11L3 9l4-5z"/>
                                <path d="M3 9h18M9 4l1.5 5L12 20l1.5-11L15 4"/>
                            </svg>
                            <span>Diamond</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'diamond' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'earrings'" @mouseleave="if (activeMenu === 'earrings') activeMenu = null">
                        <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'earrings' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <circle cx="12" cy="4.5" r="1.6"/>
                                <path d="M12 6.2v3" stroke-linecap="round"/>
                                <path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/>
                            </svg>
                            <span>Earrings</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'earrings' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'rings'" @mouseleave="if (activeMenu === 'rings') activeMenu = null">
                        <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'rings' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/>
                                <circle cx="12" cy="14" r="6.5"/>
                            </svg>
                            <span>Rings</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'rings' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'dailywear'" @mouseleave="if (activeMenu === 'dailywear') activeMenu = null">
                        <a href="{{ route('shop.search', ['q' => 'Daily Wear']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'dailywear' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <circle cx="8" cy="12" r="3.5"/>
                                <circle cx="16" cy="12" r="3.5"/>
                            </svg>
                            <span>Daily Wear</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'dailywear' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'gemstone'" @mouseleave="if (activeMenu === 'gemstone') activeMenu = null">
                        <a href="{{ route('shop.search', ['q' => 'Gemstone']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'gemstone' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <path d="M8 3h8l5 6-9 12L3 9l5-6z"/>
                            </svg>
                            <span>Gemstone</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'gemstone' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'wedding'" @mouseleave="if (activeMenu === 'wedding') activeMenu = null">
                        <a href="{{ route('shop.search', ['q' => 'Wedding']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'wedding' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <circle cx="8" cy="12" r="5"/>
                                <circle cx="16" cy="12" r="5"/>
                            </svg>
                            <span>Wedding</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'wedding' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'gifting'" @mouseleave="if (activeMenu === 'gifting') activeMenu = null">
                        <a href="{{ route('shop.search', ['q' => 'Gift']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'gifting' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <rect x="4" y="9" width="16" height="11" rx="1"/>
                                <path d="M4 9h16M12 9v11M12 9c-2-4-6-4-6 0M12 9c2-4 6-4 6 0" stroke-linecap="round"/>
                            </svg>
                            <span>Gifting</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'gifting' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="activeMenu = 'more'" @mouseleave="if (activeMenu === 'more') activeMenu = null">
                        <a href="{{ route('shop.products') }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'more' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/>
                            </svg>
                            <span>More</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'more' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    {{-- Mega menu panels — live OUTSIDE the sticky header, as a normal document sibling. --}}
    <div class="relative z-40" @mouseleave="activeMenu = null">

        {{-- ============ ALL JEWELLERY MEGA MENU ============ --}}
        <div x-show="activeMenu === 'all'" x-transition @mouseenter="activeMenu = 'all'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-1 flex-shrink-0">
                    <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Category</button>
                    <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Price</button>
                    <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                    <button @mouseenter="tab = 'gender'" :class="tab === 'gender' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Gender</button>
                </div>

                <div class="flex-1 py-16 px-10">
                    {{-- CATEGORY --}}
                    <div x-show="tab === 'category'" class="grid grid-cols-3 gap-x-10 gap-y-6">
                        <div class="space-y-5">
                            <a href="{{ route('shop.products') }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <img src="{{ asset('images/all-jewellery-l3.webp') }}" class="w-full h-full object-cover">
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">All Jewellery</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Rings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Finger Rings</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Nose Pin']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Nose Pin']))
                                        <img src="{{ asset('storage/' . $categoryImages['Nose Pin']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M12 6.2v10" stroke-linecap="round"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Nose Pin</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Bangles']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Bangles']))
                                        <img src="{{ asset('storage/' . $categoryImages['Bangles']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Bangles</span>
                            </a>
                        </div>
                        <div class="space-y-5">
                            <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Earrings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Earrings</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Mangalsutra']))
                                        <img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Mangalsutra</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Necklaces']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Necklaces']))
                                        <img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Necklaces</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Bracelets']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Bracelets']))
                                        <img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Bracelets</span>
                            </a>
                        </div>
                        <div class="space-y-5">
                            <a href="{{ route('shop.search', ['q' => 'Pendant']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Pendants']))
                                        <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Pendants</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Chains']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Chains']))
                                        <img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Chains</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Necklace Set']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Necklace Set']))
                                        <img src="{{ asset('storage/' . $categoryImages['Necklace Set']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><path d="M4 10c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Necklace Set</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Pendant Earring Set']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Pendants & Earring Set']))
                                        <img src="{{ asset('storage/' . $categoryImages['Pendants & Earring Set']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="6" r="2"/><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Pendant &amp; Earring Set</span>
                            </a>
                        </div>
                    </div>

                    {{-- PRICE --}}
                    <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13595793/pexels-photo-13595793.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Under ₹25K</p>
                        </a>
                        <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/29038003/pexels-photo-29038003.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹25K - ₹50K</p>
                        </a>
                        <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/31741017/pexels-photo-31741017.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹50K - ₹1L</p>
                        </a>
                        <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_high']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/30780337/pexels-photo-30780337.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹1L &amp; Above</p>
                        </a>
                    </div>

                    {{-- OCCASION --}}
                    <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/28900494/pexels-photo-28900494.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Office Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Casual']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/19646999/pexels-photo-19646999.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Casual Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Bridal']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/12634086/pexels-photo-12634086.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Bridal</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Festive']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Festive</p>
                        </a>
                    </div>

                    {{-- GENDER --}}
                    <div x-show="tab === 'gender'" x-transition class="grid grid-cols-3 gap-5">
                        <a href="{{ route('shop.products') }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/30171219/pexels-photo-30171219.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Women</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Men']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Men</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Kids']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/19891768/pexels-photo-19891768.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Kids &amp; Teens</p>
                        </a>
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

        {{-- ============ GOLD MEGA MENU ============ --}}
        <div x-show="activeMenu === 'gold'" x-transition @mouseenter="activeMenu = 'gold'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-1 flex-shrink-0">
                    <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Category</button>
                    <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Price</button>
                    <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                    <button @mouseenter="tab = 'men'" :class="tab === 'men' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Men</button>
                </div>

                <div class="flex-1 py-16 px-10">
                    {{-- CATEGORY --}}
                    <div x-show="tab === 'category'" class="grid grid-cols-3 gap-x-10 gap-y-6">
                        <div class="space-y-5">
                            <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <img src="{{ asset('images/all-gold.webp') }}" class="w-full h-full object-cover">
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">All Gold</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Earrings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Earrings</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Rings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Rings</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Gold Nose Pin']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Nose Pin']))
                                        <img src="{{ asset('storage/' . $categoryImages['Nose Pin']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M12 6.2v10" stroke-linecap="round"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Nose Pins</span>
                            </a>
                        </div>
                        <div class="space-y-5">
                            <a href="{{ route('shop.products', ['category_name' => 'Bangles', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Bangles']))
                                        <img src="{{ asset('storage/' . $categoryImages['Bangles']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Bangles</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Chains', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Chains']))
                                        <img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Chains</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Gold Engagement Rings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Gold Engagement Rings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Engagement Rings</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Gold Kadas']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Gold Kadas']))
                                        <img src="{{ asset('storage/' . $categoryImages['Gold Kadas']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Kadas</span>
                            </a>
                        </div>
                        <div class="space-y-5">
                            <a href="{{ route('shop.products', ['category_name' => 'Bracelets', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Bracelets']))
                                        <img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Bracelets</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Gold Pendant']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Pendants']))
                                        <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Pendants</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Necklaces', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Necklaces']))
                                        <img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Necklaces</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Mangalsutra']))
                                        <img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Mangalsutras</span>
                            </a>
                        </div>
                    </div>

                    {{-- PRICE --}}
                    <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.products', ['metal_type' => 'Gold', 'max_price' => 25000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13595793/pexels-photo-13595793.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Under ₹25K</p>
                        </a>
                        <a href="{{ route('shop.products', ['metal_type' => 'Gold', 'min_price' => 25000, 'max_price' => 50000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/29038003/pexels-photo-29038003.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹25K - ₹50K</p>
                        </a>
                        <a href="{{ route('shop.products', ['metal_type' => 'Gold', 'min_price' => 50000, 'max_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/31741017/pexels-photo-31741017.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹50K - ₹1L</p>
                        </a>
                        <a href="{{ route('shop.products', ['metal_type' => 'Gold', 'min_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/30780337/pexels-photo-30780337.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹1L &amp; Above</p>
                        </a>
                    </div>

                    {{-- OCCASION --}}
                    <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.search', ['q' => 'Gold Office Wear']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/28900494/pexels-photo-28900494.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Office Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Gold Casual']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/19646999/pexels-photo-19646999.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Casual Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Gold Bridal']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/12634086/pexels-photo-12634086.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Bridal</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Gold Festive']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Festive</p>
                        </a>
                    </div>

                    {{-- MEN --}}
                    <div x-show="tab === 'men'" x-transition class="grid grid-cols-2 gap-x-10 gap-y-5">
                        <a href="{{ route('shop.products', ['category_name' => 'Bracelets', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                @if(!empty($categoryImages['Bracelets']))
                                    <img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>
                                @endif
                            </span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Bracelets</span>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Gold Kadas']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                @if(!empty($categoryImages['Gold Kadas']))
                                    <img src="{{ asset('storage/' . $categoryImages['Gold Kadas']) }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/></svg>
                                @endif
                            </span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Kadas</span>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Chains', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                @if(!empty($categoryImages['Chains']))
                                    <img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>
                                @endif
                            </span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Chains</span>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Men Pendant']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                @if(!empty($categoryImages['Pendants']))
                                    <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                @endif
                            </span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Pendants</span>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                @if(!empty($categoryImages['Gold Engagement Rings']))
                                    <img src="{{ asset('storage/' . $categoryImages['Gold Engagement Rings']) }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                @endif
                            </span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Engagement Rings</span>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                @if(!empty($categoryImages['Rings']))
                                    <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                @endif
                            </span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Rings</span>
                        </a>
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

        {{-- ============ DIAMOND MEGA MENU ============ --}}
        <div x-show="activeMenu === 'diamond'" x-transition @mouseenter="activeMenu = 'diamond'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-1 flex-shrink-0">
                    <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Category</button>
                    <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Price</button>
                    <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                    <button @mouseenter="tab = 'gender'" :class="tab === 'gender' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Gender</button>
                </div>

                <div class="flex-1 py-16 px-10">
                    {{-- CATEGORY --}}
                    <div x-show="tab === 'category'" class="grid grid-cols-3 gap-x-10 gap-y-6">
                        <div class="space-y-5">
                            <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <img src="{{ asset('images/all-diamonds.webp') }}" class="w-full h-full object-cover">
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">All Diamond</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Diamond Earrings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Diamond Earrings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Earrings</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Diamond Necklace Set']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Diamond Necklace Set']))
                                        <img src="{{ asset('storage/' . $categoryImages['Diamond Necklace Set']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><path d="M4 10c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Necklace Set</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Diamond Pendant']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Pendants']))
                                        <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Pendants</span>
                            </a>
                        </div>
                        <div class="space-y-5">
                            <a href="{{ route('shop.products', ['category_name' => 'Diamond Bangles']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Diamond Bangles']))
                                        <img src="{{ asset('storage/' . $categoryImages['Diamond Bangles']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Bangles</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Diamond Rings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Rings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Rings</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Necklaces', 'metal_type' => 'White Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Necklaces']))
                                        <img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Necklaces</span>
                            </a>
                        </div>
                        <div class="space-y-5">
                            <a href="{{ route('shop.products', ['category_name' => 'Diamond Bracelets']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Bracelets']))
                                        <img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Bracelets</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra', 'metal_type' => 'White Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Mangalsutra']))
                                        <img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Mangalsutra</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Diamond Nose Pin']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Nose Pin']))
                                        <img src="{{ asset('storage/' . $categoryImages['Nose Pin']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M12 6.2v10" stroke-linecap="round"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Nose Pins</span>
                            </a>
                        </div>
                    </div>

                    {{-- PRICE --}}
                    <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings', 'max_price' => 25000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13595793/pexels-photo-13595793.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Under ₹25K</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings', 'min_price' => 25000, 'max_price' => 50000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/29038003/pexels-photo-29038003.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹25K - ₹50K</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings', 'min_price' => 50000, 'max_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/31741017/pexels-photo-31741017.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹50K - ₹1L</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings', 'min_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/30780337/pexels-photo-30780337.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹1L &amp; Above</p>
                        </a>
                    </div>

                    {{-- OCCASION --}}
                    <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.search', ['q' => 'Diamond Office Wear']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/28900494/pexels-photo-28900494.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Office Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Diamond Casual']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/19646999/pexels-photo-19646999.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Casual Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Diamond Bridal']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/12634086/pexels-photo-12634086.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Bridal</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Diamond Festive']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Festive</p>
                        </a>
                    </div>

                    {{-- GENDER --}}
                    <div x-show="tab === 'gender'" x-transition class="grid grid-cols-3 gap-5">
                        <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/30171219/pexels-photo-30171219.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Women</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Diamond Men']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Men</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Diamond Kids']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/19891768/pexels-photo-19891768.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Kids &amp; Teens</p>
                        </a>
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

        {{-- ============ EARRINGS MEGA MENU ============ --}}
        <div x-show="activeMenu === 'earrings'" x-transition @mouseenter="activeMenu = 'earrings'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-1 flex-shrink-0">
                    <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Category</button>
                    <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Price</button>
                    <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                    <button @mouseenter="tab = 'metal'" :class="tab === 'metal' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Metal &amp; Stones</button>
                </div>

                <div class="flex-1 py-16 px-10">
                    {{-- CATEGORY --}}
                    <div x-show="tab === 'category'" class="grid grid-cols-2 gap-x-10 gap-y-6">
                        <div class="space-y-5">
                            <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Earrings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">All Earrings</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Diamond Earrings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Diamond Earrings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Earrings</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Earrings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Earrings</span>
                            </a>
                        </div>
                        <div class="space-y-5">
                            <a href="{{ route('shop.search', ['q' => 'Jhumka']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-2 8a4 4 0 01-4 3 4 4 0 01-4-3l-2-8z"/></svg>
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Jhumkas</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Drop Earrings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><path d="M12 6.5v9" stroke-linecap="round"/><circle cx="12" cy="17" r="2"/></svg>
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Drop &amp; Danglers</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Hoop']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 4a7 7 0 100 14" stroke-linecap="round"/></svg>
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Hoop &amp; Huggies</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Stud']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/></svg>
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Studs &amp; Tops</span>
                            </a>
                        </div>
                    </div>

                    {{-- PRICE --}}
                    <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'max_price' => 25000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13595793/pexels-photo-13595793.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Under ₹25K</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'min_price' => 25000, 'max_price' => 50000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/29038003/pexels-photo-29038003.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹25K - ₹50K</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'min_price' => 50000, 'max_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/31741017/pexels-photo-31741017.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹50K - ₹1L</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'min_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/30780337/pexels-photo-30780337.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹1L &amp; Above</p>
                        </a>
                    </div>

                    {{-- OCCASION --}}
                    <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.search', ['q' => 'Earrings Office Wear']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/28900494/pexels-photo-28900494.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Office Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Earrings Casual']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/19646999/pexels-photo-19646999.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Casual Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Earrings Bridal']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/12634086/pexels-photo-12634086.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Bridal</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Earrings Festive']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Festive</p>
                        </a>
                    </div>

                    {{-- METAL & STONES --}}
                    <div x-show="tab === 'metal'" x-transition class="grid grid-cols-2 gap-x-10 gap-y-5">
                        <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0"><svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/></svg></span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold</span>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0"><svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M7 4h10l4 5-9 11L3 9l4-5z"/></svg></span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond</span>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Pearl Earrings']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0"><svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="6"/></svg></span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Pearl</span>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Kundan Earrings']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0"><svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3l3 6 6 1-4.5 4.5L18 21l-6-3-6 3 1.5-6.5L3 10l6-1z"/></svg></span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Kundan</span>
                        </a>
                    </div>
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

        {{-- ============ RINGS MEGA MENU (fixed — previously had wrong Gold content) ============ --}}
        <div x-show="activeMenu === 'rings'" x-transition @mouseenter="activeMenu = 'rings'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-1 flex-shrink-0">
                    <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Category</button>
                    <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Price</button>
                    <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                    <button @mouseenter="tab = 'metal'" :class="tab === 'metal' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition">Metal &amp; Stones</button>
                </div>

                <div class="flex-1 py-16 px-10">
                    {{-- CATEGORY --}}
                    <div x-show="tab === 'category'" class="grid grid-cols-2 gap-x-10 gap-y-6">
                        <div class="space-y-5">
                            <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Rings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">All Rings</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Gold Engagement Rings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Gold Engagement Rings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Engagement Rings</span>
                            </a>
                            <a href="{{ route('shop.products', ['category_name' => 'Diamond Rings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    @if(!empty($categoryImages['Rings']))
                                        <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                    @endif
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Platinum Engagement Rings</span>
                            </a>
                        </div>
                        <div class="space-y-5">
                            <a href="{{ route('shop.search', ['q' => 'Diamond Ring']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Rings</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Casual Ring']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/></svg>
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Casual Rings</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Couple Ring']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="9" cy="12" r="5"/><circle cx="15" cy="12" r="5"/></svg>
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Couple Rings</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Men Rings']) }}" class="flex items-center gap-3 group">
                                <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0">
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                </span>
                                <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Rings</span>
                            </a>
                        </div>
                    </div>

                    {{-- PRICE --}}
                    <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.products', ['category_name' => 'Rings', 'max_price' => 25000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13595793/pexels-photo-13595793.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Under ₹25K</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Rings', 'min_price' => 25000, 'max_price' => 50000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/29038003/pexels-photo-29038003.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹25K - ₹50K</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Rings', 'min_price' => 50000, 'max_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/31741017/pexels-photo-31741017.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹50K - ₹1L</p>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Rings', 'min_price' => 100000]) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/30780337/pexels-photo-30780337.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">₹1L &amp; Above</p>
                        </a>
                    </div>

                    {{-- OCCASION --}}
                    <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-5">
                        <a href="{{ route('shop.search', ['q' => 'Rings Office Wear']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/28900494/pexels-photo-28900494.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Office Wear</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Engagement Ring']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/19646999/pexels-photo-19646999.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Engagement</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Bridal Ring']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/12634086/pexels-photo-12634086.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Bridal</p>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Festive Ring']) }}" class="group block rounded-xl overflow-hidden border-2 border-transparent hover:border-brand hover:shadow-lg transition-all duration-200">
                            <div class="h-28 bg-gray-50 overflow-hidden"><img src="https://images.pexels.com/photos/13048652/pexels-photo-13048652.jpeg?w=400" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"></div>
                            <p class="text-center text-xs font-medium text-gray-700 py-2.5">Festive</p>
                        </a>
                    </div>

                    {{-- METAL & STONES --}}
                    <div x-show="tab === 'metal'" x-transition class="grid grid-cols-2 gap-x-10 gap-y-5">
                        <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0"><svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/></svg></span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold</span>
                        </a>
                        <a href="{{ route('shop.products', ['category_name' => 'Diamond Rings']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0"><svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/></svg></span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Platinum</span>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Diamond Ring']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0"><svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M7 4h10l4 5-9 11L3 9l4-5z"/></svg></span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond</span>
                        </a>
                        <a href="{{ route('shop.search', ['q' => 'Gemstone Ring']) }}" class="flex items-center gap-3 group">
                            <span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center group-hover:border-brand transition flex-shrink-0"><svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 3h8l5 6-9 12L3 9l5-6z"/></svg></span>
                            <span class="text-sm text-gray-700 group-hover:text-brand transition">Gemstone</span>
                        </a>
                    </div>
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

        {{-- ============ DAILY WEAR (simple list style) ============ --}}
        <div x-show="activeMenu === 'dailywear'" x-transition @mouseenter="activeMenu = 'dailywear'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Metal</p>
                </div>
                <div class="grid grid-cols-2 gap-8 px-8 py-16 flex-1">
                    <a href="{{ route('shop.search', ['q' => 'Daily Wear']) }}" class="block text-sm text-gray-700 hover:text-brand transition">All Daily Wear</a>
                    <a href="{{ route('shop.products', ['category_name' => 'Chains', 'metal_type' => 'Gold']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Light Chains</a>
                    <a href="{{ route('shop.search', ['q' => 'Simple Earrings']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Simple Earrings</a>
                    <a href="{{ route('shop.products', ['category_name' => 'Bangles']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Everyday Bangles</a>
                </div>
                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                    <img src="{{ asset('images/dailywear-desktop-new-hr.webp') }}" alt="Daily Wear" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                        <p class="text-white text-sm font-semibold leading-snug">Effortless Everyday Elegance</p>
                        <a href="{{ route('shop.search', ['q' => 'Daily Wear']) }}" class="text-white text-xs underline mt-1">Explore Now →</a>
                    </div>
                </div>
            </div>
            <div class="bg-[#FBF3E9] px-8 py-4">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-800">Effortless Everyday Elegance</p>
                    <a href="{{ route('shop.search', ['q' => 'Daily Wear']) }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                </div>
            </div>
        </div>

        {{-- ============ GEMSTONE (simple list style) ============ --}}
        <div x-show="activeMenu === 'gemstone'" x-transition @mouseenter="activeMenu = 'gemstone'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Stone Type</p>
                </div>
                <div class="grid grid-cols-2 gap-8 px-8 py-16 flex-1">
                    <a href="{{ route('shop.search', ['q' => 'Gemstone']) }}" class="block text-sm text-gray-700 hover:text-brand transition">All Gemstone</a>
                    <a href="{{ route('shop.search', ['q' => 'Ruby']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Ruby</a>
                    <a href="{{ route('shop.search', ['q' => 'Emerald']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Emerald</a>
                    <a href="{{ route('shop.search', ['q' => 'Kundan']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Kundan</a>
                    <a href="{{ route('shop.search', ['q' => 'Polki']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Polki</a>
                    <a href="{{ route('shop.search', ['q' => 'Pearl']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Pearl</a>
                </div>
                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                    <img src="{{ asset('images/gemstone-desktop.webp') }}" alt="Gemstone" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                        <p class="text-white text-sm font-semibold leading-snug">Colours That Tell a Story</p>
                        <a href="{{ route('shop.search', ['q' => 'Gemstone']) }}" class="text-white text-xs underline mt-1">Explore Now →</a>
                    </div>
                </div>
            </div>
            <div class="bg-[#FBF3E9] px-8 py-4">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-800">Colours That Tell a Story</p>
                    <a href="{{ route('shop.search', ['q' => 'Gemstone']) }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                </div>
            </div>
        </div>

        {{-- ============ WEDDING (simple list style) ============ --}}
        <div x-show="activeMenu === 'wedding'" x-transition @mouseenter="activeMenu = 'wedding'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Occasion</p>
                </div>
                <div class="grid grid-cols-2 gap-8 px-8 py-16 flex-1">
                    <a href="{{ route('shop.search', ['q' => 'Wedding']) }}" class="block text-sm text-gray-700 hover:text-brand transition">All Wedding</a>
                    <a href="{{ route('shop.search', ['q' => 'Bridal Necklace']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Bridal Necklace Sets</a>
                    <a href="{{ route('shop.search', ['q' => 'Bridal Mangalsutra']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Bridal Mangalsutra</a>
                    <a href="{{ route('shop.search', ['q' => 'Bridal Ring']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Bridal Rings</a>
                    <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Gold Engagement Rings</a>
                </div>
                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                    <img src="{{ asset('images/menu-bridal.jpg') }}" alt="Wedding" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                        <p class="text-white text-sm font-semibold leading-snug">Timeless Pieces for Your Big Day</p>
                        <a href="{{ route('shop.search', ['q' => 'Wedding']) }}" class="text-white text-xs underline mt-1">Explore Now →</a>
                    </div>
                </div>
            </div>
            <div class="bg-[#FBF3E9] px-8 py-4">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-800">The Wedding Edit</p>
                    <a href="{{ route('shop.search', ['q' => 'Wedding']) }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                </div>
            </div>
        </div>

        {{-- ============ GIFTING (simple list style) ============ --}}
        <div x-show="activeMenu === 'gifting'" x-transition @mouseenter="activeMenu = 'gifting'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div class="max-w-7xl mx-auto px-8 flex">
                <div class="w-40 border-r border-gray-100 py-16 pr-4 space-y-6 flex-shrink-0">
                    <p class="text-sm font-semibold text-brand cursor-default">Category</p>
                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Price</p>
                    <p class="text-sm text-gray-500 hover:text-brand transition cursor-pointer">Occasion</p>
                </div>
                <div class="grid grid-cols-2 gap-8 px-8 py-16 flex-1">
                    <a href="{{ route('shop.search', ['q' => 'Gift']) }}" class="block text-sm text-gray-700 hover:text-brand transition">All Gifts</a>
                    <a href="{{ route('shop.search', ['q' => 'Gift Under 10000']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Gifts Under ₹10K</a>
                    <a href="{{ route('shop.products', ['category_name' => 'Nose Pin']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Nose Pins</a>
                    <a href="{{ route('shop.search', ['q' => 'Birthday Gift']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Birthday Gifts</a>
                    <a href="{{ route('shop.search', ['q' => 'Anniversary Gift']) }}" class="block text-sm text-gray-700 hover:text-brand transition">Anniversary Gifts</a>
                </div>
                <div class="w-72 h-[420px] flex-shrink-0 relative my-8 rounded-lg overflow-hidden">
                    <img src="{{ asset('images/Gift Card.png') }}" alt="Gifting" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent flex flex-col justify-end p-4">
                        <p class="text-white text-sm font-semibold leading-snug">A Gift That Lasts Forever</p>
                        <a href="{{ route('shop.search', ['q' => 'Gift']) }}" class="text-white text-xs underline mt-1">Explore Now →</a>
                    </div>
                </div>
            </div>
            <div class="bg-[#FBF3E9] px-8 py-4">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-800">A Gift That Lasts Forever</p>
                    <a href="{{ route('shop.search', ['q' => 'Gift']) }}" class="bg-brand text-white text-xs px-4 py-2 rounded-full">View All</a>
                </div>
            </div>
        </div>

        {{-- ============ MORE (simple list style) ============ --}}
        <div x-show="activeMenu === 'more'" x-transition @mouseenter="activeMenu = 'more'" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100" style="display: none;">
            <div class="max-w-7xl mx-auto px-8 flex">
                <div class="grid grid-cols-2 gap-8 px-8 py-16 flex-1">
                    <a href="{{ route('shop.orders') }}" class="block text-sm text-gray-700 hover:text-brand transition">Track Order</a>
                    <a href="{{ route('shop.wishlist') }}" class="block text-sm text-gray-700 hover:text-brand transition">Wishlist</a>
                    <a href="#" class="block text-sm text-gray-700 hover:text-brand transition">About Us</a>
                    <a href="#" class="block text-sm text-gray-700 hover:text-brand transition">Contact Us</a>
                </div>
            </div>
            <div class="bg-[#FBF3E9] px-8 py-4">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-800">Need Help?</p>
                    <a href="#" class="bg-brand text-white text-xs px-4 py-2 rounded-full">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>
    <script>
        (function () {
            const words = ['Gold Necklace', 'Diamond Ring', 'Earrings', 'Mangalsutra', 'Bangles', 'Chains', 'Bracelets', 'Daily Wear Jewellery'];
            const wordEl = document.getElementById('animatedWord');
            const overlay = document.getElementById('searchOverlay');
            const input = document.getElementById('headerSearchInput');
            let i = 0;

            function rotate() {
                wordEl.style.transform = 'translateY(-20px)';
                wordEl.style.opacity = '0';

                setTimeout(() => {
                    i = (i + 1) % words.length;
                    wordEl.textContent = words[i];
                    wordEl.style.transition = 'none';
                    wordEl.style.transform = 'translateY(20px)';
                    wordEl.style.opacity = '0';

                    void wordEl.offsetWidth;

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