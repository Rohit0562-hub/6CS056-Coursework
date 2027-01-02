<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RecipeController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('recipe.index')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function() {
    Route::resource('recipe', RecipeController::class);

    Route::get('recipe/data', [RecipeController::class, 'data'])->name('recipe.data');

    Route::post('/logout', [AuthController::class, 'logout'])->name('users.logout');
});

Route::middleware('guest')->group(function() {

    Route::get('/register', [AuthController::class, 'showRegister'])->name('users.register');

    Route::post('/register', [AuthController::class, 'register'])->name('users.register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('users.login.submit');
});