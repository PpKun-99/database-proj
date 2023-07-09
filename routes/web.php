<?php

use App\Http\Controllers\pos_controller;
use App\Http\Controllers\inventorycontroller;
use App\Http\Controllers\ShowItemsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::post('/sign-up', [pos_controller::class, 'signUp'])->middleware('restrictLogin');
Route::post('/log-in', [pos_controller::class, 'logIn'])->middleware('restrictLogin');
Route::get('/', [pos_controller::class, 'home'])->middleware('homepage');


Route::post('/save-category', [pos_controller::class,'addCategory']);

Route::get('/home', [pos_controller::class,'getCategory']);
Route::post('/saveproduct', [pos_controller::class,'addProduct']);

Route::get('/login', function () {
    return view('login');
})->middleware('restrictLogin')->name('login');
Route::get('/signup', function () {
    return view('signup');
})->middleware('restrictLogin');

Route::get('/staff', function () {
    return view('home');
});
Route::get('/invoice', function () {
    return view('home');
});
Route::get('/products', function () {
    return view('home');
});
Route::get('/supplies', function () {
    return view('home');
});

// Route::middleware(['web', 'auth'])->group(function () {
//     Route::resource('inventory', inventorycontroller::class);

//     Route::get('/home', function () {
//         return view('home');
//     });
//     Route::get('/staff', function () {
//         return view('home');
//     });
//     Route::get('/invoice', function () {
//         return view('home');
//     });
//     Route::get('/products', function () {
//         return view('home');
//     });
//     Route::get('/supplies', function () {
//         return view('home');
//     });
// });

Route::resource('inventory', inventorycontroller::class);
// Route::middleware(['auth'])->resource('inventory', inventorycontroller::class);

Route::resource('showAll', ShowItemsController::class);



