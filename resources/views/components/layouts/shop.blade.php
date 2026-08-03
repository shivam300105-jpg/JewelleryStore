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


        [x-show^="activeMenu === "] {
            min-height: 490px !important;
            overflow: visible !important;
        }

        /* Category grid ko available height tak stretch karo, taaki vertical divider lines bottom tak connected rahein */
        [x-show="tab === 'category'"] {
            flex: 1 1 auto !important;
            min-height: 0 !important;
        }
    </style>
</head>
<body class="bg-[#FFFDF9]">

    <div x-data="{ scrolled: false, activeMenu: null, headerTop: 0, isScrolling: false, lastCloseTime: 0, mobileMenuOpen: false, mobileSearchOpen: false, mobileActiveMenu: null, mobileTab: 'category', currency: 'INR',
        closeMenu() {
            if (this.isScrolling) return;
            this.activeMenu = null;
            this.lastCloseTime = Date.now();
        },
        openMenu(name) {
            if (this.isScrolling) return;
            if (Date.now() - this.lastCloseTime < 200) return;
            this.activeMenu = name;
        }
    }"
x-init="
    let scrollTimer;
    let lastMouseX = 0, lastMouseY = 0;
    window.addEventListener('mousemove', (e) => { lastMouseX = e.clientX; lastMouseY = e.clientY; });
    window.addEventListener('scroll', () => {
        scrolled = window.scrollY > 40;
        isScrolling = true;
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(() => {
            isScrolling = false;
            if (activeMenu) {
                const elUnderMouse = document.elementFromPoint(lastMouseX, lastMouseY);
                if (!elUnderMouse || !$refs.stickyHeader.contains(elUnderMouse)) {
                    activeMenu = null;
                }
            }
        }, 200);
    });
    $watch('activeMenu', (value, oldValue) => { if (value && !oldValue) { headerTop = window.scrollY; } });
    $nextTick(() => { $refs.headerSpacer.style.height = $refs.stickyHeader.offsetHeight + 'px' });
    window.addEventListener('resize', () => { $refs.headerSpacer.style.height = $refs.stickyHeader.offsetHeight + 'px' });
 "
    x-effect="document.body.style.overflow = (activeMenu || mobileMenuOpen) ? 'hidden' : ''">

   <header x-ref="stickyHeader"
        :class="activeMenu ? 'absolute' : 'fixed top-0'"
        :style="activeMenu ? ('top:' + headerTop + 'px;') : ''"
        class="bg-white inset-x-0 z-50 shadow-sm">

        {{-- ROW 1: Logo + Search + Icons --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20 gap-3 lg:gap-6 relative">

                {{-- Hamburger — mobile & tablet only --}}
                <button type="button" @click="mobileMenuOpen = true" class="lg:hidden text-brand flex-shrink-0" aria-label="Open menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <a href="{{ route('shop.home') }}" class="flex-shrink-0">
                    <img src="{{ asset('images/A.S Jewellers Logo.png') }}" alt="A.S Jewellers" class="h-10 lg:h-14 w-auto">
                </a>

                {{-- Desktop / tablet search bar --}}
                <form action="{{ route('shop.search') }}" method="GET" class="hidden md:block absolute left-1/2 -translate-x-1/2 w-full" style="max-width: 480px;">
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

                <div class="flex items-center gap-2 xs:gap-3 sm:gap-5 flex-shrink-0 ml-auto">

                    {{-- Search icon — mobile only, toggles inline search bar below --}}
                    <button type="button" @click="mobileSearchOpen = !mobileSearchOpen" class="md:hidden text-brand hover:text-[#b8860b] transition" title="Search">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
                    </button>

                    <a href="{{ route('shop.products') }}" class="hidden sm:inline-flex text-brand hover:text-[#b8860b] transition" title="Special Offers">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12l3 5-9 13L3 8l3-5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8h18M9 3l3 5 3-5"/>
                        </svg>
                    </a>

                    <a href="#" class="hidden sm:inline-flex text-brand hover:text-[#b8860b] transition" title="Find a Store">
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
                        <div x-data="{ open: false }" class="relative hidden sm:block">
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
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex text-brand hover:text-[#b8860b] transition" title="Login / Register">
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

            {{-- Mobile search bar — toggled by the search icon above --}}
            <div x-show="mobileSearchOpen" x-transition class="md:hidden pb-4" style="display:none;">
                <form action="{{ route('shop.search') }}" method="GET">
                    <div class="relative">
                        <input type="text" name="q" autocomplete="off" placeholder="Search for jewellery..."
                               class="w-full h-11 border border-gray-200 rounded-full pl-5 pr-11 text-sm text-gray-700 shadow-sm focus:outline-none focus:border-brand">
                        <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-brand">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ROW 2: Navigation Menu — DESKTOP ONLY (hidden below the lg breakpoint) --}}
        <div x-show="!scrolled || activeMenu"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="bg-white hidden lg:block"
             @mouseleave="closeMenu()">
            <div class="max-w-7xl mx-auto px-8">
                <nav class="flex items-center justify-center gap-9 h-11 text-[13px] text-gray-600 whitespace-nowrap relative">

                    <div class="relative" 	@mouseenter="openMenu('all')">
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

                    <div class="relative" @mouseenter="openMenu('gold')">
                        <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'gold' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="7.5"/>
                                <circle cx="12" cy="12" r="4"/>
                            </svg>
                            <span>Gold</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'gold' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="openMenu('diamond')">
                        <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'diamond' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <path d="M7 4h10l4 5-9 11L3 9l4-5z"/>
                                <path d="M3 9h18M9 4l1.5 5L12 20l1.5-11L15 4"/>
                            </svg>
                            <span>Diamond</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'diamond' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="openMenu('earrings')">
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

                    <div class="relative" @mouseenter="openMenu('rings')">
                        <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'rings' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/>
                                <circle cx="12" cy="14" r="6.5"/>
                            </svg>
                            <span>Rings</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'rings' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="openMenu('dailywear')">
                        <a href="{{ route('shop.products', ['daily_wear' => 1]) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'dailywear' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <circle cx="8" cy="12" r="3.5"/>
                                <circle cx="16" cy="12" r="3.5"/>
                            </svg>
                            <span>Daily Wear</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'dailywear' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="openMenu('gemstone')">
                        <a href="{{ route('shop.search', ['q' => 'Gemstone']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'gemstone' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <path d="M8 3h8l5 6-9 12L3 9l5-6z"/>
                            </svg>
                            <span>Gemstone</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'gemstone' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" 	@mouseenter="openMenu('wedding')">
                        <a href="{{ route('shop.search', ['q' => 'Wedding']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'wedding' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <circle cx="8" cy="12" r="5"/>
                                <circle cx="16" cy="12" r="5"/>
                            </svg>
                            <span>Wedding</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'wedding' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="openMenu('gifting')">
                        <a href="{{ route('shop.search', ['q' => 'Gift']) }}" class="flex items-center gap-1.5 py-3 hover:text-brand hover:font-semibold transition-all duration-200" :class="activeMenu === 'gifting' ? 'text-brand font-semibold' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                <rect x="4" y="9" width="16" height="11" rx="1"/>
                                <path d="M4 9h16M12 9v11M12 9c-2-4-6-4-6 0M12 9c2-4 6-4 6 0" stroke-linecap="round"/>
                            </svg>
                            <span>Gifting</span>
                            <span class="absolute left-0 -bottom-0.5 h-[3px] bg-brand transition-all duration-300" :class="activeMenu === 'gifting' ? 'w-full' : 'w-0'"></span>
                        </a>
                    </div>

                    <div class="relative" @mouseenter="openMenu('more')">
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
        
    {{-- Mega menu panels — header ke ANDAR --}}
        <div class="absolute top-full inset-x-0 z-40 hidden lg:block">

            {{-- ============ ALL JEWELLERY MEGA MENU ============ --}}
            <div x-show="activeMenu === 'all'" x-transition @mouseenter="openMenu('all')" :class="{ 'pointer-events-none': activeMenu !== 'all' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                    <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                        <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Category</button>
                        <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Price</button>
                        <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                        <button @mouseenter="tab = 'gender'" :class="tab === 'gender' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Gender</button>
                    </div>
                                            
                        <div class="flex-1 px-0 flex flex-col justify-between h-full">
                            {{-- CATEGORY --}}
                            <div
                                x-show="tab === 'category'"
                                class="grid w-full border-b border-gray-200"
                                style="grid-template-columns: repeat(3, minmax(0, 1fr));">

                                {{-- COLUMN 1 --}}
                                <div class="grid grid-rows-4 py-5 pl-0 pr-8 border-r border-gray-200">
                                    <a href="{{ route('shop.products') }}"
                                        class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                                <img
                                                    src="{{ asset('images/all-jewellery-l3.webp') }}"
                                                    class="w-full h-full object-cover rounded-full">
                                            </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">All Jewellery</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Rings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Finger Rings</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Nose Pin']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Nose Pin']))
                                                <img src="{{ asset('storage/' . $categoryImages['Nose Pin']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M12 6.2v10" stroke-linecap="round"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Nose Pin</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Bangles']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Bangles']))
                                                <img src="{{ asset('storage/' . $categoryImages['Bangles']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Bangles</span>
                                    </a>
                                </div>

                                <div class="grid grid-rows-4 py-5 px-8 border-r border-gray-200 h-full">
                                    <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Earrings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Earrings</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Mangalsutra']))
                                                <img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Mangalsutra</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Necklaces']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Necklaces']))
                                                <img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Necklaces</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Bracelets']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Bracelets']))
                                                <img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Bracelets</span>
                                    </a>
                                </div>

                                {{-- COLUMN 3 --}}
                                <div class="grid grid-rows-4 py-5 px-8 h-full">
                                    <a href="{{ route('shop.search', ['q' => 'Pendant']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Pendants']))
                                                <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Pendants</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Chains']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Chains']))
                                                <img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Chains</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Necklace Set']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Necklace Set']))
                                                <img src="{{ asset('storage/' . $categoryImages['Necklace Set']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><path d="M4 10c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Necklace Set</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Pendant Earring Set']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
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
                            <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-x-4 gap-y-3 pt-8 pb-6 px-6 ">
                                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            <25K
                                        </p>

                                    </a> 
                                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-25k-50k-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            25K - 50K
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            50K - 1L
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-1l-above-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            1L & Above
                                        </p>

                                    </a>
                            </div>

                            {{-- OCCASION --}}
                            <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">

                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/office-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Office Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/modern-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Modern Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/casual-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Casual Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/traditional-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Traditional Wear
                                    </p>

                                </a>
                            </div>

                            {{-- GENDER --}}
                            <div x-show="tab === 'gender'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/her-hr.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Women
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/him.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Men
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/kids.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Kids & Teens
                                    </p>
                                </a>
                            </div>

                            <div class="mt-auto px-6 pt-6 pb-6">
                                <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F 1] to-[#FBF3E9]
                                            rounded-2xl
                                            border border-[#F0E4D6]
                                            px-8 py-5
                                            flex items-center justify-between
                                            shadow-sm
                                            hover:shadow-md
                                            transition-all duration-300">
                                    <div>
                                        <p class="text-base font-semibold text-[#4b2323]">Jewellery For Every Moment</p>
                                        <p class="text-sm text-gray-500 mt-1">Explore our complete collection</p>
                                    </div>
                                    <a href="{{ route('shop.products') }}"
                                        class="bg-brand text-white text-sm font-medium
                                        px-6 py-2.5 rounded-full
                                        flex items-center gap-2
                                        hover:bg-[#6d102d]
                                        transition">

                                        View All

                                        <svg class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 12h14M13 5l7 7-7 7"/>

                                        </svg>

                                    </a>
                                </div>
                            </div>
                                                </div>
                        <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                            <a href="{{ route('shop.products') }}"
                            class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                                <!-- Image -->
                                <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                    <img
                                        src="{{ asset('images/menu-all-jewellery.jpg') }}"
                                        alt="All Jewellery"
                                        class="w-full h-full object-cover rounded-2xl">
                                </div>

                                <!-- Content -->
                                <div class="px-4 py-4 bg-white">
                                    <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                        Jewellery For Every Moment
                                    </h3>

                                    <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                        Explore Now
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 17L17 7M9 7h8v8"/>
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        </div>
                    </div>
                </div>

                {{-- ============ GOLD MEGA MENU ============ --}}
                <div x-show="activeMenu === 'gold'" x-transition @mouseenter="openMenu('gold')" :class="{ 'pointer-events-none': activeMenu !== 'gold' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                    <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                        <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                            <button @mouseenter="tab = 'category'"
                                :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'"
                                class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">
                                Category
                            </button>

                            <button @mouseenter="tab = 'price'"
                                :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'"
                                class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">
                                Price
                            </button>

                            <button @mouseenter="tab = 'occasion'"
                                :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'"
                                class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">
                                Occasion
                            </button>

                            <button @mouseenter="tab = 'goldcoin'"
                                :class="tab === 'goldcoin' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'"
                                class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">
                                Gold Coin
                            </button>

                            <button @mouseenter="tab = 'men'"
                                :class="tab === 'men' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'"
                                class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">
                                Men
                            </button>

                            <button @mouseenter="tab = 'metal'"
                                :class="tab === 'metal' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'"
                                class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">
                                Metal
                            </button>
                        </div>

                        <div class="flex-1 px-0 flex flex-col justify-between h-full">
                            {{-- CATEGORY --}}
                            <div
                                x-show="tab === 'category'"
                                class="grid w-full border-b border-gray-200"
                                style="grid-template-columns: repeat(3, minmax(0, 1fr));">
                                <div class="flex flex-col py-5 pl-0 pr-8 border-r border-gray-200 gap-1">
                                    <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            <img src="{{ asset('images/all-gold.webp') }}" class="w-full h-full object-cover">
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">All Gold</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Earrings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Earrings</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Rings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Rings</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Gold Nose Pin']) }}" class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Nose Pin']))
                                                <img src="{{ asset('storage/' . $categoryImages['Nose Pin']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M12 6.2v10" stroke-linecap="round"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Nose Pins</span>
                                    </a>
                                </div>
                                <div class="flex flex-col py-5 px-8 border-r border-gray-200 gap-1">
                                    <a href="{{ route('shop.products', ['category_name' => 'Bangles', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Bangles']))
                                                <img src="{{ asset('storage/' . $categoryImages['Bangles']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Bangles</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Chains', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Chains']))
                                                <img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Chains</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Gold Engagement Rings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Gold Engagement Rings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Engagement Rings</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Gold Kadas']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Gold Kadas']))
                                                <img src="{{ asset('storage/' . $categoryImages['Gold Kadas']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Kadas</span>
                                    </a>
                                </div>
                                <div class="flex flex-col py-5 px-8 gap-1">
                                    <a href="{{ route('shop.products', ['category_name' => 'Bracelets', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Bracelets']))
                                                <img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Bracelets</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Gold Pendant']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Pendants']))
                                                <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Pendants</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Necklaces', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Necklaces']))
                                                <img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Necklaces</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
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
                            <div x-show="tab === 'price'" x-transition
                                class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            <25K
                                        </p>

                                    </a> 
                                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-25k-50k-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            25K - 50K
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            50K - 1L
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            1L & Above
                                        </p>

                                    </a>
                            </div>

                            {{-- OCCASION --}}
                            <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/office-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Office Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Modern Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/modern-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Modern Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Casual Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/casual-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Casual Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Traditional Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/traditional-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Traditional Wear
                                    </p>

                                </a>
                            </div>
                            {{-- GOLD COIN --}}
                            <div
                                x-show="tab === 'goldcoin'"
                                x-transition
                                class="grid w-full border-b border-gray-200"
                                style="grid-template-columns: repeat(3, minmax(0, 1fr));">
                                
                                <div class="flex flex-col py-5 pl-0 pr-8 border-r border-gray-200 space-y-2">
                                    <a href="{{ route('shop.search',['q'=>'Special Coin']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center">

                                            <img src="{{ asset('images/special-coins.webp') }}"
                                                class="w-full h-full object-cover">

                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand">
                                            Special Coins
                                        </span>

                                    </a>
                                
                                    <a href="{{ route('shop.search',['q'=>'1 Gram Coin']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center">

                                            <img src="{{ asset('images/Gold-Coin.webp') }}"
                                                class="w-full h-full object-cover">

                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand">
                                            1 Gram
                                        </span>

                                    </a>

                                    <a href="{{ route('shop.search',['q'=>'2 Gram Coin']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center">

                                            <img src="{{ asset('images/Gold-Coin.webp') }}"
                                                class="w-full h-full object-cover">

                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand">
                                            2 Gram
                                        </span>

                                    </a>
                                </div>

                                <div class="flex flex-col py-5 px-8 border-r border-gray-200 space-y-2">
                                    <a href="{{ route('shop.search',['q'=>'4 Gram Coin']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center">
                                            <img src="{{ asset('images/Gold-Coin.webp') }}"
                                                class="w-full h-full object-cover">
                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand">
                                            4 Gram
                                        </span>

                                    </a>

                                    <a href="{{ route('shop.search',['q'=>'5 Gram Coin']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center">
                                            <img src="{{ asset('images/Gold-Coin.webp') }}"
                                                class="w-full h-full object-cover">
                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand">
                                            5 Gram
                                        </span>

                                    </a>
                                </div>

                                <div class="flex flex-col py-5 px-8 space-y-2">
                                    <a href="{{ route('shop.search',['q'=>'8 Gram Coin']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center">
                                            <img src="{{ asset('images/Gold-Coin.webp') }}"
                                                class="w-full h-full object-cover">
                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand">
                                            8 Gram
                                        </span>

                                    </a>

                                    <a href="{{ route('shop.search',['q'=>'10 Gram Coin']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center">
                                            <img src="{{ asset('images/Gold-Coin.webp') }}"
                                                class="w-full h-full object-cover">
                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand">
                                            10 Gram
                                        </span>

                                    </a>
                                </div>
                            </div>

                            {{-- MEN --}}
                            <div
                                x-show="tab === 'men'"
                                x-transition
                                class="grid w-full border-b border-gray-200"
                                style="grid-template-columns: repeat(3, minmax(0, 1fr));">
                                <div class="flex flex-col py-5 pl-0 pr-8 border-r border-gray-200 space-y-2">
                                    <a href="{{ route('shop.products', ['category_name' => 'Bracelets', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Bracelets']))
                                                <img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Bracelets</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Gold Kadas']) }}" class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Gold Kadas']))
                                                <img src="{{ asset('storage/' . $categoryImages['Gold Kadas']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Kadas</span>
                                    </a>
                                </div>
                                <div class="flex flex-col py-5 px-8 border-r border-gray-200 space-y-2">
                                    <a href="{{ route('shop.products', ['category_name' => 'Chains', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Chains']))
                                                <img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Chains</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Men Pendant']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Pendants']))
                                                <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Pendants</span>
                                    </a>
                                </div>
                                <div class="flex flex-col py-5 px-8 space-y-2">
                                    <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Gold Engagement Rings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Gold Engagement Rings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Engagement Rings</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span
                                            class="w-10 h-10 rounded-full overflow-hidden
                                            border border-[#ECE7DF]
                                            bg-white
                                            transition-all duration-300 ease-out
                                            group-hover:border-[#832728]">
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

                            {{-- METAL --}}
                            <div
                                x-show="tab === 'metal'"
                                x-transition
                                class="grid w-full border-b border-gray-200"
                                style="grid-template-columns: repeat(3, minmax(0, 1fr));">

                                <div class="flex flex-col py-5 pl-0 pr-8 border-r border-gray-200 space-y-2">

                                    <a href="{{ route('shop.search',['q'=>'Rose Gold']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">
                                            <img src="{{ asset('images/metal-rose.webp') }}"
                                                class="w-full h-full object-cover">
                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand transition-colors">
                                            Rose
                                        </span>

                                    </a>

                                </div>

                                <div class="flex flex-col py-5 px-8 border-r border-gray-200 space-y-2">

                                    <a href="{{ route('shop.search',['q'=>'White Gold']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">
                                            <img src="{{ asset('images/metal-white.webp') }}"
                                                class="w-full h-full object-cover">
                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand transition-colors">
                                            White
                                        </span>

                                    </a>

                                </div>

                                <div class="flex flex-col py-5 px-8 space-y-2">

                                    <a href="{{ route('shop.search',['q'=>'Yellow Gold']) }}"
                                    class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                        <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">
                                            <img src="{{ asset('images/metal-yellow.webp') }}"
                                                class="w-full h-full object-cover">
                                        </span>

                                        <span class="text-sm text-gray-700 group-hover:text-brand transition-colors">
                                            Yellow
                                        </span>

                                    </a>

                                </div>

                            </div>

                            <div class="mt-auto px-6 pt-6 pb-6">
                                <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F1] to-[#FBF3E9]
                                            rounded-2xl
                                            border border-[#F0E4D6]
                                            px-8 py-5
                                            flex items-center justify-between
                                            shadow-sm
                                            hover:shadow-md
                                            transition-all duration-300">
                                    <div>
                                        <p class="text-base font-semibold text-[#4b2323]">From Classic to Contemporary</p>
                                        <p class="text-sm text-gray-500 mt-1">Explore our gold collection</p>
                                    </div>
                                    <a href="{{ route('shop.products') }}"
                                        class="bg-brand text-white text-sm font-medium
                                        px-6 py-2.5 rounded-full
                                        flex items-center gap-2
                                        hover:bg-[#6d102d]
                                        transition">

                                        View All

                                        <svg class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 12h14M13 5l7 7-7 7"/>

                                        </svg>

                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                            <a href="{{ route('shop.search', ['q' => 'Gold']) }}"
                            class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                                <!-- Image -->
                                <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                    <img
                                        src="{{ asset('images/menu-gold.jpg') }}"
                                        alt="Gold Jewellery"
                                        class="w-full h-full object-cover rounded-2xl">
                                </div>

                                <!-- Content -->
                                <div class="px-4 py-4 bg-white">
                                    <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                        From Classic to Contemporary
                                    </h3>

                                    <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                        Explore Now
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 17L17 7M9 7h8v8"/>
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        </div>
                    </div>
                </div>

            {{-- ============ DIAMOND MEGA MENU ============ --}}
            <div x-show="activeMenu === 'diamond'" x-transition @mouseenter="openMenu('diamond')" :class="{ 'pointer-events-none': activeMenu !== 'diamond' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                    <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                        <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Category</button>
                        <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Price</button>
                        <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                        <button @mouseenter="tab = 'gender'" :class="tab === 'gender' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Gender</button>
                    </div>

                        <div class="flex-1 px-0 flex flex-col justify-between h-full">
                            <div
                                x-show="tab === 'category'"
                                class="grid w-full border-b border-gray-200"
                                style="grid-template-columns: repeat(3, minmax(0, 1fr));">

                                {{-- COLUMN 1 --}}
                                <div class="grid grid-rows-4 py-5 pl-0 pr-8 border-r border-gray-200">
                                    <a href="{{ route('shop.search', ['q' => 'Diamond']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            <img src="{{ asset('images/all-diamonds.webp') }}" class="w-full h-full object-cover rounded-full">
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">All Diamond</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Diamond Earrings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Diamond Earrings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Earrings</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Diamond Necklace Set']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Diamond Necklace Set']))
                                                <img src="{{ asset('storage/' . $categoryImages['Diamond Necklace Set']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><path d="M4 10c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Necklace Set</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Diamond Pendant']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Pendants']))
                                                <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Pendants</span>
                                    </a>
                                </div>

                                {{-- COLUMN 2 --}}
                                <div class="grid grid-rows-4 py-5 px-8 border-r border-gray-200 h-full">
                                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Bangles']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Diamond Bangles']))
                                                <img src="{{ asset('storage/' . $categoryImages['Diamond Bangles']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Bangles</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Rings']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Rings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Rings</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Necklaces']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Necklaces']))
                                                <img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Necklaces</span>
                                    </a>
                                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Bracelets']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Bracelets']))
                                                <img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Bracelets</span>
                                    </a>
                                </div>

                                {{-- COLUMN 3 --}}
                                <div class="grid grid-rows-4 py-5 px-8 h-full">
                                    <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
                                            @if(!empty($categoryImages['Mangalsutra']))
                                                <img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Mangalsutra</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Diamond Nose Pin']) }}"
                                        class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728]">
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
                            <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            <25K
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-25k-50k-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            25K - 50K
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            50K - 1L
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-1l-above-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            1L & Above
                                        </p>

                                    </a>
                            </div>

                            {{-- OCCASION --}}
                            <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">

                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/office-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Office Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/modern-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Modern Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/casual-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Casual Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/traditional-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Traditional Wear
                                    </p>

                                </a>
                            </div>

                            {{-- GENDER --}}
                            <div x-show="tab === 'gender'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/her-hr.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Women
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/him.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Men
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/kids.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Kids & Teens
                                    </p>
                                </a>
                            </div>

                        <div class="mt-auto px-6 pt-6 pb-6">
                                <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F1] to-[#FBF3E9]
                                            rounded-2xl
                                            border border-[#F0E4D6]
                                            px-8 py-5
                                            flex items-center justify-between
                                            shadow-sm
                                            hover:shadow-md
                                            transition-all duration-300">
                                    <div>
                                        <p class="text-base font-semibold text-[#4b2323]">Diamonds for Every Sparkle</p>
                                        <p class="text-sm text-gray-500 mt-1">Exquisite designs await</p>
                                    </div>
                                    <a href="{{ route('shop.products') }}"
                                        class="bg-brand text-white text-sm font-medium
                                        px-6 py-2.5 rounded-full
                                        flex items-center gap-2
                                        hover:bg-[#6d102d]
                                        transition">

                                        View All

                                        <svg class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 12h14M13 5l7 7-7 7"/>

                                        </svg>

                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                            <a href="{{ route('shop.search', ['q' => 'Diamond']) }}"
                            class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                                <!-- Image -->
                                <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                    <img
                                        src="{{ asset('images/menu-diamond.jpg') }}"
                                        alt="Diamond Jewellery"
                                        class="w-full h-full object-cover rounded-2xl">
                                </div>

                                <!-- Content -->
                                <div class="px-4 py-4 bg-white">
                                    <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                        Diamonds for Every Sparkle
                                    </h3>

                                    <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                        Explore Now
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 17L17 7M9 7h8v8"/>
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        </div>
                    </div>
                    
            </div>

            {{-- ============ EARRINGS MEGA MENU ============ --}}
            <div x-show="activeMenu === 'earrings'" x-transition @mouseenter="openMenu('earrings')" :class="{ 'pointer-events-none': activeMenu !== 'earrings' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                    <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                        <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Category</button>
                        <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Price</button>
                        <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                        <button @mouseenter="tab = 'metal'" :class="tab === 'metal' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Metal &amp; Stones</button>
                    </div>

                        <div class="flex-1 px-0 flex flex-col justify-between h-full">
                            {{-- CATEGORY --}}
                            <div
                                x-show="tab === 'category'"
                                class="grid w-full  border-b border-gray-200"
                                style="grid-template-columns: repeat(3, minmax(0, 1fr));">

                                {{-- COLUMN 1 --}}
                                <div class="flex flex-col py-5 pl-0 pr-6 border-r border-gray-200 gap-1">
                                    <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}"
                                        class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                            @if(!empty($categoryImages['Earrings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">All Earrings</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Jhumka']) }}"
                                        class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                            @if(!empty($categoryImages['Jhumkas']))
                                                <img src="{{ asset('storage/' . $categoryImages['Jhumkas']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-2 8a4 4 0 01-4 3 4 4 0 01-4-3l-2-8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Jhumkas</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Studs & Tops']) }}"
                                        class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                            @if(!empty($categoryImages['Studs & Tops']))
                                                <img src="{{ asset('storage/' . $categoryImages['Studs & Tops']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Studs &amp; Tops</span>
                                    </a>
                                </div>

                                {{-- COLUMN 2 --}}
                                <div class="flex flex-col py-5 px-6 border-r border-gray-200 gap-1">
                                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}"
                                        class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                            @if(!empty($categoryImages['Diamond Earrings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Diamond Earrings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Earrings</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Drop & Danglers']) }}"
                                        class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                            @if(!empty($categoryImages['Drop & Danglers']))
                                                <img src="{{ asset('storage/' . $categoryImages['Drop & Danglers']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><path d="M12 6.5v9" stroke-linecap="round"/><circle cx="12" cy="17" r="2"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Drop &amp; Danglers</span>
                                    </a>
                                </div>

                                {{-- COLUMN 3 --}}
                                <div class="flex flex-col py-5 px-6 gap-1">
                                    <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'Gold']) }}"
                                        class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                            @if(!empty($categoryImages['Earrings']))
                                                <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Earrings</span>
                                    </a>
                                    <a href="{{ route('shop.search', ['q' => 'Hoop & Huggies']) }}"
                                        class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                        <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                            @if(!empty($categoryImages['Hoop & Huggies']))
                                                <img src="{{ asset('storage/' . $categoryImages['Hoop & Huggies']) }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 4a7 7 0 100 14" stroke-linecap="round"/></svg>
                                            @endif
                                        </span>
                                        <span class="text-sm text-gray-700 group-hover:text-brand transition">Hoop &amp; Huggies</span>
                                    </a>
                                </div>
                            </div>

                            {{-- PRICE --}}
                            <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            <25K
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-25k-50k-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            25K - 50K
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            50K - 1L
                                        </p>

                                    </a>
                                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_low']) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/all-jew-1l-above-hr.webp') }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            1L & Above
                                        </p>

                                    </a>
                            </div>

                            {{-- OCCASION --}}
                            <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/office-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Office Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/modern-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Modern Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/casual-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Casual Wear
                                    </p>

                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                        <img src="{{ asset('images/traditional-wear.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        Traditional Wear
                                    </p>

                                </a>
                            </div>

                            {{-- METAL & STONES --}}
                            <div x-show="tab === 'metal'" x-transition class="grid grid-cols-3 gap-x-10 gap-y-5 pt-8 pb-6 px-6">

                                <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}"
                                class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                    <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                        <img src="{{ asset('images/diamond resized.webp') }}"
                                            class="w-7 h-7 object-contain">

                                    </span>

                                    <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                        Diamond
                                    </span>

                                </a>

                                <a href="{{ route('shop.products', ['metal_type' => 'Gold']) }}"
                                class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                    <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                        <img src="{{ asset('images/metal-yellow.webp') }}"
                                            class="w-7 h-7 object-contain">

                                    </span>

                                    <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                        Gold
                                    </span>

                                </a>

                                <a href="{{ route('shop.search', ['q' => 'Platinum']) }}"
                                class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                    <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                        <img src="{{ asset('images/metal-white.webp') }}"
                                            class="w-7 h-7 object-contain">

                                    </span>

                                    <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                        Platinum Metal
                                    </span>

                                </a>

                                <a href="{{ route('shop.search', ['q' => 'Rose Gold']) }}"
                                class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                    <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                        <img src="{{ asset('images/metal-rose.webp') }}"
                                            class="w-7 h-7 object-contain">

                                    </span>

                                    <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                        Rose Gold
                                    </span>

                                </a>

                            </div>

                            <div class="mt-auto px-6 pt-6 pb-6">
                                <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F1] to-[#FBF3E9]
                                            rounded-2xl
                                            border border-[#F0E4D6]
                                            px-8 py-5
                                            flex items-center justify-between
                                            shadow-sm
                                            hover:shadow-md
                                            transition-all duration-300">
                                    <div>
                                        <p class="text-base font-semibold text-[#4b2323]">Earrings for Every Elegance</p>
                                        <p class="text-sm text-gray-500 mt-1">Singular brilliance, infinite charm</p>
                                    </div>
                                    <a href="{{ route('shop.products') }}"
                                        class="bg-brand text-white text-sm font-medium
                                        px-6 py-2.5 rounded-full
                                        flex items-center gap-2
                                        hover:bg-[#6d102d]
                                        transition">

                                        View All

                                        <svg class="w-4 h-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 12h14M13 5l7 7-7 7"/>

                                        </svg>

                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                            <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}"
                            class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                                <!-- Image -->
                                <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                    <img
                                        src="{{ asset('images/menu-earrings.jpg') }}"
                                        alt="Earrings"
                                        class="w-full h-full object-cover rounded-2xl">
                                </div>

                                <!-- Content -->
                                <div class="px-4 py-4 bg-white">
                                    <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                        Singular brilliance, infinite charm
                                    </h3>

                                    <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                        Explore Now
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 17L17 7M9 7h8v8"/>
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        </div>
                    </div>

            </div>

            {{-- ============ RINGS MEGA MENU ============ --}}
            <div x-show="activeMenu === 'rings'" x-transition @mouseenter="openMenu('rings')" :class="{ 'pointer-events-none': activeMenu !== 'rings' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                    <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                        <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Category</button>
                        <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Price</button>
                        <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                        <button @mouseenter="tab = 'metal'" :class="tab === 'metal' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Metal &amp; Stones</button>
                    </div>

                    <div class="flex-1 px-0 flex flex-col justify-between h-full">
                        {{-- CATEGORY --}}
                        <div                         
                            x-show="tab === 'category'"
                            class="grid w-full border-b border-gray-200"
                            style="grid-template-columns: repeat(3, minmax(0, 1fr));">

                            {{-- COLUMN 1 --}}
                            <div class="flex flex-col py-5 pl-0 pr-6 border-r border-gray-200 gap-1">
                                <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">All Rings</span>
                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Diamond Engagement Rings']) }}" class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Diamond Engagement Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Diamond Engagement Rings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Diamond Engagement Rings</span>
                                </a>
                                <a href="{{ route('shop.search', ['q' => "Men's Rings"]) }}" class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages["Men's Rings"]))
                                            <img src="{{ asset('storage/' . $categoryImages["Men's Rings"]) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Men's Rings</span>
                                </a>
                            </div>

                            {{-- COLUMN 2 --}}
                            <div class="flex flex-col py-5 px-6 border-r border-gray-200 gap-1">
                                <a href="{{ route('shop.search', ['q' => 'Casual Rings']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Casual Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Casual Rings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Casual Rings</span>
                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Engagement Rings']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Engagement Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Engagement Rings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Engagement Rings</span>
                                </a>
                                <a href="{{ route('shop.search', ['q' => 'Platinum Engagement Rings']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Platinum Engagement Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Platinum Engagement Rings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Platinum Engagement Rings</span>
                                </a>
                            </div>

                            {{-- COLUMN 3 --}}
                            <div class="flex flex-col py-5 px-6 gap-1">
                                <a href="{{ route('shop.search', ['q' => 'Couple Rings']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Couple Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Couple Rings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="9" cy="12" r="5"/><circle cx="15" cy="12" r="5"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Couple Rings</span>
                                </a>
                                <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Gold Engagement Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Gold Engagement Rings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Gold Engagement Rings</span>
                                </a>
                            </div>
                        </div>

                        {{-- PRICE --}}
                        <div x-show="tab === 'price'" x-transition
                            class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                                <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}"
                                class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                        <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        <25K
                                    </p>

                                </a> 
                                <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000, 'sort' => 'price_low']) }}"
                                class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                        <img src="{{ asset('images/all-jew-25k-50k-hr.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        25K - 50K
                                    </p>

                                </a>
                                <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                                class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                        <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        50K - 1L
                                    </p>

                                </a>
                                <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_low']) }}"
                                class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                        p-2.5 rounded-xl
                                        border border-transparent
                                        hover:border-[#832728]
                                        hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                        transition-all duration-300 ease-out">

                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                        <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}"
                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                    </div>

                                    <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                        1L & Above
                                    </p>

                                </a>
                        </div>

                        {{-- OCCASION --}}
                        <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                    p-2.5 rounded-xl
                                    border border-transparent
                                    hover:border-[#832728]
                                    hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                    transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/office-wear.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Office Wear
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Modern Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                    p-2.5 rounded-xl
                                    border border-transparent
                                    hover:border-[#832728]
                                    hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                    transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/modern-wear.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Modern Wear
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Casual Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                    p-2.5 rounded-xl
                                    border border-transparent
                                    hover:border-[#832728]
                                    hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                    transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/casual-wear.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Casual Wear
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Traditional Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                    p-2.5 rounded-xl
                                    border border-transparent
                                    hover:border-[#832728]
                                    hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                    transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/traditional-wear.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Traditional Wear
                                </p>

                            </a>
                        </div>

                        {{-- GENDER --}}
                        <div x-show="tab === 'gender'" x-transition class="grid grid-cols-3 gap-x-6 gap-y-3 pt-8 pb-6 px-6">
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                    p-2.5 rounded-xl
                                    border border-transparent
                                    hover:border-[#832728]
                                    hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                    transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/her-hr.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Women
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                    p-2.5 rounded-xl
                                    border border-transparent
                                    hover:border-[#832728]
                                    hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                    transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/him.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Men
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                    p-2.5 rounded-xl
                                    border border-transparent
                                    hover:border-[#832728]
                                    hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                    transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/kids.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Kids & Teens
                                </p>
                            </a>
                        </div>

                        {{-- METAL & STONES --}}
                        <div x-show="tab === 'metal'" x-transition class="grid grid-cols-3 gap-x-10 gap-y-5 pt-8 pb-6 px-6">

                            <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}"
                            class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                    <img src="{{ asset('images/diamond resized.webp') }}"
                                        class="w-7 h-7 object-contain">

                                </span>

                                <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                    Diamond
                                </span>

                            </a>

                            <a href="{{ route('shop.products', ['metal_type' => 'Gold']) }}"
                            class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                    <img src="{{ asset('images/metal-yellow.webp') }}"
                                        class="w-7 h-7 object-contain">

                                </span>

                                <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                    Gold
                                </span>

                            </a>

                            <a href="{{ route('shop.search', ['q' => 'Platinum']) }}"
                            class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                    <img src="{{ asset('images/metal-white.webp') }}"
                                        class="w-7 h-7 object-contain">

                                </span>

                                <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                    Platinum Metal
                                </span>

                            </a>

                            <a href="{{ route('shop.search', ['q' => 'Solitaire']) }}"
                            class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                    <img src="{{ asset('images/Solitaire.svg') }}"
                                        class="w-7 h-7 object-contain">

                                </span>

                                <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                    Solitaire
                                </span>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Rose Gold']) }}"
                            class="flex items-center gap-3 group px-4 py-3 -mx-4 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">

                                <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm">

                                    <img src="{{ asset('images/metal-rose.webp') }}"
                                        class="w-7 h-7 object-contain">

                                </span>

                                <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">
                                    Rose Gold
                                </span>

                            </a>

                        </div>

                        <div class="mt-auto px-6 pt-6 pb-6">
                            <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F1] to-[#FBF3E9]
                                        rounded-2xl
                                        border border-[#F0E4D6]
                                        px-8 py-5
                                        flex items-center justify-between
                                        shadow-sm
                                        hover:shadow-md
                                        transition-all duration-300">
                                <p class="text-base font-semibold text-[#4b2323]">A Ring That Speaks Your Heart</p>
                                <a href="{{ route('shop.products') }}"
                                    class="bg-brand text-white text-sm font-medium
                                    px-6 py-2.5 rounded-full
                                    flex items-center gap-2
                                    hover:bg-[#6d102d]
                                    transition">

                                    View All

                                    <svg class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14M13 5l7 7-7 7"/>

                                    </svg>

                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                        <a href="{{ route('shop.search', ['q' => 'Rings']) }}"
                        class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                            <!-- Image -->
                            <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                <img
                                    src="{{ asset('images/menu-rings.jpg') }}"
                                    alt="Rings"
                                    class="w-full h-full object-cover rounded-2xl">
                            </div>

                            <!-- Content -->
                            <div class="px-4 py-4 bg-white">
                                <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                    A Ring That Speaks Your Heart
                                </h3>

                                <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                    Explore Now
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7 17L17 7M9 7h8v8"/>
                                    </svg>
                                </span>
                            </div>

                        </a>
                    </div>
                </div>
            </div>

            {{-- ============ DAILY WEAR (icon-grid style) ============ --}}
            <div x-show="activeMenu === 'dailywear'" x-transition @mouseenter="openMenu('dailywear')" :class="{ 'pointer-events-none': activeMenu !== 'dailywear' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                    <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                        <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Category</button>
                        <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Price</button>
                        <button @mouseenter="tab = 'style'" :class="tab === 'style' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Style</button>
                        <button @mouseenter="tab = 'gender'" :class="tab === 'gender' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Gender</button>
                    </div>

                    <div class="flex-1 px-0 flex flex-col justify-between h-full">
                        {{-- CATEGORY --}}
                        <div
                            x-show="tab === 'category'"
                            class="grid w-full border-b border-gray-200"
                            style="grid-template-columns: repeat(3, minmax(0, 1fr));">

                            {{-- COLUMN 1 --}}
                            <div class="flex flex-col py-5 pl-0 pr-6 border-r border-gray-200 gap-1">
                                <a href="{{ route('shop.products', ['daily_wear' => 1]) }}" class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Daily Wear Jewellery']))
                                            <img src="{{ asset('storage/' . $categoryImages['Daily Wear Jewellery']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Dailywear Jewellery</span>
                                </a>
                                <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Chains']) }}" class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Chains']))
                                            <img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Dailywear Chains</span>
                                </a>
                            </div>

                            {{-- COLUMN 2 --}}
                            <div class="flex flex-col py-5 px-6 border-r border-gray-200 gap-1">
                                <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Earrings']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Earrings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Dailywear Earrings</span>
                                </a>
                                <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Rings']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Dailywear Rings</span>
                                </a>
                            </div>

                            {{-- COLUMN 3 --}}
                            <div class="flex flex-col py-5 px-6 gap-1">
                                <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Mangalsutra']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Mangalsutra']))
                                            <img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Dailywear Mangalsutra</span>
                                </a>
                                <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Pendants']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Pendants']))
                                            <img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Dailywear Pendants</span>
                                </a>
                            </div>
                        </div>

                        {{-- PRICE --}}
                        <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}"
                            class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3"><25K</p>
                            </a>
                            <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000, 'sort' => 'price_low']) }}"
                            class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-25k-50k-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">25K - 50K</p>
                            </a>
                            <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                            class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">50K - 1L</p>
                            </a>
                            <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_low']) }}"
                            class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">1L & Above</p>
                            </a>
                        </div>

                        {{-- STYLE --}}
                        <div x-show="tab === 'style'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/office-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Office Wear</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Modern Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/modern-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Modern Wear</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Casual Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/casual-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Casual Wear</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Traditional Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/traditional-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Traditional Wear</p>
                            </a>
                        </div>

                        {{-- GENDER --}}
                        <div x-show="tab === 'gender'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.search', ['q' => 'Women Daily Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/her-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Women</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Men Daily Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/him.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Men</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Kids Daily Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/kids.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Kids & Teens</p>
                            </a>
                        </div>

                        <div class="mt-auto px-6 pt-6 pb-6">
                            <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F1] to-[#FBF3E9]
                                        rounded-2xl
                                        border border-[#F0E4D6]
                                        px-8 py-5
                                        flex items-center justify-between
                                        shadow-sm
                                        hover:shadow-md
                                        transition-all duration-300">
                                <div>
                                    <p class="text-base font-semibold text-[#4b2323]">Effortless Everyday Elegance</p>
                                    <p class="text-sm text-gray-500 mt-1">Perfect for everyday moments</p>
                                </div>
                            <a href="{{ route('shop.products') }}"
                                    class="bg-brand text-white text-sm font-medium
                                    px-6 py-2.5 rounded-full
                                    flex items-center gap-2
                                    hover:bg-[#6d102d]
                                    transition">

                                    View All

                                    <svg class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14M13 5l7 7-7 7"/>

                                    </svg>

                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                        <a href="{{ route('shop.search', ['q' => 'Daily Wear']) }}"
                        class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                            <!-- Image -->
                            <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                <img
                                    src="{{ asset('images/dailywear-desktop-new-hr.webp') }}"
                                    alt="Daily Wear"
                                    class="w-full h-full object-cover rounded-2xl">
                            </div>

                            <!-- Content -->
                            <div class="px-4 py-4 bg-white">
                                <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                    Effortless Everyday Elegance
                                </h3>

                                <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                    Explore Now
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7 17L17 7M9 7h8v8"/>
                                    </svg>
                                </span>
                            </div>

                        </a>
                    </div>
                </div>
            </div>

            {{-- ============ GEMSTONE MEGA MENU ============ --}}
            <div x-show="activeMenu === 'gemstone'" x-transition @mouseenter="openMenu('gemstone')" :class="{ 'pointer-events-none': activeMenu !== 'gemstone' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                <div x-data="{ tab: 'category' }" class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                    <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                        <button @mouseenter="tab = 'category'" :class="tab === 'category' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Category</button>
                        <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Price</button>
                        <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                        <button @mouseenter="tab = 'gender'" :class="tab === 'gender' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Gender</button>
                    </div>

                    <div class="flex-1 px-0 flex flex-col justify-between h-full">
                        {{-- CATEGORY --}}
                        <div
                            x-show="tab === 'category'"
                            class="grid w-full border-b border-gray-200"
                            style="grid-template-columns: repeat(3, minmax(0, 1fr));">

                            {{-- COLUMN 1 --}}
                            <div class="flex flex-col py-5 pl-0 pr-6 border-r border-gray-200 gap-1">
                                <a href="{{ route('shop.products', ['category_group' => 'Gemstone']) }}" class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Gemstone']))
                                            <img src="{{ asset('storage/' . $categoryImages['Gemstone']) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 3h8l5 6-9 12L3 9l5-6z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Gemstone</span>
                                </a>
                                <a href="{{ route('shop.products', ['category_name' => 'Gemstone Rings']) }}" class="flex items-center gap-3 group px-3 py-3 ml-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Gemstone Rings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Gemstone Rings']) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Gemstone Rings</span>
                                </a>
                            </div>

                            {{-- COLUMN 2 --}}
                            <div class="flex flex-col py-5 px-6 border-r border-gray-200 gap-1">
                                <a href="{{ route('shop.products', ['category_name' => 'Gemstone Earrings']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Gemstone Earrings']))
                                            <img src="{{ asset('storage/' . $categoryImages['Gemstone Earrings']) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Gemstone Earrings</span>
                                </a>
                                <a href="{{ route('shop.products', ['category_name' => 'Emerald Stone']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Emerald Stone']))
                                            <img src="{{ asset('storage/' . $categoryImages['Emerald Stone']) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 3h8l5 6-9 12L3 9l5-6z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Emerald Stone</span>
                                </a>
                            </div>

                            {{-- COLUMN 3 --}}
                            <div class="flex flex-col py-5 px-6 gap-1">
                                <a href="{{ route('shop.products', ['category_name' => 'Gemstone Pendants']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Gemstone Pendants']))
                                            <img src="{{ asset('storage/' . $categoryImages['Gemstone Pendants']) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Gemstone Pendants</span>
                                </a>
                                <a href="{{ route('shop.products', ['category_name' => 'Ruby']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                    <span class="w-10 h-10 rounded-full overflow-hidden border border-[#ECE7DF] bg-white transition-all duration-300 ease-out group-hover:border-[#832728] flex-shrink-0">
                                        @if(!empty($categoryImages['Ruby']))
                                            <img src="{{ asset('storage/' . $categoryImages['Ruby']) }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <svg class="w-4 h-4 text-gray-500 group-hover:text-brand transition" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 3h8l5 6-9 12L3 9l5-6z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-sm text-gray-700 group-hover:text-brand transition">Ruby</span>
                                </a>
                            </div>
                        </div>

                        {{-- PRICE --}}
                        <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}"
                            class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3"><25K</p>
                            </a>
                            <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000, 'sort' => 'price_low']) }}"
                            class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-25k-50k-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">25K - 50K</p>
                            </a>
                            <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000, 'sort' => 'price_low']) }}"
                            class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">50K - 1L</p>
                            </a>
                            <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_low']) }}"
                            class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-1l-above-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">1L & Above</p>
                            </a>
                        </div>

                        {{-- OCCASION --}}
                        <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/office-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Office Wear</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Modern Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/modern-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Modern Wear</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Casual Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/casual-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Casual Wear</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Traditional Wear']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/traditional-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Traditional Wear</p>
                            </a>
                        </div>

                        {{-- GENDER --}}
                        <div x-show="tab === 'gender'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                p-2.5 rounded-xl
                                border border-transparent
                                hover:border-[#832728]
                                hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/her-hr.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Women
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                p-2.5 rounded-xl
                                border border-transparent
                                hover:border-[#832728]
                                hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/him.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Men
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                p-2.5 rounded-xl
                                border border-transparent
                                hover:border-[#832728]
                                hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/kids.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Kids & Teens
                                </p>
                            </a>
                        </div>

                        <div class="mt-auto px-6 pt-6 pb-6">
                            <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F1] to-[#FBF3E9]
                                        rounded-2xl
                                        border border-[#F0E4D6]
                                        px-8 py-5
                                        flex items-center justify-between
                                        shadow-sm
                                        hover:shadow-md
                                        transition-all duration-300">
                                <div>
                                    <p class="text-base font-semibold text-[#4b2323]">Colours That Tell a Story</p>
                                    <p class="text-sm text-gray-500 mt-1">Explore our gemstone collection</p>
                                </div>
                                <a href="{{ route('shop.products') }}"
                                    class="bg-brand text-white text-sm font-medium
                                    px-6 py-2.5 rounded-full
                                    flex items-center gap-2
                                    hover:bg-[#6d102d]
                                    transition">

                                    View All

                                    <svg class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14M13 5l7 7-7 7"/>

                                    </svg>

                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                        <a href="{{ route('shop.products', ['category_group' => 'Gemstone']) }}"
                        class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                            <!-- Image -->
                            <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                <img
                                    src="{{ asset('images/gemstone-desktop.webp') }}"
                                    alt="Gemstone"
                                    class="w-full h-full object-cover rounded-2xl">
                            </div>

                            <!-- Content -->
                            <div class="px-4 py-4 bg-white">
                                <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                    Colours That Tell a Story
                                </h3>

                                <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                    Explore Now
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7 17L17 7M9 7h8v8"/>
                                    </svg>
                                </span>
                            </div>

                        </a>
                    </div>
                </div>
            </div>

            {{-- ============ WEDDING (image card style) ============ --}}
            <div x-show="activeMenu === 'wedding'" x-transition @mouseenter="openMenu('wedding')" :class="{ 'pointer-events-none': activeMenu !== 'wedding' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                <div class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                    <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                        <p class="text-sm font-semibold text-brand cursor-default pl-1 pr-3 py-2.5 rounded-lg bg-[#FBF3E9] w-[85%]">Category</p>
                    </div>

                    <div class="flex-1 px-0 flex flex-col justify-between h-full">
                        <div class="grid grid-cols-4 gap-x-6 gap-y-3 px-6 pt-6 pb-6">
                            @php
                                $weddingCategories = [
                                    ['label' => 'All Rivaah', 'q' => 'Wedding', 'img' => 'rivaah-jewellery.webp'],
                                    ['label' => 'Wedding Choker', 'q' => 'Wedding Choker', 'img' => 'rivaah-necklace-set.webp'],
                                    ['label' => 'Wedding Haram', 'q' => 'Wedding Haram', 'img' => 'rivaah-haram.webp'],
                                    ['label' => 'Wedding Bangles', 'q' => 'Wedding Bangles', 'img' => 'rivaah-bangles.webp'],
                                    ['label' => 'Wedding Diamond', 'q' => 'Wedding Diamond', 'img' => 'rivaah-diamond-jewellery.webp'],
                                    ['label' => 'Wedding Mangalsutra', 'q' => 'Wedding Mangalsutra', 'img' => 'rivaah-mangalsutra.webp'],
                                    ['label' => 'Accessories', 'q' => 'Wedding Accessories', 'img' => 'rivaah-accessories.webp'],
                                ];
                            @endphp

                            @foreach ($weddingCategories as $cat)
                                <a href="{{ route('shop.search', ['q' => $cat['q']]) }}"
                                    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                            p-2.5 rounded-xl
                                            border border-transparent
                                            hover:border-[#832728]
                                            hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                            transition-all duration-300 ease-out">

                                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                            <img src="{{ asset('images/' . $cat['img']) }}"
                                                alt="{{ $cat['label'] }}"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                        </div>

                                        <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                            {{ $cat['label'] }}
                                        </p>
                                    </a>
                            @endforeach
                        </div>

                        <!-- <div class="mt-auto px-6 pt-6 pb-6">
                            <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F1] to-[#FBF3E9]
                                        rounded-2xl
                                        border border-[#F0E4D6]
                                        px-8 py-5
                                        flex items-center justify-between
                                        shadow-sm
                                        hover:shadow-md
                                        transition-all duration-300">
                                <div>
                                    <p class="text-base font-semibold text-[#4b2323]">Rivaah – Timeless Wedding Traditions</p>
                                    <p class="text-sm text-gray-500 mt-1">Explore our wedding collection</p>
                                </div>
                                <a href="{{ route('shop.products') }}"
                                    class="bg-brand text-white text-sm font-medium
                                    px-6 py-2.5 rounded-full
                                    flex items-center gap-2
                                    hover:bg-[#6d102d]
                                    transition">

                                    View All

                                    <svg class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14M13 5l7 7-7 7"/>

                                    </svg>

                                </a>
                            </div>
                        </div> -->
                    </div>

                    <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                        <a href="{{ route('shop.search', ['q' => 'Wedding']) }}"
                        class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                            <!-- Image -->
                            <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                <img
                                    src="{{ asset('images/rivaah-jewellery.webp') }}"
                                    alt="Wedding Jewellery"
                                    class="w-full h-full object-cover rounded-2xl">
                            </div>

                            <!-- Content -->
                            <div class="px-4 py-4 bg-white">
                                <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                    Rivaah – Timeless Wedding Traditions
                                </h3>

                                <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                    Explore Now
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7 17L17 7M9 7h8v8"/>
                                    </svg>
                                </span>
                            </div>

                        </a>
                    </div>
                </div>
            </div>

            {{-- ============ GIFTING MEGA MENU ============ --}}
            <div x-show="activeMenu === 'gifting'" x-transition @mouseenter="openMenu('gifting')" :class="{ 'pointer-events-none': activeMenu !== 'gifting' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
                <div x-data="{ tab: 'gifts_for' }" class="max-w-7xl mx-auto pl-2 pr-8 flex h-full min-h-[490px]">
                    <div class="w-40 border-r border-gray-100 py-8 space-y-1 flex-shrink-0">
                        <button @mouseenter="tab = 'gifts_for'" :class="tab === 'gifts_for' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Gifts for</button>
                        <button @mouseenter="tab = 'price'" :class="tab === 'price' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Price</button>
                        <button @mouseenter="tab = 'occasion'" :class="tab === 'occasion' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Occasion</button>
                        <button @mouseenter="tab = 'corporate'" :class="tab === 'corporate' ? 'bg-[#FBF3E9] text-brand font-semibold' : 'text-gray-500 hover:text-brand'" class="w-[85%] text-left pl-1 pr-3 py-2.5 rounded-lg text-sm transition">Corporate Gifting</button>
                    </div>

                    <div class="flex-1 px-0 flex flex-col justify-between h-full">

                        {{-- GIFTS FOR (photo cards) --}}
                        <div x-show="tab === 'gifts_for'" x-transition class="grid grid-cols-4 gap-y-3 gap-y-3 pt-8 pb-6 px-6">
                            <a href="{{ route('shop.search', ['q' => 'Gifts for Her']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                p-2.5 rounded-xl
                                border border-transparent
                                hover:border-[#832728]
                                hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/her-hr.webp') }}"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Her
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Gifts for Him']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                p-2.5 rounded-xl
                                border border-transparent
                                hover:border-[#832728]
                                hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/him.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Him
                                </p>

                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Gifts for Kids']) }}"    class="group relative z-0 hover:z-10 flex flex-col items-center text-center
                                p-2.5 rounded-xl
                                border border-transparent
                                hover:border-[#832728]
                                hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)]
                                transition-all duration-300 ease-out">

                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">

                                    <img src="{{ asset('images/kids.webp') }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">

                                </div>

                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">
                                    Kids
                                </p>
                            </a>
                        </div>

                        {{-- PRICE --}}
                        <div x-show="tab === 'price'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.search', ['q' => 'Gift Under 10000']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Under 10K</p>
                            </a>
                            <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-below-25k-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3"><25K</p>
                            </a>
                            <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000, 'sort' => 'price_low']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-25k-50k-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">25K - 50K</p>
                            </a>
                            <a href="{{ route('shop.products', ['min_price' => 50000, 'sort' => 'price_low']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/all-jew-50k-1l-hr.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">50K & Above</p>
                            </a>
                        </div>

                        {{-- OCCASION --}}
                        <div x-show="tab === 'occasion'" x-transition class="grid grid-cols-4 gap-x-6 gap-y-3 pt-8 pb-6 px-6 ">
                            <a href="{{ route('shop.search', ['q' => 'Birthday Gift']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/office-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Birthday</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Anniversary Gift']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/modern-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Anniversary</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Wedding Gift']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/casual-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Wedding</p>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Festive Gift']) }}" class="group relative z-0 hover:z-10 flex flex-col items-center text-center p-2.5 rounded-xl border border-transparent hover:border-[#832728] hover:shadow-[0_10px_22px_rgba(0,0,0,0.08),0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-out">
                                <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#fafafa]">
                                    <img src="{{ asset('images/traditional-wear.webp') }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                                </div>
                                <p class="text-sm font-medium text-gray-800 group-hover:text-[#832728] transition-colors duration-300 mt-3">Festive</p>
                            </a>
                        </div>

                        {{-- CORPORATE GIFTING --}}
                        <div x-show="tab === 'corporate'" x-transition class="grid grid-cols-2 gap-x-10 gap-y-5 pt-8 pb-6 px-6">
                            <a href="{{ route('shop.search', ['q' => 'Corporate Gifting']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm flex-shrink-0">
                                    <img src="{{ asset('images/Gift Card.png') }}" class="w-7 h-7 object-contain">
                                </span>
                                <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">Bulk Orders</span>
                            </a>
                            <a href="{{ route('shop.search', ['q' => 'Employee Gifting']) }}" class="flex items-center gap-3 group px-3 py-3 -mx-3 rounded-xl hover:bg-gray-50 hover:shadow-md border border-transparent transition-all duration-200">
                                <span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm flex-shrink-0">
                                    <img src="{{ asset('images/Gift Card.png') }}" class="w-7 h-7 object-contain">
                                </span>
                                <span class="text-sm text-gray-800 group-hover:text-[#832728] transition-colors">Employee Gifting</span>
                            </a>
                        </div>

                        <div class="mt-auto px-6 pt-6 pb-6">
                            <div class="bg-gradient-to-r from-[#FBF3E9] via-[#FFF8F1] to-[#FBF3E9]
                                        rounded-2xl
                                        border border-[#F0E4D6]
                                        px-8 py-5
                                        flex items-center justify-between
                                        shadow-sm
                                        hover:shadow-md
                                        transition-all duration-300">
                                <div>
                                    <p class="text-base font-semibold text-[#4b2323]">A Gift That Lasts Forever</p>
                                    <p class="text-sm text-gray-500 mt-1">Find the jewellery for all occasions and celebrations</p>
                                </div>
                                <a href="{{ route('shop.products') }}"
                                    class="bg-brand text-white text-sm font-medium
                                    px-6 py-2.5 rounded-full
                                    flex items-center gap-2
                                    hover:bg-[#6d102d]
                                    transition">

                                    View All

                                    <svg class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14M13 5l7 7-7 7"/>

                                    </svg>

                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="w-72 flex-shrink-0 pl-8 border-l border-gray-200 flex flex-col py-8">
                        <a href="{{ route('shop.search', ['q' => 'Gift']) }}"
                        class="flex flex-col h-full bg-white rounded-2xl overflow-hidden border border-gray-100">

                            <!-- Image -->
                            <div class="rounded-2xl overflow-hidden flex-1 min-h-0">
                                <img
                                    src="{{ asset('images/Gift Card.png') }}"
                                    alt="Gifting"
                                    class="w-full h-full object-cover rounded-2xl">
                            </div>

                            <!-- Content -->
                            <div class="px-4 py-4 bg-white">
                                <h3 class="text-[15px] font-medium text-[#4b2323] leading-snug">
                                    A Gift That Lasts Forever
                                </h3>

                                <span class="inline-flex items-center gap-2 mt-2 text-[#832728] text-sm">
                                    Explore Now
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7 17L17 7M9 7h8v8"/>
                                    </svg>
                                </span>
                            </div>

                        </a>
                    </div>
                </div>
            </div>

            {{-- ============ MORE (simple list style) ============ --}}
            <div x-show="activeMenu === 'more'" x-transition @mouseenter="openMenu('more')" :class="{ 'pointer-events-none': activeMenu !== 'more' }" class="absolute inset-x-0 top-0 bg-white shadow-2xl border-t border-gray-100 min-h-[520px]" style="display: none;">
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
                        <p class="text-base font-semibold text-[#4b2323]">Need Help?</p>
                        <a href="{{ route('shop.products') }}"
                            class="bg-brand text-white text-sm font-medium
                            px-6 py-2.5 rounded-full
                            flex items-center gap-2
                            hover:bg-[#6d102d]
                            transition">

                            View All

                            <svg class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 12h14M13 5l7 7-7 7"/>

                            </svg>

                        </a>
                    </div>
                </div>
            </div>
        
        </div>
    </header>

    <div x-ref="headerSpacer" x-effect="scrolled; $nextTick(() => { $refs.headerSpacer.style.height = $refs.stickyHeader.offsetHeight + 'px' })" style="transition: height 150ms ease;"></div>

        {{-- ============ MOBILE MENU DRAWER (hamburger) ============ --}}
        <div x-show="mobileMenuOpen" x-transition.opacity class="fixed inset-0 bg-black/40 z-[60] lg:hidden" @click="mobileMenuOpen = false" style="display:none;"></div>

        <div x-show="mobileMenuOpen"
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="fixed inset-y-0 left-0 w-full bg-white z-[70] lg:hidden overflow-y-auto shadow-2xl"
                x-effect="mobileActiveMenu; $el.scrollTop = 0"
                style="display:none;">

            <div class="flex items-center justify-between px-5 h-16 border-b border-gray-100">
                <img src="{{ asset('images/A.S Jewellers Logo.png') }}" alt="A.S Jewellers" class="h-9 w-auto">
                <button @click="mobileMenuOpen = false; mobileActiveMenu = null" class="text-gray-500" aria-label="Close menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav x-show="!mobileActiveMenu" class="py-2">
                <button type="button" @click="mobileActiveMenu = 'all'; mobileTab = 'category'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><path d="M12 9v4" stroke-linecap="round"/><path d="M12 13a2.5 2.5 0 100 5 2.5 2.5 0 000-5z"/></svg>
                        All Jewellery
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" @click="mobileActiveMenu = 'gold'; mobileTab = 'category'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7.5"/><circle cx="12" cy="12" r="4"/></svg>
                        Gold
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" @click="mobileActiveMenu = 'diamond'; mobileTab = 'category'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M7 4h10l4 5-9 11L3 9l4-5z"/></svg>
                        Diamond
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" @click="mobileActiveMenu = 'earrings'; mobileTab = 'category'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>
                        Earrings
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" @click="mobileActiveMenu = 'rings'; mobileTab = 'category'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/><circle cx="12" cy="14" r="6.5"/></svg>
                        Rings
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" @click="mobileActiveMenu = 'dailywear'; mobileTab = 'category'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="12" r="3.5"/><circle cx="16" cy="12" r="3.5"/></svg>
                        Daily Wear
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" @click="mobileActiveMenu = 'gemstone'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 3h8l5 6-9 12L3 9l5-6z"/></svg>
                        Gemstone
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" @click="mobileActiveMenu = 'wedding'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="12" r="5"/><circle cx="16" cy="12" r="5"/></svg>
                        Wedding
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" @click="mobileActiveMenu = 'gifting'" class="w-full flex items-center justify-between px-5 py-3.5 text-sm text-gray-700 border-b border-gray-50">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="4" y="9" width="16" height="11" rx="1"/><path d="M4 9h16M12 9v11M12 9c-2-4-6-4-6 0M12 9c2-4 6-4 6 0" stroke-linecap="round"/></svg>
                        Gifting
                    </span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </nav>
            <div x-show="!mobileActiveMenu" class="border-t border-gray-100 py-2">
                <a href="{{ route('shop.orders') }}" class="flex items-center gap-3 px-5 py-3.5 text-sm text-gray-700">Track Order</a>
                <a href="{{ route('shop.wishlist') }}" class="flex items-center gap-3 px-5 py-3.5 text-sm text-gray-700">Wishlist</a>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="px-5 py-3.5">
                        @csrf
                        <button type="submit" class="text-sm text-gray-700">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-3 px-5 py-3.5 text-sm text-gray-700">Login / Register</a>
                @endauth
            </div>
        
            {{-- ============ MOBILE DRILL-DOWN PANELS ============ --}}

            {{-- ALL JEWELLERY --}}
            <div x-show="mobileActiveMenu === 'all'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <h3 class="font-semibold text-gray-800 text-sm">All Jewellery</h3>
                </div>
                <div class="flex gap-2 px-5 py-3 overflow-x-auto scrollbar-hide border-b border-gray-100">
                    <button @click="mobileTab = 'category'" :class="mobileTab === 'category' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Category</button>
                    <button @click="mobileTab = 'price'" :class="mobileTab === 'price' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Price</button>
                    <button @click="mobileTab = 'occasion'" :class="mobileTab === 'occasion' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Occasion</button>
                    <button @click="mobileTab = 'gender'" :class="mobileTab === 'gender' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Gender</button>
                </div>

                <div x-show="mobileTab === 'category'" class="px-5 py-4 space-y-4">
                    <a href="{{ route('shop.products') }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0"><img src="{{ asset('images/all-jewellery-l3.webp') }}" class="w-full h-full object-cover"></span><span class="text-sm text-gray-700">All Jewellery</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Rings']))<img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Finger Rings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Nose Pin']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Nose Pin']))<img src="{{ asset('storage/' . $categoryImages['Nose Pin']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M12 6.2v10" stroke-linecap="round"/></svg>@endif</span><span class="text-sm text-gray-700">Nose Pin</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Bangles']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Bangles']))<img src="{{ asset('storage/' . $categoryImages['Bangles']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>@endif</span><span class="text-sm text-gray-700">Bangles</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Earrings']))<img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>@endif</span><span class="text-sm text-gray-700">Earrings</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Mangalsutra']))<img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>@endif</span><span class="text-sm text-gray-700">Mangalsutra</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Necklaces']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Necklaces']))<img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>@endif</span><span class="text-sm text-gray-700">Necklaces</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Bracelets']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Bracelets']))<img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>@endif</span><span class="text-sm text-gray-700">Bracelets</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Pendant']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Pendants']))<img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>@endif</span><span class="text-sm text-gray-700">Pendants</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Chains']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Chains']))<img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>@endif</span><span class="text-sm text-gray-700">Chains</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Necklace Set']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Necklace Set']))<img src="{{ asset('storage/' . $categoryImages['Necklace Set']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><path d="M4 10c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/></svg>@endif</span><span class="text-sm text-gray-700">Necklace Set</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Pendant Earring Set']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Pendants & Earring Set']))<img src="{{ asset('storage/' . $categoryImages['Pendants & Earring Set']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="6" r="2"/><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>@endif</span><span class="text-sm text-gray-700">Pendant &amp; Earring Set</span></a>
                </div>

                <div x-show="mobileTab === 'price'" class="px-5 py-4 grid grid-cols-3 gap-2.5">
                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Under ₹25K</a>
                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹25K - ₹50K</a>
                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹50K - ₹1L</a>
                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_high']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹1L &amp; Above</a>
                </div>

                <div x-show="mobileTab === 'occasion'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Office Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Casual']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Casual Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Bridal']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Bridal</a>
                    <a href="{{ route('shop.search', ['q' => 'Festive']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Festive</a>
                </div>

                <div x-show="mobileTab === 'gender'" class="px-5 py-4 grid grid-cols-3 gap-2.5">
                    <a href="{{ route('shop.products') }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Women</a>
                    <a href="{{ route('shop.search', ['q' => 'Men']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Men</a>
                    <a href="{{ route('shop.search', ['q' => 'Kids']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Kids &amp; Teens</a>
                </div>

                <a href="{{ route('shop.products') }}" class="block mx-5 my-4 rounded-lg overflow-hidden relative h-48">
                    <img src="{{ asset('images/menu-all-jewellery.jpg') }}" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-3"><p class="text-white text-sm font-semibold">Jewellery For Every Moment</p></div>
                </a>
            </div>

            {{-- GOLD --}}
            <div x-show="mobileActiveMenu === 'gold'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                    <h3 class="font-semibold text-gray-800 text-sm">Gold</h3>
                </div>
                <div class="relative border-b border-gray-100">
                    <div class="flex gap-2 px-5 py-3 overflow-x-auto scrollbar-hide" style="-webkit-overflow-scrolling: touch; scroll-behavior: smooth;">
                        <button @click="mobileTab = 'category'" :class="mobileTab === 'category' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Category</button>
                        <button @click="mobileTab = 'price'" :class="mobileTab === 'price' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Price</button>
                        <button @click="mobileTab = 'occasion'" :class="mobileTab === 'occasion' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Occasion</button>
                        <button @click="mobileTab = 'goldcoin'" :class="mobileTab === 'goldcoin' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Gold Coin</button>
                        <button @click="mobileTab = 'men'" :class="mobileTab === 'men' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Men</button>
                        <button @click="mobileTab = 'metal'" :class="mobileTab === 'metal' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Metal</button>
                    </div>
                    <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-white to-transparent"></div>
                </div>

                <div x-show="mobileTab === 'category'" class="px-5 py-4 space-y-4">
                    <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0"><img src="{{ asset('images/all-gold.webp') }}" class="w-full h-full object-cover"></span><span class="text-sm text-gray-700">All Gold</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Earrings']))<img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Earrings</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Rings']))<img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Rings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Gold Nose Pin']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Nose Pin']))<img src="{{ asset('storage/' . $categoryImages['Nose Pin']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M12 6.2v10" stroke-linecap="round"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Nose Pins</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Bangles', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Bangles']))<img src="{{ asset('storage/' . $categoryImages['Bangles']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Bangles</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Chains', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Chains']))<img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Chains</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Gold Engagement Rings']))<img src="{{ asset('storage/' . $categoryImages['Gold Engagement Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Engagement Rings</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Gold Kadas']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Gold Kadas']))<img src="{{ asset('storage/' . $categoryImages['Gold Kadas']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Kadas</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Bracelets', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Bracelets']))<img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Bracelets</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Gold Pendant']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Pendants']))<img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Pendants</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Necklaces', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Necklaces']))<img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Necklaces</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Mangalsutra']))<img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Mangalsutras</span></a>
                </div>

                <div x-show="mobileTab === 'price'" class="px-5 py-4 grid grid-cols-3 gap-2.5">
                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Under ₹25K</a>
                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹25K - ₹50K</a>
                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹50K - ₹1L</a>
                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_high']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹1L &amp; Above</a>
                </div>

                <div x-show="mobileTab === 'occasion'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Office Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Casual']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Casual Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Bridal']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Bridal</a>
                    <a href="{{ route('shop.search', ['q' => 'Festive']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Festive</a>
                </div>

                <div x-show="mobileTab === 'men'" class="px-5 py-4 space-y-4">
                    <a href="{{ route('shop.products', ['category_name' => 'Bracelets', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg></span><span class="text-sm text-gray-700">Men's Bracelets</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Gold Kadas']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/></svg></span><span class="text-sm text-gray-700">Men's Kadas</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Chains', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg></span><span class="text-sm text-gray-700">Men's Chains</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Men Pendant']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg></span><span class="text-sm text-gray-700">Men's Pendants</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg></span><span class="text-sm text-gray-700">Men's Engagement Rings</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Rings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg></span><span class="text-sm text-gray-700">Men's Rings</span></a>
                </div>

                <div x-show="mobileTab === 'goldcoin'" class="px-5 py-4 grid grid-cols-3 gap-3">
                    <a href="{{ route('shop.search', ['q' => 'Special Coin']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center"><img src="{{ asset('images/special-coins.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">Special Coins</span></a>
                    <a href="{{ route('shop.search', ['q' => '1 Gram Coin']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center"><img src="{{ asset('images/Gold-Coin.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">1 Gram</span></a>
                    <a href="{{ route('shop.search', ['q' => '2 Gram Coin']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center"><img src="{{ asset('images/Gold-Coin.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">2 Gram</span></a>
                    <a href="{{ route('shop.search', ['q' => '4 Gram Coin']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center"><img src="{{ asset('images/Gold-Coin.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">4 Gram</span></a>
                    <a href="{{ route('shop.search', ['q' => '5 Gram Coin']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center"><img src="{{ asset('images/Gold-Coin.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">5 Gram</span></a>
                    <a href="{{ route('shop.search', ['q' => '8 Gram Coin']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center"><img src="{{ asset('images/Gold-Coin.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">8 Gram</span></a>
                    <a href="{{ route('shop.search', ['q' => '10 Gram Coin']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center"><img src="{{ asset('images/Gold-Coin.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">10 Gram</span></a>
                </div>

                <div x-show="mobileTab === 'metal'" class="px-5 py-4 grid grid-cols-3 gap-3">
                    <a href="{{ route('shop.search', ['q' => 'Rose Gold']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm"><img src="{{ asset('images/metal-rose.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">Rose</span></a>
                    <a href="{{ route('shop.search', ['q' => 'White Gold']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm"><img src="{{ asset('images/metal-white.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">White</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Yellow Gold']) }}" class="flex flex-col items-center text-center gap-1.5"><span class="w-11 h-11 rounded-full bg-white border border-gray-200 overflow-hidden flex items-center justify-center shadow-sm"><img src="{{ asset('images/metal-yellow.webp') }}" class="w-full h-full object-cover"></span><span class="text-xs text-gray-700">Yellow</span></a>
                </div>

                <a href="{{ route('shop.search', ['q' => 'Gold']) }}" class="block mx-5 my-4 rounded-lg overflow-hidden relative h-48">
                    <img src="{{ asset('images/menu-gold.jpg') }}" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-3"><p class="text-white text-sm font-semibold">From Classic to Contemporary</p></div>
                </a>
            </div>

            {{-- DIAMOND --}}
            <div x-show="mobileActiveMenu === 'diamond'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                    <h3 class="font-semibold text-gray-800 text-sm">Diamond</h3>
                </div>
                <div class="flex gap-2 px-5 py-3 overflow-x-auto scrollbar-hide border-b border-gray-100">
                    <button @click="mobileTab = 'category'" :class="mobileTab === 'category' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Category</button>
                    <button @click="mobileTab = 'price'" :class="mobileTab === 'price' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Price</button>
                    <button @click="mobileTab = 'occasion'" :class="mobileTab === 'occasion' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Occasion</button>
                    <button @click="mobileTab = 'gender'" :class="mobileTab === 'gender' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Gender</button>
                </div>

                <div x-show="mobileTab === 'category'" class="px-5 py-4 space-y-4">
                    <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0"><img src="{{ asset('images/all-diamonds.webp') }}" class="w-full h-full object-cover"></span><span class="text-sm text-gray-700">All Diamond</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Diamond Earrings']))<img src="{{ asset('storage/' . $categoryImages['Diamond Earrings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Earrings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Diamond Necklace Set']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Diamond Necklace Set']))<img src="{{ asset('storage/' . $categoryImages['Diamond Necklace Set']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><path d="M4 10c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Necklace Set</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Diamond Pendant']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Pendants']))<img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Pendants</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Bangles']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Diamond Bangles']))<img src="{{ asset('storage/' . $categoryImages['Diamond Bangles']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Bangles</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Rings']))<img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Rings</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Necklaces']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Necklaces']))<img src="{{ asset('storage/' . $categoryImages['Necklaces']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4c3 4 5 5 8 5s5-1 8-5" stroke-linecap="round"/><circle cx="12" cy="15" r="2.5"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Necklaces</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Bracelets']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Bracelets']))<img src="{{ asset('storage/' . $categoryImages['Bracelets']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="8" ry="5"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Bracelets</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Mangalsutra']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Mangalsutra']))<img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Mangalsutra</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Diamond Nose Pin']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Nose Pin']))<img src="{{ asset('storage/' . $categoryImages['Nose Pin']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M12 6.2v10" stroke-linecap="round"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Nose Pins</span></a>
                </div>

                <div x-show="mobileTab === 'price'" class="px-5 py-4 grid grid-cols-3 gap-2.5">
                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Under ₹25K</a>
                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹25K - ₹50K</a>
                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹50K - ₹1L</a>
                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_high']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹1L &amp; Above</a>
                </div>

                <div x-show="mobileTab === 'occasion'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Office Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Casual']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Casual Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Bridal']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Bridal</a>
                    <a href="{{ route('shop.search', ['q' => 'Festive']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Festive</a>
                </div>

                <div x-show="mobileTab === 'gender'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Women']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Women</a>
                    <a href="{{ route('shop.search', ['q' => 'Men']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Men</a>
                    <a href="{{ route('shop.search', ['q' => 'Kids']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Kids &amp; Teens</a>
                </div>

                <a href="{{ route('shop.search', ['q' => 'Diamond']) }}" class="block mx-5 my-4 rounded-lg overflow-hidden relative h-48">
                    <img src="{{ asset('images/menu-diamond.jpg') }}" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-3"><p class="text-white text-sm font-semibold">Diamonds for Every Sparkle</p></div>
                </a>
            </div>

            {{-- EARRINGS --}}
            <div x-show="mobileActiveMenu === 'earrings'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                    <h3 class="font-semibold text-gray-800 text-sm">Earrings</h3>
                </div>
                <div class="relative border-b border-gray-100">
                    <div class="flex gap-2 px-5 py-3 overflow-x-auto scrollbar-hide" style="-webkit-overflow-scrolling: touch; scroll-behavior: smooth;">
                        <button @click="mobileTab = 'category'" :class="mobileTab === 'category' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Category</button>
                        <button @click="mobileTab = 'price'" :class="mobileTab === 'price' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Price</button>
                        <button @click="mobileTab = 'occasion'" :class="mobileTab === 'occasion' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Occasion</button>
                        <button @click="mobileTab = 'gender'" :class="mobileTab === 'gender' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Gender</button>               
                        <button @click="mobileTab = 'metal'" :class="mobileTab === 'metal' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Metal &amp; Stones</button>
                    </div>
                    <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-white to-transparent"></div>
                </div>

                <div x-show="mobileTab === 'category'" class="px-5 py-4 space-y-4">
                    <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Earrings']))<img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>@endif</span><span class="text-sm text-gray-700">All Earrings</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Diamond Earrings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Diamond Earrings']))<img src="{{ asset('storage/' . $categoryImages['Diamond Earrings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Earrings</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Earrings', 'metal_type' => 'Gold']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Earrings']))<img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Earrings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Jhumka']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Jhumkas']))<img src="{{ asset('storage/' . $categoryImages['Jhumkas']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-2 8a4 4 0 01-4 3 4 4 0 01-4-3l-2-8z"/></svg>@endif</span><span class="text-sm text-gray-700">Jhumkas</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Drop & Danglers']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Drop & Danglers']))<img src="{{ asset('storage/' . $categoryImages['Drop & Danglers']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><path d="M12 6.5v9" stroke-linecap="round"/><circle cx="12" cy="17" r="2"/></svg>@endif</span><span class="text-sm text-gray-700">Drop &amp; Danglers</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Hoop & Huggies']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Hoop & Huggies']))<img src="{{ asset('storage/' . $categoryImages['Hoop & Huggies']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 4a7 7 0 100 14" stroke-linecap="round"/></svg>@endif</span><span class="text-sm text-gray-700">Hoop &amp; Huggies</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Studs & Tops']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Studs & Tops']))<img src="{{ asset('storage/' . $categoryImages['Studs & Tops']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/></svg>@endif</span><span class="text-sm text-gray-700">Studs &amp; Tops</span></a>
                </div>

                <div x-show="mobileTab === 'price'" class="px-5 py-4 grid grid-cols-3 gap-2.5">
                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Under ₹25K</a>
                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹25K - ₹50K</a>
                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹50K - ₹1L</a>
                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_high']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹1L &amp; Above</a>
                </div>

                <div x-show="mobileTab === 'occasion'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Office Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Modern Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Modern Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Casual Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Casual Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Traditional Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Traditional Wear</a>
                </div>

                <div x-show="mobileTab === 'gender'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Women']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Women's Earrings</a>
                    <a href="{{ route('shop.search', ['q' => 'Kids']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Kids &amp; Teens</a>
                </div>

                <div x-show="mobileTab === 'metal'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.products', ['category_name' => 'Diamond']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Diamond</a>
                    <a href="{{ route('shop.products', ['metal_type' => 'Gold']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Gold</a>
                    <a href="{{ route('shop.search', ['q' => 'Platinum']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Platinum</a>
                    <a href="{{ route('shop.search', ['q' => 'Rose Gold']) }}"
                    class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Rose Gold</a>
                </div>

                <a href="{{ route('shop.products', ['category_name' => 'Earrings']) }}" class="block mx-5 my-4 rounded-lg overflow-hidden relative h-48">
                    <img src="{{ asset('images/menu-earrings.jpg') }}" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-3"><p class="text-white text-sm font-semibold">Singular brilliance, infinite charm</p></div>
                </a>
            </div>

            {{-- RINGS --}}
            <div x-show="mobileActiveMenu === 'rings'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                    <h3 class="font-semibold text-gray-800 text-sm">Rings</h3>
                </div>
                <div class="relative border-b border-gray-100">
                    <div class="flex gap-2 px-5 py-3 overflow-x-auto scrollbar-hide" style="-webkit-overflow-scrolling: touch; scroll-behavior: smooth;">
                        <button @click="mobileTab = 'category'" :class="mobileTab === 'category' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Category</button>
                        <button @click="mobileTab = 'price'" :class="mobileTab === 'price' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Price</button>
                        <button @click="mobileTab = 'occasion'" :class="mobileTab === 'occasion' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Occasion</button>
                        <button @click="mobileTab = 'gender'" :class="mobileTab === 'gender' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Gender</button>               
                        <button @click="mobileTab = 'metal'" :class="mobileTab === 'metal' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Metal &amp; Stones</button>
                    </div>
                    <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-white to-transparent"></div>
                </div>

                <div x-show="mobileTab === 'category'" class="px-5 py-4 space-y-4">
                    <a href="{{ route('shop.products', ['category_name' => 'Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Rings']))<img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">All Rings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Diamond Engagement Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Diamond Engagement Rings']))<img src="{{ asset('storage/' . $categoryImages['Diamond Engagement Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Diamond Engagement Rings</span></a>
                    <a href="{{ route('shop.search', ['q' => "Men's Rings"]) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages["Men's Rings"]))<img src="{{ asset('storage/' . $categoryImages["Men's Rings"]) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Men's Ring</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Casual Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Casual Rings']))<img src="{{ asset('storage/' . $categoryImages['Casual Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/></svg>@endif</span><span class="text-sm text-gray-700">Casual Rings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Engagement Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Engagement Rings']))<img src="{{ asset('storage/' . $categoryImages['Engagement Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Engagement Rings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Platinum Engagement Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Platinum Engagement Rings']))<img src="{{ asset('storage/' . $categoryImages['Platinum Engagement Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Platinum Engagement Rings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Couple Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Couple Rings']))<img src="{{ asset('storage/' . $categoryImages['Couple Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="9" cy="12" r="5"/><circle cx="15" cy="12" r="5"/></svg>@endif</span><span class="text-sm text-gray-700">Couple Rings</span></a>
                    <a href="{{ route('shop.products', ['category_name' => 'Gold Engagement Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Gold Engagement Rings']))<img src="{{ asset('storage/' . $categoryImages['Gold Engagement Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Gold Engagement Rings</span></a>
                </div>

                <div x-show="mobileTab === 'price'" class="px-5 py-4 grid grid-cols-3 gap-2.5">
                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Under ₹25K</a>
                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹25K - ₹50K</a>
                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹50K - ₹1L</a>
                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_high']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹1L &amp; Above</a>
                </div>

                <div x-show="mobileTab === 'occasion'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Office Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Modern Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Modern Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Casual Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Casual Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Traditional Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Traditional Wear</a>
                </div>

                <div x-show="mobileTab === 'gender'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Women']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Women</a>
                    <a href="{{ route('shop.search', ['q' => 'Men']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Men</a>
                    <a href="{{ route('shop.search', ['q' => 'Kids']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Kids &amp; Teens</a>
                </div>

                <div x-show="mobileTab === 'metal'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.products', ['category_name' => 'Diamond']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Diamond</a>
                    <a href="{{ route('shop.products', ['metal_type' => 'Gold']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Gold</a>
                    <a href="{{ route('shop.search', ['q' => 'Rose Gold']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Rose Gold</a>
                    <a href="{{ route('shop.search', ['q' => 'Solitaire']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Solitaire</a>           
                    <a href="{{ route('shop.search', ['q' => 'White Gold']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> White Gold</a>          
                </div>

                <a href="{{ route('shop.search', ['q' => 'Rings']) }}" class="block mx-5 my-4 rounded-lg overflow-hidden relative h-48">
                    <img src="{{ asset('images/menu-rings.jpg') }}" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-3"><p class="text-white text-sm font-semibold">A Ring That Speaks Your Heart</p></div>
                </a>
            </div>

            {{-- DAILY WEAR --}}
            <div x-show="mobileActiveMenu === 'dailywear'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                    <h3 class="font-semibold text-gray-800 text-sm">Daily Wear</h3>
                </div>
                <div class="flex gap-2 px-5 py-3 overflow-x-auto scrollbar-hide border-b border-gray-100">
                    <button @click="mobileTab = 'category'" :class="mobileTab === 'category' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Category</button>
                    <button @click="mobileTab = 'price'" :class="mobileTab === 'price' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Price</button>
                    <button @click="mobileTab = 'style'" :class="mobileTab === 'style' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Style</button>
                    <button @click="mobileTab = 'gender'" :class="mobileTab === 'gender' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Gender</button>               
                </div>

                <div x-show="mobileTab === 'category'" class="px-5 py-4 space-y-4">
                    <a href="{{ route('shop.products', ['daily_wear' => 1]) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Daily Wear Jewellery']))<img src="{{ asset('storage/' . $categoryImages['Daily Wear Jewellery']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/></svg>@endif</span><span class="text-sm text-gray-700">Dailywear Jewellery</span></a>
                    <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Chains']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Chains']))<img src="{{ asset('storage/' . $categoryImages['Chains']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="8" cy="8" r="3"/><circle cx="16" cy="16" r="3"/></svg>@endif</span><span class="text-sm text-gray-700">Dailywear Chains</span></a>
                    <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Earrings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Earrings']))<img src="{{ asset('storage/' . $categoryImages['Earrings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>@endif</span><span class="text-sm text-gray-700">Dailywear Earrings</span></a>
                    <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Rings']))<img src="{{ asset('storage/' . $categoryImages['Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Dailywear Rings</span></a>
                    <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Mangalsutra']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Mangalsutra']))<img src="{{ asset('storage/' . $categoryImages['Mangalsutra']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v3M8 8h8l1 10a2 2 0 01-2 2H9a2 2 0 01-2-2L8 8z"/></svg>@endif</span><span class="text-sm text-gray-700">Dailywear Mangalsutra</span></a>
                    <a href="{{ route('shop.products', ['daily_wear' => 1, 'category_group' => 'Pendants']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Pendants']))<img src="{{ asset('storage/' . $categoryImages['Pendants']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>@endif</span><span class="text-sm text-gray-700">Dailywear Pendants</span></a>
                </div>

                <div x-show="mobileTab === 'price'" class="px-5 py-4 grid grid-cols-3 gap-2.5">
                    <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Under ₹25K</a>
                    <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹25K - ₹50K</a>
                    <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹50K - ₹1L</a>
                    <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_high']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">₹1L &amp; Above</a>
                </div>

                <div x-show="mobileTab === 'style'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Office Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Office Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Modern Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Modern Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Casual Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Casual Wear</a>
                    <a href="{{ route('shop.search', ['q' => 'Traditional Wear']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Traditional Wear</a>
                </div>

                <div x-show="mobileTab === 'gender'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Women']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Women</a>
                    <a href="{{ route('shop.search', ['q' => 'Men']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Men</a>
                    <a href="{{ route('shop.search', ['q' => 'Kids']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition"> Kids &amp; Teens</a>
                </div>

                <a href="{{ route('shop.search', ['q' => 'Daily Wear']) }}" class="block mx-5 my-4 rounded-lg overflow-hidden relative h-48">
                    <img src="{{ asset('images/dailywear-desktop-new-hr.webp') }}" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-3"><p class="text-white text-sm font-semibold">Effortless Everyday Elegance</p></div>
                </a>
            </div>

            {{-- GEMSTONE (no tabs) --}}
            <div x-show="mobileActiveMenu === 'gemstone'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                    <h3 class="font-semibold text-gray-800 text-sm">Gemstone</h3>
                </div>
                <div class="px-5 py-4 space-y-4">
                    <a href="{{ route('shop.search', ['q' => 'Gemstone']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Gemstone']))<img src="{{ asset('storage/' . $categoryImages['Gemstone']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 3h8l5 6-9 12L3 9l5-6z"/></svg>@endif</span><span class="text-sm text-gray-700">Gemstone</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Gemstone Rings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Gemstone Rings']))<img src="{{ asset('storage/' . $categoryImages['Gemstone Rings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="14" r="6"/><path d="M9 4l3-2 3 2-1.5 4h-3L9 4z"/></svg>@endif</span><span class="text-sm text-gray-700">Gemstone Rings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Gemstone Earrings']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Gemstone Earrings']))<img src="{{ asset('storage/' . $categoryImages['Gemstone Earrings']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="4.5" r="1.6"/><path d="M8 9.5h8l-1 8a3 3 0 01-6 0l-1-8z"/></svg>@endif</span><span class="text-sm text-gray-700">Gemstone Earrings</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Emerald Stone']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Emerald Stone']))<img src="{{ asset('storage/' . $categoryImages['Emerald Stone']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 3h8l5 6-9 12L3 9l5-6z"/></svg>@endif</span><span class="text-sm text-gray-700">Emerald Stone</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Gemstone Pendants']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Gemstone Pendants']))<img src="{{ asset('storage/' . $categoryImages['Gemstone Pendants']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 3v4" stroke-linecap="round"/><circle cx="12" cy="13" r="5"/></svg>@endif</span><span class="text-sm text-gray-700">Gemstone Pendants</span></a>
                    <a href="{{ route('shop.search', ['q' => 'Ruby']) }}" class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0">@if(!empty($categoryImages['Ruby']))<img src="{{ asset('storage/' . $categoryImages['Ruby']) }}" class="w-full h-full object-cover">@else<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M8 3h8l5 6-9 12L3 9l5-6z"/></svg>@endif</span><span class="text-sm text-gray-700">Ruby</span></a>
                </div>
                <a href="{{ route('shop.search', ['q' => 'Gemstone']) }}" class="block mx-5 my-4 rounded-lg overflow-hidden relative h-48">
                    <img src="{{ asset('images/gemstone-desktop.webp') }}" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-3"><p class="text-white text-sm font-semibold">Colours That Tell a Story</p></div>
                </a>
            </div>

            {{-- WEDDING --}}
            <div x-show="mobileActiveMenu === 'wedding'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                    <h3 class="font-semibold text-gray-800 text-sm">Wedding</h3>
                </div>

                <div class="relative border-b border-gray-100">
                    <div class="flex gap-2 px-5 py-3 overflow-x-auto scrollbar-hide" style="-webkit-overflow-scrolling: touch; scroll-behavior: smooth;">
                        <button @click="mobileTab = 'category'" :class="mobileTab === 'category' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Category</button>
                        <button @click="mobileTab = 'community'" :class="mobileTab === 'community' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Community</button>
                        <button @click="mobileTab = 'metal'" :class="mobileTab === 'metal' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-1.5 rounded-full text-xs whitespace-nowrap flex-shrink-0">Metal</button>
                    </div>
                    <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-white to-transparent"></div>
                </div>

                {{-- CATEGORY --}}
                <div x-show="mobileTab === 'category'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Wedding']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">All Rivaah</a>
                    <a href="{{ route('shop.search', ['q' => 'Wedding Choker']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Wedding Choker</a>
                    <a href="{{ route('shop.search', ['q' => 'Wedding Haram']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Wedding Haram</a>
                    <a href="{{ route('shop.search', ['q' => 'Wedding Bangles']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Wedding Bangles</a>
                    <a href="{{ route('shop.search', ['q' => 'Wedding Diamond']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Wedding Diamond</a>
                    <a href="{{ route('shop.search', ['q' => 'Wedding Mangalsutra']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Mangalsutra</a>
                    <a href="{{ route('shop.search', ['q' => 'Wedding Accessories']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition col-span-2">Accessories</a>
                </div>

                {{-- COMMUNITY --}}
                <div x-show="mobileTab === 'community'" class="px-5 py-4 grid grid-cols-3 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Bengali Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Bengali Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'Bihari Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Bihari Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'Gujarati Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Gujarati Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'Kannada Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Kannada Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'Marathi Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Marathi Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'Odia Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Odia Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'Punjabi Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Punjabi Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'Tamil Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Tamil Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'Telugu Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Telugu Bride</a>
                    <a href="{{ route('shop.search', ['q' => 'UP Bride']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">UP Bride</a>
                </div>

                {{-- METAL --}}
                <div x-show="mobileTab === 'metal'" class="px-5 py-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('shop.search', ['q' => 'Plain Gold']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Plain Gold</a>
                    <a href="{{ route('shop.search', ['q' => 'Plain Jewellery With Stones']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Plain Jewellery With Stones</a>
                    <a href="{{ route('shop.search', ['q' => 'Glass Kundan']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Glass Kundan</a>
                    <a href="{{ route('shop.search', ['q' => 'Jewellery With Gemstones']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Jewellery With Gemstones</a>
                    <a href="{{ route('shop.search', ['q' => 'Polki']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition col-span-2">Polki</a>
                </div>

                <a href="{{ route('shop.search', ['q' => 'Wedding']) }}" class="block mx-5 my-4 rounded-lg overflow-hidden relative h-48">
                    <img src="{{ asset('images/menu-bridal.jpg') }}" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-3"><p class="text-white text-sm font-semibold">Timeless Pieces for Your Big Day</p></div>
                </a>
            </div>
            {{-- GIFTING (no tabs, stacked sections) --}}
            <div x-show="mobileActiveMenu === 'gifting'" x-transition class="absolute inset-0 bg-white overflow-y-auto z-10" style="display:none;">
                <div class="flex items-center gap-3 px-5 h-16 border-b border-gray-100">
                    <button @click="mobileActiveMenu = null" aria-label="Back"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                    <h3 class="font-semibold text-gray-800 text-sm">Gifting</h3>
                </div>

                {{-- Gifts for --}}
                <div class="px-5 pt-4">
                    <p class="text-xs font-semibold text-gray-500 mb-2.5">Gifts for</p>
                    <div class="grid grid-cols-3 gap-2.5">
                        <a href="{{ route('shop.search', ['q' => 'Gift Her']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Her</a>
                        <a href="{{ route('shop.search', ['q' => 'Gift Him']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Him</a>
                        <a href="{{ route('shop.search', ['q' => 'Gift Kids']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Kids</a>
                    </div>
                </div>

                {{-- Banner --}}
                <a href="{{ route('shop.search', ['q' => 'Gift']) }}" class="block mx-5 my-4 rounded-lg overflow-hidden">
                    <img src="{{ asset('images/Gift Card.png') }}" class="w-full h-auto">
                </a>

                {{-- Gift Card --}}
                <div class="px-5 pb-4">
                    <p class="text-xs font-semibold text-gray-500 mb-2.5">Gift Card</p>
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('shop.search', ['q' => 'Tanishq Gift Card']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Tanishq Gift Card</a>
                        <a href="{{ route('shop.search', ['q' => 'Tanishq E-Gift Card']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Tanishq E-Gift Card</a>
                    </div>
                </div>

                {{-- Price --}}
                <div class="px-5 pb-4">
                    <p class="text-xs font-semibold text-gray-500 mb-2.5">Price</p>
                    <div class="grid grid-cols-3 gap-2.5">
                        <a href="{{ route('shop.products', ['max_price' => 25000, 'sort' => 'price_low']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">&lt;25K</a>
                        <a href="{{ route('shop.products', ['min_price' => 25000, 'max_price' => 50000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">25K - 50K</a>
                        <a href="{{ route('shop.products', ['min_price' => 50000, 'max_price' => 100000]) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">50K - 1L</a>
                    </div>
                    <div class="grid grid-cols-3 gap-2.5 mt-2.5">
                        <a href="{{ route('shop.products', ['min_price' => 100000, 'sort' => 'price_high']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">1L &amp; Above</a>
                    </div>
                </div>

                {{-- Occasion --}}
                <div class="px-5 pb-4">
                    <p class="text-xs font-semibold text-gray-500 mb-2.5">Occasion</p>
                    <div class="grid grid-cols-3 gap-2.5">
                        <a href="{{ route('shop.search', ['q' => 'Wedding Gift']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Wedding</a>
                        <a href="{{ route('shop.search', ['q' => 'Birthday Gift']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Birthday</a>
                        <a href="{{ route('shop.search', ['q' => 'Anniversary Gift']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Anniversary</a>
                    </div>
                    <div class="grid grid-cols-3 gap-2.5 mt-2.5">
                        <a href="{{ route('shop.search', ['q' => 'Auspicious Gift']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Auspicious</a>
                    </div>
                </div>

                {{-- Corporate Gifting --}}
                <div class="px-5 pb-6">
                    <p class="text-xs font-semibold text-gray-500 mb-2.5">Corporate Gifting</p>
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('shop.search', ['q' => 'Corporate Gifting']) }}" class="text-center text-sm font-medium text-gray-700 border border-gray-200 rounded-full py-2.5 hover:border-brand hover:text-brand hover:bg-[#FBF3E9] transition">Titan Corporate Gifting</a>
                    </div>
                </div>
            </div>

            {{-- CURRENCY TOGGLE --}}
            <div class="flex gap-2 px-5 py-4">
                <button @click="currency = 'INR'" :class="currency === 'INR' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-700 border-gray-200'" class="flex-1 flex items-center justify-center gap-1.5 border rounded-full py-2.5 text-sm font-medium transition">
                    <span>₹</span> INR
                </button>
                <button @click="currency = 'USD'" :class="currency === 'USD' ? 'bg-brand text-white border-brand' : 'bg-white text-gray-700 border-gray-200'" class="flex-1 flex items-center justify-center gap-1.5 border rounded-full py-2.5 text-sm font-medium transition">
                    <span>$</span> USD
                </button>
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
                if (!wordEl) return;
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="p-3 bg-green-50 border border-green-200 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        </div>
    @endif

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-[#3d0a1c] text-gray-300 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10">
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
    </div>
</body>
</html>
