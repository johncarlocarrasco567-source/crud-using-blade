<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UsersController;




// Show all products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Show form to create a new product
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

// Handle form submission to store new product
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// Show form to edit a product (need ID)
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');

// Handle form submission to update product (PUT method)
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

// Delete a product (DELETE method)
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');





// Show all products
Route::get('/users', [UsersController::class, 'index'])->name('users.user');

// Show form to create a new product
Route::get('/users/create', [UsersController::class, 'create'])->name('users.create');

// Handle form submission to store new product
Route::post( '/users', [UsersController::class, 'store'])->name('users.store');

// Show form to edit a product (need ID)
Route::get('/users/{id}/edit', [UsersController::class, 'edit'])->name('users.edit');

// Handle form submission to update product (PUT method)
Route::put('/users/{id}', [UsersController::class, 'update'])->name('users.update');

// Delete a product (DELETE method)
Route::delete('/users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');

