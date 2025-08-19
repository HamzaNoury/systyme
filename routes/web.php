<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PixelController;
use App\Http\Controllers\Admin\DomainController;
use App\Http\Controllers\PageController;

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

// Redirect the homepage to the admin products page
Route::get('/', function () {
    return redirect()->route('admin.products.index');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('pixels', PixelController::class);
    Route::resource('domains', DomainController::class);
});

// Public Landing Page Route
// We will build the logic for this later.
Route::get('/p/{product}', [PageController::class, 'show'])->name('landing.page');
