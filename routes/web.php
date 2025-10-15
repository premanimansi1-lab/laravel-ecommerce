<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductsController;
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

// Admin User Routes -------------------------------------------->
Route::get('/admin/dashboard', function(){
    return "Welcome Admin Dashboard";
})->middleware('isAdmin');

Route::get('/user/dashboard', function(){
    return "Welcome User Dashboard";
})->middleware('isUser');

// end of Admin User Routes -------------------------------------------<>

// Admin user Routes -------------------------------------------->
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});

     // User routes
Route::middleware(['auth', 'isUser'])->group(function () {
    // Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/products/category/{slug}', [ProductsController::class, 'productsByCategory'])->name('user.products.byCategory');

});



// end of Admin user Routes -------------------------------------------<>

// general routes -------------------------------------------->
Route::get('/', function () {
    return view('welcome');
});

// ✅ Ye rahega user ka dashboard
Route::get('/dashboard', [UserController::class, 'dashboard'])
    ->middleware(['auth', 'isUser'])
    ->name('dashboard');



// category routes
Route::get('admin/category', [CategoriesController::class, 'index'])->middleware(['auth', 'isAdmin'])->name('admin.category');
Route::post('admin/category/store', [CategoriesController::class, 'store'])->middleware(['auth', 'isAdmin'])->name('admin.categories.store');
Route::get('admin/category/view', [CategoriesController::class, 'show'])->middleware(['auth', 'isAdmin'])->name('admin.categories.view');
Route::get('admin/category/edit/{id}', [CategoriesController::class, 'edit'])->middleware(['auth', 'isAdmin'])->name('admin.categories.edit');
Route::post('admin/category/update/{id}', [CategoriesController::class, 'update'])->
middleware(['auth', 'isAdmin'])->name('admin.categories.update');
Route::get('admin/category/delete/{id}', [CategoriesController::class, 'destroy'])->
middleware(['auth', 'isAdmin'])->name('admin.categories.destroy');
// category routes end -------------------------------------------<>

// product routes
Route::get('admin/product/add', [ProductsController::class, 'create'])->name('admin.product.add');
Route::post('admin/product/store', [ProductsController::class, 'store'])->name('admin.product.store');
Route::get('admin/product/view', [ProductsController::class, 'show'])->middleware(['auth', 'isAdmin'])->name('admin.product.view');
Route::get('admin/products/{id}/edit', [ProductsController::class, 'edit'])->name('admin.products.edit');
Route::post('admin/products/{id}/update', [ProductsController::class, 'update'])->name('admin.products.update');
Route::get('admin/products/{id}/delete', [ProductsController::class, 'destroy'])->name('admin.products.destroy');


// extra routes for my reference
Route::get('user/navbar', function () {
    return view('user.navbar');
})->name('user.navbar');


// product routes end -------------------------------------------<>

// end of general routes -------------------------------------------<>
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
