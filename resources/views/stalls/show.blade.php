<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $stall->name }}
            </h2>
            @can('update', $stall)
                <a href="{{ route('stalls.edit', $stall) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Edit Stall
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Stall Info Card -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="h-64 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center">
                            <svg class="w-32 h-32 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>

                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-900">{{ $stall->name }}</h1>
                                    @if($stall->is_verified)
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800 mt-1">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Verified Stall
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span class="ml-1 text-lg font-semibold text-gray-900">{{ number_format($averageRating, 1) }}</span>
                                    <span class="ml-1 text-sm text-gray-500">({{ $totalReviews }} {{ $totalReviews == 1 ? 'review' : 'reviews' }})</span>
                                </div>
                            </div>

                            @if($stall->description)
                                <p class="text-gray-600 mb-4">{{ $stall->description }}</p>
                            @endif

                            <div class="space-y-2 text-sm">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="text-gray-700">{{ $stall->address }}</span>
                                </div>

                                @if($stall->contact_phone)
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        <a href="tel:{{ $stall->contact_phone }}" class="text-primary-600 hover:text-primary-700">{{ $stall->contact_phone }}</a>
                                    </div>
                                @endif

                                <div class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="text-gray-600">Added by {{ $stall->user->name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Prices -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Recent Prices (Last 30 Days)</h3>
                            @auth
                                <a href="{{ route('prices.create', ['stall_id' => $stall->id]) }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                                    + Report Price
                                </a>
                            @endauth
                        </div>

                        @if($recentPrices->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentPrices as $varietyId => $prices)
                                    @php $latestPrice = $prices->first(); @endphp
                                    <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0">
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                <h4 class="font-medium text-gray-900">{{ $latestPrice->variety->name }}</h4>
                                                @if($latestPrice->variety->chinese_name)
                                                    <p class="text-sm text-gray-500">{{ $latestPrice->variety->chinese_name }}</p>
                                                @endif
                                            </div>
                                            <div class="text-right">
                                                @if($latestPrice->price_per_kg)
                                                    <div class="text-lg font-semibold text-gray-900">RM {{ number_format($latestPrice->price_per_kg, 2) }}/kg</div>
                                                @endif
                                                @if($latestPrice->price_per_fruit)
                                                    <div class="text-sm text-gray-600">RM {{ number_format($latestPrice->price_per_fruit, 2) }}/fruit</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Updated {{ $latestPrice->reported_at->diffForHumans() }} • {{ $prices->count() }} {{ $prices->count() == 1 ? 'entry' : 'entries' }} this month
                                        </div>
                                        @if($latestPrice->quality_notes)
                                            <p class="text-sm text-gray-600 mt-2">{{ $latestPrice->quality_notes }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <p class="text-gray-600 mb-3">No recent price entries</p>
                                @auth
                                    <a href="{{ route('prices.create', ['stall_id' => $stall->id]) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                        Be the first to report a price
                                    </a>
                                @endauth
                            </div>
                        @endif
                    </div>

                    <!-- Reviews Section -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Reviews</h3>

                        @if($stall->reviews->count() > 0)
                            <div class="space-y-6">
                                @foreach($stall->reviews as $review)
                                    <div class="border-b border-gray-200 pb-6 last:border-0 last:pb-0">
                                        <div class="flex items-start justify-between mb-2">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center text-primary-700 font-semibold mr-3">
                                                    {{ substr($review->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900">{{ $review->user->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                            <div class="flex items-center">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="text-gray-700">{{ $review->review_text }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-gray-600">No reviews yet. Be the first to review this stall!</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            @auth
                                <a href="{{ route('prices.create', ['stall_id' => $stall->id]) }}" class="block w-full text-center px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 transition">
                                    Report Price
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 transition">
                                    Login to Report Price
                                </a>
                            @endauth

                            @if($stall->latitude && $stall->longitude)
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $stall->latitude }},{{ $stall->longitude }}" target="_blank" class="block w-full text-center px-4 py-2 bg-secondary-600 text-white rounded-md hover:bg-secondary-700 transition">
                                    Get Directions
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Stall Stats -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Price Entries</span>
                                <span class="font-semibold text-gray-900">{{ $stall->priceEntries->count() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Reviews</span>
                                <span class="font-semibold text-gray-900">{{ $totalReviews }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Average Rating</span>
                                <span class="font-semibold text-gray-900">{{ number_format($averageRating, 1) }}/5.0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
