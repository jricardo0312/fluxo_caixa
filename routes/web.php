<?php

// use App\Http\Controllers\CategoryController;
// use App\Http\Controllers\DashboardController;
// use App\Http\Controllers\TransactionController;
// use App\Http\Controllers\Auth\LoginController;
// use Illuminate\Support\Facades\Route;

// // Rotas públicas
// Route::get('/', function () {
//     return view('auth.login');
// })->name('login.page');

// Route::get('/login', function () {
//     return view('auth.login');
// })->name('login');

// Route::post('/login', [LoginController::class, 'login']);

// // Rotas protegidas
// Route::middleware('auth')->group(function () {
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
//     Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//     Route::resource('categories', CategoryController::class);
//     Route::resource('transactions', TransactionController::class);
// });



use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::get('/', function () {
    return view('auth.login');
})->name('login.page');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);

// Rotas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::resource('categories', CategoryController::class);
    Route::resource('transactions', TransactionController::class);
});
