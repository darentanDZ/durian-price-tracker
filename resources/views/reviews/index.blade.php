<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Community Reviews</h2>
            @auth
                <a href="{{ route('reviews.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">
                    Write Review
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form method="GET" action="{{ route('reviews.index') }}" class="flex items-end space-x-4">
                    <div class="flex-1">
                        <label for="stall" class="block text-sm font-medium text-gray-700">Filter by Stall</label>
                        <select id="stall" name="stall" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">
                            <option value="">All Stalls</option>
                            @foreach($stalls as $stall)
                                <option value="{{ $stall->id }}" {{ request('stall') == $stall->id ? 'selected' : '' }}>
                                    {{ $stall->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Apply Filter
                    </button>
                </form>
            </div>

            <!-- Reviews List -->
            <div class="space-y-6">
                @forelse($reviews as $review)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <!-- Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        <a href="{{ route('stalls.show', $review->stall) }}" class="text-primary-600 hover:text-primary-800">
                                            {{ $review->stall->name }}
                                        </a>
                                    </h3>
                                    <p class="text-sm text-gray-500">{{ $review->stall->address }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center">
                                        <span class="text-2xl font-bold text-primary-600">{{ $review->rating }}</span>
                                        <span class="text-yellow-400 text-xl ml-1">⭐</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Detailed Ratings -->
                            @if($review->quality_rating || $review->price_rating || $review->service_rating || $review->cleanliness_rating)
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                                    @if($review->quality_rating)
                                        <div class="text-sm">
                                            <span class="text-gray-600">Quality:</span>
                                            <span class="font-semibold ml-1">{{ $review->quality_rating }}/5</span>
                                        </div>
                                    @endif
                                    @if($review->price_rating)
                                        <div class="text-sm">
                                            <span class="text-gray-600">Price:</span>
                                            <span class="font-semibold ml-1">{{ $review->price_rating }}/5</span>
                                        </div>
                                    @endif
                                    @if($review->service_rating)
                                        <div class="text-sm">
                                            <span class="text-gray-600">Service:</span>
                                            <span class="font-semibold ml-1">{{ $review->service_rating }}/5</span>
                                        </div>
                                    @endif
                                    @if($review->cleanliness_rating)
                                        <div class="text-sm">
                                            <span class="text-gray-600">Cleanliness:</span>
                                            <span class="font-semibold ml-1">{{ $review->cleanliness_rating }}/5</span>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Review Text -->
                            <p class="text-gray-700 mb-4">{{ $review->review_text }}</p>

                            <!-- Footer -->
                            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <span>By <span class="font-medium">{{ $review->user->username }}</span></span>
                                    <span>•</span>
                                    <span>{{ $review->created_at->diffForHumans() }}</span>
                                </div>

                                @auth
                                    <form method="POST" action="{{ route('reviews.helpful', $review) }}">
                                        @csrf
                                        <button type="submit" class="text-sm text-gray-600 hover:text-primary-600 flex items-center">
                                            👍 Helpful ({{ $review->helpful_count }})
                                        </button>
                                    </form>
                                @else
                                    <span class="text-sm text-gray-500">👍 {{ $review->helpful_count }}</span>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No reviews yet</h3>
                        <p class="mt-1 text-sm text-gray-500">Be the first to review a durian stall!</p>
                        @auth
                            <div class="mt-6">
                                <a href="{{ route('reviews.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700">
                                    Write Review
                                </a>
                            </div>
                        @endauth
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($reviews->hasPages())
                <div class="mt-6">
                    {{ $reviews->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
