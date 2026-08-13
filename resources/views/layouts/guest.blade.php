<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' — A.S Jewellers' : 'A.S Jewellers' }}</title>           
        <link rel="icon" type="image/png" href="{{ asset('images/circle_logo.png') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Poppins', sans-serif; }
            .font-royal { font-family: 'Playfair Display', serif; }
            .text-brand { color: #832729; }
            .bg-brand { background-color: #832729; }
            .btn-gold {
                background: linear-gradient(135deg, #d4af37, #b8860b);
                color: #fff;
                transition: transform 0.25s ease, box-shadow 0.25s ease;
            }
            .btn-gold:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px -5px rgba(184, 134, 11, 0.4);
            }

            @keyframes floatOrb1 {
                0%, 100% { transform: translate(0, 0) scale(1); }
                50% { transform: translate(30px, -40px) scale(1.08); }
            }
            @keyframes floatOrb2 {
                0%, 100% { transform: translate(0, 0) scale(1); }
                50% { transform: translate(-40px, 30px) scale(1.1); }
            }
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(16px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes logoGlow {
                0%, 100% { filter: drop-shadow(0 0 6px rgba(212, 175, 55, 0.25)); }
                50% { filter: drop-shadow(0 0 16px rgba(212, 175, 55, 0.55)); }
            }

            .auth-orb-1 {
                animation: floatOrb1 9s ease-in-out infinite;
            }
            .auth-orb-2 {
                animation: floatOrb2 11s ease-in-out infinite;
            }
            .auth-fade-in {
                animation: fadeInUp 0.6s ease-out both;
            }
            .auth-fade-in-delay {
                animation: fadeInUp 0.6s ease-out 0.15s both;
            }
            .auth-logo-glow {
                animation: logoGlow 3.5s ease-in-out infinite;
            }

            .auth-input:focus {
                box-shadow: 0 0 0 4px rgba(131, 39, 41, 0.08);
            }
        </style>
    </head>
    <body class="text-gray-900 antialiased" style="background-color: #FFFDF9;">

        <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-12 overflow-hidden">

            {{-- Ambient background orbs --}}
            <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full auth-orb-1"
                 style="background: radial-gradient(circle, rgba(131,39,41,0.08), transparent 70%);"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 w-[28rem] h-[28rem] rounded-full auth-orb-2"
                 style="background: radial-gradient(circle, rgba(212,175,55,0.12), transparent 70%);"></div>

            <a href="{{ route('shop.home') }}" class="relative mb-8 auth-fade-in">
                <img src="{{ asset('images/A.S_Jewellers_Logo-removebg-preview.png') }}" alt="A.S Jewellers" class="h-16 w-auto mx-auto auth-logo-glow">
            </a>

            <div class="relative w-full sm:max-w-md bg-white/90 backdrop-blur-sm shadow-2xl rounded-2xl border border-gray-100 overflow-hidden auth-fade-in-delay">
                <div class="h-1.5 bg-gradient-to-r from-[#832729] via-[#C9A227] to-[#832729]"></div>
                <div class="px-8 py-10">
                    {{ $slot }}
                </div>
            </div>

            <p class="relative mt-8 text-xs text-gray-400 tracking-wide auth-fade-in-delay">&copy; {{ date('Y') }} A.S Jewellers. All Rights Reserved.</p>
        </div>
    </body>
</html>