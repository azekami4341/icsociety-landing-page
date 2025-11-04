<?php

use App\Http\Controllers\GuestMiddleware;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::middleware([\App\Http\Middleware\GuestMiddleware::class])->group(function(){
    Route::get('/login', [LoginController::class,'LoginUi'])->name('LoginUi');
});
