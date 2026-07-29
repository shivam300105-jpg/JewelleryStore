<x-layouts.shop :title="'Our Collection — Jewellery Store'">

    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="text-center mb-10">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">
                {{ $currentCategory ? 'Category' : 'Our Collection' }}
            </p>

            <h1 class="font-royal text-4xl font-bold text-gray-800">
                {{ $currentCategory ? $currentCategory : 'Explore Jewellery' }}
            </h1>

            @if($currentCategory)
                <p class="text-gray-500 mt-2">
                    {{ $products->total() }} {{ Str::plural('product', $products->total()) }} found
                </p>
            @endif
        </div>

        <div x-data="{ filterOpen: false }" class="relative mb-12">

            {{-- FILTER TRIGGER — just the icon/button, no category pills --}}
            <div class="flex items-center justify-center">
                <button @click="filterOpen = !filterOpen"
                        class="flex items-center gap-2 px-6 py-2.5 rounded-full btn-gold shadow-sm hover:shadow-md hover:scale-[1.02] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M6 12h12M10 20h4"/>
                    </svg>
                    <span class="text-sm font-medium">Filters</span>
                    @if(request('category') || request('metal_type') || request('min_price') || request('max_price') || (request('sort') && request('sort') != 'newest'))
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                    @endif
                </button>
            </div>

            {{-- INLINE DROPDOWN PANEL --}}
            <div x-show="filterOpen"
     @click.outside="filterOpen = false"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 -translate-y-2"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 -translate-y-2"
     class="mt-5 bg-white border border-gray-100 shadow-lg rounded-2xl p-6 max-w-4xl mx-auto"
     style="display:none;">

    <form method="GET"
          action="{{ route('shop.products') }}"
          onsubmit="return cleanEmptyFilterFields(this)"
          class="flex flex-wrap items-end justify-center gap-5">

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Category</label>
                        <select name="category" class="text-sm border-gray-300 rounded-lg">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Metal Type</label>
                        <select name="metal_type" class="text-sm border-gray-300 rounded-lg">
                            <option value="">All Metals</option>
                            @foreach ($metalTypes as $type)
                                <option value="{{ $type }}" {{ request('metal_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Sort By</label>
                        <select name="sort" class="text-sm border-gray-300 rounded-lg">
                            <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>Newest</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Min Price</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="₹ Min" class="text-sm border-gray-300 rounded-lg w-24">
                    </div>

                    <div>
                        <label class="block text-xs text-gray-500 mb-1 tracking-wide uppercase">Max Price</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="₹ Max" class="text-sm border-gray-300 rounded-lg w-24">
                    </div>

                    <button type="submit" class="btn-gold px-6 py-2 rounded-lg text-sm">Apply</button>

                    @if(request('category') || request('metal_type') || request('min_price') || request('max_price') || request('purity') || (request('sort') && request('sort') != 'newest'))
                        <a href="{{ route('shop.products') }}" class="text-sm text-gray-400 hover:text-brand underline">Clear</a>
                    @endif
                </form>
            </div>
        </div>

        <div
            x-data="{
                loading: false,
                nextPageUrl: {{ $products->nextPageUrl() ? '\'' . $products->nextPageUrl() . '\'' : 'null' }},
                init() {
                    const sentinel = this.$refs.sentinel;
                    const observer = new IntersectionObserver((entries) => {
                        if (entries[0].isIntersecting && this.nextPageUrl && !this.loading) {
                            this.loadMore();
                        }
                    }, { rootMargin: '400px' });
                    observer.observe(sentinel);
                },
                async loadMore() {
                    if (!this.nextPageUrl || this.loading) return;
                    this.loading = true;
                    try {
                        const res = await fetch(this.nextPageUrl, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await res.json();
                        this.$refs.grid.insertAdjacentHTML('beforeend', data.html);
                        this.nextPageUrl = data.next_page_url;
                    } catch (e) {
                        console.error('Failed to load more products', e);
                    } finally {
                        this.loading = false;
                    }
                }
            }"
        >
            <div x-ref="grid" class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @include('shop.partials.product-cards')
            </div>

            <div x-ref="sentinel" class="h-4"></div>

            <div x-show="loading" class="flex justify-center items-center gap-2 py-10 text-gray-500 text-sm">
                <svg class="w-5 h-5 animate-spin text-brand" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                Loading more products...
            </div>

            <template x-if="!nextPageUrl && !loading">
                <p class="text-center text-gray-400 text-sm py-10">You've reached the end — no more products to load.</p>
            </template>
        </div>
    </section>

    <script>
        function cleanEmptyFilterFields(form) {
            form.querySelectorAll('select, input').forEach(function (field) {
                if (!field.value) {
                    field.removeAttribute('name');
                }
            });
            return true;
        }
    </script>

</x-layouts.shop>