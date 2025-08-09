<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Register Store') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('sales.store.store') }}" enctype="multipart/form-data" class="flex flex-col">
                        @csrf

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Store Name -->
                            <div>
                                <x-input-label for="store_name" :value="__('Store Name')" />
                                <x-text-input id="store_name" class="block mt-1 w-full" type="text" name="store_name" :value="old('store_name')" required autofocus />
                                <x-input-error :messages="$errors->get('store_name')" class="mt-2" />
                            </div>

                            <!-- Address -->
                            <div>
                                <x-input-label for="address" :value="__('Address')" />
                                <x-text-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')" />
                                <x-input-error :messages="$errors->get('address')" class="mt-2" />
                            </div>

                            <!-- Latitude -->
                            <div>
                                <x-input-label for="latitude" :value="__('Latitude')" />
                                <x-text-input id="latitude" class="block mt-1 w-full" name="latitude" :value="old('latitude')" />
                                <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                            </div>

                            <!-- Longitude -->
                            <div>
                                <x-input-label for="longitude" :value="__('Longitude')" />
                                <x-text-input id="longitude" class="block mt-1 w-full" name="longitude" :value="old('longitude')" />
                                <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="location_description" :value="__('Description')" />
                                <x-text-input id="location_description" class="block mt-1 w-full" type="text" name="location_description" :value="old('location_description')" />
                                <x-input-error :messages="$errors->get('location_description')" class="mt-2" />
                            </div>

                            <!-- Location Photo -->
                            <div>
                                <x-input-label for="location_photo" :value="__('Location Photo')" />
                                <x-text-input id="location_photo" class="block mt-1 w-full" type="file" name="location_photo" />
                                <x-input-error :messages="$errors->get('location_photo')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">

                            <x-primary-button>
                                {{ __('Save Store') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>