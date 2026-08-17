<div
    id="welcome-drawer"
    class="fixed inset-0 z-[60] invisible pointer-events-none"
    data-welcome-drawer-data-url="{{ route('shop.welcome-drawer.data') }}"
    data-welcome-drawer-merge-url="{{ route('shop.recently-viewed.merge') }}"
    data-is-authenticated="{{ auth()->check() ? '1' : '0' }}"
    aria-hidden="true"
>
    <div
        class="absolute inset-0 bg-black/40 opacity-0 transition-opacity duration-300"
        data-drawer-backdrop
        data-drawer-close
    ></div>

    <aside
        class="absolute top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl overflow-y-auto translate-x-full transition-transform duration-300 ease-out"
        data-drawer-panel
        role="dialog"
        aria-label="Welcome"
    >
        <button
            type="button"
            class="absolute top-5 right-5 w-9 h-9 rounded-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition"
            data-drawer-close
            aria-label="Close"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="px-7 pt-9 pb-5 border-b border-gray-100">
            <p class="text-gold text-[11px] font-semibold tracking-[0.25em] uppercase mb-2">Welcome</p>
            <h2 class="font-royal text-2xl font-bold text-gray-800 leading-snug" data-drawer-greeting>
                Welcome to our store
            </h2>
            <p class="text-sm text-gray-500 mt-2 leading-relaxed" data-drawer-subtext hidden></p>
        </div>

        <div class="px-7 py-6 space-y-8">
            <section data-section="continue-shopping" hidden>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-700 mb-4">Continue Your Shopping</h3>
                <div class="relative">
                    <button type="button" class="hidden absolute -left-2 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white shadow-md border border-gray-100 items-center justify-center text-gray-600 hover:text-brand hover:shadow-lg transition" data-carousel-prev="continue-shopping" aria-label="Scroll left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <div class="flex gap-4 overflow-x-auto pb-2 scroll-smooth scrollbar-hide" data-carousel="continue-shopping"></div>
                    <button type="button" class="hidden absolute -right-2 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white shadow-md border border-gray-100 items-center justify-center text-gray-600 hover:text-brand hover:shadow-lg transition" data-carousel-next="continue-shopping" aria-label="Scroll right">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </section>

            <section data-section="similar-styles" hidden>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-700 mb-4">Similar Styles</h3>
                <div class="relative">
                    <button type="button" class="hidden absolute -left-2 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white shadow-md border border-gray-100 items-center justify-center text-gray-600 hover:text-brand hover:shadow-lg transition" data-carousel-prev="similar-styles" aria-label="Scroll left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <div class="flex gap-4 overflow-x-auto pb-2 scroll-smooth scrollbar-hide" data-carousel="similar-styles"></div>
                    <button type="button" class="hidden absolute -right-2 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white shadow-md border border-gray-100 items-center justify-center text-gray-600 hover:text-brand hover:shadow-lg transition" data-carousel-next="similar-styles" aria-label="Scroll right">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </section>

            <section data-section="trending" hidden>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-700 mb-4">Trending Picks</h3>
                <div class="relative">
                    <button type="button" class="hidden absolute -left-2 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white shadow-md border border-gray-100 items-center justify-center text-gray-600 hover:text-brand hover:shadow-lg transition" data-carousel-prev="trending" aria-label="Scroll left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <div class="flex gap-4 overflow-x-auto pb-2 scroll-smooth scrollbar-hide" data-carousel="trending"></div>
                    <button type="button" class="hidden absolute -right-2 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white shadow-md border border-gray-100 items-center justify-center text-gray-600 hover:text-brand hover:shadow-lg transition" data-carousel-next="trending" aria-label="Scroll right">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </section>
        </div>

        <div class="px-7 pb-8 pt-2">

            <!-- Explore Button -->
            <a
                href="{{ route('shop.home') }}"
                class="block text-center bg-brand hover:bg-brand/90 text-white text-sm font-medium tracking-wide py-3 rounded-lg transition"
            >
                Explore Full Collection
            </a>

            <!-- Quick Discovery -->
            <div class="mt-7 rounded-xl bg-[#faf8f4] border border-[#eee8df] p-5">

                <div class="text-center mb-4">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold mb-1">
                        Find Your Style
                    </p>

                    <h3 class="font-royal text-lg font-semibold text-gray-800">
                        Discover Something Special
                    </h3>

                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                        Explore pieces made to match your style and every special moment.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-2">

                    <!-- Rings -->
                    <a
                        href="{{ route('shop.home') }}"
                        class="group rounded-lg bg-white border border-gray-100 overflow-hidden hover:border-gold hover:shadow-sm transition"
                    >
                        <div class="h-20 flex items-center justify-center bg-[#fafafa] overflow-hidden">
                            <img
                                src="{{ asset('images/Ring.webp') }}"
                                alt="Rings"
                                class="w-full h-full object-contain p-2 group-hover:scale-105 transition duration-300"
                            >
                        </div>

                        <div class="py-2 text-center">
                            <span class="text-[11px] font-medium text-gray-700 group-hover:text-brand transition">
                                Rings
                            </span>
                        </div>
                    </a>

                    <!-- Earrings -->
                    <a
                        href="{{ route('shop.home') }}"
                        class="group rounded-lg bg-white border border-gray-100 overflow-hidden hover:border-gold hover:shadow-sm transition"
                    >
                        <div class="h-20 flex items-center justify-center bg-[#fafafa] overflow-hidden">
                            <img
                                src="{{ asset('images/earrings.webp') }}"
                                alt="Earrings"
                                class="w-full h-full object-contain p-2 group-hover:scale-105 transition duration-300"
                            >
                        </div>

                        <div class="py-2 text-center">
                            <span class="text-[11px] font-medium text-gray-700 group-hover:text-brand transition">
                                Earrings
                            </span>
                        </div>
                    </a>

                    <!-- Necklaces -->
                    <a
                        href="{{ route('shop.home') }}"
                        class="group rounded-lg bg-white border border-gray-100 overflow-hidden hover:border-gold hover:shadow-sm transition"
                    >
                        <div class="h-20 flex items-center justify-center bg-[#fafafa] overflow-hidden">
                            <img
                                src="{{ asset('images/necklace.webp') }}"
                                alt="Necklaces"
                                class="w-full h-full object-contain p-2 group-hover:scale-105 transition duration-300"
                            >
                        </div>

                        <div class="py-2 text-center">
                            <span class="text-[11px] font-medium text-gray-700 group-hover:text-brand transition">
                                Necklaces
                            </span>
                        </div>
                    </a>

                </div>

                <!-- Help CTA -->
                <div class="mt-4 pt-4 border-t border-[#e8e1d8] flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-700">
                            Not sure what to choose?
                        </p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                            Let us help you find the perfect piece.
                        </p>
                    </div>

                    <a
                        href="{{ route('shop.home') }}"
                        class="text-[11px] font-semibold text-brand hover:underline whitespace-nowrap"
                    >
                        Explore →
                    </a>
                </div>

            </div>

        </div>
    </aside>
</div>