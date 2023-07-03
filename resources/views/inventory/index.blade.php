@extends('layout.master')

@section('content')
<div class="flex flex-col items-center justify-center h-screen gap-4">
        <h1 class="text-2xl font-bold mt-4 text-gray-900 text-white">Inventory</h1>
        <a href="{{ route('inventory.create') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-blue-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-800 hover:text-white">Add Inventory</a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table-auto w-80 text-gray-900 text-white">
        <thead>
            <tr>
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Product ID</th>
                <th class="px-4 py-2">Quantity</th>
                <th class="px-4 py-2">Purchase Price</th>
                <th class="px-4 py-2">Purchasing Date</th>
                <th class="px-4 py-2">Discount</th>
                <th class="px-4 py-2">Supplier ID</th>
                <th class="px-4 py-2">Unit ID</th>
                <th class="px-4 py-2">User ID</th>
                <th class="px-4 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventory as $item)
                <tr>
                    <td class="border px-4 py-2">{{ $item->inventory_id }}</td>
                    <td class="border px-4 py-2">{{ $item->product_id }}</td>
                    <td class="border px-4 py-2">{{ $item->quantity }}</td>
                    <td class="border px-4 py-2">{{ $item->product_purchase_price }}</td>
                    <td class="border px-4 py-2">{{ $item->purchasing_date }}</td>
                    <td class="border px-4 py-2">{{ $item->product_discount }}</td>
                    <td class="border px-4 py-2">{{ $item->supplier_id }}</td>
                    <td class="border px-4 py-2">{{ $item->unit_id }}</td>
                    <td class="border px-4 py-2">{{ $item->user_id }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('inventory.show', $item->inventory_id) }}" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-blue-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-800 hover:text-white">View</a>
                        <a href="{{ route('inventory.edit', $item->inventory_id) }}" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-blue-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-800 hover:text-white">Edit</a>
                        <form action="{{ route('inventory.destroy', $item->inventory_id) }}" method="POST" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-red-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-red-800 hover:text-white">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
    
@endsection
