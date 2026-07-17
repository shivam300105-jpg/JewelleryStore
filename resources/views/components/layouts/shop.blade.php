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

    <div class="bg-brand text-white text-center text-xs py-2 tracking-wide">
        Complimentary shipping on all orders &nbsp;|&nbsp; Lifetime exchange guarantee
    </div>

    <header class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('shop.home') }}" class="font-royal text-3xl font-bold text-brand tracking-wide">
                    Jewellery Store
                </a>

                <nav class="hidden md:flex items-center space-x-10 text-sm font-medium tracking-wide text-gray-700">
                    <a href="{{ route('shop.home') }}" class="hover:text-brand transition">Home</a>
                    <a href="{{ route('shop.products') }}" class="hover:text-brand transition">All Jewellery</a>
                    <a href="{{ route('shop.products') }}" class="hover:text-brand transition">Gold</a>
                    <a href="{{ route('shop.products') }}" class="hover:text-brand transition">Diamond</a>
                </nav>
                <form action="{{ route('shop.search') }}" method="GET" class="hidden md:flex items-center relative">
                    <input type="text" name="q" placeholder="Search jewellery..." class="border border-gray-300 rounded-full px-4 py-1.5 text-sm w-52 focus:outline-none focus:border-brand">
                    <button type="submit" class="absolute right-3 text-gray-400 hover:text-brand">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
                    </button>
                </form>

                <div class="flex items-center space-x-6 text-gray-700">
                    @auth
                        <a href="{{ route('shop.cart') }}" class="hover:text-brand transition text-sm font-medium">Cart</a>
                        <a href="{{ route('shop.orders') }}" class="hover:text-brand transition text-sm font-medium">My Orders</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="hover:text-brand transition text-sm font-medium">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-brand transition text-sm font-medium">Login</a>
                        <a href="{{ route('register') }}" class="border border-brand text-brand px-4 py-1.5 rounded-full text-sm font-medium hover:bg-brand hover:text-white transition">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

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
                <h3 class="font-royal text-xl text-white font-bold mb-3">Jewellery Store</h3>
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