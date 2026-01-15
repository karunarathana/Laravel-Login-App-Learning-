<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/products', [ProductController::class, 'test']);
Route::post('/product/store',[ProductController::class,'store']);
Route::get('/products/delete/{id}', [ProductController::class, 'delete']);

Route::get('/register', [UserController::class, 'showLoginForm']);
Route::post('/api-register', [UserController::class, 'userRegister']);
Route::post('/api-login', [UserController::class, 'userLogin']);