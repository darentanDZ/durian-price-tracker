<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Write a Review
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('reviews.store') }}">
                        @csrf

                        <!-- Stall Selection -->
                        <div class="mb-6">
                            <label for="stall_id" class="block text-sm font-medium text-gray-700">Select Stall *</label>
                            <select id="stall_id" name="stall_id" required class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">
                                <option value="">Choose a stall...</option>
                                @foreach($stalls as $stallOption)
                                    <option value="{{ $stallOption->id }}" {{ (old('stall_id', $stall?->id) == $stallOption->id) ? 'selected' : '' }}>
                                        {{ $stallOption->name }} - {{ $stallOption->address }}
                                    </option>
                                @endforeach
                            </select>
                            @error('stall_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Overall Rating -->
                        <div class="mb-6">
                            <label for="rating" class="block text-sm font-medium text-gray-700">Overall Rating *</label>
                            <div class="mt-2 flex items-center space-x-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} required class="form-radio text-primary-600 focus:ring-primary-500">
                                        <span class="ml-1">{{ $i }} ⭐</span>
                                    </label>
                                @endfor
                            </div>
                            @error('rating')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Detailed Ratings -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Quality Rating -->
                            <div>
                                <label for="quality_rating" class="block text-sm font-medium text-gray-700">Quality Rating</label>
                                <select id="quality_rating" name="quality_rating" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">
                                    <option value="">Not rated</option>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ old('quality_rating') == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Price Rating -->
                            <div>
                                <label for="price_rating" class="block text-sm font-medium text-gray-700">Price Rating</label>
                                <select id="price_rating" name="price_rating" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">
                                    <option value="">Not rated</option>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ old('price_rating') == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Service Rating -->
                            <div>
                                <label for="service_rating" class="block text-sm font-medium text-gray-700">Service Rating</label>
                                <select id="service_rating" name="service_rating" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">
                                    <option value="">Not rated</option>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ old('service_rating') == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Cleanliness Rating -->
                            <div>
                                <label for="cleanliness_rating" class="block text-sm font-medium text-gray-700">Cleanliness Rating</label>
                                <select id="cleanliness_rating" name="cleanliness_rating" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">
                                    <option value="">Not rated</option>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ old('cleanliness_rating') == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <!-- Review Text -->
                        <div class="mb-6">
                            <label for="review_text" class="block text-sm font-medium text-gray-700">Your Review *</label>
                            <textarea id="review_text" name="review_text" rows="6" required minlength="10" maxlength="1000" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm" placeholder="Share your experience at this stall...">{{ old('review_text') }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">Minimum 10 characters, maximum 1000 characters</p>
                            @error('review_text')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                                Cancel
                            </a>
                            <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700">
                                Submit Review (+10 reputation)
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Review Guidelines -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-sm font-semibold text-blue-900 mb-2">Review Guidelines</h3>
                <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
                    <li>Be honest and fair in your review</li>
                    <li>Focus on your personal experience</li>
                    <li>Avoid offensive language or personal attacks</li>
                    <li>Include specific details about the durians you tried</li>
                    <li>Helpful reviews earn you +10 reputation points!</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
