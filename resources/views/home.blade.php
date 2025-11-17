<x-app-layout>
    <div class="bg-gradient-to-b from-primary-50 to-white">
        <!-- Hero Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 sm:text-5xl md:text-6xl">
                    Welcome to <span class="text-primary-600">DurianHub</span>
                </h1>
                <p class="mt-3 max-w-md mx-auto text-base text-gray-600 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                    Track durian prices in real-time. Discover the best stalls. Join the community.
                </p>
                <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                    <div class="rounded-md shadow">
                        <a href="{{ route('stalls.index') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 md:py-4 md:text-lg md:px-10">
                            Browse Stalls
                        </a>
                    </div>
                    <div class="mt-3 rounded-md shadow sm:mt-0 sm:ml-3">
                        <a href="{{ route('prices.create') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-primary-700 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10">
                            Report Price
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total_varieties'] }}</div>
                    <div class="text-sm text-gray-600">Durian Varieties</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total_stalls'] }}</div>
                    <div class="text-sm text-gray-600">Active Stalls</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['price_entries_today'] }}</div>
                    <div class="text-sm text-gray-600">Prices Today</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total_entries'] }}</div>
                    <div class="text-sm text-gray-600">Total Entries</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Price Table Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900">Today's Durian Prices</h2>
                <p class="text-sm text-gray-600 mt-1">Real-time price tracking from the community</p>
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Variety
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Price (MYR/kg)
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                24h
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                7d
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                30d
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Stalls
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($varieties as $data)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $data['variety']->name }}
                                            </div>
                                            @if($data['variety']->chinese_name)
                                                <div class="text-sm text-gray-500">
                                                    {{ $data['variety']->chinese_name }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm font-semibold text-gray-900">
                                        @if($data['current_price'] > 0)
                                            RM {{ number_format($data['current_price'], 2) }}
                                        @else
                                            <span class="text-gray-400">N/A</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @if($data['change_24h'] != 0)
                                        <span class="inline-flex items-center text-sm font-medium {{ $data['change_24h'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                            @if($data['change_24h'] > 0)
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @endif
                                            {{ abs($data['change_24h']) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @if($data['change_7d'] != 0)
                                        <span class="inline-flex items-center text-sm font-medium {{ $data['change_7d'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                            @if($data['change_7d'] > 0)
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @endif
                                            {{ abs($data['change_7d']) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @if($data['change_30d'] != 0)
                                        <span class="inline-flex items-center text-sm font-medium {{ $data['change_30d'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                            @if($data['change_30d'] > 0)
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @endif
                                            {{ abs($data['change_30d']) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                    {{ $data['available_stalls'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    No durian varieties found. Please seed the database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($varieties as $data)
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <div class="font-medium text-gray-900">{{ $data['variety']->name }}</div>
                                @if($data['variety']->chinese_name)
                                    <div class="text-sm text-gray-500">{{ $data['variety']->chinese_name }}</div>
                                @endif
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-gray-900">
                                    @if($data['current_price'] > 0)
                                        RM {{ number_format($data['current_price'], 2) }}
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500">per kg</div>
                            </div>
                        </div>
                        <div class="flex justify-between text-sm mt-3">
                            <div>
                                <span class="text-gray-500">24h:</span>
                                @if($data['change_24h'] != 0)
                                    <span class="font-medium {{ $data['change_24h'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $data['change_24h'] > 0 ? '+' : '' }}{{ $data['change_24h'] }}%
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-gray-500">7d:</span>
                                @if($data['change_7d'] != 0)
                                    <span class="font-medium {{ $data['change_7d'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $data['change_7d'] > 0 ? '+' : '' }}{{ $data['change_7d'] }}%
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-gray-500">Stalls:</span>
                                <span class="font-medium text-gray-900">{{ $data['available_stalls'] }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-gray-500">
                        No durian varieties found. Please seed the database.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Call to Action -->
        <div class="mt-8 text-center">
            <p class="text-gray-600 mb-4">Want to contribute to the community?</p>
            <a href="{{ route('prices.create') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-accent-600 hover:bg-accent-700">
                Submit a Price Report
            </a>
        </div>
    </div>
</x-app-layout>
