@extends('layout.master')

@section ('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 my-auto">
        <div class="py-4">
        <h1 class="mb-4 text-3xl font-bold text-dark sm:text-4xl md:text-[40px] py-8">
            Add Items
            <br>
            <p class="text-xs text-gray-500 mt-3"> **Select an item and its quantity to add! </p>
        </h1>
            <table class="min-w-full bg-white mt-8 border border-gray-300">
                @foreach($items as $item)
                <form action="{{ route('showAll.store') }}" method="POST">
                    @csrf
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b border-gray-200">Item Name</th>
                            <th class="py-2 px-4 border-b border-gray-200">Category</th>
                            <th class="py-2 px-4 border-b border-gray-200">Quantity</th>
                            <th class="py-2 px-4 border-b border-gray-200">Price</th>
                            <th class="py-2 px-4 border-b border-gray-200">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                        <tr>
                            <td class="py-2 px-4 border-b border-gray-300">{{ $item->item_name }}</td>
                            <td class="py-2 px-4 border-b border-gray-300">{{ $item->category }}</td>
                            <td class="py-2 px-4 border-b border-gray-300 items-contain">
                            <input type="number" name="quantity" class="w-20 h-8 px-2 text-gray-700 rounded" min="1" value="1">
                            </td>
                            <td class="py-2 px-4 border-b border-gray-300">{{ $item->price }}</td>
                            <td class="py-2 px-4 border-b border-gray-300" >
                                <input type="checkbox" name="item_ids[]" value="{{ $item->inventory_id }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </form>
                @endforeach
            </table>
            <div class="flex justify-end mt-4">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Add Item</a>
            </div>
        </div>
    </div>

@endsection