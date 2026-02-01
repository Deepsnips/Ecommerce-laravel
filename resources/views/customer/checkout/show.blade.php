<x-customer-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Checkout</h1>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Shipping Information</h2>
                    <form action="{{ route('customer.checkout.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="shipping_address" class="block text-sm font-medium text-gray-700">Address</label>
                            <textarea name="shipping_address" id="shipping_address" rows="3" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="shipping_city" class="block text-sm font-medium text-gray-700">City</label>
                                <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('shipping_city')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="shipping_state" class="block text-sm font-medium text-gray-700">State</label>
                                <input type="text" name="shipping_state" id="shipping_state" value="{{ old('shipping_state') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('shipping_state')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="shipping_zip" class="block text-sm font-medium text-gray-700">ZIP Code</label>
                                <input type="text" name="shipping_zip" id="shipping_zip" value="{{ old('shipping_zip') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('shipping_zip')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="shipping_country" class="block text-sm font-medium text-gray-700">Country</label>
                                <input type="text" name="shipping_country" id="shipping_country" value="{{ old('shipping_country', 'USA') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('shipping_country')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mb-4">Payment: Cash on Delivery (COD)</p>
                        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded">
                            Place Order
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Order Summary</h2>
                    <div class="space-y-4 mb-4">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between">
                                <span>{{ $item['product']->name }} x{{ $item['quantity'] }}</span>
                                <span>${{ number_format($item['subtotal'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t pt-4">
                        <div class="flex justify-between text-xl font-bold">
                            <span>Total:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>
