<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Prices by Location</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form method="GET" action="{{ route('analytics.by-location') }}" class="flex items-end space-x-4">
                    <div class="flex-1">
                        <label for="variety" class="block text-sm font-medium text-gray-700">Filter by Variety</label>
                        <select id="variety" name="variety" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">
                            <option value="">All Varieties</option>
                            @foreach($varieties as $variety)
                                <option value="{{ $variety->id }}" {{ $selectedVariety && $selectedVariety->id == $variety->id ? 'selected' : '' }}>
                                    {{ $variety->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Apply Filter
                    </button>
                </form>
            </div>

            @if($selectedVariety)
                <div class="bg-primary-50 border border-primary-200 rounded-lg p-4 mb-6">
                    <p class="text-primary-900">
                        <strong>Showing data for:</strong> {{ $selectedVariety->name }}
                        @if($selectedVariety->chinese_name)
                            ({{ $selectedVariety->chinese_name }})
                        @endif
                    </p>
                </div>
            @endif

            <!-- Location Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($locationStats as $stats)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-primary-500 to-primary-600">
                            <h3 class="text-lg font-bold text-white">{{ $stats['location'] }}</h3>
                        </div>

                        <div class="p-6">
                            <!-- Average Price -->
                            <div class="mb-4">
                                <div class="text-3xl font-bold text-gray-900">
                                    RM {{ number_format($stats['avg_price'], 2) }}
                                </div>
                                <div class="text-sm text-gray-500">Average Price/kg</div>
                            </div>

                            <!-- Price Range -->
                            <div class="mb-4 pb-4 border-b border-gray-200">
                                <div class="text-sm text-gray-600">Price Range</div>
                                <div class="text-base font-semibold text-gray-900">
                                    RM {{ number_format($stats['min_price'], 2) }} - RM {{ number_format($stats['max_price'], 2) }}
                                </div>
                            </div>

                            <!-- Statistics -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <div class="text-sm text-gray-600">Entries</div>
                                    <div class="text-lg font-semibold text-gray-900">{{ $stats['entry_count'] }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-600">Stalls</div>
                                    <div class="text-lg font-semibold text-gray-900">{{ $stats['stall_count'] }}</div>
                                </div>
                            </div>

                            <!-- Variety Breakdown -->
                            @if(!$selectedVariety && $stats['varieties']->count() > 0)
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <div class="text-sm font-medium text-gray-700 mb-2">Top Varieties:</div>
                                    <div class="space-y-1">
                                        @foreach($stats['varieties']->take(3) as $varietyData)
                                            <div class="text-xs text-gray-600 flex justify-between">
                                                <span>{{ $varietyData['variety']->name }}</span>
                                                <span class="font-semibold">RM {{ number_format($varietyData['avg_price'], 2) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-lg shadow p-12 text-center">
                        <p class="text-gray-500">No location data available for the selected criteria.</p>
                    </div>
                @endforelse
            </div>

            <!-- Info Box -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-sm font-semibold text-blue-900 mb-2">About Location-Based Pricing</h3>
                <p class="text-sm text-blue-800">
                    This view shows price comparisons across different states and regions in Malaysia based on the last 30 days of data.
                    Locations are automatically detected from stall addresses.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
