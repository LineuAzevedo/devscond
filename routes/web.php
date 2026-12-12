<?php

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/401',[AuthController::class,'unauthorized'])->name('login');



