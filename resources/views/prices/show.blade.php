<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Price Entry Details</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $priceEntry->variety->name }}</h3>
                    @if($priceEntry->variety->chinese_name)
                        <p class="text-sm text-gray-600">{{ $priceEntry->variety->chinese_name }}</p>
                    @endif
                </div>

                <div class="px-6 py-6">
                    <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Stall Information -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Stall</dt>
                            <dd class="mt-1">
                                <a href="{{ route('stalls.show', $priceEntry->stall) }}" class="text-primary-600 hover:text-primary-800 font-medium">
                                    {{ $priceEntry->stall->name }}
                                </a>
                                <p class="text-sm text-gray-600 mt-1">{{ $priceEntry->stall->address }}</p>
                            </dd>
                        </div>

                        <!-- Price per KG -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Price per KG</dt>
                            <dd class="mt-1 text-2xl font-bold text-gray-900">
                                @if($priceEntry->price_per_kg)
                                    RM {{ number_format($priceEntry->price_per_kg, 2) }}
                                @else
                                    <span class="text-gray-400 text-base font-normal">Not specified</span>
                                @endif
                            </dd>
                        </div>

                        <!-- Price per Fruit -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Price per Fruit</dt>
                            <dd class="mt-1 text-2xl font-bold text-gray-900">
                                @if($priceEntry->price_per_fruit)
                                    RM {{ number_format($priceEntry->price_per_fruit, 2) }}
                                @else
                                    <span class="text-gray-400 text-base font-normal">Not specified</span>
                                @endif
                            </dd>
                        </div>

                        <!-- Currency -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Currency</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ strtoupper($priceEntry->currency) }}</dd>
                        </div>

                        <!-- Reported By -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Reported By</dt>
                            <dd class="mt-1">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-primary-100 flex items-center justify-center">
                                        <span class="text-primary-700 font-medium text-sm">
                                            {{ strtoupper(substr($priceEntry->user->username, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">{{ $priceEntry->user->username }}</p>
                                        <p class="text-xs text-gray-500">{{ $priceEntry->user->reputation_score }} points</p>
                                    </div>
                                </div>
                            </dd>
                        </div>

                        <!-- Reported At -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Reported At</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $priceEntry->reported_at->format('M d, Y g:i A') }}
                                <span class="text-gray-500">({{ $priceEntry->reported_at->diffForHumans() }})</span>
                            </dd>
                        </div>

                        <!-- Quality Notes -->
                        @if($priceEntry->quality_notes)
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500">Quality Notes</dt>
                                <dd class="mt-1 text-sm text-gray-900 bg-gray-50 rounded-lg p-4">
                                    {{ $priceEntry->quality_notes }}
                                </dd>
                            </div>
                        @endif

                        <!-- Verification Status -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Verification Status</dt>
                            <dd class="mt-1">
                                @if($priceEntry->is_verified)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <svg class="mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        Verified
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Unverified
                                    </span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Actions -->
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between">
                    <a href="{{ route('prices.index') }}" class="text-sm text-gray-700 hover:text-gray-900">
                        ← Back to All Prices
                    </a>
                    <a href="{{ route('stalls.show', $priceEntry->stall) }}" class="text-sm text-primary-600 hover:text-primary-800">
                        View Stall →
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
