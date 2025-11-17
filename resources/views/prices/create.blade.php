<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Report Durian Price') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <!-- Instructions Banner -->
                <div class="bg-primary-50 border border-primary-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <svg class="w-5 h-5 text-primary-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="text-sm font-medium text-primary-900 mb-1">Help the community!</h4>
                            <p class="text-sm text-primary-700">Your price reports help everyone make informed decisions. You'll earn +5 reputation points for each submission!</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('prices.store') }}" class="space-y-6">
                    @csrf

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex">
                                <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="text-sm font-medium text-red-900 mb-1">Please fix the following errors:</h4>
                                    <ul class="list-disc list-inside text-sm text-red-700">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Stall Selection -->
                    <div>
                        <x-input-label for="stall_id" :value="__('Select Stall')" />
                        <select id="stall_id" name="stall_id" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm" required>
                            <option value="">Choose a stall...</option>
                            @foreach($stalls as $stall)
                                <option value="{{ $stall->id }}" {{ old('stall_id', request('stall_id')) == $stall->id ? 'selected' : '' }}>
                                    {{ $stall->name }} - {{ $stall->address }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('stall_id')" />
                        <p class="mt-1 text-sm text-gray-600">
                            Don't see the stall? <a href="{{ route('stalls.create') }}" class="text-primary-600 hover:text-primary-700">Add it first</a>
                        </p>
                    </div>

                    <!-- Variety Selection -->
                    <div>
                        <x-input-label for="variety_id" :value="__('Durian Variety')" />
                        <select id="variety_id" name="variety_id" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm" required>
                            <option value="">Choose a variety...</option>
                            @foreach($varieties as $variety)
                                <option value="{{ $variety->id }}" {{ old('variety_id') == $variety->id ? 'selected' : '' }}>
                                    {{ $variety->name }} @if($variety->chinese_name)({{ $variety->chinese_name }})@endif
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('variety_id')" />
                    </div>

                    <!-- Price Fields -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-4">
                        <p class="text-sm font-medium text-gray-900">Price Information (provide at least one)</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="price_per_kg" :value="__('Price per KG (MYR)')" />
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">RM</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" id="price_per_kg" name="price_per_kg" value="{{ old('price_per_kg') }}" class="block w-full pl-12 pr-12 border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md" placeholder="0.00">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">/kg</span>
                                    </div>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('price_per_kg')" />
                            </div>

                            <div>
                                <x-input-label for="price_per_fruit" :value="__('Price per Fruit (MYR)')" />
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">RM</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" id="price_per_fruit" name="price_per_fruit" value="{{ old('price_per_fruit') }}" class="block w-full pl-12 pr-12 border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md" placeholder="0.00">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">/fruit</span>
                                    </div>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('price_per_fruit')" />
                            </div>
                        </div>
                    </div>

                    <!-- Quality Notes -->
                    <div>
                        <x-input-label for="quality_notes" :value="__('Quality Notes (Optional)')" />
                        <textarea id="quality_notes" name="quality_notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm" placeholder="e.g., Very creamy, Large size, Fresh harvest...">{{ old('quality_notes') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('quality_notes')" />
                        <p class="mt-1 text-sm text-gray-600">Share any observations about the durian quality, size, or freshness</p>
                    </div>

                    <!-- Location (Optional) -->
                    <details class="border border-gray-200 rounded-lg">
                        <summary class="px-4 py-3 cursor-pointer hover:bg-gray-50 rounded-lg">
                            <span class="font-medium text-gray-900">Advanced: GPS Coordinates (Optional)</span>
                        </summary>
                        <div class="p-4 border-t border-gray-200">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="latitude" :value="__('Latitude')" />
                                    <x-text-input id="latitude" name="latitude" type="number" step="0.0000001" class="mt-1 block w-full" :value="old('latitude')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('latitude')" />
                                </div>
                                <div>
                                    <x-input-label for="longitude" :value="__('Longitude')" />
                                    <x-text-input id="longitude" name="longitude" type="number" step="0.0000001" class="mt-1 block w-full" :value="old('longitude')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('longitude')" />
                                </div>
                            </div>
                            <p class="mt-2 text-sm text-gray-600">Your exact location when submitting this price (for verification purposes)</p>
                        </div>
                    </details>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                        <a href="{{ url()->previous() }}" class="text-gray-700 hover:text-gray-900">
                            Cancel
                        </a>
                        <x-primary-button>
                            {{ __('Submit Price Report') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Tips Section -->
            <div class="mt-6 bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Tips for Accurate Reporting</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Report prices you've personally seen or paid</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Include quality notes to help others understand the value</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Report prices as soon as possible while they're fresh</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Accurate reports help build your reputation in the community</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
