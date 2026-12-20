<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// route::get('products', function () {
//      return view('products.index');
// });

Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');
Route::resource('products', ProductController::class)->except(['create', 'show', 'edit']);

Route::get('api/categories', [CategoryController::class, 'apiData'])->name('categories.api');
Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

Route::get('api/members', [MemberController::class, 'apiData'])->name('members.api');
Route::resource('members', MemberController::class)->except(['create', 'show', 'edit']);

Route::get('api/users', [UserController::class, 'apiData'])->name('users.api');
Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
