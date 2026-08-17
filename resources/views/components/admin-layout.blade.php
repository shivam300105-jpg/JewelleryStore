@props(['header' => 'Dashboard'])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Panel' }} — A.S Jewellers</title>
    <link rel="icon" type="image/png" href="{{ asset('images/circle_logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <style>
        .admin-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.2) transparent;
        }
        .admin-scroll::-webkit-scrollbar { width: 5px; }
        .admin-scroll::-webkit-scrollbar-track { background: transparent; }
        .admin-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(255,255,255,0.2);
            border-radius: 10px;
        }
        .admin-scroll-light {
            scrollbar-width: thin;
            scrollbar-color: rgba(0,0,0,0.15) transparent;
        }
        .admin-scroll-light::-webkit-scrollbar { width: 6px; }
        .admin-scroll-light::-webkit-scrollbar-track { background: transparent; }
        .admin-scroll-light::-webkit-scrollbar-thumb {
            background-color: rgba(0,0,0,0.15);
            border-radius: 10px;
        }
    </style>
</head>
<body class="h-full overflow-hidden bg-gray-50 font-sans antialiased">
    <div x-data="{ sidebarOpen: false }" class="h-full flex">

        {{-- MOBILE OVERLAY --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity
             class="fixed inset-0 bg-black/40 z-30 lg:hidden" style="display:none;"></div>

        {{-- SIDEBAR --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 w-full lg:w-64 bg-[#2b0f14] text-white flex flex-col h-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:z-auto flex-shrink-0">

            <div class="h-20 flex items-center justify-between gap-3 px-6 border-b border-white/10 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/A.S_Jewellers_Logo-removebg-preview.png') }}" alt="A.S Jewellers" class="h-10 w-auto">
                    <span class="font-semibold text-sm tracking-wide">Admin Panel</span>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden text-white/70 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 min-h-0 overflow-y-auto admin-scroll px-4 py-6 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition
                          {{ request()->routeIs('admin.dashboard') ? 'bg-[#832729] text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4a1 1 0 001-1v-5h2v5a1 1 0 001 1h4a1 1 0 001-1V10"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition
                          {{ request()->routeIs('admin.categories.*') ? 'bg-[#832729] text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    Categories
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition
                          {{ request()->routeIs('admin.products.*') ? 'bg-[#832729] text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.59 13.41L11 3.83A2 2 0 009.59 3.24L3.24 9.59A2 2 0 003.24 12l9.58 9.58a2 2 0 002.83 0l6.35-6.35a2 2 0 000-2.83z"/>
                        <circle cx="7.5" cy="7.5" r="1.2" fill="currentColor" stroke="none"/>
                    </svg>
                    Products
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition
                          {{ request()->routeIs('admin.orders.*') ? 'bg-[#832729] text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 2l1 4h4l1-4M5 6h14l-1.5 13.5a1.5 1.5 0 01-1.5 1.5H8a1.5 1.5 0 01-1.5-1.5L5 6z"/>
                    </svg>
                    Orders
                </a>
                
                <a href="{{ route('admin.coupons.index') }}"
                class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition
                        {{ request()->routeIs('admin.coupons.*')
                            ? 'bg-[#832729] text-white font-medium'
                            : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">

                    <svg class="w-5 h-5 flex-shrink-0"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M20 12v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0V6a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0H4"/>
                    </svg>

                    Coupons
                </a>
                <a href="{{ route('admin.custom-design-requests.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition
                          {{ request()->routeIs('admin.custom-design-requests.*') ? 'bg-[#832729] text-white font-medium' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Custom Designs
                </a>
            </nav>

            <div class="p-4 border-t border-white/10 flex-shrink-0">
                <a href="{{ route('shop.home') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm text-gray-300 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Shop
                </a>
            </div>
        </aside>

        {{-- CONTENT COLUMN --}}
        <div class="flex-1 flex flex-col h-full min-w-0">

            {{-- TOP BAR — structurally outside the scrollable area, so it never moves --}}
            <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-6 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <img src="{{ asset('images/A.S_Jewellers_Logo-removebg-preview.png') }}" alt="A.S Jewellers" class="h-9 w-auto lg:hidden">
                    <h1 class="text-xl font-semibold text-gray-800">{{ $header ?? 'Dashboard' }}</h1>
                </div>

                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 text-sm text-gray-700 hover:text-[#832729] transition">
                        <div class="w-9 h-9 rounded-full bg-[#832729] text-white flex items-center justify-center font-semibold text-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="hidden sm:block font-medium">{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div x-show="open" x-transition style="display:none;" class="absolute right-0 mt-2 w-44 bg-white rounded-lg shadow-xl border border-gray-100 py-2 z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Log Out</button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- PAGE CONTENT — the ONLY scrollable region in the content column --}}
            <main class="flex-1 min-h-0 overflow-y-auto admin-scroll-light p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html> 