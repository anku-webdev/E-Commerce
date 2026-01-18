<?php

use App\Http\Controllers\AddUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UsersController;

// stactic Routes
Route::get('/', [ProductController::class, 'home']);
Route::get('/home/mens', [ProductController::class, 'mensProduct']);
Route::get('/home/womens', [ProductController::class, 'womensProduct']);
Route::get('/home/kids', [ProductController::class, 'kidsProduct']);
Route::post('/contact', [UsersController::class, 'contactData']);
Route::get('/contact', [UsersController::class, 'contactShow']);
Route::get('/cart', [CartController::class, 'showCart']);

// user Profile
Route::view('profile', 'profile');
// Route::view('/sign', 'auth.signUp')->name('login');
// Route::post('/loginUser',[AuthController::class,'showLogin'])->name('login.user');

// Dynamic Routes
Route::get('/product/{id}', [ProductController::class, 'productDetail']);

// login
Route::view('login', 'auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// signUp
Route::view('/signUp', 'auth.signUp')->name('signUp');
Route::post('/signUpUser', [AddUserController::class, 'addUser'])->name('signUp.user');

// logOut
Route::get('/logOut', [AuthController::class, 'logOut']);

// search Products
Route::get('/search', [ProductController::class, 'search'])->name('product.search');

// add to cart
Route::post('/cart-to-add', [CartController::class, 'addCart'])->name('cart.add');

// admin routes
Route::view('/admin', 'admin.header');
