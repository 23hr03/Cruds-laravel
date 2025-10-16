<?php

use App\Http\Controllers\ProductController;

Route::resource('products', ProductController::class);
Route::get('/', fn() => redirect()->route('products.index'));
