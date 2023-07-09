@extends('layout.master')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 my-auto">
        <div class="py-4">
        <h1 class="mb-4 text-3xl font-bold text-white sm:text-4xl md:text-[40px] py-8">
            Items
        </h1>
        <div class="flex justify-start mb-4">
            <a href="{{ route('showAll.create')}}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add Item</a>
        </div>
            <table class="min-w-full bg-gray-800 mt-8 border border-gray-300">
                <thead>
                    <tr class="text-white">
                        <th class="py-2 px-4 border-b border-gray-200">Inventory ID</th>
                        <th class="py-2 px-4 border-b border-gray-200">Product ID</th>
                        <th class="py-2 px-4 border-b border-gray-200">Category</th>
                        <th class="py-2 px-4 border-b border-gray-200">Price</th>
                        <th class="py-2 px-4 border-b border-gray-200">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr class="text-white">
                        <td class="py-2 px-4 border-b border-gray-300">{{ $item->inventory_id }}</td>
                        <td class="py-2 px-4 border-b border-gray-300">{{ $item->product_id }}</td>
                    @endforeach
                    @foreach($category as $category)
                        <td class="py-2 px-4 border-b border-gray-300">{{ $category->category_id }}</td>
                    @endforeach
                    @foreach($product as $product)
                        <td class="py-2 px-4 border-b border-gray-300">{{ $product->price }}</td>
                    @endforeach
                    @foreach($items as $item)
                        <td class="py-2 px-4 border-b border-gray-300">{{ $item->quantity }}</td>
                    @endforeach
                    </tr>
                </tbody>
            </table>
            <div class="flex justify-end mt-4">
                <a href="" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Checkout</a>
            </div>
        </div>
    </div>
@endsection