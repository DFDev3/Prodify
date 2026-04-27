<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'welcome')->name('home');

Route::prefix('products')
    ->name('products.')
    ->controller(ProductController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::get('/{product}', 'show')->whereNumber('product')->name('show');
    });

// Legacy aliases kept for compatibility with previous URLs.
Route::get('/productos', [ProductController::class, 'index']);
Route::get('/details/{id?}', [ProductController::class, 'legacyDetails'])->whereNumber('id');