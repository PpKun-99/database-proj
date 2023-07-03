@extends('layout.master')

@section('content')
<section class="bg-gray-900">
@if(Session('success'))
<div class=" p-2 d-flex justify-content-between  " >
		<div class="align-self-center"></div>
        <div class=" alert alert-success m-0 p-2 align-self-center fadeIn "> {{Session::get('success')}}</div>
        
    </div>
@endif

@if(Session('fail'))
<div class=" p-2 d-flex justify-content-between  " >
		<div class="align-self-center"></div>
        <div class=" alert alert-danger m-0 p-2 align-self-center fadeIn "> {{Session::get('fail')}}</div>
        
    </div>
@endif
    <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
        <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Add a new product</h2>
        <div class="row">
            <form action="/saveproduct" class="col-9" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                    <div class="sm:col-span-2">
                        <label for="name" class="block mb-2 text-sm font-medium text-white">Product Name</label>
                        <input type="text" name="product_name" id="name"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Type product name" required="">
                    </div>
                    <div class="w-full">
                      <label for="brand" class="block mb-2 text-sm font-medium text-white">Product Image</label>
                      <input type="file" name="image" id="brand" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Product Image" required="">
                  </div>


                    <div class="">
                        <label for="price" class="block mb-2 text-sm font-medium text-white">Purchaseing Price</label>
                        <input type="number" name="purchasing_price" id="price"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="$2999" required="">
                    </div>
                    <div class="">
                        <label for="category" class="block mb-2 text-sm font-medium text-white">Category</label>
                        <select id="category" name="category"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            @foreach ($v_category as $i)    
                            <option value="{{ $i->category_id }}">{{ $i->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <br>
                        <div onclick="showAddCategoryForm()"  class="w-100 bg-primary my-2 btn text-white">Add new Category</div>

                    </div>
                    
                    
                </div>
                <!-- <div>
                    <label for="item-weight" class="block mb-2 text-sm font-medium text-white">Unit In Stock</label>
                    <input type="number" name="item-weight" id="item-weight"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="12" required="">
                </div> -->
                <!-- <div class="sm:col-span-2">
                    <label for="description" class="block mb-2 text-sm font-medium text-white">Description</label>
                    <textarea id="description" name="description" rows="8"
                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="Your description here"></textarea>
                </div> -->

                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-blue-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-blue-800 hover:text-white">
                    Add product
                </button>
                <button
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-red-500 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-red-800 hover:text-white mx-5">
                    Cancel
                </button>
            </form>
            <form action="/save-category" method="POST" class="col-3" id="addcategory" style="display: none;" enctype="multipart/form-data">
                @csrf
                <label for="name" class="block mb-2 text-sm font-medium text-white">New Category</label>
                <input type="text" name="product_category" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                    placeholder="Type product Category" required="">
                    <div class="">
                        <a href=""><button type="submit" class="my-3 bg-primary btn text-white">Add</button></a>
                    </div>
            </form>

        </div>
    </div>
</section>
@endsection