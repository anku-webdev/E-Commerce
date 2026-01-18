<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;

// API route
Route::get('/products', [ProductApiController::class, 'index']);