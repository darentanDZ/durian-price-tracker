<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Stall: {{ $stall->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="{{ route('stalls.update', $stall) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Stall Name" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $stall->name)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="address" value="Address" />
                        <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $stall->address)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('address')" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Description" />
                        <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm">{{ old('description', $stall->description) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div>
                        <x-input-label for="contact_phone" value="Contact Phone" />
                        <x-text-input id="contact_phone" name="contact_phone" type="text" class="mt-1 block w-full" :value="old('contact_phone', $stall->contact_phone)" />
                        <x-input-error class="mt-2" :messages="$errors->get('contact_phone')" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('stalls.show', $stall) }}" class="text-gray-700 hover:text-gray-900">Cancel</a>
                            @can('delete', $stall)
                                <button type="button" onclick="if(confirm('Delete this stall?')) document.getElementById('delete-form').submit();" class="text-red-600 hover:text-red-900">Delete</button>
                            @endcan
                        </div>
                        <x-primary-button>Update Stall</x-primary-button>
                    </div>
                </form>

                @can('delete', $stall)
                    <form id="delete-form" method="POST" action="{{ route('stalls.destroy', $stall) }}" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
