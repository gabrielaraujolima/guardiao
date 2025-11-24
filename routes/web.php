<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::prefix('/login')->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('app.login');
    Route::post('/', [LoginController::class, 'authenticate'])->name('app.authenticate');
});

Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('app.dashboard');
});