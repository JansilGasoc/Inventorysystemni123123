<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-pink-700">Dashboard</h2>
    </x-slot>

    <div class="py-8 px-6 space-y-8">

        {{-- 🎠 All Products Carousel --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">All Products</h3>

            <div class="swiper">
                <div class="swiper-wrapper">
                    @foreach ($allProducts as $product)
                        <div class="swiper-slide">
                            <div class="flex flex-col items-center bg-gray-50 rounded-lg p-3 shadow">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->brand }}"
                                        class="w-24 h-24 object-cover rounded-lg mb-2">
                                @else
                                    <div class="w-24 h-24 flex items-center justify-center bg-gray-200 rounded-lg mb-2">
                                        <span class="text-gray-500 text-sm">No Img</span>
                                    </div>
                                @endif

                                <p class="text-sm font-medium text-gray-700">{{ $product->brand }}</p>
                                <p class="text-xs text-gray-500">₱{{ number_format($product->price, 2) }}</p>

                                {{-- ✅ Show stats --}}
                                @php
                                    $stats = $transactionStats->get($product->id);
                                @endphp

                                <div class="mt-2 text-[11px] text-gray-600 space-y-1">
                                    <p>Sold: <span class="font-semibold text-green-600">
                                            {{ $stats->total_sold ?? 0 }}
                                        </span></p>
                                    <p>Expired: <span class="font-semibold text-red-600">
                                            {{ $stats->total_expired ?? 0 }}
                                        </span></p>
                                    <p>Damaged: <span class="font-semibold text-yellow-600">
                                            {{ $stats->total_damaged ?? 0 }}
                                        </span></p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Swiper Controls --}}
                <div class="swiper-button-prev text-pink-600"></div>
                <div class="swiper-button-next text-pink-600"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>

        {{-- ⚠️ Out of Stock --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold text-yellow-600 mb-4">
                Out of Stock ({{ $outOfStockProducts->count() }})
            </h3>
            <div class="flex flex-wrap gap-4">
                @forelse($outOfStockProducts as $product)
                    <div class="flex flex-col items-center">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->brand }}"
                                class="w-20 h-20 object-cover rounded border border-yellow-400 shadow">
                        @else
                            <div
                                class="w-20 h-20 flex items-center justify-center bg-yellow-50 rounded border border-yellow-400">
                                <span class="text-xs text-yellow-600">No Img</span>
                            </div>
                        @endif
                        <p class="text-xs mt-1 text-center text-yellow-700">{{ $product->brand }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No out-of-stock products 🎉</p>
                @endforelse
            </div>
        </div>

        {{-- ⛔ Expired --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold text-red-600 mb-4">
                Expired Products ({{ $expiredProducts->count() }})
            </h3>
            <div class="flex flex-wrap gap-4">
                @forelse($expiredProducts as $product)
                    <div class="flex flex-col items-center">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->brand }}"
                                class="w-20 h-20 object-cover rounded border border-red-400 shadow">
                        @else
                            <div
                                class="w-20 h-20 flex items-center justify-center bg-red-50 rounded border border-red-400">
                                <span class="text-xs text-red-600">No Img</span>
                            </div>
                        @endif
                        <p class="text-xs mt-1 text-center text-red-700">{{ $product->brand }}</p>
                        <span class="text-[10px] text-red-600">Exp: {{ $product->expiration_date }}</span>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No expired products 🎉</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ✅ SwiperJS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        new Swiper('.swiper', {
            slidesPerView: 3,
            spaceBetween: 16,
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 4
                },
                1024: {
                    slidesPerView: 6
                },
            }
        });
    </script>
</x-app-layout>
