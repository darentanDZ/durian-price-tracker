<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add New Stall</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="{{ route('stalls.store') }}" class="space-y-6">
                    @csrf
                    <div>
                        <x-input-label for="name" value="Stall Name" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="address" value="Address" />
                        <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('address')" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Description (Optional)" />
                        <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div>
                        <x-input-label for="contact_phone" value="Contact Phone (Optional)" />
                        <x-text-input id="contact_phone" name="contact_phone" type="text" class="mt-1 block w-full" :value="old('contact_phone')" />
                        <x-input-error class="mt-2" :messages="$errors->get('contact_phone')" />
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('stalls.index') }}" class="text-gray-700 hover:text-gray-900">Cancel</a>
                        <x-primary-button>Submit Stall</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
