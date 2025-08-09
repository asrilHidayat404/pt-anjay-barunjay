<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Store') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('store.update', $store->id_store) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Store Name -->
                            <div>
                                <x-input-label for="store_name" :value="__('Store Name')" />
                                <x-text-input id="store_name" class="block mt-1 w-full"
                                    type="text" name="store_name"
                                    value="{{ old('store_name', $store->store_name) }}"
                                    required autofocus />
                                <x-input-error :messages="$errors->get('store_name')" class="mt-2" />
                            </div>

                            <!-- Address -->
                            <div>
                                <x-input-label for="address" :value="__('Address')" />
                                <x-text-input id="address" class="block mt-1 w-full"
                                    type="text" name="address"
                                    value="{{ old('address', $store->address) }}"
                                    required />
                                <x-input-error :messages="$errors->get('address')" class="mt-2" />
                            </div>

                            <!-- Latitude -->
                            <div>
                                <x-input-label for="latitude" :value="__('Latitude')" />
                                <x-text-input id="latitude" class="block mt-1 w-full"
                                    type="number" step="0.00000001" name="latitude"
                                    value="{{ old('latitude', $store->latitude) }}" />
                                <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                            </div>

                            <!-- Longitude -->
                            <div>
                                <x-input-label for="longitude" :value="__('Longitude')" />
                                <x-text-input id="longitude" class="block mt-1 w-full"
                                    type="number" step="0.00000001" name="longitude"
                                    value="{{ old('longitude', $store->longitude) }}" />
                                <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="location_description" :value="__('location_description')" />
                                <x-text-input id="location_description" class="block mt-1 w-full"
                                    type="text" name="location_description"
                                    value="{{ old('location_description', $store->location_description) }}"
                                    required />
                                <x-input-error :messages="$errors->get('location_description')" class="mt-2" />
                            </div>

                            <!-- Location Photo -->
                            <div class="md:col-span-2">
                                <x-input-label for="location_photo" :value="__('Location Photo')" />

                                <!-- Current Photo -->
                                @if($store->location_photo)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $store->location_photo) }}"
                                        alt="Current Store Photo"
                                        class="h-40 rounded-md mb-2">
                                    <x-input-label for="remove_photo" class="inline-flex items-center">
                                        <input id="remove_photo" name="remove_photo" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-700">
                                        <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Remove current photo</span>
                                    </x-input-label>
                                </div>
                                @endif

                                <!-- File Input -->
                                <input id="location_photo" name="location_photo" type="file" class="block w-full mt-1 text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100
                                    dark:file:bg-gray-700 dark:file:text-gray-300">
                                <x-input-error :messages="$errors->get('location_photo')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                                    Upload new photo (Max: 2MB, Format: jpg,png,jpeg)
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('sales.store.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 mr-3">
                                Cancel
                            </a>
                            <x-primary-button>
                                Update Store
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Picker Modal (Optional) -->
    <div x-data="{ showMapModal: false }" class="fixed inset-0 z-50 hidden" :class="{ 'hidden': !showMapModal }">
        <!-- Map implementation here -->
    </div>
</x-app-layout>