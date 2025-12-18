<?php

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


Route::get('/', [\App\Http\Controllers\FrontendController::class,"home"])->name('home');

Route::get('/about', [\App\Http\Controllers\FrontendController::class,"autor"])->name('autor');

Route::middleware(['logging'])->group(function () {
    Route::get('/contact', [\App\Http\Controllers\FrontendController::class,"contact"])->name('contact');
    Route::resource("/products", \App\Http\Controllers\ProductsController::class);
});

Route::get("/error", [\App\Http\Controllers\FrontendController::class,"error"])->name('error');

Route::post("/register", [\App\Http\Controllers\FrontendController::class,"registerForm"])->name('register.post');
Route::get('/register', [\App\Http\Controllers\FrontendController::class, 'register'])->name('register');

Route::get('/login', [\App\Http\Controllers\FrontendController::class, 'login'])->name('login');
Route::post('/login', [\App\Http\Controllers\FrontendController::class, 'loginForm'])->name('login.post');
Route::get('/logout', [\App\Http\Controllers\FrontendController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get("/", [\App\Http\Controllers\AdminController::class,"admin"])->name('admin');
    Route::resource('/products-admin', \App\Http\Controllers\AdminProductsController::class);
    Route::resource('/brands', \App\Http\Controllers\AdminBrandsController::class);
    Route::resource('/categories', \App\Http\Controllers\AdminCategoriesController::class);
    Route::resource("/users", \App\Http\Controllers\AdminUserController::class);
    Route::resource("/specifications", \App\Http\Controllers\AdminSpecificationController::class);
});



