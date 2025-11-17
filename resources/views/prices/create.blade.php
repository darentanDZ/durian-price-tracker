<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Report Durian Price</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="bg-primary-50 border border-primary-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-primary-700">Help the community! Earn +5 reputation points for each price submission.</p>
                </div>

                <form method="POST" action="{{ route('prices.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="stall_id" value="Select Stall" />
                        <select id="stall_id" name="stall_id" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm" required>
                            <option value="">Choose a stall...</option>
                            @foreach($stalls as $stall)
                                <option value="{{ $stall->id }}" {{ old('stall_id', request('stall_id')) == $stall->id ? 'selected' : '' }}>{{ $stall->name }} - {{ $stall->address }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('stall_id')" />
                    </div>

                    <div>
                        <x-input-label for="variety_id" value="Durian Variety" />
                        <select id="variety_id" name="variety_id" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm" required>
                            <option value="">Choose a variety...</option>
                            @foreach($varieties as $variety)
                                <option value="{{ $variety->id }}" {{ old('variety_id') == $variety->id ? 'selected' : '' }}>{{ $variety->name }} @if($variety->chinese_name)({{ $variety->chinese_name }})@endif</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('variety_id')" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="price_per_kg" value="Price per KG (MYR)" />
                            <input type="number" step="0.01" min="0" id="price_per_kg" name="price_per_kg" value="{{ old('price_per_kg') }}" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md" placeholder="0.00">
                            <x-input-error class="mt-2" :messages="$errors->get('price_per_kg')" />
                        </div>

                        <div>
                            <x-input-label for="price_per_fruit" value="Price per Fruit (MYR)" />
                            <input type="number" step="0.01" min="0" id="price_per_fruit" name="price_per_fruit" value="{{ old('price_per_fruit') }}" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md" placeholder="0.00">
                            <x-input-error class="mt-2" :messages="$errors->get('price_per_fruit')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="quality_notes" value="Quality Notes (Optional)" />
                        <textarea id="quality_notes" name="quality_notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">{{ old('quality_notes') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('quality_notes')" />
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ url()->previous() }}" class="text-gray-700 hover:text-gray-900">Cancel</a>
                        <x-primary-button>Submit Price Report</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
