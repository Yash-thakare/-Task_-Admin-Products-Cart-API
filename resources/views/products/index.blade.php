<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Products
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                    @endif

                    <form method="GET" class="mb-6">
                        <div class="flex items-center">
                            <input
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search by name or SKU"
                                class="border border-gray-300 rounded-l px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-r hover:bg-blue-600">
                                Search
                            </button>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Name</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">SKU</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Price</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Stock</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Active</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 border-t">{{ $product->name }}</td>
                                    <td class="px-6 py-4 border-t">{{ $product->sku }}</td>
                                    <td class="px-6 py-4 border-t">${{ number_format($product->price, 2) }}</td>
                                    <td class="px-6 py-4 border-t">{{ $product->stock }}</td>
                                    <td class="px-6 py-4 border-t">{{ $product->is_active ? 'Yes' : 'No' }}</td>
                                    <td class="px-6 py-4 border-t flex space-x-2">
                                        <a href="{{ route('products.edit', $product) }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Edit</a>

                                        <form method="POST" action="{{ route('products.destroy', $product) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>

                                        <form method="POST" action="{{ route('products.toggle', $product) }}">
                                            @csrf
                                            <button type="submit" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Toggle</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{ $products->links() }}

                    <a href="{{ route('products.create') }}" class="mt-6 inline-block bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Add Product
                    </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>