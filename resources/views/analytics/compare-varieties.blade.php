<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Compare Durian Varieties</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Variety Selection -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form method="GET" action="{{ route('analytics.compare-varieties') }}">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Select Varieties to Compare (up to 5)</label>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 mb-4">
                        @foreach($varieties as $variety)
                            <label class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-50 {{ in_array($variety->id, old('varieties', request('varieties', []))) ? 'bg-primary-50 border-primary-500' : 'border-gray-300' }}">
                                <input type="checkbox" name="varieties[]" value="{{ $variety->id }}"
                                    {{ in_array($variety->id, old('varieties', request('varieties', []))) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                                    onchange="this.form.submit()">
                                <span class="ml-2 text-sm">
                                    {{ $variety->name }}
                                    @if($variety->chinese_name)
                                        <span class="text-gray-500 text-xs block">{{ $variety->chinese_name }}</span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                </form>
            </div>

            @if($comparisonData && count($comparisonData) > 0)
                <!-- Comparison Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Price Comparison (Last 30 Days)</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Variety</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Current (RM/kg)</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">7-Day Avg</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">30-Day Avg</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Range</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Data Points</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($comparisonData as $data)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $data['variety']->name }}</div>
                                            @if($data['variety']->chinese_name)
                                                <div class="text-sm text-gray-500">{{ $data['variety']->chinese_name }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <div class="text-sm font-semibold text-gray-900">
                                                @if($data['current_avg'] > 0)
                                                    RM {{ number_format($data['current_avg'], 2) }}
                                                @else
                                                    <span class="text-gray-400">N/A</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                            @if($data['week_avg'] > 0)
                                                RM {{ number_format($data['week_avg'], 2) }}
                                            @else
                                                <span class="text-gray-400">N/A</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                            @if($data['month_avg'] > 0)
                                                RM {{ number_format($data['month_avg'], 2) }}
                                            @else
                                                <span class="text-gray-400">N/A</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500">
                                            @if($data['min_price'] > 0 && $data['max_price'] > 0)
                                                RM {{ number_format($data['min_price'], 2) }} - RM {{ number_format($data['max_price'], 2) }}
                                            @else
                                                <span class="text-gray-400">N/A</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500">
                                            {{ $data['entry_count'] }} entries / {{ $data['stall_count'] }} stalls
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Comparison Cards (Mobile Friendly) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($comparisonData as $data)
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <div class="px-6 py-4 bg-gradient-to-r from-primary-500 to-primary-600">
                                <h3 class="text-lg font-bold text-white">{{ $data['variety']->name }}</h3>
                                @if($data['variety']->chinese_name)
                                    <p class="text-sm text-primary-100">{{ $data['variety']->chinese_name }}</p>
                                @endif
                            </div>

                            <div class="p-6">
                                <!-- Current Price -->
                                <div class="mb-4">
                                    <div class="text-3xl font-bold text-gray-900">
                                        @if($data['current_avg'] > 0)
                                            RM {{ number_format($data['current_avg'], 2) }}
                                        @else
                                            <span class="text-gray-400 text-2xl">N/A</span>
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-500">Current Price/kg</div>
                                </div>

                                <!-- Averages -->
                                <div class="grid grid-cols-2 gap-4 mb-4 pb-4 border-b border-gray-200">
                                    <div>
                                        <div class="text-sm text-gray-600">7-Day Avg</div>
                                        <div class="text-base font-semibold text-gray-900">
                                            @if($data['week_avg'] > 0)
                                                RM {{ number_format($data['week_avg'], 2) }}
                                            @else
                                                <span class="text-gray-400">N/A</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-600">30-Day Avg</div>
                                        <div class="text-base font-semibold text-gray-900">
                                            @if($data['month_avg'] > 0)
                                                RM {{ number_format($data['month_avg'], 2) }}
                                            @else
                                                <span class="text-gray-400">N/A</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Price Range -->
                                <div class="mb-4">
                                    <div class="text-sm text-gray-600">Price Range</div>
                                    <div class="text-base font-semibold text-gray-900">
                                        @if($data['min_price'] > 0 && $data['max_price'] > 0)
                                            RM {{ number_format($data['min_price'], 2) }} - RM {{ number_format($data['max_price'], 2) }}
                                        @else
                                            <span class="text-gray-400">N/A</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Stats -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <div class="text-sm text-gray-600">Entries</div>
                                        <div class="text-lg font-semibold text-gray-900">{{ $data['entry_count'] }}</div>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-600">Stalls</div>
                                        <div class="text-lg font-semibold text-gray-900">{{ $data['stall_count'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Select Varieties to Compare</h3>
                    <p class="mt-1 text-sm text-gray-500">Choose 2-5 varieties from the checkboxes above to see a detailed comparison.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
