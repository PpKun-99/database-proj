@extends('layout.master')

@section('content')
<div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
    <h1 class="text-2xl font-bold mb-4 text-gray-900 text-white">Edit Inventory</h1>
    <a href="{{ route('inventory.index') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-blue-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-800 hover:text-white">Back to Inventory List</a>
    
    <form action="{{ route('inventory.update', $inventory->inventory_id) }}" method="POST" class="max-w-md">
        @csrf
        @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 mt-4">
            <div class="w-full">
                <label for="product_id" class="block text-gray-900 text-white">Product ID</label>
                <input type="number" class="form-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" id="product_id" name="product_id" value="{{ $inventory->product_id }}" required>
            </div>
            <div class="w-full">
                <label for="quantity" class="block text-gray-900 text-white">Quantity</label>
                <input type="number" class="form-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" id="quantity" name="quantity" value="{{ $inventory->quantity }}" required>
            </div>
            <div class="w-full">
                <label for="product_purchase_price" class="block text-gray-900 text-white">Purchase Price</label>
                <input type="number" step="0.01" class="form-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" id="product_purchase_price" name="product_purchase_price" value="{{ $inventory->product_purchase_price }}" required>
            </div>
            <div class="w-full">
                <label for="purchasing_date" class="block text-gray-900 text-white">Purchasing Date</label>
                <input type="date" class="form-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" id="purchasing_date" name="purchasing_date" value="{{ $inventory->purchasing_date }}" required>
            </div>
            <div class="w-full">
                <label for="product_discount" class="block text-gray-900 text-white">Discount</label>
                <input type="number" step="0.01" class="form-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" id="product_discount" name="product_discount" value="{{ $inventory->product_discount }}" required>
            </div>
            <div class="w-full">
                <label for="supplier_id" class="block text-gray-900 text-white">Supplier ID</label>
                <input type="number" class="form-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" id="supplier_id" name="supplier_id" value="{{ $inventory->supplier_id }}" required>
            </div>
            <div class="w-full">
                <label for="unit_id" class="block text-gray-900 text-white">Unit ID</label>
                <input type="number" class="form-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" id="unit_id" name="unit_id" value="{{ $inventory->unit_id }}" required>
            </div>
            <div class="w-full mb-4">
                <label for="user_id" class="block text-gray-900 text-white">User ID</label>
                <input type="number" class="form-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" id="user_id" name="user_id" value="{{ $inventory->user_id }}" required>
            </div>
        </div>
        <button type="submit" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-blue-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-800 hover:text-white">Update Inventory</button>
    </form>
</div>

@endsection
