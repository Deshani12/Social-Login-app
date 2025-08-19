<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route :: resource('books' , BookController :: class) ;

Route :: get('auth/google',[GoogleAuthController::class,'redirect']) ->name ('google-auth');

Route::get('http://127.0.0.1:8000/auth/google/callback' , [GoogleAuthController ::class,'callbackGoogle']) ;




Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);