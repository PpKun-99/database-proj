@extends('layout.master')

@section('content')
    <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
        <h1 class="mb-4 text-xl font-bold text-gray-900 text-white">Inventory Details</h1>
        <a href="{{ route('inventory.index') }}" class="inline-flex items-center px-5 py-2.5  text-sm font-medium text-center text-white bg-blue-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-800 hover:text-white">Back to Inventory List</a>
    
        <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 mt-4">
            <div class="w-full">
                <label class="block text-gray-900 text-white">Product ID</label>
                <p class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ $inventory->product_id }}</p>
            </div>
            <div class="w-full">
                <label class="block text-gray-900 text-white">Quantity</label>
                <p class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ $inventory->quantity }}</p>
            </div>
            <div class="w-full">
                <label class="block text-gray-900 text-white">Purchase Price</label>
                <p class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ $inventory->product_purchase_price }}</p>
            </div>
            <div class="w-full">
                <label class="block text-gray-900 text-white">Purchasing Date</label>
                <p class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ $inventory->purchasing_date }}</p>
            </div>
            <div class="w-full">
                <label class="block text-gray-900 text-white">Discount</label>
                <p class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ $inventory->product_discount }}</p>
            </div>
            <div class="w-full">
                <label class="block text-gray-900 text-white">Supplier ID</label>
                <p class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ $inventory->supplier_id }}</p>
            </div>
            <div class="w-full">
                <label class="block text-gray-900 text-white">Unit ID</label>
                <p class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ $inventory->unit_id }}</p>
            </div>
            <div class="w-full">
                <label class="block text-gray-900 text-white">User ID</label>
                <p class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ $inventory->user_id }}</p>
            </div>
        </div>

    </div>
@endsection
