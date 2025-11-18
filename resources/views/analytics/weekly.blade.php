<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Weekly Price Trends</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form method="GET" action="{{ route('analytics.weekly') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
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

                    <div>
                        <label for="weeks" class="block text-sm font-medium text-gray-700">Number of Weeks</label>
                        <select id="weeks" name="weeks" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">
                            <option value="4" {{ $weeksToShow == 4 ? 'selected' : '' }}>4 weeks</option>
                            <option value="8" {{ $weeksToShow == 8 ? 'selected' : '' }}>8 weeks</option>
                            <option value="12" {{ $weeksToShow == 12 ? 'selected' : '' }}>12 weeks</option>
                            <option value="16" {{ $weeksToShow == 16 ? 'selected' : '' }}>16 weeks</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="w-full px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Apply Filters
                        </button>
                    </div>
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

            <!-- Weekly Data -->
            <div class="space-y-6">
                @forelse($weeklyData as $weekData)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="px-6 py-4 {{ $weekData['week']['is_current'] ? 'bg-primary-100 border-b-2 border-primary-500' : 'bg-gray-50 border-b border-gray-200' }}">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $weekData['week']['label'] }}
                                        @if($weekData['week']['is_current'])
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-600 text-white">
                                                Current Week
                                            </span>
                                        @endif
                                    </h3>
                                </div>
                                <div class="text-sm text-gray-600">
                                    <span class="font-semibold">{{ $weekData['total_entries'] }}</span> price entries
                                </div>
                            </div>
                        </div>

                        @if($weekData['varieties']->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Variety</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Price (RM/kg)</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Price Range</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Entries</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stalls</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($weekData['varieties'] as $varietyData)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">{{ $varietyData['variety']->name }}</div>
                                                    @if($varietyData['variety']->chinese_name)
                                                        <div class="text-sm text-gray-500">{{ $varietyData['variety']->chinese_name }}</div>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                                    <div class="text-sm font-semibold text-gray-900">
                                                        RM {{ number_format($varietyData['avg_price'], 2) }}
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500">
                                                    RM {{ number_format($varietyData['min_price'], 2) }} - RM {{ number_format($varietyData['max_price'], 2) }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                                    {{ $varietyData['entry_count'] }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                                    {{ $varietyData['stall_count'] }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="px-6 py-12 text-center text-gray-500">
                                No price data available for this week.
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow p-12 text-center">
                        <p class="text-gray-500">No weekly price data available.</p>
                    </div>
                @endforelse
            </div>

            <!-- Info Box -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="text-sm font-semibold text-blue-900 mb-2">About Weekly Prices</h3>
                <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
                    <li><strong>Average Price:</strong> Mean price across all entries for that week</li>
                    <li><strong>Price Range:</strong> Minimum to maximum price reported</li>
                    <li><strong>Entries:</strong> Number of price reports submitted</li>
                    <li><strong>Stalls:</strong> Number of unique stalls with price data</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
