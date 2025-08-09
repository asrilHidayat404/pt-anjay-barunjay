<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create New Order') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('sales.order.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Product Selection -->
                            <div>
                                <x-input-label for="product_id" :value="__('Product')" />
                                <select id="product_id" name="product_id" required
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">-- Select Product --</option>
                                    @foreach($products as $product)
                                    <option value="{{ $product->id_product }}" {{ old('product_id') == $product->id_product ? 'selected' : '' }}>
                                        {{ $product->product_name }} (Stock: {{ $product->stock }})
                                    </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
                            </div>

                            <!-- Store Selection -->
                            <div>
                                <x-input-label for="store_id" :value="__('Store')" />
                                <select id="store_id" name="store_id" required
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">-- Select Store --</option>
                                    @foreach($stores as $store)
                                    <option value="{{ $store->id_store }}" {{ old('store_id') == $store->id_store ? 'selected' : '' }}>
                                        {{ $store->store_name }} - {{ $store->address }}
                                    </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('store_id')" class="mt-2" />
                            </div>

                            <!-- Quantity -->
                            <div>
                                <x-input-label for="quantity" :value="__('Quantity')" />
                                <x-text-input id="quantity" class="block mt-1 w-full"
                                    type="number" name="quantity"
                                    value="{{ old('quantity', 1) }}"
                                    min="1" required />
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>

                            <!-- Total Price (auto-calculated) -->
                            <div>
                                <x-input-label for="total_price" :value="__('Total Price')" />
                                <x-text-input id="total_price" class="block mt-1 w-full"
                                    type="number" name="total_price"
                                    required />
                                <x-input-error :messages="$errors->get('total_price')" class="mt-2" />
                            </div>

                            <!-- Payment File Upload -->
                            <div class="md:col-span-2">
                                <x-input-label for="payment_file" :value="__('Payment Proof')" />
                                <input id="payment_file" name="payment_file" type="file" class="block w-full mt-1 text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100
                                    dark:file:bg-gray-700 dark:file:text-gray-300">
                                <x-input-error :messages="$errors->get('payment_file')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                                    Upload payment proof (Max: 2MB, Format: jpg,png,jpeg,pdf)
                                </p>
                            </div>

                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                Create Order
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const totalPriceInput = document.getElementById('total_price');

            function calculateTotal() {
                const productId = productSelect.value;
                const quantity = parseInt(quantityInput.value) || 0;

                if (productId && products[productId]) {
                    const price = products[productId].price;
                    totalPriceInput.value = price * quantity;
                } else {
                    totalPriceInput.value = '';
                }
            }

            productSelect.addEventListener('change', calculateTotal);
            quantityInput.addEventListener('input', calculateTotal);
        });
    </script>
    @endpush
</x-app-layout>