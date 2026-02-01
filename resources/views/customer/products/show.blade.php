<x-customer-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="md:flex">
                    <div class="md:w-1/2">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="md:w-1/2 p-6">
                        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                        <p class="text-sm text-gray-600 mb-4">{{ $product->category->name }}</p>
                        <p class="text-2xl font-bold text-gray-900 mb-4">${{ number_format($product->price, 2) }}</p>
                        <p class="text-gray-700 mb-6">{{ $product->description }}</p>
                        <div class="mb-6">
                            <p class="text-sm text-gray-600 mb-2">Stock: <span class="font-semibold {{ $product->stock_quantity > 0 ? 'text-green-600' : 'text-red-600' }}">{{ $product->stock_quantity }}</span></p>
                        </div>
                        @if($product->stock_quantity > 0)
                            <form action="{{ route('customer.cart.add') }}" method="POST" class="flex items-center gap-4">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" 
                                    class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Add to Cart
                                </button>
                            </form>
                        @else
                            <button disabled class="w-full bg-gray-400 text-white font-bold py-2 px-4 rounded cursor-not-allowed">
                                Out of Stock
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>
