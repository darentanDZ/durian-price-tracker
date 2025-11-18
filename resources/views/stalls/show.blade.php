<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $stall->name }}</h2>
            @can('update', $stall)
                <a href="{{ route('stalls.edit', $stall) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Edit Stall</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $stall->name }}</h1>
                        @if($stall->is_verified)
                            <span class="inline-flex items-center mt-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Verified Stall
                            </span>
                        @endif
                    </div>
                    @if($totalReviews > 0)
                        <div class="text-right">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="ml-1 text-lg font-semibold text-gray-900">{{ $averageRating }}</span>
                            </div>
                            <p class="text-xs text-gray-500">{{ $totalReviews }} {{ Str::plural('review', $totalReviews) }}</p>
                        </div>
                    @endif
                </div>

                @if($stall->description)
                    <div class="mb-6">
                        <p class="text-gray-700">{{ $stall->description }}</p>
                    </div>
                @endif

                <div class="space-y-2 text-sm mb-6">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $stall->address }}</span>
                    </div>
                    @if($stall->contact_phone)
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <a href="tel:{{ $stall->contact_phone }}" class="text-primary-600 hover:text-primary-800">{{ $stall->contact_phone }}</a>
                        </div>
                    @endif
                </div>

                <div class="border-t pt-4">
                    <h3 class="font-semibold mb-3">Recent Prices</h3>
                    @if($recentPrices->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentPrices as $prices)
                                @php $latest = $prices->first(); @endphp
                                <div class="flex justify-between">
                                    <span>{{ $latest->variety->name }}</span>
                                    <span class="font-semibold">RM {{ number_format($latest->price_per_kg ?? $latest->price_per_fruit, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No recent prices.</p>
                    @endif
                </div>

                <div class="mt-6 flex space-x-3">
                    @auth
                        <a href="{{ route('prices.create', ['stall_id' => $stall->id]) }}" class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">Report Price</a>
                        <a href="{{ route('reviews.create', ['stall_id' => $stall->id]) }}" class="inline-flex items-center px-4 py-2 bg-accent-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-accent-700">Write Review</a>
                    @endauth
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Community Reviews ({{ $totalReviews }})</h3>
                </div>

                @if($stall->reviews->count() > 0)
                    <div class="divide-y divide-gray-200">
                        @foreach($stall->reviews->take(5) as $review)
                            <div class="p-6">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <div class="flex items-center mb-1">
                                            <span class="text-lg font-bold text-primary-600">{{ $review->rating }}</span>
                                            <span class="text-yellow-400 ml-1">⭐</span>
                                        </div>
                                        <p class="text-sm text-gray-500">By {{ $review->user->username }} • {{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>

                                <!-- Detailed Ratings -->
                                @if($review->quality_rating || $review->price_rating || $review->service_rating || $review->cleanliness_rating)
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-3 text-xs">
                                        @if($review->quality_rating)
                                            <div><span class="text-gray-600">Quality:</span> <span class="font-semibold">{{ $review->quality_rating }}/5</span></div>
                                        @endif
                                        @if($review->price_rating)
                                            <div><span class="text-gray-600">Price:</span> <span class="font-semibold">{{ $review->price_rating }}/5</span></div>
                                        @endif
                                        @if($review->service_rating)
                                            <div><span class="text-gray-600">Service:</span> <span class="font-semibold">{{ $review->service_rating }}/5</span></div>
                                        @endif
                                        @if($review->cleanliness_rating)
                                            <div><span class="text-gray-600">Cleanliness:</span> <span class="font-semibold">{{ $review->cleanliness_rating }}/5</span></div>
                                        @endif
                                    </div>
                                @endif

                                <p class="text-gray-700">{{ $review->review_text }}</p>

                                @auth
                                    <div class="mt-3">
                                        <form method="POST" action="{{ route('reviews.helpful', $review) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-sm text-gray-600 hover:text-primary-600">
                                                👍 Helpful ({{ $review->helpful_count }})
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="mt-3 text-sm text-gray-500">
                                        👍 {{ $review->helpful_count }}
                                    </div>
                                @endauth
                            </div>
                        @endforeach
                    </div>

                    @if($stall->reviews->count() > 5)
                        <div class="px-6 py-4 bg-gray-50 text-center">
                            <a href="{{ route('reviews.index', ['stall' => $stall->id]) }}" class="text-primary-600 hover:text-primary-800 font-medium">
                                View all {{ $totalReviews }} reviews →
                            </a>
                        </div>
                    @endif
                @else
                    <div class="p-12 text-center">
                        <p class="text-gray-500 mb-4">No reviews yet. Be the first to review this stall!</p>
                        @auth
                            <a href="{{ route('reviews.create', ['stall_id' => $stall->id]) }}" class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">
                                Write the First Review
                            </a>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
