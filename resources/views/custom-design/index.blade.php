<x-layouts.shop :title="'My Custom Designs — Jewellery Store'">

    <section class="max-w-5xl mx-auto px-6 py-16">
        <div class="text-center mb-10">
            <p class="text-gold text-xs tracking-[0.25em] uppercase mb-2">Your Requests</p>
            <h1 class="font-royal text-4xl font-bold text-gray-800">My Custom Designs</h1>
        </div>

        @if(session('success'))
            <div class="max-w-lg mx-auto mb-8 bg-green-100 text-green-800 px-4 py-3 rounded text-center text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($requests->isEmpty())
            <p class="text-center text-gray-400">You haven't submitted any custom design requests yet.</p>
        @else
            <div class="space-y-4">
                @foreach ($requests as $req)
                    <a href="{{ route('custom-design-requests.show', $req) }}" class="flex items-center gap-4 bg-white border border-gray-100 shadow-sm rounded-xl p-4 hover:shadow-md transition">
                        <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-50 flex-shrink-0">
                            @if ($req->images->count())
                                <img src="{{ asset('storage/' . $req->images->first()->image_path) }}" class="w-full h-full object-cover">
                            @elseif ($req->product->primaryImage)
                                <img src="{{ image_url($req->product->primaryImage->image_path) }}" class="w-full h-full object-cover">
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="text-gray-800 font-medium truncate">{{ $req->title ?? $req->product->name }}</h3>
                            <p class="text-xs text-gray-500">Based on {{ $req->product->name }} &middot; {{ $req->created_at->format('d M Y') }}</p>
                        </div>

                        <div class="flex-shrink-0 text-right">
                            @if ($req->is_quoted)
                                <p class="text-brand font-semibold">₹{{ number_format($req->grand_total, 2) }}</p>
                                <span class="text-xs text-green-600">Quote Ready</span>
                            @else
                                <span class="text-xs font-medium px-3 py-1 rounded-full bg-yellow-50 text-yellow-700">Under Review</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $requests->links() }}
            </div>
        @endif
    </section>

</x-layouts.shop>